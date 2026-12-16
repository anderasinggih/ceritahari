@php
    use App\Support\MoneyFormatter;
@endphp
<x-layouts.dashboard title="Paket & Harga" :siteName="$siteName" area="admin">
    <div class="grid gap-8 lg:grid-cols-12">
        <div class="lg:col-span-7">
            <div class="overflow-hidden rounded-xl border border-stone-200 bg-white dark:border-stone-800 dark:bg-stone-900">
                <div class="border-b border-stone-200 px-5 py-4 dark:border-stone-800">
                    <h2 class="text-sm font-semibold">Daftar Paket Aktif &amp; Nonaktif</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="border-b border-stone-200 bg-stone-50 text-xs font-medium text-stone-500 dark:border-stone-800 dark:bg-stone-950/60 dark:text-stone-400">
                            <tr>
                                <th class="px-4 py-3">Paket</th>
                                <th class="px-4 py-3">Harga</th>
                                <th class="px-4 py-3">Kuota</th>
                                <th class="px-4 py-3">Status</th>
                                <th class="px-4 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-200 dark:divide-stone-800">
                            @foreach ($packages as $package)
                                <tr>
                                    <td class="px-4 py-3">
                                        <div class="font-medium">{{ $package->name }} <span class="font-mono text-xs text-stone-400">({{ $package->code }})</span></div>
                                        <div class="text-xs text-stone-500 dark:text-stone-400">{{ $package->tagline }}</div>
                                    </td>
                                    <td class="px-4 py-3 font-mono tabular-nums">
                                        <div>{{ MoneyFormatter::rupiah($package->price) }}</div>
                                        <div class="text-xs text-stone-500">{{ $package->active_days ? $package->active_days.' hari' : 'Selamanya' }}</div>
                                    </td>
                                    <td class="px-4 py-3 text-xs text-stone-600 dark:text-stone-300">
                                        <div>Tamu: {{ $package->max_guests ?? 'Unlimited' }}</div>
                                        <div>Foto: {{ $package->max_gallery_photos }}</div>
                                    </td>
                                    <td class="px-4 py-3">
                                        <x-ui.badge :tone="$package->is_active ? 'success' : 'neutral'">
                                            {{ $package->is_active ? 'Aktif' : 'Nonaktif' }}
                                        </x-ui.badge>
                                    </td>
                                    <td class="px-4 py-3 text-right">
                                        <div class="flex justify-end gap-2 text-xs">
                                            <a href="{{ route('admin.packages.edit', $package) }}" class="font-medium underline">Ubah</a>
                                            <form method="POST" action="{{ route('admin.packages.destroy', $package) }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:underline dark:text-red-400">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="lg:col-span-5">
            <form method="POST" action="{{ route('admin.packages.store') }}" class="space-y-4 rounded-xl border border-stone-200 bg-white p-6 dark:border-stone-800 dark:bg-stone-900">
                @csrf
                <h2 class="text-sm font-semibold">Tambah Paket Baru</h2>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="block text-xs font-medium text-stone-600 dark:text-stone-400">Kode Paket</label>
                        <input name="code" type="text" value="{{ old('code') }}" required placeholder="intimate" class="mt-1 w-full rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm dark:border-stone-700 dark:bg-stone-950">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-stone-600 dark:text-stone-400">Nama Paket</label>
                        <input name="name" type="text" value="{{ old('name') }}" required placeholder="Intimate" class="mt-1 w-full rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm dark:border-stone-700 dark:bg-stone-950">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-medium text-stone-600 dark:text-stone-400">Deskripsi Singkat</label>
                    <input name="tagline" type="text" value="{{ old('tagline') }}" required class="mt-1 w-full rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm dark:border-stone-700 dark:bg-stone-950">
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="block text-xs font-medium text-stone-600 dark:text-stone-400">Harga (IDR)</label>
                        <input name="price" type="number" min="1000" value="{{ old('price', 75000) }}" required class="mt-1 w-full rounded-lg border border-stone-300 bg-white px-3 py-2 font-mono text-sm dark:border-stone-700 dark:bg-stone-950">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-stone-600 dark:text-stone-400">Masa Aktif (Hari, kosong = selamanya)</label>
                        <input name="active_days" type="number" min="1" value="{{ old('active_days') }}" class="mt-1 w-full rounded-lg border border-stone-300 bg-white px-3 py-2 font-mono text-sm dark:border-stone-700 dark:bg-stone-950">
                    </div>
                </div>

                <div class="grid gap-4 sm:grid-cols-3">
                    <div>
                        <label class="block text-xs font-medium text-stone-600 dark:text-stone-400">Maks Tamu (kosong = unlimited)</label>
                        <input name="max_guests" type="number" min="1" value="{{ old('max_guests') }}" class="mt-1 w-full rounded-lg border border-stone-300 bg-white px-3 py-2 font-mono text-sm dark:border-stone-700 dark:bg-stone-950">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-stone-600 dark:text-stone-400">Maks Foto Galeri</label>
                        <input name="max_gallery_photos" type="number" min="0" value="{{ old('max_gallery_photos', 10) }}" required class="mt-1 w-full rounded-lg border border-stone-300 bg-white px-3 py-2 font-mono text-sm dark:border-stone-700 dark:bg-stone-950">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-stone-600 dark:text-stone-400">Urutan</label>
                        <input name="sort_order" type="number" min="0" value="{{ old('sort_order', 10) }}" required class="mt-1 w-full rounded-lg border border-stone-300 bg-white px-3 py-2 font-mono text-sm dark:border-stone-700 dark:bg-stone-950">
                    </div>
                </div>

                <div>
                    <div class="text-xs font-medium text-stone-600 dark:text-stone-400">Tier Tema yang Diizinkan</div>
                    <div class="mt-2 flex flex-wrap gap-4 text-sm">
                        @foreach (['basic' => 'Basic', 'plus' => 'Plus', 'exclusive' => 'Exclusive'] as $tierVal => $tierLabel)
                            <label class="flex items-center gap-2">
                                <input type="checkbox" name="allowed_theme_tiers[]" value="{{ $tierVal }}" {{ $tierVal === 'basic' ? 'checked' : '' }}>
                                <span>{{ $tierLabel }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-2 text-xs">
                    <label class="flex items-center gap-2"><input type="checkbox" name="allow_rsvp" value="1" checked> RSVP &amp; Ucapan</label>
                    <label class="flex items-center gap-2"><input type="checkbox" name="allow_digital_gift" value="1" checked> Amplop Digital</label>
                    <label class="flex items-center gap-2"><input type="checkbox" name="allow_custom_music" value="1"> Musik Custom</label>
                    <label class="flex items-center gap-2"><input type="checkbox" name="allow_youtube_music" value="1" checked> Musik YouTube (Audio)</label>
                    <label class="flex items-center gap-2"><input type="checkbox" name="allow_cover_video" value="1"> Video Sampul Looping</label>
                    <label class="flex items-center gap-2"><input type="checkbox" name="allow_qr_checkin" value="1"> QR Check-in</label>
                    <label class="flex items-center gap-2"><input type="checkbox" name="remove_branding" value="1"> Hapus Branding</label>
                    <label class="flex items-center gap-2"><input type="checkbox" name="is_featured" value="1"> Tandai Populer</label>
                    <label class="flex items-center gap-2"><input type="checkbox" name="is_active" value="1" checked> Paket Aktif</label>
                </div>

                <button type="submit" class="w-full rounded-lg bg-stone-900 px-4 py-2.5 text-sm font-medium text-white hover:bg-stone-800 dark:bg-stone-100 dark:text-stone-900">
                    Simpan Paket
                </button>
            </form>
        </div>
    </div>
</x-layouts.dashboard>
