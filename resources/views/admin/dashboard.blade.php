@php
    use App\Support\MoneyFormatter;
@endphp
<x-layouts.dashboard title="Ringkasan" :siteName="$siteName" area="admin">
    @if ($qrisError)
        <div class="mb-5 flex flex-wrap items-center justify-between gap-2 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-xs text-red-900 dark:border-red-900/60 dark:bg-red-950/50 dark:text-red-200">
            <span>QRIS Statis bermasalah: {{ $qrisError }}</span>
            <a href="{{ route('admin.qris.edit') }}" class="font-semibold underline">Perbaiki</a>
        </div>
    @elseif ($qrisInfo === null)
        <div class="mb-5 flex flex-wrap items-center justify-between gap-2 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-xs text-amber-900 dark:border-amber-900/60 dark:bg-amber-950/50 dark:text-amber-200">
            <span>QRIS Statis belum diatur. Pembayaran pelanggan menunggu QRIS aktif.</span>
            <a href="{{ route('admin.qris.edit') }}" class="font-semibold underline">Atur QRIS</a>
        </div>
    @endif

    <div class="grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4">
        <a href="{{ route('admin.payments.index', ['status' => 'pending_verification']) }}" class="ui-card ui-hover-lift block p-4 sm:p-5">
            <div class="text-xs text-cocoa-500 dark:text-zinc-400">Perlu Validasi</div>
            <div class="mt-2 text-2xl font-semibold text-crimson-700 tabular-nums dark:text-crimson-400">{{ $metrics['pending_verification'] }}</div>
        </a>
        <div class="ui-card p-4 sm:p-5">
            <div class="text-xs text-cocoa-500 dark:text-zinc-400">Pemasukan Bulan Ini</div>
            <div class="mt-2 truncate text-xl font-semibold tabular-nums sm:text-2xl">{{ MoneyFormatter::rupiah($metrics['revenue_month']) }}</div>
        </div>
        <a href="{{ route('admin.invitations.index') }}" class="ui-card ui-hover-lift block p-4 sm:p-5">
            <div class="text-xs text-cocoa-500 dark:text-zinc-400">Undangan Aktif</div>
            <div class="mt-2 text-2xl font-semibold tabular-nums">{{ $metrics['active_invitations'] }}</div>
        </a>
        <a href="{{ route('admin.users.index') }}" class="ui-card ui-hover-lift block p-4 sm:p-5">
            <div class="text-xs text-cocoa-500 dark:text-zinc-400">Pelanggan</div>
            <div class="mt-2 text-2xl font-semibold tabular-nums">{{ $metrics['total_customers'] }}</div>
        </a>
    </div>

    <div class="mt-5 grid gap-5 lg:grid-cols-12">
        <div class="ui-card lg:col-span-7">
            <div class="flex items-center justify-between border-b border-cream-300 px-5 py-3.5 dark:border-zinc-800">
                <h2 class="text-sm font-semibold">Antrean Pembayaran</h2>
                <a href="{{ route('admin.payments.index', ['status' => 'pending_verification']) }}" class="text-xs font-medium text-crimson-700 hover:underline dark:text-crimson-400">Semua</a>
            </div>
            @if ($pendingOrders->isEmpty())
                <div class="px-5 py-8 text-center text-xs text-cocoa-500 dark:text-zinc-400">
                    Tidak ada pembayaran menunggu validasi.
                </div>
            @else
                <div class="divide-y divide-cream-300 dark:divide-zinc-800">
                    @foreach ($pendingOrders as $order)
                        <div class="flex items-center justify-between gap-3 px-5 py-3.5 text-sm">
                            <div class="min-w-0">
                                <div class="truncate text-xs font-semibold">{{ $order->user->name }}</div>
                                <div class="mt-0.5 truncate text-[11px] text-cocoa-500 dark:text-zinc-400">{{ $order->order_code }} | {{ $order->package->name }}</div>
                            </div>
                            <div class="shrink-0 text-right">
                                <div class="text-xs font-semibold tabular-nums">{{ MoneyFormatter::rupiah($order->total_amount) }}</div>
                                <a href="{{ route('admin.payments.index', ['status' => 'pending_verification']) }}" class="text-[11px] font-medium text-crimson-700 underline dark:text-crimson-400">Cek</a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="ui-card lg:col-span-5">
            <div class="border-b border-cream-300 px-5 py-3.5 dark:border-zinc-800">
                <h2 class="text-sm font-semibold">Aktivitas Terbaru</h2>
            </div>
            @if ($recentLogs->isEmpty())
                <div class="px-5 py-8 text-center text-xs text-cocoa-500 dark:text-zinc-400">
                    Belum ada aktivitas tercatat.
                </div>
            @else
                <div class="divide-y divide-cream-300 dark:divide-zinc-800">
                    @foreach ($recentLogs->take(6) as $log)
                        <div class="px-5 py-3 text-xs">
                            <div class="font-medium text-cocoa-900 dark:text-zinc-100">{{ $log->summary }}</div>
                            <div class="mt-0.5 text-[11px] text-cocoa-500 dark:text-zinc-400">
                                {{ $log->actor?->name ?? 'Sistem' }}, {{ $log->created_at->format('d M H:i') }}
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <div class="mt-5 grid gap-5 lg:grid-cols-12">
        <div class="ui-card p-5 lg:col-span-7">
            <h2 class="mb-3 text-sm font-semibold">Pemasukan 14 Hari</h2>
            <div
                x-data="adminChart({
                    type: 'line',
                    labels: @js($revenueChart['labels']),
                    datasets: [{ label: 'Pemasukan (IDR)', data: @js($revenueChart['revenue']), color: '#851b2b' }]
                })"
                class="relative h-56 w-full"
            >
                <canvas x-ref="canvas"></canvas>
            </div>
        </div>

        <div class="ui-card p-5 lg:col-span-5">
            <h2 class="mb-3 text-sm font-semibold">Tema Populer</h2>
            <div
                x-data="adminChart({
                    type: 'bar',
                    labels: @js($themeChart['labels']),
                    datasets: [{ label: 'Undangan', data: @js($themeChart['counts']), color: '#851b2b' }]
                })"
                class="relative h-56 w-full"
            >
                <canvas x-ref="canvas"></canvas>
            </div>
        </div>
    </div>
</x-layouts.dashboard>
