@php
    use App\Support\MoneyFormatter;
@endphp
<x-layouts.dashboard :title="'Aktifkan Undangan — '.$invitation->title" :siteName="$siteName" area="customer">
    <div x-data="{
        selectedPackageId: '{{ old('package_id', $packages->first()?->id) }}',
        promoCode: '{{ old('promo_code', '') }}',
        promoMessage: '',
        promoValid: false,
        discountAmount: 0,
        async checkPromo() {
            if (!this.promoCode.trim() || !this.selectedPackageId) {
                this.promoMessage = '';
                this.promoValid = false;
                this.discountAmount = 0;
                return;
            }
            const res = await fetch('{{ route('customer.orders.preview-promo') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({
                    package_id: Number(this.selectedPackageId),
                    promo_code: this.promoCode,
                }),
            });
            const data = await res.json();
            if (!res.ok) {
                this.promoValid = false;
                this.discountAmount = 0;
                this.promoMessage = data.message || 'Kode promo tidak valid.';
                return;
            }
            this.promoValid = true;
            this.discountAmount = data.discount_amount;
            this.promoMessage = `Promo ${data.code} aktif: potongan Rp ${Number(data.discount_amount).toLocaleString('id-ID')}`;
        }
    }" class="max-w-3xl space-y-6">
        <div class="rounded-xl border border-stone-200 bg-white p-5 text-sm dark:border-stone-800 dark:bg-stone-900">
            <div class="text-xs text-stone-500">Undangan yang akan diaktifkan</div>
            <div class="mt-1 font-semibold">{{ $invitation->title }}</div>
            <div class="mt-0.5 font-mono text-xs text-stone-500">/{{ $invitation->slug }} · Tema {{ $invitation->theme->name }} (Tier {{ ucfirst($invitation->theme->tier_level) }})</div>
        </div>

        <form method="POST" action="{{ route('customer.orders.store', $invitation) }}" class="space-y-6">
            @csrf

            <div class="grid gap-4 md:grid-cols-3">
                @foreach ($packages as $package)
                    <label class="flex cursor-pointer flex-col justify-between rounded-xl border bg-white p-5 transition dark:bg-stone-900" :class="selectedPackageId === '{{ $package->id }}' ? 'border-stone-900 ring-1 ring-stone-900 dark:border-stone-100 dark:ring-stone-100' : 'border-stone-200 dark:border-stone-800'">
                        <div>
                            <div class="flex items-center justify-between">
                                <span class="font-semibold">{{ $package->name }}</span>
                                <input type="radio" name="package_id" value="{{ $package->id }}" x-model="selectedPackageId" x-on:change="checkPromo()">
                            </div>
                            <div class="mt-2 font-mono text-xl font-semibold tabular-nums">{{ MoneyFormatter::rupiah($package->price) }}</div>
                            <p class="mt-2 text-xs text-stone-500 dark:text-stone-400">{{ $package->tagline }}</p>
                            <ul class="mt-4 space-y-1 text-xs text-stone-600 dark:text-stone-300">
                                <li>Aktif: {{ $package->active_days ? $package->active_days.' hari' : 'Selamanya' }}</li>
                                <li>Tamu: {{ $package->max_guests ?? 'Tanpa batas' }}</li>
                                <li>Galeri: {{ $package->max_gallery_photos }} foto</li>
                                <li>Tema: {{ implode(', ', array_map('ucfirst', $package->allowed_theme_tiers_json ?? [])) }}</li>
                            </ul>
                        </div>
                    </label>
                @endforeach
            </div>

            <div class="rounded-xl border border-stone-200 bg-white p-5 dark:border-stone-800 dark:bg-stone-900">
                <label class="block text-xs font-medium uppercase tracking-wider text-stone-600 dark:text-stone-400">Kode Promo (Opsional)</label>
                <div class="mt-2 flex flex-wrap gap-2">
                    <input name="promo_code" type="text" x-model="promoCode" placeholder="Masukkan kode promo" class="flex-1 rounded-lg border border-stone-300 bg-white px-3.5 py-2 font-mono text-sm uppercase dark:border-stone-700 dark:bg-stone-950">
                    <button type="button" x-on:click="checkPromo()" class="rounded-lg border border-stone-300 px-4 py-2 text-xs font-medium hover:border-stone-900 dark:border-stone-700">
                        Cek Promo
                    </button>
                </div>
                <p x-show="promoMessage" x-text="promoMessage" :class="promoValid ? 'text-emerald-700 dark:text-emerald-400' : 'text-red-600 dark:text-red-400'" class="mt-2 text-xs"></p>
                @if ($uniqueCodeEnabled)
                    <p class="mt-3 text-xs text-stone-500 dark:text-stone-400">
                        Sistem menambahkan kode unik otomatis pada nominal QRIS Dinamis agar admin dapat memverifikasi mutasi lebih cepat.
                    </p>
                @endif
            </div>

            <div class="flex items-center gap-3">
                <button type="submit" class="rounded-lg bg-stone-900 px-6 py-2.5 text-sm font-medium text-white hover:bg-stone-800 dark:bg-stone-100 dark:text-stone-900">
                    Buat QRIS Pembayaran
                </button>
                <a href="{{ route('customer.dashboard') }}" class="text-sm text-stone-500 hover:underline">Kembali</a>
            </div>
        </form>
    </div>
</x-layouts.dashboard>
