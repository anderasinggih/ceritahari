<?php

namespace App\Services\Orders;

use App\Models\Invitation;
use App\Models\Order;
use App\Models\Package;
use App\Models\PaymentConfirmation;
use App\Models\User;
use App\Services\Invitations\QuotaGuardService;
use App\Services\Qris\QrisConverter;
use App\Services\Qris\QrisSettingsService;
use App\Services\Settings\SettingService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class OrderService
{
    public function __construct(
        private readonly SettingService $settings,
        private readonly QrisSettingsService $qrisSettings,
        private readonly PromoEvaluator $promoEvaluator,
        private readonly QuotaGuardService $quotaGuard,
    ) {
    }

    public function createOrder(
        User $user,
        Invitation $invitation,
        Package $package,
        ?string $promoCode = null,
    ): Order {
        if (! $package->is_active) {
            throw new RuntimeException('Paket yang dipilih sedang tidak aktif.');
        }

        $this->quotaGuard->ensureInvitationFitsPackage($invitation->load(['theme']), $package);

        $staticQris = $this->qrisSettings->requireStaticPayload();
        $expiryHours = $this->settings->requireInt('order_expiry_hours');
        if ($expiryHours <= 0) {
            throw new RuntimeException('Layanan pembayaran sedang diperbarui. Silakan coba lagi nanti.');
        }

        $uniqueEnabled = $this->settings->requireBool('qris_unique_code_enabled');
        $uniqueMin = $this->settings->requireInt('qris_unique_code_min');
        $uniqueMax = $this->settings->requireInt('qris_unique_code_max');

        $promo = null;
        $discountAmount = 0;
        if ($promoCode !== null && trim($promoCode) !== '') {
            $evaluated = $this->promoEvaluator->evaluate($promoCode, $package);
            $promo = $evaluated['promo'];
            $discountAmount = $evaluated['discount'];
        }

        $baseAmount = $package->price;
        $subtotal = max(1000, $baseAmount - $discountAmount);

        return DB::transaction(function () use (
            $user,
            $invitation,
            $package,
            $promo,
            $baseAmount,
            $discountAmount,
            $subtotal,
            $uniqueEnabled,
            $uniqueMin,
            $uniqueMax,
            $staticQris,
            $expiryHours,
        ) {
            $uniqueCode = 0;
            if ($uniqueEnabled) {
                $uniqueCode = $this->pickUniqueCode($subtotal, $uniqueMin, $uniqueMax);
            }

            $totalAmount = $subtotal + $uniqueCode;
            $dynamicPayload = QrisConverter::toDynamic($staticQris, $totalAmount);

            $orderCode = 'CH-'.now()->format('Ymd').'-'.strtoupper(Str::random(5));
            while (Order::query()->where('order_code', $orderCode)->exists()) {
                $orderCode = 'CH-'.now()->format('Ymd').'-'.strtoupper(Str::random(5));
            }

            return Order::query()->create([
                'order_code' => $orderCode,
                'user_id' => $user->id,
                'invitation_id' => $invitation->id,
                'package_id' => $package->id,
                'promo_id' => $promo?->id,
                'base_amount' => $baseAmount,
                'discount_amount' => $discountAmount,
                'unique_code_amount' => $uniqueCode,
                'total_amount' => $totalAmount,
                'qris_dynamic_payload' => $dynamicPayload,
                'status' => 'unpaid',
                'expires_at' => now()->addHours($expiryHours),
            ]);
        });
    }

    public function submitPaymentProof(Order $order, array $data, UploadedFile $proofFile): PaymentConfirmation
    {
        return DB::transaction(function () use ($order, $data, $proofFile) {
            $lockedOrder = Order::query()
                ->with('invitation')
                ->whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (! in_array($lockedOrder->status, ['unpaid', 'rejected'], true)) {
                throw new RuntimeException('Bukti pembayaran hanya dapat diunggah untuk order yang belum dibayar atau ditolak.');
            }

            if ($lockedOrder->status === 'unpaid' && $lockedOrder->expires_at->isPast()) {
                $lockedOrder->update(['status' => 'expired']);
                throw new RuntimeException('Order ini sudah melewati batas waktu pembayaran. Silakan buat order baru.');
            }

            $path = $proofFile->store("payment_proofs/{$lockedOrder->order_code}", 'local');

            $confirmation = PaymentConfirmation::query()->create([
                'order_id' => $lockedOrder->id,
                'proof_image_path' => $path,
                'sender_name' => trim($data['sender_name']),
                'paid_amount_claimed' => (int) $data['paid_amount_claimed'],
                'notes' => ! empty($data['notes']) ? trim($data['notes']) : null,
                'status' => 'pending',
            ]);

            $lockedOrder->update(['status' => 'pending_verification']);

            if ($lockedOrder->invitation->status === 'draft') {
                $lockedOrder->invitation->update(['status' => 'pending_payment']);
            }

            return $confirmation;
        });
    }

    private function pickUniqueCode(int $subtotal, int $min, int $max): int
    {
        if ($min < 1 || $max < $min) {
            throw new RuntimeException('Layanan pembayaran sedang diperbarui. Silakan coba lagi nanti.');
        }

        $usedAmounts = Order::query()
            ->whereIn('status', ['unpaid', 'pending_verification'])
            ->where('expires_at', '>', now())
            ->pluck('total_amount')
            ->all();

        for ($attempt = 0; $attempt < 40; $attempt++) {
            $candidate = random_int($min, $max);
            if (! in_array($subtotal + $candidate, $usedAmounts, true)) {
                return $candidate;
            }
        }

        for ($code = $min; $code <= $max; $code++) {
            if (! in_array($subtotal + $code, $usedAmounts, true)) {
                return $code;
            }
        }

        throw new RuntimeException('Antrean pembayaran sedang penuh. Silakan coba beberapa saat lagi.');
    }
}
