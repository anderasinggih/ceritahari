@php
    use App\Support\MoneyFormatter;
@endphp
<x-layouts.dashboard title="Riwayat Pesanan" :siteName="$siteName" area="customer">
    <div class="overflow-hidden rounded-xl border border-stone-200 bg-white dark:border-stone-800 dark:bg-stone-900">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-stone-200 bg-stone-50 text-xs uppercase tracking-wider text-stone-500 dark:border-stone-800 dark:bg-stone-950/60 dark:text-stone-400">
                    <tr>
                        <th class="px-4 py-3">Kode Order</th>
                        <th class="px-4 py-3">Undangan &amp; Paket</th>
                        <th class="px-4 py-3">Total Bayar</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-200 dark:divide-stone-800">
                    @forelse ($orders as $order)
                        @php
                            $tone = match ($order->status) {
                                'paid' => 'success',
                                'pending_verification' => 'warning',
                                'rejected', 'expired' => 'danger',
                                default => 'neutral',
                            };
                        @endphp
                        <tr>
                            <td class="px-4 py-3 font-mono text-xs font-semibold">{{ $order->order_code }}</td>
                            <td class="px-4 py-3">
                                <div class="font-medium">{{ $order->invitation->title }}</div>
                                <div class="text-xs text-stone-500">Paket {{ $order->package->name }}</div>
                            </td>
                            <td class="px-4 py-3 font-mono tabular-nums">{{ MoneyFormatter::rupiah($order->total_amount) }}</td>
                            <td class="px-4 py-3">
                                <x-ui.badge :tone="$tone">{{ strtoupper(str_replace('_', ' ', $order->status)) }}</x-ui.badge>
                            </td>
                            <td class="px-4 py-3 text-right text-xs">
                                <a href="{{ route('customer.orders.show', $order) }}" class="font-medium underline">Detail &amp; QRIS</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-10 text-center text-sm text-stone-500">Belum ada riwayat pesanan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        {{ $orders->links() }}
    </div>
</x-layouts.dashboard>
