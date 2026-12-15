<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Invitation;
use App\Models\Order;
use App\Models\Package;
use App\Services\Orders\OrderService;
use App\Services\Orders\PromoEvaluator;
use App\Services\Qris\QrisParser;
use App\Services\Settings\SettingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use RuntimeException;

class OrderController extends Controller
{
    public function __construct(
        private readonly SettingService $settings,
        private readonly OrderService $orderService,
        private readonly PromoEvaluator $promoEvaluator,
    ) {
    }

    public function index(Request $request): View
    {
        $orders = $request->user()
            ->orders()
            ->with(['invitation', 'package', 'promo'])
            ->latest()
            ->paginate(15);

        return view('customer.orders.index', [
            'siteName' => $this->settings->requireString('site_name'),
            'orders' => $orders,
        ]);
    }

    public function create(Request $request, Invitation $invitation): View
    {
        if ($invitation->user_id !== $request->user()->id) {
            abort(403, 'Anda tidak memiliki akses ke undangan ini.');
        }

        return view('customer.orders.create', [
            'siteName' => $this->settings->requireString('site_name'),
            'invitation' => $invitation->load(['eventType', 'theme']),
            'packages' => Package::query()->where('is_active', true)->orderBy('sort_order')->get(),
            'uniqueCodeEnabled' => $this->settings->requireBool('qris_unique_code_enabled'),
        ]);
    }

    public function previewPromo(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'package_id' => ['required', 'integer', 'exists:packages,id'],
            'promo_code' => ['required', 'string', 'max:48'],
        ]);

        $package = Package::query()->whereKey($validated['package_id'])->where('is_active', true)->firstOrFail();

        try {
            $result = $this->promoEvaluator->evaluate($validated['promo_code'], $package);
        } catch (RuntimeException $e) {
            return response()->json(['valid' => false, 'message' => $e->getMessage()], 422);
        }

        return response()->json([
            'valid' => true,
            'code' => $result['promo']->code,
            'name' => $result['promo']->name,
            'base_amount' => $package->price,
            'discount_amount' => $result['discount'],
            'subtotal' => max(1000, $package->price - $result['discount']),
        ]);
    }

    public function store(Request $request, Invitation $invitation): RedirectResponse
    {
        if ($invitation->user_id !== $request->user()->id) {
            abort(403, 'Anda tidak memiliki akses ke undangan ini.');
        }

        $validated = $request->validate([
            'package_id' => ['required', 'integer', 'exists:packages,id'],
            'promo_code' => ['nullable', 'string', 'max:48'],
        ]);

        $package = Package::query()->findOrFail($validated['package_id']);

        try {
            $order = $this->orderService->createOrder(
                user: $request->user(),
                invitation: $invitation,
                package: $package,
                promoCode: $validated['promo_code'] ?? null,
            );
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage())->withInput();
        }

        return redirect()
            ->route('customer.orders.show', $order)
            ->with('status', "Order {$order->order_code} berhasil dibuat. Pindai QRIS Dinamis dan unggah bukti transfer.");
    }

    public function show(Request $request, Order $order): View
    {
        if ($order->user_id !== $request->user()->id) {
            abort(403, 'Anda tidak memiliki akses ke order ini.');
        }

        $order->load(['invitation', 'package', 'promo', 'paymentConfirmations']);
        $parsedQris = QrisParser::parse($order->qris_dynamic_payload);

        return view('customer.orders.show', [
            'siteName' => $this->settings->requireString('site_name'),
            'adminWhatsapp' => $this->settings->requireString('admin_whatsapp'),
            'order' => $order,
            'merchantName' => $parsedQris['merchantName'],
            'merchantCity' => $parsedQris['merchantCity'],
        ]);
    }

    public function uploadProof(Request $request, Order $order): RedirectResponse
    {
        if ($order->user_id !== $request->user()->id) {
            abort(403, 'Anda tidak memiliki akses ke order ini.');
        }

        $validated = $request->validate([
            'sender_name' => ['required', 'string', 'max:120'],
            'paid_amount_claimed' => ['required', 'integer', 'min:1000'],
            'notes' => ['nullable', 'string', 'max:500'],
            'proof_image' => ['required', 'image', 'max:5120'],
        ]);

        try {
            $this->orderService->submitPaymentProof($order, $validated, $request->file('proof_image'));
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage())->withInput();
        }

        return redirect()
            ->route('customer.orders.show', $order)
            ->with('status', 'Bukti pembayaran berhasil diunggah. Admin akan memverifikasi mutasi Anda segera.');
    }
}
