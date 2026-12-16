<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Invitation;
use App\Models\Order;
use App\Models\Package;
use App\Models\Theme;
use App\Models\User;
use App\Services\Qris\QrisSettingsService;
use App\Services\Settings\SettingService;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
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

        $days = collect(range(13, 0))->map(fn (int $offset) => now()->subDays($offset)->startOfDay());
        $revenueByDay = Order::query()
            ->select(DB::raw('DATE(paid_at) as day'), DB::raw('SUM(total_amount) as total'), DB::raw('COUNT(*) as qty'))
            ->where('status', 'paid')
            ->where('paid_at', '>=', now()->subDays(13)->startOfDay())
            ->groupBy(DB::raw('DATE(paid_at)'))
            ->get()
            ->keyBy('day');

        $revenueChart = [
            'labels' => $days->map(fn (Carbon $d) => $d->format('d M'))->values()->all(),
            'revenue' => $days->map(fn (Carbon $d) => (int) ($revenueByDay[$d->format('Y-m-d')]->total ?? 0))->values()->all(),
            'orders' => $days->map(fn (Carbon $d) => (int) ($revenueByDay[$d->format('Y-m-d')]->qty ?? 0))->values()->all(),
        ];

        $topThemes = Theme::query()
            ->withCount('invitations')
            ->orderByDesc('invitations_count')
            ->orderBy('sort_order')
            ->limit(6)
            ->get();

        $themeChart = [
            'labels' => $topThemes->pluck('name')->values()->all(),
            'counts' => $topThemes->pluck('invitations_count')->map(fn ($v) => (int) $v)->values()->all(),
        ];

        $packageBreakdown = Package::query()
            ->withCount('orders')
            ->orderBy('sort_order')
            ->get();

        $packageChart = [
            'labels' => $packageBreakdown->pluck('name')->values()->all(),
            'counts' => $packageBreakdown->pluck('orders_count')->map(fn ($v) => (int) $v)->values()->all(),
        ];

        return view('admin.dashboard', [
            'siteName' => $this->settings->requireString('site_name'),
            'metrics' => [
                'pending_verification' => Order::query()->where('status', 'pending_verification')->count(),
                'revenue_month' => (int) Order::query()
                    ->where('status', 'paid')
                    ->where('paid_at', '>=', now()->startOfMonth())
                    ->sum('total_amount'),
                'active_invitations' => Invitation::query()->where('status', 'active')->count(),
                'total_invitations' => Invitation::query()->count(),
                'total_customers' => User::query()->where('role', 'customer')->count(),
            ],
            'revenueChart' => $revenueChart,
            'themeChart' => $themeChart,
            'packageChart' => $packageChart,
            'qrisInfo' => $qrisInfo,
            'qrisError' => $qrisError,
            'pendingOrders' => $pendingOrders,
            'recentLogs' => ActivityLog::query()->with('actor')->latest('created_at')->limit(10)->get(),
        ]);
    }
}
