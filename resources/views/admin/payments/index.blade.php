@php
    use App\Support\MoneyFormatter;
@endphp
<x-layouts.dashboard title="Validasi Pembayaran" :siteName="$siteName" area="admin">
    <div class="mb-6 flex flex-wrap gap-2 text-xs">
        @foreach (['' => 'Semua', 'pending_verification' => 'Menunggu Verifikasi', 'paid' => 'Lunas', 'unpaid' => 'Belum Bayar', 'rejected' => 'Ditolak'] as $val => $lbl)
            <a href="{{ route('admin.payments.index', $val !== '' ? ['status' => $val] : []) }}" class="rounded-lg border px-3 py-1.5 font-medium transition {{ $statusFilter === $val ? 'border-stone-900 bg-stone-900 text-white dark:border-stone-100 dark:bg-stone-100 dark:text-stone-900' : 'border-stone-200 bg-white text-stone-700 hover:border-stone-400 dark:border-stone-700 dark:bg-stone-900 dark:text-stone-300' }}">
                {{ $lbl }}
            </a>
        @endforeach
    </div>

    <div class="space-y-4">
        @forelse ($orders as $order)
            @php
                $latestProof = $order->paymentConfirmations->first();
                $badgeTone = match ($order->status) {
                    'paid' => 'success',
                    'pending_verification' => 'warning',
                    'rejected' => 'danger',
                    default => 'neutral',
                };
            @endphp
            <div class="rounded-xl border border-stone-200 bg-white p-5 dark:border-stone-800 dark:bg-stone-900">
                <div class="flex flex-wrap items-start justify-between gap-4 border-b border-stone-200 pb-4 dark:border-stone-800">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="font-mono text-sm font-semibold">{{ $order->order_code }}</span>
                            <x-ui.badge :tone="$badgeTone">{{ strtoupper(str_replace('_', ' ', $order->status)) }}</x-ui.badge>
                        </div>
                        <div class="mt-1 text-xs text-stone-500 dark:text-stone-400">
                            {{ $order->user->name }} ({{ $order->user->email }}) | Paket {{ $order->package->name }} | Undangan /{{ $order->invitation->slug }}
                        </div>
                    </div>
                    <div class="text-right font-mono tabular-nums">
                        <div class="text-lg font-semibold">{{ MoneyFormatter::rupiah($order->total_amount) }}</div>
                        <div class="text-xs text-stone-500 dark:text-zinc-400">
                            Dasar {{ MoneyFormatter::rupiah($order->base_amount) }}
                            @if ($order->discount_amount > 0)
                                | Diskon -{{ MoneyFormatter::rupiah($order->discount_amount) }}
                            @endif
                            @if ($order->unique_code_amount > 0)
                                | Unik +{{ $order->unique_code_amount }}
                            @endif
                        </div>
                    </div>
                </div>

                @if ($latestProof)
                    <div class="mt-4 grid gap-4 md:grid-cols-12 md:items-start">
                        <div class="md:col-span-4">
                            <a href="{{ route('admin.payments.proof', $latestProof) }}" target="_blank" class="block overflow-hidden rounded-lg border border-stone-200 dark:border-stone-700">
                                <img src="{{ route('admin.payments.proof', $latestProof) }}" alt="Bukti transfer {{ $order->order_code }}" class="max-h-56 w-full object-contain bg-stone-50 dark:bg-stone-950">
                            </a>
                        </div>
                        <div class="space-y-2 text-xs md:col-span-8">
                            <div><span class="text-stone-500 dark:text-zinc-400">Pengirim:</span> <span class="font-medium">{{ $latestProof->sender_name }}</span></div>
                            <div><span class="text-stone-500 dark:text-zinc-400">Nominal diklaim:</span> <span class="font-mono font-medium">{{ MoneyFormatter::rupiah($latestProof->paid_amount_claimed) }}</span></div>
                            @if ($latestProof->notes)
                                <div><span class="text-stone-500 dark:text-zinc-400">Catatan:</span> {{ $latestProof->notes }}</div>
                            @endif
                            @if ($latestProof->rejection_reason)
                                <div class="text-red-600 dark:text-red-400">Alasan penolakan: {{ $latestProof->rejection_reason }}</div>
                            @endif

                            @if ($order->status === 'pending_verification')
                                <div class="flex flex-wrap items-end gap-3 pt-4">
                                    <form method="POST" action="{{ route('admin.payments.approve', $order) }}">
                                        @csrf
                                        <button type="submit" class="rounded-lg bg-emerald-700 px-4 py-2 text-xs font-medium text-white hover:bg-emerald-800">
                                            Setujui &amp; Aktifkan Undangan
                                        </button>
                                    </form>

                                    <form method="POST" action="{{ route('admin.payments.reject', $order) }}" class="flex flex-1 flex-wrap items-center gap-2">
                                        @csrf
                                        <input name="rejection_reason" type="text" required placeholder="Alasan penolakan (mis. nominal belum cocok)" class="min-w-[220px] flex-1 rounded-lg border border-stone-300 bg-white px-3 py-2 text-xs dark:border-stone-700 dark:bg-stone-950">
                                        <button type="submit" class="rounded-lg border border-red-300 px-3.5 py-2 text-xs font-medium text-red-700 hover:bg-red-50 dark:border-red-900 dark:text-red-400 dark:hover:bg-red-950/50">
                                            Tolak
                                        </button>
                                    </form>
                                </div>
                            @endif
                        </div>
                    </div>
                @else
                    <div class="mt-3 text-xs text-stone-500 dark:text-zinc-400">Pelanggan belum mengunggah bukti pembayaran.</div>
                @endif
            </div>
        @empty
            <div class="rounded-xl border border-stone-200 bg-white px-6 py-12 text-center text-sm text-stone-500 dark:border-stone-800 dark:bg-stone-900">
                Belum ada order pada filter ini.
            </div>
        @endforelse
    </div>

    <div class="mt-6">
        {{ $orders->links() }}
    </div>
</x-layouts.dashboard>
