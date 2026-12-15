<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Invitation;
use App\Models\Order;
use App\Models\User;
use App\Services\Qris\QrisSettingsService;
use App\Services\Settings\SettingService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private readonly SettingService $settings,
        private readonly QrisSettingsService $qrisSettings,
    ) {
    }

    public function index(): View
    {
        $pendingOrders = Order::query()
            ->with(['user', 'invitation', 'package', 'paymentConfirmations'])
            ->where('status', 'pending_verification')
            ->latest()
            ->limit(8)
            ->get();

        $qrisError = null;
        $qrisInfo = null;
        try {
            $qrisInfo = $this->qrisSettings->getInfo();
        } catch (\Throwable $e) {
            $qrisError = $e->getMessage();
        }

        return view('admin.dashboard', [
            'siteName' => $this->settings->requireString('site_name'),
            'metrics' => [
                'pending_verification' => Order::query()->where('status', 'pending_verification')->count(),
                'revenue_month' => (int) Order::query()
                    ->where('status', 'paid')
                    ->where('paid_at', '>=', now()->startOfMonth())
                    ->sum('total_amount'),
                'active_invitations' => Invitation::query()->where('status', 'active')->count(),
                'total_customers' => User::query()->where('role', 'customer')->count(),
            ],
            'qrisInfo' => $qrisInfo,
            'qrisError' => $qrisError,
            'pendingOrders' => $pendingOrders,
            'recentLogs' => ActivityLog::query()->with('actor')->latest('created_at')->limit(10)->get(),
        ]);
    }
}
