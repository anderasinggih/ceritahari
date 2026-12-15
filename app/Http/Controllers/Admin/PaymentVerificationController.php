<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\PaymentConfirmation;
use App\Services\Orders\OrderVerificationService;
use App\Services\Settings\SettingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PaymentVerificationController extends Controller
{
    public function __construct(
        private readonly SettingService $settings,
        private readonly OrderVerificationService $verification,
    ) {
    }

    public function index(Request $request): View
    {
        $statusFilter = $request->string('status')->toString();

        $query = Order::query()
            ->with(['user', 'invitation', 'package', 'promo', 'paymentConfirmations.reviewer'])
            ->latest();

        if (in_array($statusFilter, ['unpaid', 'pending_verification', 'paid', 'rejected', 'expired'], true)) {
            $query->where('status', $statusFilter);
        }

        return view('admin.payments.index', [
            'siteName' => $this->settings->requireString('site_name'),
            'orders' => $query->paginate(20)->withQueryString(),
            'statusFilter' => $statusFilter,
        ]);
    }

    public function proof(PaymentConfirmation $confirmation): StreamedResponse
    {
        if (! Storage::disk('local')->exists($confirmation->proof_image_path)) {
            abort(404, 'File bukti pembayaran tidak ditemukan.');
        }

        return Storage::disk('local')->response($confirmation->proof_image_path);
    }

    public function approve(Request $request, Order $order): RedirectResponse
    {
        try {
            $this->verification->approve($order->id, $request->user()->id);
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('status', "Order {$order->order_code} disetujui dan undangan sudah aktif.");
    }

    public function reject(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'rejection_reason' => ['required', 'string', 'max:255'],
        ]);

        try {
            $this->verification->reject($order->id, $request->user()->id, $validated['rejection_reason']);
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('status', "Order {$order->order_code} ditolak dan pelanggan dapat mengunggah bukti ulang.");
    }
}
