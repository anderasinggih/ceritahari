@php
    use App\Support\MoneyFormatter;
@endphp
<x-layouts.dashboard title="Ringkasan Admin" :siteName="$siteName" area="admin">
    @if ($qrisError)
        <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-900 dark:border-red-900/60 dark:bg-red-950/50 dark:text-red-200">
            QRIS Statis bermasalah: {{ $qrisError }}
            <a href="{{ route('admin.qris.edit') }}" class="ml-2 font-semibold underline">Perbaiki sekarang</a>
        </div>
    @elseif ($qrisInfo === null)
        <div class="mb-6 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-900 dark:border-amber-900/60 dark:bg-amber-950/50 dark:text-amber-200">
            QRIS Statis belum diatur. Pelanggan belum bisa menyelesaikan pembayaran sebelum Anda mengunggah QRIS Statis.
            <a href="{{ route('admin.qris.edit') }}" class="ml-2 font-semibold underline">Atur QRIS Statis</a>
        </div>
    @endif

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="ui-card p-5">
            <div class="text-xs font-medium uppercase tracking-wider text-cocoa-500 dark:text-cocoa-400">Menunggu Validasi</div>
            <div class="mt-2 font-mono text-2xl font-semibold tabular-nums text-brand-700 dark:text-brand-300">{{ $metrics['pending_verification'] }}</div>
            <a href="{{ route('admin.payments.index', ['status' => 'pending_verification']) }}" class="mt-2 inline-block text-xs font-medium text-cocoa-500 hover:underline dark:text-cocoa-400">Buka antrean</a>
        </div>
        <div class="ui-card p-5">
            <div class="text-xs font-medium uppercase tracking-wider text-cocoa-500 dark:text-cocoa-400">Pemasukan Bulan Ini</div>
            <div class="mt-2 font-mono text-2xl font-semibold tabular-nums">{{ MoneyFormatter::rupiah($metrics['revenue_month']) }}</div>
            <div class="mt-2 text-xs text-cocoa-500 dark:text-cocoa-400">Dari pesanan lunas</div>
        </div>
        <div class="ui-card p-5">
            <div class="text-xs font-medium uppercase tracking-wider text-cocoa-500 dark:text-cocoa-400">Undangan Aktif</div>
            <div class="mt-2 font-mono text-2xl font-semibold tabular-nums">{{ $metrics['active_invitations'] }}</div>
            <a href="{{ route('admin.invitations.index') }}" class="mt-2 inline-block text-xs font-medium text-cocoa-500 hover:underline dark:text-cocoa-400">Total {{ $metrics['total_invitations'] }} undangan</a>
        </div>
        <div class="ui-card p-5">
            <div class="text-xs font-medium uppercase tracking-wider text-cocoa-500 dark:text-cocoa-400">Pelanggan Terdaftar</div>
            <div class="mt-2 font-mono text-2xl font-semibold tabular-nums">{{ $metrics['total_customers'] }}</div>
            <a href="{{ route('admin.users.index') }}" class="mt-2 inline-block text-xs font-medium text-cocoa-500 hover:underline dark:text-cocoa-400">Kelola pengguna</a>
        </div>
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-12">
        <div class="ui-card p-5 lg:col-span-7">
            <div class="mb-4 flex items-center justify-between">
                <div>
                    <h2 class="text-sm font-semibold">Tren Pemasukan 14 Hari Terakhir</h2>
                    <p class="mt-0.5 text-xs text-cocoa-500 dark:text-cocoa-400">Total nominal pesanan lunas per hari (IDR).</p>
                </div>
            </div>
            <div
                x-data="adminChart({
                    type: 'line',
                    labels: @js($revenueChart['labels']),
                    datasets: [{ label: 'Pemasukan (IDR)', data: @js($revenueChart['revenue']), color: '#851b2b' }]
                })"
                class="relative h-64 w-full"
            >
                <canvas x-ref="canvas"></canvas>
            </div>
        </div>

        <div class="ui-card p-5 lg:col-span-5">
            <div class="mb-4">
                <h2 class="text-sm font-semibold">Tema Paling Banyak Dipakai</h2>
                <p class="mt-0.5 text-xs text-cocoa-500 dark:text-cocoa-400">Distribusi undangan berdasarkan katalog tema aktif.</p>
            </div>
            <div
                x-data="adminChart({
                    type: 'bar',
                    labels: @js($themeChart['labels']),
                    datasets: [{ label: 'Jumlah Undangan', data: @js($themeChart['counts']), color: '#851b2b' }]
                })"
                class="relative h-64 w-full"
            >
                <canvas x-ref="canvas"></canvas>
            </div>
        </div>
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-12">
        <div class="ui-card lg:col-span-7">
            <div class="flex items-center justify-between border-b border-cream-300 px-5 py-4 dark:border-cocoa-800">
                <h2 class="text-sm font-semibold">Antrean Validasi Pembayaran</h2>
                <a href="{{ route('admin.payments.index', ['status' => 'pending_verification']) }}" class="text-xs font-medium text-brand-700 hover:underline dark:text-brand-300">Lihat semua</a>
            </div>
            @if ($pendingOrders->isEmpty())
                <div class="px-5 py-10 text-center text-sm text-cocoa-500 dark:text-cocoa-400">
                    Belum ada bukti pembayaran yang menunggu verifikasi.
                </div>
            @else
                <div class="divide-y divide-cream-300 dark:divide-cocoa-800">
                    @foreach ($pendingOrders as $order)
                        <div class="flex items-center justify-between px-5 py-3.5 text-sm">
                            <div>
                                <div class="font-mono text-xs font-semibold">{{ $order->order_code }}</div>
                                <div class="mt-0.5 text-xs text-cocoa-500 dark:text-cocoa-400">{{ $order->user->name }} | {{ $order->package->name }} | /{{ $order->invitation->slug }}</div>
                            </div>
                            <div class="text-right">
                                <div class="font-mono text-sm font-semibold tabular-nums">{{ MoneyFormatter::rupiah($order->total_amount) }}</div>
                                <a href="{{ route('admin.payments.index', ['status' => 'pending_verification']) }}" class="text-xs font-medium text-brand-700 underline dark:text-brand-300">Periksa</a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="ui-card lg:col-span-5">
            <div class="border-b border-cream-300 px-5 py-4 dark:border-cocoa-800">
                <h2 class="text-sm font-semibold">Aktivitas Terbaru</h2>
            </div>
            @if ($recentLogs->isEmpty())
                <div class="px-5 py-10 text-center text-sm text-cocoa-500 dark:text-cocoa-400">
                    Belum ada log aktivitas tercatat.
                </div>
            @else
                <div class="divide-y divide-cream-300 dark:divide-cocoa-800">
                    @foreach ($recentLogs as $log)
                        <div class="px-5 py-3 text-xs">
                            <div class="font-medium text-cocoa-900 dark:text-cream-100">{{ $log->summary }}</div>
                            <div class="mt-1 text-cocoa-500 dark:text-cocoa-400">
                                {{ $log->actor?->name ?? 'Sistem' }} pada {{ $log->created_at->format('d M Y H:i') }}
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-layouts.dashboard>
