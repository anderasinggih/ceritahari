@php
    use App\Support\MoneyFormatter;
@endphp
<x-layouts.dashboard title="Kode Promo" :siteName="$siteName" area="admin">
    <div class="grid gap-8 lg:grid-cols-12">
        <div class="lg:col-span-7">
            <div class="overflow-hidden rounded-xl border border-stone-200 bg-white dark:border-stone-800 dark:bg-stone-900">
                <div class="border-b border-stone-200 px-5 py-4 dark:border-stone-800">
                    <h2 class="text-sm font-semibold">Daftar Promo</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="border-b border-stone-200 bg-stone-50 text-xs uppercase tracking-wider text-stone-500 dark:border-stone-800 dark:bg-stone-950/60 dark:text-stone-400">
                            <tr>
                                <th class="px-4 py-3">Kode</th>
                                <th class="px-4 py-3">Nilai</th>
                                <th class="px-4 py-3">Kuota</th>
                                <th class="px-4 py-3">Status</th>
                                <th class="px-4 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-200 dark:divide-stone-800">
                            @forelse ($promos as $promo)
                                <tr>
                                    <td class="px-4 py-3">
                                        <div class="font-mono text-xs font-semibold">{{ $promo->code }}</div>
                                        <div class="text-xs text-stone-500 dark:text-stone-400">{{ $promo->name }}</div>
                                    </td>
                                    <td class="px-4 py-3 font-mono text-xs tabular-nums">
                                        {{ $promo->discount_type === 'percent' ? $promo->discount_value.'%' : MoneyFormatter::rupiah($promo->discount_value) }}
                                        @if ($promo->max_discount_amount)
                                            <div class="text-stone-500">Maks {{ MoneyFormatter::rupiah($promo->max_discount_amount) }}</div>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 font-mono text-xs tabular-nums">
                                        {{ $promo->used_count }} / {{ $promo->usage_limit ?? '∞' }}
                                    </td>
                                    <td class="px-4 py-3">
                                        <x-ui.badge :tone="$promo->is_active ? 'success' : 'neutral'">
                                            {{ $promo->is_active ? 'Aktif' : 'Nonaktif' }}
                                        </x-ui.badge>
                                    </td>
                                    <td class="px-4 py-3 text-right text-xs">
                                        <div class="flex justify-end gap-2">
                                            <a href="{{ route('admin.promos.edit', $promo) }}" class="font-medium underline">Ubah</a>
                                            <form method="POST" action="{{ route('admin.promos.destroy', $promo) }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:underline dark:text-red-400">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-8 text-center text-sm text-stone-500">Belum ada kode promo.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="lg:col-span-5">
            <form method="POST" action="{{ route('admin.promos.store') }}" class="space-y-4 rounded-xl border border-stone-200 bg-white p-6 dark:border-stone-800 dark:bg-stone-900">
                @csrf
                <h2 class="text-sm font-semibold">Buat Promo Baru</h2>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="block text-xs font-medium text-stone-600 dark:text-stone-400">Kode Promo</label>
                        <input name="code" type="text" value="{{ old('code') }}" required placeholder="HEMAT15" class="mt-1 w-full rounded-lg border border-stone-300 bg-white px-3 py-2 font-mono text-sm uppercase dark:border-stone-700 dark:bg-stone-950">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-stone-600 dark:text-stone-400">Nama Promo</label>
                        <input name="name" type="text" value="{{ old('name') }}" required class="mt-1 w-full rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm dark:border-stone-700 dark:bg-stone-950">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-medium text-stone-600 dark:text-stone-400">Keterangan</label>
                    <input name="description" type="text" value="{{ old('description') }}" class="mt-1 w-full rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm dark:border-stone-700 dark:bg-stone-950">
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="block text-xs font-medium text-stone-600 dark:text-stone-400">Jenis Diskon</label>
                        <select name="discount_type" class="mt-1 w-full rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm dark:border-stone-700 dark:bg-stone-950">
                            <option value="percent">Persentase (%)</option>
                            <option value="fixed">Nominal Tetap (IDR)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-stone-600 dark:text-stone-400">Nilai Diskon</label>
                        <input name="discount_value" type="number" min="1" value="{{ old('discount_value', 10) }}" required class="mt-1 w-full rounded-lg border border-stone-300 bg-white px-3 py-2 font-mono text-sm dark:border-stone-700 dark:bg-stone-950">
                    </div>
                </div>

                <div class="grid gap-4 sm:grid-cols-3">
                    <div>
                        <label class="block text-xs font-medium text-stone-600 dark:text-stone-400">Maks Diskon (IDR)</label>
                        <input name="max_discount_amount" type="number" min="1" value="{{ old('max_discount_amount') }}" class="mt-1 w-full rounded-lg border border-stone-300 bg-white px-3 py-2 font-mono text-sm dark:border-stone-700 dark:bg-stone-950">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-stone-600 dark:text-stone-400">Min Order (IDR)</label>
                        <input name="min_order_amount" type="number" min="0" value="{{ old('min_order_amount', 0) }}" required class="mt-1 w-full rounded-lg border border-stone-300 bg-white px-3 py-2 font-mono text-sm dark:border-stone-700 dark:bg-stone-950">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-stone-600 dark:text-stone-400">Batas Pemakaian</label>
                        <input name="usage_limit" type="number" min="1" value="{{ old('usage_limit') }}" class="mt-1 w-full rounded-lg border border-stone-300 bg-white px-3 py-2 font-mono text-sm dark:border-stone-700 dark:bg-stone-950">
                    </div>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="block text-xs font-medium text-stone-600 dark:text-stone-400">Mulai Berlaku</label>
                        <input name="starts_at" type="datetime-local" value="{{ old('starts_at') }}" class="mt-1 w-full rounded-lg border border-stone-300 bg-white px-3 py-2 text-xs dark:border-stone-700 dark:bg-stone-950">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-stone-600 dark:text-stone-400">Berakhir</label>
                        <input name="ends_at" type="datetime-local" value="{{ old('ends_at') }}" class="mt-1 w-full rounded-lg border border-stone-300 bg-white px-3 py-2 text-xs dark:border-stone-700 dark:bg-stone-950">
                    </div>
                </div>

                <div>
                    <div class="text-xs font-medium text-stone-600 dark:text-stone-400">Berlaku untuk Paket (kosongkan = semua paket)</div>
                    <div class="mt-2 flex flex-wrap gap-3 text-xs">
                        @foreach ($packages as $pkg)
                            <label class="flex items-center gap-1.5">
                                <input type="checkbox" name="package_ids[]" value="{{ $pkg->id }}">
                                <span>{{ $pkg->name }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <label class="flex items-center gap-2 text-xs">
                    <input type="checkbox" name="is_active" value="1" checked>
                    <span>Promo Aktif</span>
                </label>

                <button type="submit" class="w-full rounded-lg bg-stone-900 px-4 py-2.5 text-sm font-medium text-white hover:bg-stone-800 dark:bg-stone-100 dark:text-stone-900">
                    Simpan Promo
                </button>
            </form>
        </div>
    </div>
</x-layouts.dashboard>
