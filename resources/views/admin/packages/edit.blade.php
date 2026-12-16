<x-layouts.dashboard :title="'Ubah Paket | '.$package->name" :siteName="$siteName" area="admin">
    <form method="POST" action="{{ route('admin.packages.update', $package) }}" class="max-w-2xl space-y-4 rounded-xl border border-stone-200 bg-white p-6 dark:border-stone-800 dark:bg-stone-900">
        @csrf
        @method('PUT')

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="block text-xs font-medium text-stone-600 dark:text-stone-400">Kode Paket</label>
                <input name="code" type="text" value="{{ old('code', $package->code) }}" required class="mt-1 w-full rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm dark:border-stone-700 dark:bg-stone-950">
            </div>
            <div>
                <label class="block text-xs font-medium text-stone-600 dark:text-stone-400">Nama Paket</label>
                <input name="name" type="text" value="{{ old('name', $package->name) }}" required class="mt-1 w-full rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm dark:border-stone-700 dark:bg-stone-950">
            </div>
        </div>

        <div>
            <label class="block text-xs font-medium text-stone-600 dark:text-stone-400">Deskripsi Singkat</label>
            <input name="tagline" type="text" value="{{ old('tagline', $package->tagline) }}" required class="mt-1 w-full rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm dark:border-stone-700 dark:bg-stone-950">
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="block text-xs font-medium text-stone-600 dark:text-stone-400">Harga (IDR)</label>
                <input name="price" type="number" min="1000" value="{{ old('price', $package->price) }}" required class="mt-1 w-full rounded-lg border border-stone-300 bg-white px-3 py-2 font-mono text-sm dark:border-stone-700 dark:bg-stone-950">
            </div>
            <div>
                <label class="block text-xs font-medium text-stone-600 dark:text-stone-400">Masa Aktif (Hari, kosong = selamanya)</label>
                <input name="active_days" type="number" min="1" value="{{ old('active_days', $package->active_days) }}" class="mt-1 w-full rounded-lg border border-stone-300 bg-white px-3 py-2 font-mono text-sm dark:border-stone-700 dark:bg-stone-950">
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-3">
            <div>
                <label class="block text-xs font-medium text-stone-600 dark:text-stone-400">Maks Tamu</label>
                <input name="max_guests" type="number" min="1" value="{{ old('max_guests', $package->max_guests) }}" class="mt-1 w-full rounded-lg border border-stone-300 bg-white px-3 py-2 font-mono text-sm dark:border-stone-700 dark:bg-stone-950">
            </div>
            <div>
                <label class="block text-xs font-medium text-stone-600 dark:text-stone-400">Maks Foto Galeri</label>
                <input name="max_gallery_photos" type="number" min="0" value="{{ old('max_gallery_photos', $package->max_gallery_photos) }}" required class="mt-1 w-full rounded-lg border border-stone-300 bg-white px-3 py-2 font-mono text-sm dark:border-stone-700 dark:bg-stone-950">
            </div>
            <div>
                <label class="block text-xs font-medium text-stone-600 dark:text-stone-400">Urutan</label>
                <input name="sort_order" type="number" min="0" value="{{ old('sort_order', $package->sort_order) }}" required class="mt-1 w-full rounded-lg border border-stone-300 bg-white px-3 py-2 font-mono text-sm dark:border-stone-700 dark:bg-stone-950">
            </div>
        </div>

        <div>
            <div class="text-xs font-medium text-stone-600 dark:text-stone-400">Tier Tema yang Diizinkan</div>
            <div class="mt-2 flex flex-wrap gap-4 text-sm">
                @foreach (['basic' => 'Basic', 'plus' => 'Plus', 'exclusive' => 'Exclusive'] as $tierVal => $tierLabel)
                    <label class="flex items-center gap-2">
                        <input type="checkbox" name="allowed_theme_tiers[]" value="{{ $tierVal }}" {{ in_array($tierVal, old('allowed_theme_tiers', $package->allowed_theme_tiers_json ?? []), true) ? 'checked' : '' }}>
                        <span>{{ $tierLabel }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        <div class="grid grid-cols-2 gap-2 text-xs">
            <label class="flex items-center gap-2"><input type="checkbox" name="allow_rsvp" value="1" {{ old('allow_rsvp', $package->allow_rsvp) ? 'checked' : '' }}> RSVP &amp; Ucapan</label>
            <label class="flex items-center gap-2"><input type="checkbox" name="allow_digital_gift" value="1" {{ old('allow_digital_gift', $package->allow_digital_gift) ? 'checked' : '' }}> Amplop Digital</label>
            <label class="flex items-center gap-2"><input type="checkbox" name="allow_custom_music" value="1" {{ old('allow_custom_music', $package->allow_custom_music) ? 'checked' : '' }}> Musik Custom</label>
            <label class="flex items-center gap-2"><input type="checkbox" name="allow_youtube_music" value="1" {{ old('allow_youtube_music', $package->allow_youtube_music) ? 'checked' : '' }}> Musik YouTube (Audio)</label>
            <label class="flex items-center gap-2"><input type="checkbox" name="allow_cover_video" value="1" {{ old('allow_cover_video', $package->allow_cover_video) ? 'checked' : '' }}> Video Sampul Looping</label>
            <label class="flex items-center gap-2"><input type="checkbox" name="allow_qr_checkin" value="1" {{ old('allow_qr_checkin', $package->allow_qr_checkin) ? 'checked' : '' }}> QR Check-in</label>
            <label class="flex items-center gap-2"><input type="checkbox" name="remove_branding" value="1" {{ old('remove_branding', $package->remove_branding) ? 'checked' : '' }}> Hapus Branding</label>
            <label class="flex items-center gap-2"><input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $package->is_featured) ? 'checked' : '' }}> Tandai Populer</label>
            <label class="flex items-center gap-2"><input type="checkbox" name="is_active" value="1" {{ old('is_active', $package->is_active) ? 'checked' : '' }}> Paket Aktif</label>
        </div>

        <div class="flex items-center gap-3 pt-2">
            <button type="submit" class="rounded-lg bg-stone-900 px-5 py-2.5 text-sm font-medium text-white hover:bg-stone-800 dark:bg-stone-100 dark:text-stone-900">
                Simpan Perubahan
            </button>
            <a href="{{ route('admin.packages.index') }}" class="text-sm text-stone-600 hover:underline dark:text-stone-400">Batal</a>
        </div>
    </form>
</x-layouts.dashboard>
