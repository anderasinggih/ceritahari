<x-layouts.dashboard :title="'Ubah Promo — '.$promo->code" :siteName="$siteName" area="admin">
    <form method="POST" action="{{ route('admin.promos.update', $promo) }}" class="max-w-2xl space-y-4 rounded-xl border border-stone-200 bg-white p-6 dark:border-stone-800 dark:bg-stone-900">
        @csrf
        @method('PUT')

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="block text-xs font-medium text-stone-600 dark:text-stone-400">Kode Promo</label>
                <input name="code" type="text" value="{{ old('code', $promo->code) }}" required class="mt-1 w-full rounded-lg border border-stone-300 bg-white px-3 py-2 font-mono text-sm uppercase dark:border-stone-700 dark:bg-stone-950">
            </div>
            <div>
                <label class="block text-xs font-medium text-stone-600 dark:text-stone-400">Nama Promo</label>
                <input name="name" type="text" value="{{ old('name', $promo->name) }}" required class="mt-1 w-full rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm dark:border-stone-700 dark:bg-stone-950">
            </div>
        </div>

        <div>
            <label class="block text-xs font-medium text-stone-600 dark:text-stone-400">Keterangan</label>
            <input name="description" type="text" value="{{ old('description', $promo->description) }}" class="mt-1 w-full rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm dark:border-stone-700 dark:bg-stone-950">
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="block text-xs font-medium text-stone-600 dark:text-stone-400">Jenis Diskon</label>
                <select name="discount_type" class="mt-1 w-full rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm dark:border-stone-700 dark:bg-stone-950">
                    <option value="percent" {{ old('discount_type', $promo->discount_type) === 'percent' ? 'selected' : '' }}>Persentase (%)</option>
                    <option value="fixed" {{ old('discount_type', $promo->discount_type) === 'fixed' ? 'selected' : '' }}>Nominal Tetap (IDR)</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-stone-600 dark:text-stone-400">Nilai Diskon</label>
                <input name="discount_value" type="number" min="1" value="{{ old('discount_value', $promo->discount_value) }}" required class="mt-1 w-full rounded-lg border border-stone-300 bg-white px-3 py-2 font-mono text-sm dark:border-stone-700 dark:bg-stone-950">
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-3">
            <div>
                <label class="block text-xs font-medium text-stone-600 dark:text-stone-400">Maks Diskon (IDR)</label>
                <input name="max_discount_amount" type="number" min="1" value="{{ old('max_discount_amount', $promo->max_discount_amount) }}" class="mt-1 w-full rounded-lg border border-stone-300 bg-white px-3 py-2 font-mono text-sm dark:border-stone-700 dark:bg-stone-950">
            </div>
            <div>
                <label class="block text-xs font-medium text-stone-600 dark:text-stone-400">Min Order (IDR)</label>
                <input name="min_order_amount" type="number" min="0" value="{{ old('min_order_amount', $promo->min_order_amount) }}" required class="mt-1 w-full rounded-lg border border-stone-300 bg-white px-3 py-2 font-mono text-sm dark:border-stone-700 dark:bg-stone-950">
            </div>
            <div>
                <label class="block text-xs font-medium text-stone-600 dark:text-stone-400">Batas Pemakaian</label>
                <input name="usage_limit" type="number" min="1" value="{{ old('usage_limit', $promo->usage_limit) }}" class="mt-1 w-full rounded-lg border border-stone-300 bg-white px-3 py-2 font-mono text-sm dark:border-stone-700 dark:bg-stone-950">
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="block text-xs font-medium text-stone-600 dark:text-stone-400">Mulai Berlaku</label>
                <input name="starts_at" type="datetime-local" value="{{ old('starts_at', $promo->starts_at?->format('Y-m-d\TH:i')) }}" class="mt-1 w-full rounded-lg border border-stone-300 bg-white px-3 py-2 text-xs dark:border-stone-700 dark:bg-stone-950">
            </div>
            <div>
                <label class="block text-xs font-medium text-stone-600 dark:text-stone-400">Berakhir</label>
                <input name="ends_at" type="datetime-local" value="{{ old('ends_at', $promo->ends_at?->format('Y-m-d\TH:i')) }}" class="mt-1 w-full rounded-lg border border-stone-300 bg-white px-3 py-2 text-xs dark:border-stone-700 dark:bg-stone-950">
            </div>
        </div>

        @php
            $selectedPackages = old('package_ids', $promo->packages->pluck('id')->all());
        @endphp
        <div>
            <div class="text-xs font-medium text-stone-600 dark:text-stone-400">Berlaku untuk Paket (kosongkan = semua paket)</div>
            <div class="mt-2 flex flex-wrap gap-3 text-xs">
                @foreach ($packages as $pkg)
                    <label class="flex items-center gap-1.5">
                        <input type="checkbox" name="package_ids[]" value="{{ $pkg->id }}" {{ in_array($pkg->id, $selectedPackages) ? 'checked' : '' }}>
                        <span>{{ $pkg->name }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        <label class="flex items-center gap-2 text-xs">
            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $promo->is_active) ? 'checked' : '' }}>
            <span>Promo Aktif</span>
        </label>

        <div class="flex items-center gap-3 pt-2">
            <button type="submit" class="rounded-lg bg-stone-900 px-5 py-2.5 text-sm font-medium text-white hover:bg-stone-800 dark:bg-stone-100 dark:text-stone-900">
                Simpan Perubahan
            </button>
            <a href="{{ route('admin.promos.index') }}" class="text-sm text-stone-600 hover:underline dark:text-stone-400">Batal</a>
        </div>
    </form>
</x-layouts.dashboard>
