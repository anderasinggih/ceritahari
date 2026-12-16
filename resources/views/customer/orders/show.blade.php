@php
    use App\Support\MoneyFormatter;
    $latestProof = $order->paymentConfirmations->first();
    $tone = match ($order->status) {
        'paid' => 'success',
        'pending_verification' => 'warning',
        'rejected', 'expired' => 'danger',
        default => 'neutral',
    };
@endphp
<x-layouts.dashboard :title="'Pembayaran | '.$order->order_code" :siteName="$siteName" area="customer">
    <div class="grid gap-8 lg:grid-cols-12">
        <div class="space-y-6 lg:col-span-6">
            <div class="rounded-xl border border-stone-200 bg-white p-6 dark:border-stone-800 dark:bg-stone-900">
                <div class="flex items-center justify-between border-b border-stone-200 pb-4 dark:border-stone-800">
                    <div>
                        <div class="font-mono text-sm font-semibold">{{ $order->order_code }}</div>
                        <div class="text-xs text-stone-500">{{ $order->invitation->title }} | Paket {{ $order->package->name }}</div>
                    </div>
                    <x-ui.badge :tone="$tone">{{ strtoupper(str_replace('_', ' ', $order->status)) }}</x-ui.badge>
                </div>

                <dl class="mt-4 space-y-2 text-sm">
                    <div class="flex justify-between">
                        <dt class="text-stone-500">Harga Paket</dt>
                        <dd class="font-mono tabular-nums">{{ MoneyFormatter::rupiah($order->base_amount) }}</dd>
                    </div>
                    @if ($order->discount_amount > 0)
                        <div class="flex justify-between text-emerald-700 dark:text-emerald-400">
                            <dt>Diskon ({{ $order->promo?->code }})</dt>
                            <dd class="font-mono tabular-nums">-{{ MoneyFormatter::rupiah($order->discount_amount) }}</dd>
                        </div>
                    @endif
                    @if ($order->unique_code_amount > 0)
                        <div class="flex justify-between">
                            <dt class="text-stone-500">Kode Unik Verifikasi</dt>
                            <dd class="font-mono tabular-nums">+{{ MoneyFormatter::rupiah($order->unique_code_amount) }}</dd>
                        </div>
                    @endif
                    <div class="flex justify-between border-t border-stone-200 pt-3 text-base font-semibold dark:border-stone-800">
                        <dt>Total Bayar QRIS</dt>
                        <dd class="font-mono tabular-nums">{{ MoneyFormatter::rupiah($order->total_amount) }}</dd>
                    </div>
                </dl>

                <div class="mt-6 flex flex-col items-center rounded-xl border border-stone-200 bg-stone-50 p-6 dark:border-stone-800 dark:bg-stone-950" x-data="qrisRenderer(@js($order->qris_dynamic_payload))">
                    <div class="text-xs font-semibold uppercase tracking-wider text-stone-500">QRIS Dinamis (Nominal Otomatis)</div>
                    <div class="mt-1 text-sm font-medium">{{ $merchantName }} ({{ $merchantCity }})</div>
                    <canvas x-ref="canvas" class="mt-4 rounded-lg border border-stone-200 bg-white p-2"></canvas>
                    <p x-show="error" x-text="error" class="mt-2 text-xs text-red-600"></p>
                    <button type="button" x-on:click="download('qris-{{ $order->order_code }}')" class="mt-4 rounded-lg border border-stone-300 bg-white px-4 py-2 text-xs font-medium text-stone-800 hover:border-stone-900 dark:border-stone-700 dark:bg-stone-900 dark:text-stone-200">
                        Unduh Gambar QRIS
                    </button>
                    <div class="mt-3 text-xs text-stone-500">
                        Batas bayar: {{ $order->expires_at->format('d M Y H:i') }} WIB
                    </div>
                </div>
            </div>
        </div>

        <div class="space-y-6 lg:col-span-6">
            @if ($order->status === 'paid')
                <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-6 text-sm text-emerald-950 dark:border-emerald-900/60 dark:bg-emerald-950/50 dark:text-emerald-200">
                    <h2 class="font-semibold">Pembayaran Terverifikasi</h2>
                    <p class="mt-2 text-xs leading-relaxed">
                        Undangan Anda sudah aktif dan siap dibagikan kepada tamu.
                    </p>
                    <div class="mt-4 flex flex-wrap gap-3">
                        <a href="{{ route('public.invitation', $order->invitation->slug) }}" target="_blank" class="rounded-lg bg-stone-900 px-4 py-2 text-xs font-medium text-white dark:bg-stone-100 dark:text-stone-900">
                            Buka Undangan Publik
                        </a>
                        <a href="{{ route('customer.guests.index', $order->invitation) }}" class="rounded-lg border border-stone-400 px-4 py-2 text-xs font-medium">
                            Kelola Tamu
                        </a>
                    </div>
                </div>
            @elseif ($order->status === 'pending_verification')
                <div class="rounded-xl border border-amber-200 bg-amber-50 p-6 text-sm text-amber-950 dark:border-amber-900/60 dark:bg-amber-950/50 dark:text-amber-200">
                    <h2 class="font-semibold">Menunggu Validasi Admin</h2>
                    <p class="mt-2 text-xs leading-relaxed">
                        Bukti pembayaran Anda sudah diterima dan sedang dalam antrean pengecekan manual oleh admin. Jika perlu bantuan, hubungi WhatsApp {{ $adminWhatsapp }}.
                    </p>
                </div>
            @else
                <form method="POST" action="{{ route('customer.orders.upload-proof', $order) }}" enctype="multipart/form-data" class="space-y-4 rounded-xl border border-stone-200 bg-white p-6 dark:border-stone-800 dark:bg-stone-900">
                    @csrf
                    <div>
                        <h2 class="text-sm font-semibold">Unggah Bukti Pembayaran</h2>
                        <p class="mt-1 text-xs text-stone-500 dark:text-stone-400">
                            Setelah memindai QRIS di atas, unggah tangkapan layar bukti transaksi berhasil agar admin dapat memvalidasi dan mengaktifkan undangan.
                        </p>
                    </div>

                    @if ($order->status === 'rejected' && $latestProof?->rejection_reason)
                        <div class="rounded-lg border border-red-200 bg-red-50 p-3 text-xs text-red-800 dark:border-red-900/60 dark:bg-red-950/50 dark:text-red-300">
                            Bukti sebelumnya ditolak: {{ $latestProof->rejection_reason }}. Silakan unggah bukti pembayaran yang sesuai.
                        </div>
                    @endif

                    <div>
                        <label class="block text-xs text-stone-500">Nama Pengirim / Pemilik Akun E-Wallet atau Bank</label>
                        <input name="sender_name" type="text" value="{{ old('sender_name', auth()->user()->name) }}" required class="mt-1 w-full rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm dark:border-stone-700 dark:bg-stone-950">
                    </div>

                    <div>
                        <label class="block text-xs text-stone-500">Nominal yang Dibayar (IDR)</label>
                        <input name="paid_amount_claimed" type="number" min="1000" value="{{ old('paid_amount_claimed', $order->total_amount) }}" required class="mt-1 w-full rounded-lg border border-stone-300 bg-white px-3 py-2 font-mono text-sm dark:border-stone-700 dark:bg-stone-950">
                    </div>

                    <div>
                        <label class="block text-xs text-stone-500">Screenshot Bukti Transfer (JPG/PNG/WebP, maks 5MB)</label>
                        <input name="proof_image" type="file" accept="image/*" required class="mt-1 block w-full text-xs">
                    </div>

                    <div>
                        <label class="block text-xs text-stone-500">Catatan Tambahan (Opsional)</label>
                        <textarea name="notes" rows="2" class="mt-1 w-full rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm dark:border-stone-700 dark:bg-stone-950">{{ old('notes') }}</textarea>
                    </div>

                    <button type="submit" class="w-full rounded-lg bg-stone-900 px-5 py-2.5 text-sm font-medium text-white hover:bg-stone-800 dark:bg-stone-100 dark:text-stone-900">
                        Kirim Bukti Pembayaran
                    </button>
                </form>
            @endif
        </div>
    </div>
</x-layouts.dashboard>
