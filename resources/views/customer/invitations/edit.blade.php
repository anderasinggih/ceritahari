@php
    $themeMetaMap = $themes->mapWithKeys(fn ($t) => [
        (string) $t->id => [
            'name' => $t->name,
            'style_token' => $t->style_token,
            'ribbon_variant' => $t->ribbon_variant ?? 'none',
            'cover_layout' => $t->cover_layout ?? 'full_bleed',
            'card_elevation' => $t->card_elevation ?? 'soft',
            'preview_url' => $t->preview_image_path
                ? (str_starts_with($t->preview_image_path, 'images/') ? asset($t->preview_image_path) : asset('storage/'.$t->preview_image_path))
                : asset('images/demo/wedding-crimson.jpg'),
        ],
    ]);

    $initialSections = $invitation->sections->mapWithKeys(fn ($s) => [
        (string) $s->id => [
            'id' => $s->id,
            'section_key' => $s->section_key,
            'title' => $s->title,
            'is_enabled' => (bool) $s->is_enabled,
            'sort_order' => (int) $s->sort_order,
            'heading' => (string) ($s->content_json['heading'] ?? ''),
            'subheading' => (string) ($s->content_json['subheading'] ?? ''),
            'body' => (string) ($s->content_json['body'] ?? ''),
            'primary_name' => (string) ($s->content_json['primary_name'] ?? ''),
            'primary_detail' => (string) ($s->content_json['primary_detail'] ?? ''),
            'secondary_name' => (string) ($s->content_json['secondary_name'] ?? ''),
            'secondary_detail' => (string) ($s->content_json['secondary_detail'] ?? ''),
        ],
    ]);

    $initialCoverUrl = $invitation->cover_image_path
        ? asset('storage/'.$invitation->cover_image_path)
        : ($themeMetaMap[(string) $invitation->theme_id]['preview_url'] ?? asset('images/demo/wedding-crimson.jpg'));

    $firstSectionId = (string) ($invitation->sections->first()?->id ?? '');
@endphp
<x-layouts.dashboard :title="'Editor Langsung — '.$invitation->title" :siteName="$siteName" area="customer">
    <div
        x-data="{
            tab: 'konten',
            mobilePane: 'edit',
            selectedSectionId: @js($firstSectionId),
            title: @js($invitation->title),
            eventDate: @js($invitation->event_date?->format('Y-m-d') ?? ''),
            themeId: @js((string) $invitation->theme_id),
            themes: @js($themeMetaMap),
            sections: @js($initialSections),
            coverUrl: @js($initialCoverUrl),
            hasCustomCover: @js($invitation->cover_image_path !== null),
            currentTheme() {
                return this.themes[this.themeId] || Object.values(this.themes)[0];
            },
            activeCover() {
                return this.hasCustomCover ? this.coverUrl : this.currentTheme().preview_url;
            },
            sortedSections() {
                return Object.values(this.sections).sort((a, b) => Number(a.sort_order) - Number(b.sort_order));
            },
            selectBlock(sectionId, targetTab = 'konten') {
                this.selectedSectionId = String(sectionId);
                this.tab = targetTab;
                this.mobilePane = 'edit';
            },
            previewCoverFile(event) {
                const file = event.target.files?.[0];
                if (!file) return;
                this.coverUrl = URL.createObjectURL(file);
                this.hasCustomCover = true;
            },
            elevationClass() {
                const el = this.currentTheme().card_elevation;
                if (el === 'deep') return 'inv-elev-deep';
                if (el === 'flat_hairline') return 'inv-elev-flat';
                return 'inv-elev-soft';
            }
        }"
        class="space-y-5"
    >
        <div class="ui-card flex flex-col gap-3 p-3.5 sm:flex-row sm:flex-wrap sm:items-center sm:justify-between sm:p-4">
            <div class="no-scrollbar flex gap-2 overflow-x-auto pb-1 text-xs sm:pb-0">
                <button type="button" x-on:click="tab = 'konten'; mobilePane = 'edit'" :class="tab === 'konten' ? 'bg-crimson-700 text-white shadow-sm' : 'bg-cream-200 text-cocoa-800 dark:bg-cocoa-900 dark:text-cream-100'" class="shrink-0 rounded-lg px-3.5 py-2 font-medium">Isi &amp; Bagian</button>
                <button type="button" x-on:click="tab = 'tema'; mobilePane = 'edit'" :class="tab === 'tema' ? 'bg-crimson-700 text-white shadow-sm' : 'bg-cream-200 text-cocoa-800 dark:bg-cocoa-900 dark:text-cream-100'" class="shrink-0 rounded-lg px-3.5 py-2 font-medium">Tema &amp; Musik</button>
                <button type="button" x-on:click="tab = 'jadwal'; mobilePane = 'edit'" :class="tab === 'jadwal' ? 'bg-crimson-700 text-white shadow-sm' : 'bg-cream-200 text-cocoa-800 dark:bg-cocoa-900 dark:text-cream-100'" class="shrink-0 rounded-lg px-3.5 py-2 font-medium">Jadwal &amp; Peta ({{ $invitation->events->count() }})</button>
                <button type="button" x-on:click="tab = 'galeri'; mobilePane = 'edit'" :class="tab === 'galeri' ? 'bg-crimson-700 text-white shadow-sm' : 'bg-cream-200 text-cocoa-800 dark:bg-cocoa-900 dark:text-cream-100'" class="shrink-0 rounded-lg px-3.5 py-2 font-medium">Galeri ({{ $invitation->galleries->count() }})</button>
                <button type="button" x-on:click="tab = 'hadiah'; mobilePane = 'edit'" :class="tab === 'hadiah' ? 'bg-crimson-700 text-white shadow-sm' : 'bg-cream-200 text-cocoa-800 dark:bg-cocoa-900 dark:text-cream-100'" class="shrink-0 rounded-lg px-3.5 py-2 font-medium">Amplop ({{ $invitation->gifts->count() }})</button>
            </div>

            <div class="flex flex-wrap items-center gap-2 text-xs">
                <x-ui.button variant="secondary" size="sm" :href="route('customer.guests.index', $invitation)">Tamu &amp; RSVP</x-ui.button>
                <x-ui.button variant="secondary" size="sm" :href="route('customer.invitations.preview', $invitation)" target="_blank">Buka Fullscreen</x-ui.button>
                @if (! $invitation->isCurrentlyActive())
                    <x-ui.button size="sm" :href="route('customer.orders.create', $invitation)">Aktifkan</x-ui.button>
                @endif
            </div>
        </div>

        <div class="grid grid-cols-2 gap-2 lg:hidden">
            <button type="button" x-on:click="mobilePane = 'edit'" :class="mobilePane === 'edit' ? 'bg-crimson-700 text-white shadow-sm' : 'bg-white text-cocoa-800 shadow-sm'" class="rounded-xl py-2.5 text-xs font-semibold">Edit Konten</button>
            <button type="button" x-on:click="mobilePane = 'preview'" :class="mobilePane === 'preview' ? 'bg-crimson-700 text-white shadow-sm' : 'bg-white text-cocoa-800 shadow-sm'" class="rounded-xl py-2.5 text-xs font-semibold">Lihat Pratinjau HP</button>
        </div>

        <div class="grid gap-6 lg:grid-cols-12 lg:items-start">
            <div :class="mobilePane === 'edit' ? 'block' : 'hidden lg:block'" class="space-y-5 lg:col-span-6">
                <div x-show="tab === 'konten'">
                    <form method="POST" action="{{ route('customer.invitations.sections.update', $invitation) }}" class="space-y-4">
                        @csrf
                        @method('PUT')

                        <div class="ui-card p-5">
                            <div class="mb-3 flex items-center justify-between">
                                <h2 class="text-sm font-semibold">Pilih Bagian untuk Diedit</h2>
                                <span class="text-[11px] text-cocoa-500">Atau klik langsung di layar HP sebelah</span>
                            </div>
                            <div class="flex flex-wrap gap-2">
                                <template x-for="sec in sortedSections()" :key="sec.id">
                                    <button
                                        type="button"
                                        x-on:click="selectedSectionId = String(sec.id)"
                                        :class="selectedSectionId === String(sec.id) ? 'bg-crimson-700 text-white shadow-sm' : (sec.is_enabled ? 'bg-cream-200 text-cocoa-800' : 'bg-cream-200/40 text-cocoa-400 line-through')"
                                        class="rounded-full px-3 py-1.5 text-xs font-medium transition"
                                        x-text="sec.title"
                                    ></button>
                                </template>
                            </div>
                        </div>

                        @foreach ($invitation->sections as $section)
                            <div x-show="selectedSectionId === '{{ $section->id }}'" x-cloak class="ui-card space-y-4 p-5">
                                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-cream-300 pb-3 dark:border-cocoa-800">
                                    <label class="flex items-center gap-2 text-xs font-semibold">
                                        <input type="checkbox" name="sections[{{ $section->id }}][is_enabled]" value="1" x-model="sections['{{ $section->id }}'].is_enabled">
                                        <span>Tampilkan bagian {{ $section->title }}</span>
                                    </label>
                                    <div class="flex items-center gap-2 text-xs">
                                        <span class="text-cocoa-500">Urutan</span>
                                        <input type="number" min="1" max="99" name="sections[{{ $section->id }}][sort_order]" x-model.number="sections['{{ $section->id }}'].sort_order" class="ui-input w-16 py-1 text-center text-xs tabular-nums">
                                    </div>
                                </div>

                                <div class="grid gap-3 sm:grid-cols-2">
                                    <div>
                                        <label class="ui-label">Nama Bagian</label>
                                        <input type="text" name="sections[{{ $section->id }}][title]" x-model="sections['{{ $section->id }}'].title" required class="ui-input mt-1">
                                    </div>
                                    <div>
                                        <label class="ui-label">Judul Tampil</label>
                                        <input type="text" name="sections[{{ $section->id }}][heading]" x-model="sections['{{ $section->id }}'].heading" class="ui-input mt-1">
                                    </div>
                                </div>

                                <div>
                                    <label class="ui-label">Subjudul / Keterangan Singkat</label>
                                    <input type="text" name="sections[{{ $section->id }}][subheading]" x-model="sections['{{ $section->id }}'].subheading" class="ui-input mt-1">
                                </div>

                                @if ($section->section_key === 'hosts')
                                    <div class="grid gap-3 sm:grid-cols-2">
                                        <div>
                                            <label class="ui-label">Nama Pertama (Mempelai 1 / Tuan Rumah)</label>
                                            <input type="text" name="sections[{{ $section->id }}][primary_name]" x-model="sections['{{ $section->id }}'].primary_name" class="ui-input mt-1">
                                        </div>
                                        <div>
                                            <label class="ui-label">Keterangan Orang Tua 1</label>
                                            <input type="text" name="sections[{{ $section->id }}][primary_detail]" x-model="sections['{{ $section->id }}'].primary_detail" class="ui-input mt-1">
                                        </div>
                                        <div>
                                            <label class="ui-label">Nama Kedua (Opsional)</label>
                                            <input type="text" name="sections[{{ $section->id }}][secondary_name]" x-model="sections['{{ $section->id }}'].secondary_name" class="ui-input mt-1">
                                        </div>
                                        <div>
                                            <label class="ui-label">Keterangan Orang Tua 2</label>
                                            <input type="text" name="sections[{{ $section->id }}][secondary_detail]" x-model="sections['{{ $section->id }}'].secondary_detail" class="ui-input mt-1">
                                        </div>
                                    </div>
                                @endif

                                <div>
                                    <label class="ui-label">Isi Teks</label>
                                    <textarea rows="3" name="sections[{{ $section->id }}][body]" x-model="sections['{{ $section->id }}'].body" class="ui-input mt-1"></textarea>
                                </div>
                            </div>
                        @endforeach

                        <x-ui.button type="submit" class="w-full sm:w-auto">Simpan Semua Bagian</x-ui.button>
                    </form>
                </div>

                <div x-show="tab === 'tema'" x-cloak>
                    <form method="POST" action="{{ route('customer.invitations.update', $invitation) }}" enctype="multipart/form-data" class="ui-card space-y-4 p-5">
                        @csrf
                        @method('PUT')
                        <h2 class="text-sm font-semibold">Identitas, Tema &amp; Musik Latar</h2>

                        <div>
                            <label class="ui-label">Judul Acara</label>
                            <input name="title" type="text" x-model="title" required class="ui-input mt-1">
                        </div>

                        <div class="grid gap-3 sm:grid-cols-2">
                            <div>
                                <label class="ui-label">Alamat Link (Slug)</label>
                                <input name="slug" type="text" value="{{ old('slug', $invitation->slug) }}" required class="ui-input mt-1">
                            </div>
                            <div>
                                <label class="ui-label">Tanggal Acara</label>
                                <input name="event_date" type="date" x-model="eventDate" class="ui-input mt-1">
                            </div>
                        </div>

                        <div>
                            <label class="ui-label">Pilih Tema (Langsung Berubah di Pratinjau)</label>
                            <div class="mt-2 grid grid-cols-2 gap-2.5">
                                @foreach ($themes as $theme)
                                    <label class="{{ $theme->style_token }} flex cursor-pointer items-center justify-between gap-2 rounded-xl p-3 text-xs transition" :class="themeId === '{{ $theme->id }}' ? 'bg-crimson-50 ring-2 ring-crimson-700' : 'bg-cream-200/70'">
                                        <div class="flex items-center gap-2 min-w-0">
                                            <input type="radio" name="theme_id" value="{{ $theme->id }}" x-model="themeId">
                                            <div class="truncate">
                                                <div class="font-semibold text-cocoa-900">{{ $theme->name }}</div>
                                                <div class="text-[10px] text-cocoa-500">Tier {{ ucfirst($theme->tier_level) }}</div>
                                            </div>
                                        </div>
                                        <span class="h-4 w-4 shrink-0 rounded-full inv-accent-btn"></span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <div>
                            <label class="ui-label">Foto Sampul Utama (JPG/PNG/WebP maks 4MB)</label>
                            <input name="cover_image" type="file" accept="image/*" x-on:change="previewCoverFile($event)" class="mt-1.5 block w-full text-xs">
                        </div>

                        <div class="space-y-2">
                            <label class="ui-label">Musik Latar dari Koleksi</label>
                            <select name="music_track_id" class="ui-input">
                                <option value="">Tanpa musik</option>
                                @foreach ($musicTracks as $track)
                                    <option value="{{ $track->id }}" {{ (int) old('music_track_id', $invitation->music_track_id) === $track->id ? 'selected' : '' }}>
                                        {{ $track->title }} — {{ $track->artist }}
                                    </option>
                                @endforeach
                            </select>
                            @if ($musicTracks->isNotEmpty())
                                <div class="space-y-2 rounded-xl bg-cream-200/60 p-3 dark:bg-cocoa-900/60">
                                    <div class="text-[11px] font-medium text-cocoa-600 dark:text-cocoa-300">Coba dengar koleksi lagu:</div>
                                    @foreach ($musicTracks->take(5) as $track)
                                        <div class="text-xs">
                                            <div class="font-medium">{{ $track->title }} · {{ $track->artist }}</div>
                                            <audio controls preload="none" class="mt-1 h-8 w-full">
                                                <source src="{{ asset('storage/'.$track->file_path) }}">
                                            </audio>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>

                        <div>
                            <label class="ui-label">Unggah Musik Sendiri (Khusus Paket Musik Custom)</label>
                            <input name="custom_music" type="file" accept="audio/*" class="mt-1.5 block w-full text-xs">
                            @if ($invitation->custom_music_path)
                                <label class="mt-2 flex items-center gap-2 text-xs text-red-600">
                                    <input type="checkbox" name="remove_custom_music" value="1">
                                    <span>Hapus musik custom yang sedang terpasang</span>
                                </label>
                            @endif
                        </div>

                        <x-ui.button type="submit" class="w-full sm:w-auto">Simpan Tema &amp; Pengaturan</x-ui.button>
                    </form>
                </div>

                <div x-show="tab === 'jadwal'" x-cloak class="space-y-4">
                    <form method="POST" action="{{ route('customer.invitations.events.store', $invitation) }}" class="ui-card space-y-3 p-5">
                        @csrf
                        <h2 class="text-sm font-semibold">Tambah Sesi Acara &amp; Peta</h2>
                        <input name="name" type="text" required placeholder="Akad Nikah / Resepsi" class="ui-input">
                        <div class="grid gap-3 sm:grid-cols-3">
                            <input name="event_date" type="date" required class="ui-input text-xs">
                            <input name="start_time" type="time" required class="ui-input text-xs">
                            <input name="end_time" type="time" class="ui-input text-xs">
                        </div>
                        <input name="venue_name" type="text" required placeholder="Nama Tempat / Gedung" class="ui-input">
                        <textarea name="venue_address" rows="2" required placeholder="Alamat lengkap lokasi" class="ui-input"></textarea>
                        <input name="map_url" type="url" placeholder="Tempel link Google Maps (koordinat peta otomatis dibaca)" class="ui-input text-xs">
                        <div class="grid gap-3 sm:grid-cols-2">
                            <input name="latitude" type="text" placeholder="Latitude opsional (mis. -6.8794)" class="ui-input text-xs tabular-nums">
                            <input name="longitude" type="text" placeholder="Longitude opsional (mis. 107.6048)" class="ui-input text-xs tabular-nums">
                        </div>
                        <x-ui.button type="submit" class="w-full">Tambah Jadwal</x-ui.button>
                    </form>

                    @foreach ($invitation->events as $event)
                        <div class="ui-card flex items-start justify-between gap-4 p-4 text-sm">
                            <div>
                                <div class="font-semibold">{{ $event->name }}</div>
                                <div class="mt-0.5 text-xs text-cocoa-500">{{ $event->event_date->format('d M Y') }} · {{ substr($event->start_time, 0, 5) }} {{ $event->end_time ? '- '.substr($event->end_time, 0, 5) : 'selesai' }}</div>
                                <div class="mt-1.5 text-xs font-medium">{{ $event->venue_name }}</div>
                                <div class="text-xs text-cocoa-500">{{ $event->venue_address }}</div>
                                @if ($event->latitude && $event->longitude)
                                    <div class="mt-1 text-[11px] text-crimson-700">Peta interaktif aktif ({{ $event->latitude }}, {{ $event->longitude }})</div>
                                @endif
                            </div>
                            <form method="POST" action="{{ route('customer.invitations.events.destroy', [$invitation, $event]) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs text-red-600 hover:underline">Hapus</button>
                            </form>
                        </div>
                    @endforeach
                </div>

                <div x-show="tab === 'galeri'" x-cloak class="space-y-4">
                    <form method="POST" action="{{ route('customer.invitations.galleries.store', $invitation) }}" enctype="multipart/form-data" class="ui-card space-y-3 p-5">
                        @csrf
                        <h2 class="text-sm font-semibold">Unggah Foto Galeri</h2>
                        <input name="photo" type="file" accept="image/*" required class="block w-full text-xs">
                        <input name="caption" type="text" placeholder="Keterangan singkat (opsional)" class="ui-input">
                        <x-ui.button type="submit" class="w-full">Unggah Foto</x-ui.button>
                    </form>

                    <div class="grid grid-cols-2 gap-3">
                        @foreach ($invitation->galleries as $photo)
                            <div class="ui-card overflow-hidden">
                                <img src="{{ asset('storage/'.$photo->image_path) }}" alt="{{ $photo->caption ?? 'Galeri' }}" class="h-36 w-full object-cover">
                                <div class="flex items-center justify-between px-3 py-2 text-xs">
                                    <span class="truncate text-cocoa-600">{{ $photo->caption ?: 'Foto' }}</span>
                                    <form method="POST" action="{{ route('customer.invitations.galleries.destroy', [$invitation, $photo]) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div x-show="tab === 'hadiah'" x-cloak class="space-y-4">
                    <form method="POST" action="{{ route('customer.invitations.gifts.store', $invitation) }}" enctype="multipart/form-data" class="ui-card space-y-3 p-5">
                        @csrf
                        <h2 class="text-sm font-semibold">Tambah Amplop Digital / Donasi / Kado</h2>
                        <select name="type" class="ui-input">
                            <option value="bank">Transfer Bank</option>
                            <option value="ewallet">E-Wallet</option>
                            <option value="qris">QRIS Pribadi</option>
                            <option value="address">Alamat Kirim Kado</option>
                        </select>
                        <input name="provider_name" type="text" required placeholder="BCA / Mandiri / GoPay / QRIS / Alamat Rumah" class="ui-input">
                        <input name="account_number" type="text" required placeholder="Nomor rekening / nomor HP / alamat" class="ui-input">
                        <input name="account_holder" type="text" required placeholder="Nama penerima" class="ui-input">
                        <div>
                            <label class="ui-label">Gambar QRIS Pribadi (Opsional)</label>
                            <input name="qris_image" type="file" accept="image/*" class="mt-1 block w-full text-xs">
                        </div>
                        <x-ui.button type="submit" class="w-full">Simpan Tanda Kasih</x-ui.button>
                    </form>

                    @foreach ($invitation->gifts as $gift)
                        <div class="ui-card flex items-center justify-between gap-3 p-4 text-sm">
                            <div>
                                <div class="text-[11px] font-medium uppercase text-cocoa-500">{{ $gift->type }} · {{ $gift->provider_name }}</div>
                                <div class="mt-0.5 font-semibold tabular-nums">{{ $gift->account_number }}</div>
                                <div class="text-xs text-cocoa-500">a.n. {{ $gift->account_holder }}</div>
                            </div>
                            <form method="POST" action="{{ route('customer.invitations.gifts.destroy', [$invitation, $gift]) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs text-red-600 hover:underline">Hapus</button>
                            </form>
                        </div>
                    @endforeach
                </div>
            </div>

            <div :class="mobilePane === 'preview' ? 'block' : 'hidden lg:block'" class="mx-auto w-full max-w-[360px] lg:sticky lg:top-6 lg:col-span-6">
                <div class="mb-2.5 flex items-center justify-between px-1 text-xs text-cocoa-500">
                    <span>Pratinjau Langsung (Klik bagian untuk edit)</span>
                    <span class="font-medium text-crimson-700" x-text="currentTheme().name"></span>
                </div>

                <div class="phone-frame overflow-hidden">
                    <div :class="currentTheme().style_token" class="inv-canvas max-h-[680px] overflow-y-auto no-scrollbar">
                        <template x-for="sec in sortedSections()" :key="sec.id">
                            <div
                                x-show="sec.is_enabled"
                                x-on:click="selectBlock(sec.id, sec.section_key === 'events' ? 'jadwal' : (sec.section_key === 'gallery' ? 'galeri' : (sec.section_key === 'gifts' ? 'hadiah' : 'konten')))"
                                :class="selectedSectionId === String(sec.id) ? 'ring-2 ring-inset ring-crimson-600' : 'hover:opacity-95'"
                                class="cursor-pointer transition"
                            >
                                <template x-if="sec.section_key === 'cover'">
                                    <div class="relative aspect-[9/13] overflow-hidden">
                                        <img :src="activeCover()" alt="Sampul undangan" class="h-full w-full object-cover">
                                        <div class="inv-cover-scrim absolute inset-0 flex flex-col justify-between p-6 text-center text-white">
                                            <div class="flex flex-col items-center">
                                                <span x-show="currentTheme().ribbon_variant === 'bookmark'" class="ribbon-bookmark-flag -mt-6 mb-2 h-10 w-6"></span>
                                                <span class="text-[10px] uppercase tracking-[0.2em] text-cream-200">{{ $invitation->eventType->name }}</span>
                                            </div>
                                            <div>
                                                <div class="text-2xl font-semibold" x-text="sec.heading || title"></div>
                                                <div class="mt-1 text-xs text-cream-200" x-text="sec.subheading || eventDate"></div>
                                                <div class="mt-3 rounded-xl bg-white/95 px-4 py-2.5 text-cocoa-900">
                                                    <div class="text-[10px] text-cocoa-500">Kepada Yth.</div>
                                                    <div class="text-xs font-semibold">Nama Tamu</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </template>

                                <template x-if="sec.section_key === 'hosts'">
                                    <div class="p-5">
                                        <div :class="elevationClass()" class="inv-surface rounded-2xl p-5 text-center">
                                            <div class="inv-accent-text text-[11px] font-medium uppercase tracking-wider" x-text="sec.title"></div>
                                            <p x-show="sec.body" class="inv-muted mt-2 text-xs" x-text="sec.body"></p>
                                            <div class="mt-4 space-y-2">
                                                <div class="text-lg font-semibold" x-text="sec.primary_name || 'Nama Mempelai 1'"></div>
                                                <div x-show="sec.primary_detail" class="inv-muted text-[11px]" x-text="sec.primary_detail"></div>
                                                <div x-show="sec.secondary_name" class="inv-accent-text text-sm">&amp;</div>
                                                <div x-show="sec.secondary_name" class="text-lg font-semibold" x-text="sec.secondary_name"></div>
                                                <div x-show="sec.secondary_detail" class="inv-muted text-[11px]" x-text="sec.secondary_detail"></div>
                                            </div>
                                        </div>
                                    </div>
                                </template>

                                <template x-if="sec.section_key === 'quote' || sec.section_key === 'story' || sec.section_key === 'closing'">
                                    <div class="px-5 py-3">
                                        <div :class="elevationClass()" class="inv-surface rounded-2xl p-5 text-center">
                                            <div class="inv-accent-text text-[11px] font-medium uppercase tracking-wider" x-text="sec.title"></div>
                                            <div x-show="sec.heading" class="mt-1 text-base font-semibold" x-text="sec.heading"></div>
                                            <p class="inv-muted mt-2 text-xs leading-relaxed" x-text="sec.body || 'Klik untuk mengisi teks bagian ini.'"></p>
                                            <div x-show="sec.subheading" class="inv-accent-text mt-2 text-[11px]" x-text="sec.subheading"></div>
                                        </div>
                                    </div>
                                </template>

                                <template x-if="sec.section_key === 'events'">
                                    <div class="px-5 py-3">
                                        <div :class="elevationClass()" class="inv-surface rounded-2xl p-5 text-center">
                                            <div class="inv-accent-text text-[11px] font-medium uppercase tracking-wider" x-text="sec.title"></div>
                                            <div class="mt-2 text-xs inv-muted">{{ $invitation->events->count() > 0 ? $invitation->events->count().' jadwal acara & peta siap tampil' : 'Klik untuk menambah jadwal & peta lokasi' }}</div>
                                        </div>
                                    </div>
                                </template>

                                <template x-if="sec.section_key === 'gallery'">
                                    <div class="px-5 py-3">
                                        <div :class="elevationClass()" class="inv-surface rounded-2xl p-5 text-center">
                                            <div class="inv-accent-text text-[11px] font-medium uppercase tracking-wider" x-text="sec.title"></div>
                                            <div class="mt-2 text-xs inv-muted">{{ $invitation->galleries->count() > 0 ? $invitation->galleries->count().' foto galeri terpasang' : 'Klik untuk mengunggah foto galeri' }}</div>
                                        </div>
                                    </div>
                                </template>

                                <template x-if="sec.section_key === 'gifts'">
                                    <div class="px-5 py-3">
                                        <div :class="elevationClass()" class="inv-surface rounded-2xl p-5 text-center">
                                            <div class="inv-accent-text text-[11px] font-medium uppercase tracking-wider" x-text="sec.title"></div>
                                            <div class="mt-2 text-xs inv-muted">{{ $invitation->gifts->count() > 0 ? $invitation->gifts->count().' rekening / QRIS tanda kasih terpasang' : 'Klik untuk menambah rekening / QRIS' }}</div>
                                        </div>
                                    </div>
                                </template>

                                <template x-if="sec.section_key === 'rsvp'">
                                    <div class="px-5 py-3 pb-6">
                                        <div :class="elevationClass()" class="inv-surface rounded-2xl p-5 text-center">
                                            <div class="inv-accent-text text-[11px] font-medium uppercase tracking-wider" x-text="sec.title"></div>
                                            <div class="mt-2 text-xs inv-muted">Form konfirmasi kehadiran, buku ucapan &amp; reaksi emoji</div>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.dashboard>
