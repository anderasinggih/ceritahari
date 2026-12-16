@php
    $initialPreview = $theme->preview_image_path
        ? (str_starts_with($theme->preview_image_path, 'images/') ? asset($theme->preview_image_path) : asset('storage/'.$theme->preview_image_path))
        : asset('images/demo/wedding-crimson.jpg');
@endphp
<x-layouts.dashboard :title="$isEditing ? 'Template Editor | '.$theme->name : 'Buat Template Tema Baru'" :siteName="$siteName" area="admin">
    <div
        x-data="{
            name: @js(old('name', $theme->name ?? 'Template Baru')),
            styleToken: @js(old('style_token', $theme->style_token ?? 'theme-crimson-ribbon')),
            layoutStyle: @js(old('layout_style', $theme->layout_style ?? 'editorial')),
            openingVariant: @js(old('opening_variant', $theme->opening_variant ?? 'envelope')),
            overlayVariant: @js(old('overlay_variant', $theme->overlay_variant ?? 'satin_ribbon')),
            ribbonVariant: @js(old('ribbon_variant', $theme->ribbon_variant ?? 'bow_top')),
            coverLayout: @js(old('cover_layout', $theme->cover_layout ?? 'full_bleed')),
            cardElevation: @js(old('card_elevation', $theme->card_elevation ?? 'deep')),
            mapStyle: @js(old('map_style_variant', $theme->map_style_variant ?? 'crimson')),
            previewUrl: @js($initialPreview),
            handleFile(event) {
                const file = event.target.files?.[0];
                if (!file) return;
                this.previewUrl = URL.createObjectURL(file);
            },
            elevationClass() {
                if (this.cardElevation === 'deep') return 'inv-elev-deep';
                if (this.cardElevation === 'flat_hairline') return 'inv-elev-flat';
                return 'inv-elev-soft';
            }
        }"
        class="grid gap-8 lg:grid-cols-12 lg:items-start"
    >
        <form
            method="POST"
            action="{{ $isEditing ? route('admin.themes.update', $theme) : route('admin.themes.store') }}"
            enctype="multipart/form-data"
            class="ui-card space-y-5 p-6 lg:col-span-7"
        >
            @csrf
            @if ($isEditing)
                @method('PUT')
            @endif

            <div class="flex items-center justify-between gap-3">
                <div>
                    <h2 class="text-base font-semibold">Susun Konfigurasi Template</h2>
                    <p class="mt-0.5 text-xs text-cocoa-500 dark:text-cocoa-400">Setiap pilihan langsung terlihat di pratinjau HP sebelah kanan.</p>
                </div>
                <a href="{{ route('admin.themes.index') }}" class="text-xs font-medium text-cocoa-600 underline dark:text-cocoa-400">Kembali</a>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="ui-label">Nama Template</label>
                    <input name="name" type="text" x-model="name" required class="ui-input mt-1">
                </div>
                <div>
                    <label class="ui-label">Kode Unik</label>
                    <input name="code" type="text" value="{{ old('code', $theme->code) }}" required placeholder="pita-merah-modern" class="ui-input mt-1">
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="ui-label">Konsep Tata Letak</label>
                    <select name="layout_style" x-model="layoutStyle" class="ui-input mt-1">
                        @foreach ($layoutStyles as $key => $label)
                            <option value="{{ $key }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="ui-label">Animasi Pembuka</label>
                    <select name="opening_variant" x-model="openingVariant" class="ui-input mt-1">
                        @foreach ($openingVariants as $key => $label)
                            <option value="{{ $key }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="ui-label">Overlay Atmosfer</label>
                    <select name="overlay_variant" x-model="overlayVariant" class="ui-input mt-1">
                        @foreach ($overlayVariants as $key => $label)
                            <option value="{{ $key }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="ui-label">Latar Foto di Slide Isi</label>
                    <select name="slide_bg_mode" class="ui-input mt-1">
                        @foreach ($slideBgModes as $key => $label)
                            <option value="{{ $key }}" {{ old('slide_bg_mode', $theme->slide_bg_mode ?? 'photo_alternate') === $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="ui-label">Palet Warna Tema</label>
                    <select name="style_token" x-model="styleToken" class="ui-input mt-1">
                        @foreach ($styleTokens as $token => $label)
                            <option value="{{ $token }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="ui-label">Variasi Pita &amp; Segel</label>
                    <select name="ribbon_variant" x-model="ribbonVariant" class="ui-input mt-1">
                        @foreach ($ribbonVariants as $key => $label)
                            <option value="{{ $key }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="ui-label">Tata Letak Sampul</label>
                    <select name="cover_layout" x-model="coverLayout" class="ui-input mt-1">
                        @foreach ($coverLayouts as $key => $label)
                            <option value="{{ $key }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="ui-label">Bobot Shadow Komponen</label>
                    <select name="card_elevation" x-model="cardElevation" class="ui-input mt-1">
                        @foreach ($cardElevations as $key => $label)
                            <option value="{{ $key }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="ui-label">Gaya Animasi Muncul</label>
                    <select name="animation_variant" class="ui-input mt-1">
                        @foreach ($animationVariants as $key => $label)
                            <option value="{{ $key }}" {{ old('animation_variant', $theme->animation_variant) === $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="ui-label">Warna Peta Lokasi</label>
                    <select name="map_style_variant" x-model="mapStyle" class="ui-input mt-1">
                        @foreach ($mapStyleVariants as $key => $label)
                            <option value="{{ $key }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-3">
                <div>
                    <label class="ui-label">Kategori Acara</label>
                    <select name="event_type_id" class="ui-input mt-1">
                        <option value="">Semua Acara</option>
                        @foreach ($eventTypes as $et)
                            <option value="{{ $et->id }}" {{ (string) old('event_type_id', $theme->event_type_id) === (string) $et->id ? 'selected' : '' }}>{{ $et->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="ui-label">Tier Paket</label>
                    <select name="tier_level" class="ui-input mt-1">
                        @foreach (['basic' => 'Basic', 'plus' => 'Plus', 'exclusive' => 'Exclusive'] as $val => $lbl)
                            <option value="{{ $val }}" {{ old('tier_level', $theme->tier_level) === $val ? 'selected' : '' }}>{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="ui-label">Urutan</label>
                    <input name="sort_order" type="number" min="0" value="{{ old('sort_order', $theme->sort_order ?? 1) }}" required class="ui-input mt-1 tabular-nums">
                </div>
            </div>

            <div>
                <label class="ui-label">Foto Sampul Bawaan Template (Opsional, Crop &amp; Kompres Otomatis)</label>
                <div class="mt-1.5">
                    <x-ui.image-cropper name="preview_image" aspect="3:4" />
                </div>
            </div>

            <label class="flex items-center gap-2 text-sm">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $theme->is_active ?? true) ? 'checked' : '' }}>
                <span>Aktifkan template di katalog pelanggan</span>
            </label>

            <div class="flex items-center gap-3 pt-2">
                <x-ui.button type="submit">{{ $isEditing ? 'Simpan Perubahan Template' : 'Simpan Template Baru' }}</x-ui.button>
                <a href="{{ route('admin.themes.index') }}" class="text-sm text-cocoa-600 hover:underline dark:text-cocoa-400">Batal</a>
            </div>
        </form>

        <div class="mx-auto w-full max-w-[340px] lg:sticky lg:top-6 lg:col-span-5">
            <div class="mb-3 text-center text-xs font-medium text-cocoa-500">Pratinjau Live Template</div>
            <div class="phone-frame overflow-hidden">
                <div :class="styleToken" class="inv-canvas max-h-[620px] overflow-y-auto no-scrollbar">
                    <div x-show="coverLayout === 'full_bleed'" class="relative aspect-[9/13] overflow-hidden">
                        <img :src="previewUrl" alt="Pratinjau sampul" class="h-full w-full object-cover">
                        <div class="inv-cover-scrim absolute inset-0 flex flex-col justify-between p-5 text-center text-white">
                            <div class="flex flex-col items-center">
                                <span x-show="ribbonVariant === 'bookmark'" class="ribbon-bookmark-flag -mt-5 mb-2 h-10 w-6"></span>
                                <span class="text-xs font-medium text-cream-200">Undangan Pernikahan</span>
                            </div>
                            <div>
                                <div class="text-2xl font-semibold">Raka &amp; Naya</div>
                                <div class="mt-1 text-xs text-cream-200">Sabtu, 14 November</div>
                                <div class="mt-3 rounded-full inv-accent-btn py-2 text-xs font-medium">Buka Undangan</div>
                            </div>
                        </div>
                    </div>

                    <div x-show="coverLayout === 'arch_frame'" x-cloak class="p-6 text-center">
                        <div x-show="ribbonVariant === 'bow_top'" class="mb-2 flex justify-center">
                            <x-ui.ribbon variant="bow_top" />
                        </div>
                        <div class="mx-auto h-52 w-44 overflow-hidden rounded-t-full shadow-lg">
                            <img :src="previewUrl" alt="Pratinjau arch" class="h-full w-full object-cover">
                        </div>
                        <div class="mt-4 text-xs font-medium inv-accent-text">Undangan Pernikahan</div>
                        <div class="mt-1 text-2xl font-semibold">Raka &amp; Naya</div>
                        <div class="mt-3 inline-block rounded-full inv-accent-btn px-5 py-2 text-xs font-medium">Buka Undangan</div>
                    </div>

                    <div x-show="coverLayout === 'editorial_card'" x-cloak class="p-6 text-center">
                        <div x-show="ribbonVariant === 'corner_satin'" class="mb-3 flex justify-center">
                            <x-ui.ribbon variant="corner_satin" />
                        </div>
                        <div class="overflow-hidden rounded-2xl shadow-md">
                            <img :src="previewUrl" alt="Pratinjau editorial" class="h-44 w-full object-cover">
                        </div>
                        <div class="mt-4 text-xs font-medium inv-accent-text" x-text="name"></div>
                        <div class="mt-1 text-2xl font-semibold">Raka &amp; Naya</div>
                        <div class="mt-3 inline-block rounded-lg inv-accent-btn px-5 py-2 text-xs font-medium">Buka Undangan</div>
                    </div>

                    <div class="space-y-4 p-5">
                        <div :class="elevationClass()" class="inv-surface rounded-2xl p-5 text-center">
                            <div x-show="ribbonVariant === 'wax_seal'" class="mb-3 flex justify-center">
                                <x-ui.ribbon variant="wax_seal" />
                            </div>
                            <div class="inv-accent-text text-xs font-semibold">Jadwal Acara</div>
                            <div class="mt-1 text-base font-semibold">Akad &amp; Resepsi</div>
                            <div class="inv-muted mt-1 text-xs">Pendopo Ciumbuleuit, Bandung</div>
                            <div class="mt-3 rounded-xl inv-tint px-3 py-2 text-[11px] inv-accent-text font-medium">
                                Peta Interaktif (<span x-text="mapStyle"></span>)
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.dashboard>
