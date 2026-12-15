<?php

namespace App\Services\Orders;

use App\Models\Order;
use App\Models\PaymentConfirmation;
use App\Services\Activity\ActivityLogService;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class OrderVerificationService
{
    public function __construct(
        private readonly ActivityLogService $activityLog,
    ) {
    }

    public function approve(int $orderId, int $adminUserId): Order
    {
        return DB::transaction(function () use ($orderId, $adminUserId) {
            $order = Order::query()
                ->with(['invitation', 'package', 'promo'])
                ->whereKey($orderId)
                ->lockForUpdate()
                ->firstOrFail();

            if ($order->status !== 'pending_verification') {
                throw new RuntimeException('Order hanya dapat disetujui saat berstatus menunggu verifikasi.');
            }

            $confirmation = PaymentConfirmation::query()
                ->where('order_id', $order->id)
                ->where('status', 'pending')
                ->latest()
                ->lockForUpdate()
                ->first();

            if ($confirmation === null) {
                throw new RuntimeException('Bukti pembayaran berstatus menunggu tidak ditemukan untuk order ini.');
            }

            $now = now();

            $confirmation->update([
                'status' => 'approved',
                'reviewed_by' => $adminUserId,
                'reviewed_at' => $now,
                'rejection_reason' => null,
            ]);

            $order->update([
                'status' => 'paid',
                'paid_at' => $now,
            ]);

            if ($order->promo !== null) {
                $order->promo->increment('used_count');
            }

            $expiresAt = $order->package->active_days !== null
                ? $now->copy()->addDays($order->package->active_days)
                : null;

            $order->invitation->update([
                'package_id' => $order->package_id,
                'status' => 'active',
                'published_at' => $now,
                'expires_at' => $expiresAt,
            ]);

            $this->activityLog->record(
                actorUserId: $adminUserId,
                module: 'payments',
                action: 'approve_payment',
                entityType: 'order',
                entityId: (string) $order->id,
                summary: "Menyetujui pembayaran order {$order->order_code} dan menerbitkan undangan {$order->invitation->slug}",
                changes: [
                    'order_code' => $order->order_code,
                    'total_amount' => $order->total_amount,
                    'invitation_id' => $order->invitation_id,
                ],
            );

            return $order->fresh(['invitation', 'package', 'promo', 'paymentConfirmations']);
        });
    }

    public function reject(int $orderId, int $adminUserId, string $reason): Order
    {
        return DB::transaction(function () use ($orderId, $adminUserId, $reason) {
            $order = Order::query()
                ->with(['invitation'])
                ->whereKey($orderId)
                ->lockForUpdate()
                ->firstOrFail();

            if ($order->status !== 'pending_verification') {
                throw new RuntimeException('Order hanya dapat ditolak saat berstatus menunggu verifikasi.');
            }

            $confirmation = PaymentConfirmation::query()
                ->where('order_id', $order->id)
                ->where('status', 'pending')
                ->latest()
                ->lockForUpdate()
                ->first();

            if ($confirmation === null) {
                throw new RuntimeException('Bukti pembayaran berstatus menunggu tidak ditemukan untuk order ini.');
            }

            $confirmation->update([
                'status' => 'rejected',
                'reviewed_by' => $adminUserId,
                'reviewed_at' => now(),
                'rejection_reason' => trim($reason),
            ]);

            $order->update([
                'status' => 'rejected',
            ]);

            if ($order->invitation->status === 'pending_payment') {
                $order->invitation->update(['status' => 'draft']);
            }

            $this->activityLog->record(
                actorUserId: $adminUserId,
                module: 'payments',
                action: 'reject_payment',
                entityType: 'order',
                entityId: (string) $order->id,
                summary: "Menolak pembayaran order {$order->order_code}: {$reason}",
                changes: [
                    'order_code' => $order->order_code,
                    'reason' => trim($reason),
                ],
            );

            return $order->fresh(['invitation', 'paymentConfirmations']);
        });
    }
}
