@php
    use App\Support\MoneyFormatter;
@endphp
<x-layouts.dashboard title="Ringkasan Admin" :siteName="$siteName" area="admin">
    @if ($qrisError)
        <div class="mb-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-900 dark:border-red-900/60 dark:bg-red-950/50 dark:text-red-200">
            QRIS Statis bermasalah: {{ $qrisError }}
            <a href="{{ route('admin.qris.edit') }}" class="ml-2 font-semibold underline">Perbaiki sekarang</a>
        </div>
    @elseif ($qrisInfo === null)
        <div class="mb-6 rounded-lg border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-900 dark:border-amber-900/60 dark:bg-amber-950/50 dark:text-amber-200">
            QRIS Statis belum diatur. Pelanggan belum bisa menyelesaikan checkout sebelum Anda mengunggah QRIS Statis.
            <a href="{{ route('admin.qris.edit') }}" class="ml-2 font-semibold underline">Atur QRIS Statis</a>
        </div>
    @endif

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-xl border border-stone-200 bg-white p-5 dark:border-stone-800 dark:bg-stone-900">
            <div class="text-xs font-medium uppercase tracking-wider text-stone-500 dark:text-stone-400">Menunggu Validasi</div>
            <div class="mt-2 font-mono text-2xl font-semibold tabular-nums">{{ $metrics['pending_verification'] }}</div>
        </div>
        <div class="rounded-xl border border-stone-200 bg-white p-5 dark:border-stone-800 dark:bg-stone-900">
            <div class="text-xs font-medium uppercase tracking-wider text-stone-500 dark:text-stone-400">Pemasukan Bulan Ini</div>
            <div class="mt-2 font-mono text-2xl font-semibold tabular-nums">{{ MoneyFormatter::rupiah($metrics['revenue_month']) }}</div>
        </div>
        <div class="rounded-xl border border-stone-200 bg-white p-5 dark:border-stone-800 dark:bg-stone-900">
            <div class="text-xs font-medium uppercase tracking-wider text-stone-500 dark:text-stone-400">Undangan Aktif</div>
            <div class="mt-2 font-mono text-2xl font-semibold tabular-nums">{{ $metrics['active_invitations'] }}</div>
        </div>
        <div class="rounded-xl border border-stone-200 bg-white p-5 dark:border-stone-800 dark:bg-stone-900">
            <div class="text-xs font-medium uppercase tracking-wider text-stone-500 dark:text-stone-400">Pelanggan Terdaftar</div>
            <div class="mt-2 font-mono text-2xl font-semibold tabular-nums">{{ $metrics['total_customers'] }}</div>
        </div>
    </div>

    <div class="mt-8 grid gap-6 lg:grid-cols-12">
        <div class="rounded-xl border border-stone-200 bg-white lg:col-span-7 dark:border-stone-800 dark:bg-stone-900">
            <div class="flex items-center justify-between border-b border-stone-200 px-5 py-4 dark:border-stone-800">
                <h2 class="text-sm font-semibold">Antrean Validasi Pembayaran</h2>
                <a href="{{ route('admin.payments.index', ['status' => 'pending_verification']) }}" class="text-xs font-medium text-stone-500 hover:text-stone-900 dark:text-stone-400 dark:hover:text-stone-100">Lihat semua</a>
            </div>
            @if ($pendingOrders->isEmpty())
                <div class="px-5 py-10 text-center text-sm text-stone-500 dark:text-stone-400">
                    Belum ada bukti pembayaran yang menunggu verifikasi.
                </div>
            @else
                <div class="divide-y divide-stone-200 dark:divide-stone-800">
                    @foreach ($pendingOrders as $order)
                        <div class="flex items-center justify-between px-5 py-3.5 text-sm">
                            <div>
                                <div class="font-mono text-xs font-semibold">{{ $order->order_code }}</div>
                                <div class="text-xs text-stone-500 dark:text-stone-400">{{ $order->user->name }} · {{ $order->package->name }} · /{{ $order->invitation->slug }}</div>
                            </div>
                            <div class="text-right">
                                <div class="font-mono text-sm font-semibold tabular-nums">{{ MoneyFormatter::rupiah($order->total_amount) }}</div>
                                <a href="{{ route('admin.payments.index', ['status' => 'pending_verification']) }}" class="text-xs font-medium underline">Periksa</a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="rounded-xl border border-stone-200 bg-white lg:col-span-5 dark:border-stone-800 dark:bg-stone-900">
            <div class="border-b border-stone-200 px-5 py-4 dark:border-stone-800">
                <h2 class="text-sm font-semibold">Aktivitas Terbaru</h2>
            </div>
            @if ($recentLogs->isEmpty())
                <div class="px-5 py-10 text-center text-sm text-stone-500 dark:text-stone-400">
                    Belum ada log aktivitas tercatat.
                </div>
            @else
                <div class="divide-y divide-stone-200 dark:divide-stone-800">
                    @foreach ($recentLogs as $log)
                        <div class="px-5 py-3 text-xs">
                            <div class="font-medium text-stone-900 dark:text-stone-100">{{ $log->summary }}</div>
                            <div class="mt-1 text-stone-500 dark:text-stone-400">
                                {{ $log->actor?->name ?? 'Sistem' }} · {{ $log->created_at->format('d M Y H:i') }}
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-layouts.dashboard>
