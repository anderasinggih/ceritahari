@php
    $themeMap = $themes->mapWithKeys(fn ($t) => [
        (string) $t->id => [
            'name' => $t->name,
            'style_token' => $t->style_token,
            'layout_style' => $t->layout_style ?? 'editorial',
            'ribbon_variant' => $t->ribbon_variant ?? 'none',
            'cover_layout' => $t->cover_layout ?? 'full_bleed',
            'card_elevation' => $t->card_elevation ?? 'soft',
            'preview_image' => $t->preview_image_path
                ? (str_starts_with($t->preview_image_path, 'images/') ? asset($t->preview_image_path) : asset('storage/'.$t->preview_image_path))
                : asset('images/demo/wedding-crimson.jpg'),
        ],
    ]);

    $coverPreview = $invitation->cover_image_path
        ? asset('storage/'.$invitation->cover_image_path)
        : ($themeMap[(string) $invitation->theme_id]['preview_image'] ?? asset('images/demo/wedding-crimson.jpg'));

    $coverVideoPreview = $invitation->cover_video_path
        ? asset('storage/'.$invitation->cover_video_path)
        : '';

    $sectionsState = $invitation->sections->mapWithKeys(function ($sec) {
        $c = $sec->content_json ?? [];

        return [
            $sec->section_key => [
                'id' => $sec->id,
                'section_key' => $sec->section_key,
                'title' => $sec->title,
                'sort_order' => $sec->sort_order,
                'is_enabled' => (bool) $sec->is_enabled,
                'heading' => (string) ($c['heading'] ?? ''),
                'subheading' => (string) ($c['subheading'] ?? ''),
                'body' => (string) ($c['body'] ?? ''),
                'primary_name' => (string) ($c['primary_name'] ?? ''),
                'primary_detail' => (string) ($c['primary_detail'] ?? ''),
                'secondary_name' => (string) ($c['secondary_name'] ?? ''),
                'secondary_detail' => (string) ($c['secondary_detail'] ?? ''),
            ],
        ];
    });
@endphp
<x-layouts.dashboard :title="'Kanvas Langsung | '.$invitation->title" :siteName="$siteName" area="customer">
    <div
        x-data="{
            drawer: 'none',
            saving: false,
            dirty: false,
            saveNotice: '',
            saveError: '',
            title: @js(old('title', $invitation->title)),
            themeId: @js((string) old('theme_id', $invitation->theme_id)),
            eventDate: @js(old('event_date', $invitation->event_date?->format('Y-m-d') ?? '')),
            musicTrackId: @js((string) old('music_track_id', $invitation->music_track_id ?? '')),
            coverPreview: @js($coverPreview),
            coverVideoPreview: @js($coverVideoPreview),
            themes: @js($themeMap),
            sections: @js($sectionsState),
            playingTrackId: '',
            currentTheme() {
                return this.themes[this.themeId] || Object.values(this.themes)[0];
            },
            updateField(key, field, event) {
                if (!this.sections[key]) return;
                this.sections[key][field] = event.target.innerText.trim();
                if (key === 'cover' && field === 'heading' && this.sections[key][field] !== '') {
                    this.title = this.sections[key][field];
                }
                this.dirty = true;
                this.saveNotice = '';
            },
            toggleSection(key) {
                if (!this.sections[key]) return;
                this.sections[key].is_enabled = !this.sections[key].is_enabled;
                this.dirty = true;
            },
            previewTrack(trackId, url) {
                const audio = this.$refs.trackPreview;
                if (!audio) return;
                if (this.playingTrackId === trackId) {
                    audio.pause();
                    this.playingTrackId = '';
                    return;
                }
                audio.src = url;
                audio.play().then(() => { this.playingTrackId = trackId; }).catch(() => {});
            },
            async saveCanvas() {
                if (this.saving) return;
                this.saving = true;
                this.saveError = '';
                this.saveNotice = '';
                const payloadSections = {};
                Object.values(this.sections).forEach((sec) => {
                    payloadSections[sec.id] = {
                        title: sec.title,
                        sort_order: sec.sort_order,
                        is_enabled: sec.is_enabled ? 1 : 0,
                        heading: sec.heading,
                        subheading: sec.subheading,
                        body: sec.body,
                        primary_name: sec.primary_name,
                        primary_detail: sec.primary_detail,
                        secondary_name: sec.secondary_name,
                        secondary_detail: sec.secondary_detail,
                    };
                });
                try {
                    const res = await fetch(@js(route('customer.invitations.inline-save', $invitation)), {
                        method: 'PUT',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                        },
                        body: JSON.stringify({
                            title: this.title,
                            theme_id: Number(this.themeId),
                            event_date: this.eventDate || null,
                            music_track_id: this.musicTrackId ? Number(this.musicTrackId) : null,
                            sections: payloadSections,
                        }),
                    });
                    const data = await res.json();
                    if (!res.ok) {
                        this.saveError = data.message || 'Gagal menyimpan perubahan.';
                        return;
                    }
                    this.dirty = false;
                    this.saveNotice = 'Tersimpan pukul ' + data.saved_at;
                } catch {
                    this.saveError = 'Koneksi terputus saat menyimpan.';
                } finally {
                    this.saving = false;
                }
            }
        }"
        class="space-y-5"
    >
        <audio x-ref="trackPreview" class="hidden"></audio>

        <div class="ui-card flex flex-wrap items-center justify-between gap-3 px-4 py-3.5 sm:px-5">
            <div class="flex flex-wrap items-center gap-2">
                <span class="rounded-full bg-crimson-50 px-2.5 py-1 text-[11px] font-medium text-crimson-700 dark:bg-crimson-900/30 dark:text-crimson-200">1. Ketuk teks di HP untuk ubah</span>
                <span class="rounded-full bg-crimson-50 px-2.5 py-1 text-[11px] font-medium text-crimson-700 dark:bg-crimson-900/30 dark:text-crimson-200">2. Klik Simpan</span>
                <span x-show="dirty" x-cloak class="rounded-full bg-amber-100 px-2.5 py-0.5 text-[11px] font-medium text-amber-900">Belum disimpan</span>
                <span x-show="saveNotice !== ''" x-cloak x-text="saveNotice" class="rounded-full bg-emerald-100 px-2.5 py-0.5 text-[11px] font-medium text-emerald-900"></span>
                <span x-show="saveError !== ''" x-cloak x-text="saveError" class="rounded-full bg-red-100 px-2.5 py-0.5 text-[11px] font-medium text-red-900"></span>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <select x-model="themeId" x-on:change="dirty = true" aria-label="Pilih tema" class="ui-input w-36 py-1.5 text-xs">
                    @foreach ($themes as $theme)
                        <option value="{{ $theme->id }}">{{ $theme->name }}</option>
                    @endforeach
                </select>
                <x-ui.button size="sm" x-on:click="saveCanvas()" x-bind:disabled="saving">
                    <span x-text="saving ? 'Menyimpan...' : 'Simpan'"></span>
                </x-ui.button>
                <x-ui.button variant="secondary" size="sm" x-on:click="drawer = (drawer === 'settings' ? 'none' : 'settings')">
                    Media
                </x-ui.button>
                <x-ui.button variant="secondary" size="sm" x-on:click="drawer = (drawer === 'sections' ? 'none' : 'sections')">
                    Blok
                </x-ui.button>
                <x-ui.button variant="secondary" size="sm" :href="route('customer.invitations.preview', $invitation)" target="_blank">
                    Pratinjau
                </x-ui.button>
                <x-ui.button variant="secondary" size="sm" :href="route('customer.guests.index', $invitation)">
                    Tamu
                </x-ui.button>
                @if ($invitation->status !== 'active')
                    <x-ui.button size="sm" :href="route('customer.orders.create', $invitation)">
                        Aktifkan
                    </x-ui.button>
                @endif
            </div>
        </div>

        <div class="grid gap-6 lg:grid-cols-12 lg:items-start">
            <div :class="drawer === 'none' ? 'lg:col-span-12' : 'lg:col-span-7'" class="flex flex-col items-center">
                <div class="w-full max-w-[400px] sm:phone-frame sm:overflow-hidden">
                    <div :class="currentTheme().style_token" class="inv-canvas max-h-[80vh] overflow-y-auto no-scrollbar rounded-2xl shadow-2xl sm:rounded-none sm:shadow-none">
                        <section class="relative flex min-h-[540px] flex-col justify-between overflow-hidden text-white">
                            <template x-if="coverVideoPreview !== ''">
                                <video autoplay muted loop playsinline class="absolute inset-0 h-full w-full object-cover">
                                    <source :src="coverVideoPreview">
                                </video>
                            </template>
                            <template x-if="coverVideoPreview === ''">
                                <img :src="coverPreview" alt="Sampul" class="absolute inset-0 h-full w-full object-cover">
                            </template>
                            <div class="inv-cover-scrim absolute inset-0"></div>

                            <div class="relative z-10 flex min-h-[540px] flex-col justify-between p-6 text-center">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="rounded-full bg-black/35 px-3 py-1 text-xs font-medium">{{ $invitation->eventType->name }}</span>
                                    <button type="button" x-on:click="drawer = 'settings'" class="rounded-full bg-white/90 px-3 py-1 text-[11px] font-semibold text-cocoa-900 shadow-sm hover:bg-white">
                                        Ganti Foto / Video
                                    </button>
                                </div>

                                <div class="space-y-3 pb-2">
                                    <h1
                                        contenteditable="true"
                                        x-on:blur="updateField('cover', 'heading', $event)"
                                        x-text="sections.cover?.heading || title"
                                        class="figma-editable text-3xl font-semibold leading-tight tracking-tight"
                                    ></h1>
                                    <p
                                        contenteditable="true"
                                        x-on:blur="updateField('cover', 'subheading', $event)"
                                        x-text="sections.cover?.subheading || 'Ketuk untuk isi tanggal atau subjudul'"
                                        class="figma-editable text-sm text-cream-200"
                                    ></p>
                                    <p
                                        contenteditable="true"
                                        x-on:blur="updateField('cover', 'body', $event)"
                                        x-text="sections.cover?.body || 'Ketuk untuk menulis kata sambutan sampul'"
                                        class="figma-editable mx-auto max-w-xs text-xs leading-relaxed text-cream-200"
                                    ></p>
                                    <div class="pt-2">
                                        <span class="inv-accent-btn inline-block rounded-full px-6 py-2.5 text-xs font-semibold">Buka Undangan</span>
                                    </div>
                                </div>
                            </div>
                        </section>

                        <div class="space-y-6 p-5">
                            <section x-show="sections.quote?.is_enabled" class="inv-surface inv-elev-soft rounded-2xl p-6 text-center">
                                <div class="inv-accent-text text-xs font-semibold">Kutipan Pembuka</div>
                                <p
                                    contenteditable="true"
                                    x-on:blur="updateField('quote', 'body', $event)"
                                    x-text="sections.quote?.body || 'Ketuk untuk menulis kutipan atau ayat pembuka'"
                                    class="figma-editable inv-muted mt-3 whitespace-pre-line text-sm leading-relaxed"
                                ></p>
                                <p
                                    contenteditable="true"
                                    x-on:blur="updateField('quote', 'subheading', $event)"
                                    x-text="sections.quote?.subheading || 'Sumber kutipan'"
                                    class="figma-editable inv-accent-text mt-3 text-xs font-semibold"
                                ></p>
                            </section>

                            <section x-show="sections.hosts?.is_enabled" class="inv-surface inv-elev-soft rounded-2xl p-6 text-center">
                                <div class="inv-accent-text text-xs font-semibold">{{ $isCoupleEvent ? 'Mempelai' : 'Tuan Rumah' }}</div>
                                <p
                                    contenteditable="true"
                                    x-on:blur="updateField('hosts', 'body', $event)"
                                    x-text="sections.hosts?.body || 'Ketuk untuk menulis pengantar keluarga'"
                                    class="figma-editable inv-muted mt-2 text-xs leading-relaxed"
                                ></p>

                                <div class="mt-5 space-y-4">
                                    <div>
                                        <div
                                            contenteditable="true"
                                            x-on:blur="updateField('hosts', 'primary_name', $event)"
                                            x-text="sections.hosts?.primary_name || '{{ $isCoupleEvent ? 'Nama Mempelai Pertama' : 'Nama Utama' }}'"
                                            class="figma-editable text-2xl font-semibold tracking-tight"
                                        ></div>
                                        <div
                                            contenteditable="true"
                                            x-on:blur="updateField('hosts', 'primary_detail', $event)"
                                            x-text="sections.hosts?.primary_detail || 'Keterangan orang tua atau detail singkat'"
                                            class="figma-editable inv-muted mt-1 text-xs"
                                        ></div>
                                    </div>

                                    @if ($isCoupleEvent)
                                        <div class="inv-accent-text text-lg font-semibold">&amp;</div>

                                        <div>
                                            <div
                                                contenteditable="true"
                                                x-on:blur="updateField('hosts', 'secondary_name', $event)"
                                                x-text="sections.hosts?.secondary_name || 'Nama Mempelai Kedua'"
                                                class="figma-editable text-2xl font-semibold tracking-tight"
                                            ></div>
                                            <div
                                                contenteditable="true"
                                                x-on:blur="updateField('hosts', 'secondary_detail', $event)"
                                                x-text="sections.hosts?.secondary_detail || 'Putra/Putri dari Bapak ... & Ibu ...'"
                                                class="figma-editable inv-muted mt-1 text-xs"
                                            ></div>
                                        </div>
                                    @endif
                                </div>
                            </section>

                            <section x-show="sections.events?.is_enabled" class="inv-surface inv-elev-soft space-y-4 rounded-2xl p-6">
                                <div class="flex items-center justify-between gap-2">
                                    <div class="inv-accent-text text-xs font-semibold">Jadwal &amp; Peta Merah</div>
                                    <button type="button" x-on:click="drawer = 'events'" class="inv-accent-btn rounded-full px-3 py-1 text-[11px] font-medium">
                                        + Tambah Jadwal
                                    </button>
                                </div>

                                @forelse ($invitation->events as $event)
                                    <div class="rounded-xl inv-tint p-4 text-center">
                                        <div class="text-base font-semibold">{{ $event->name }}</div>
                                        <div class="inv-muted mt-1 text-xs">{{ $event->event_date->format('d M Y') }} pukul {{ substr($event->start_time, 0, 5) }} {{ $event->end_time ? 'sampai '.substr($event->end_time, 0, 5) : 'selesai' }} WIB</div>
                                        <div class="mt-2 text-xs font-medium">{{ $event->venue_name }}</div>
                                        <div class="inv-muted text-[11px]">{{ $event->venue_address }}</div>
                                        <div class="mt-2 flex items-center justify-center gap-3 text-[11px]">
                                            @if ($event->latitude && $event->longitude)
                                                <span class="inv-accent-text font-medium">Pin peta aktif</span>
                                            @endif
                                            <form method="POST" action="{{ route('customer.invitations.events.destroy', [$invitation, $event]) }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                                            </form>
                                        </div>
                                    </div>
                                @empty
                                    <button type="button" x-on:click="drawer = 'events'" class="w-full rounded-xl border border-dashed inv-border py-6 text-xs inv-muted">
                                        Belum ada jadwal. Ketuk di sini untuk menambahkan Akad, Resepsi, dan koordinat peta.
                                    </button>
                                @endforelse
                            </section>

                            <section x-show="sections.story?.is_enabled" class="inv-surface inv-elev-soft rounded-2xl p-6 text-center">
                                <div class="inv-accent-text text-xs font-semibold">Cerita Singkat</div>
                                <h3
                                    contenteditable="true"
                                    x-on:blur="updateField('story', 'heading', $event)"
                                    x-text="sections.story?.heading || 'Judul Cerita'"
                                    class="figma-editable mt-2 text-lg font-semibold"
                                ></h3>
                                <p
                                    contenteditable="true"
                                    x-on:blur="updateField('story', 'body', $event)"
                                    x-text="sections.story?.body || 'Ketuk untuk menceritakan kisah pertemuan Anda'"
                                    class="figma-editable inv-muted mt-2 whitespace-pre-line text-xs leading-relaxed"
                                ></p>
                            </section>

                            <section x-show="sections.gallery?.is_enabled" class="inv-surface inv-elev-soft space-y-4 rounded-2xl p-6">
                                <div class="flex items-center justify-between gap-2">
                                    <div class="inv-accent-text text-xs font-semibold">Galeri Foto ({{ $invitation->galleries->count() }})</div>
                                    <button type="button" x-on:click="drawer = 'gallery'" class="inv-accent-btn rounded-full px-3 py-1 text-[11px] font-medium">
                                        + Unggah Foto
                                    </button>
                                </div>

                                @if ($invitation->galleries->isNotEmpty())
                                    <div class="grid grid-cols-2 gap-2.5">
                                        @foreach ($invitation->galleries as $photo)
                                            <div class="group relative overflow-hidden rounded-xl">
                                                <img src="{{ asset('storage/'.$photo->image_path) }}" alt="{{ $photo->caption }}" class="h-32 w-full object-cover">
                                                <form method="POST" action="{{ route('customer.invitations.galleries.destroy', [$invitation, $photo]) }}" class="absolute top-1.5 right-1.5">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="rounded-md bg-black/70 px-2 py-0.5 text-[10px] text-white">Hapus</button>
                                                </form>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <button type="button" x-on:click="drawer = 'gallery'" class="w-full rounded-xl border border-dashed inv-border py-6 text-xs inv-muted">
                                        Belum ada foto galeri. Ketuk untuk unggah foto pertama.
                                    </button>
                                @endif
                            </section>

                            <section x-show="sections.gifts?.is_enabled" class="inv-surface inv-elev-soft space-y-4 rounded-2xl p-6">
                                <div class="flex items-center justify-between gap-2">
                                    <div class="inv-accent-text text-xs font-semibold">Tanda Kasih &amp; QRIS</div>
                                    <button type="button" x-on:click="drawer = 'gifts'" class="inv-accent-btn rounded-full px-3 py-1 text-[11px] font-medium">
                                        + Tambah Rekening
                                    </button>
                                </div>
                                <p
                                    contenteditable="true"
                                    x-on:blur="updateField('gifts', 'body', $event)"
                                    x-text="sections.gifts?.body || 'Ketuk untuk menulis pesan tanda kasih'"
                                    class="figma-editable inv-muted text-xs leading-relaxed"
                                ></p>

                                @forelse ($invitation->gifts as $gift)
                                    <div class="flex items-center justify-between gap-2 rounded-xl inv-tint px-3.5 py-3 text-xs">
                                        <div>
                                            <div class="font-semibold">{{ $gift->provider_name }} ({{ $gift->account_number }})</div>
                                            <div class="inv-muted">a.n. {{ $gift->account_holder }}</div>
                                        </div>
                                        <form method="POST" action="{{ route('customer.invitations.gifts.destroy', [$invitation, $gift]) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                                        </form>
                                    </div>
                                @empty
                                    <button type="button" x-on:click="drawer = 'gifts'" class="w-full rounded-xl border border-dashed inv-border py-5 text-xs inv-muted">
                                        Ketuk untuk menambah rekening bank, e-wallet, atau gambar QRIS.
                                    </button>
                                @endforelse
                            </section>

                            <section x-show="sections.closing?.is_enabled" class="inv-surface inv-elev-soft rounded-2xl p-6 text-center">
                                <div class="inv-accent-text text-xs font-semibold">Penutup</div>
                                <h3
                                    contenteditable="true"
                                    x-on:blur="updateField('closing', 'heading', $event)"
                                    x-text="sections.closing?.heading || 'Terima Kasih'"
                                    class="figma-editable mt-2 text-xl font-semibold"
                                ></h3>
                                <p
                                    contenteditable="true"
                                    x-on:blur="updateField('closing', 'body', $event)"
                                    x-text="sections.closing?.body || 'Ketuk untuk menulis salam penutup'"
                                    class="figma-editable inv-muted mt-2 whitespace-pre-line text-xs leading-relaxed"
                                ></p>
                            </section>
                        </div>
                    </div>
                </div>
            </div>

            <div x-show="drawer !== 'none'" x-cloak class="ui-card space-y-5 p-6 lg:sticky lg:top-6 lg:col-span-5">
                <div class="flex items-center justify-between border-b border-cream-300 pb-3 dark:border-cocoa-800">
                    <h2 class="text-sm font-semibold" x-text="drawer === 'settings' ? 'Media, Video & Musik' : (drawer === 'events' ? 'Tambah Jadwal & Peta' : (drawer === 'gallery' ? 'Unggah Foto Galeri' : (drawer === 'gifts' ? 'Tambah Amplop Digital & QRIS' : 'Atur Blok Halaman')))"></h2>
                    <button type="button" x-on:click="drawer = 'none'" class="text-xs font-medium text-cocoa-500 hover:text-cocoa-900">Tutup</button>
                </div>

                <form x-show="drawer === 'settings'" method="POST" action="{{ route('customer.invitations.update', $invitation) }}" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="title" :value="title">
                    <input type="hidden" name="theme_id" :value="themeId">

                    <div class="grid gap-3 sm:grid-cols-2">
                        <div>
                            <label class="ui-label">Slug Link Undangan</label>
                            <input name="slug" type="text" value="{{ old('slug', $invitation->slug) }}" required class="ui-input mt-1 text-xs">
                        </div>
                        <div>
                            <label class="ui-label">Tanggal Utama Acara</label>
                            <input name="event_date" type="date" x-model="eventDate" class="ui-input mt-1 text-xs">
                        </div>
                    </div>

                    <div>
                        <label class="ui-label">Foto Sampul Utama (Otomatis Crop &amp; Kompres)</label>
                        <div class="mt-1.5">
                            <x-ui.image-cropper name="cover_image" aspect="3:4" />
                        </div>
                    </div>

                    <div class="rounded-xl bg-cream-200/70 p-4 dark:bg-cocoa-900/60">
                        <label class="ui-label">Video Sampul Looping (MP4/WebM maks 20MB)</label>
                        @if ($invitation->package === null || $invitation->package->allow_cover_video)
                            <input name="cover_video" type="file" accept="video/mp4,video/webm" class="ui-file mt-1.5">
                            <p class="mt-1.5 text-[11px] text-cocoa-500">Video diputar otomatis tanpa suara di layar pembuka undangan.</p>
                            @if ($invitation->cover_video_path)
                                <label class="mt-2 flex items-center gap-2 text-xs text-red-600">
                                    <input type="checkbox" name="remove_cover_video" value="1">
                                    <span>Hapus video sampul saat ini</span>
                                </label>
                            @endif
                        @else
                            <p class="mt-1 text-xs text-cocoa-500">Fitur video sampul tersedia di paket yang mendukung video looping.</p>
                        @endif
                    </div>

                    <div class="space-y-3 rounded-xl bg-cream-200/70 p-4 dark:bg-cocoa-900/60">
                        <div>
                            <label class="ui-label">Musik dari YouTube (Audio Saja, Video Tersembunyi)</label>
                            <input name="youtube_music_url" type="url" value="{{ old('youtube_music_url', $invitation->youtube_music_url) }}" placeholder="https://youtu.be/... atau https://www.youtube.com/watch?v=..." class="ui-input mt-1.5 text-xs">
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="ui-label">Mulai di Menit ke</label>
                                <input name="youtube_start_minutes" type="number" min="0" max="600" value="{{ old('youtube_start_minutes', $youtubeStartParts['minutes']) }}" class="ui-input mt-1 text-xs tabular-nums">
                            </div>
                            <div>
                                <label class="ui-label">Detik ke</label>
                                <input name="youtube_start_seconds" type="number" min="0" max="59" value="{{ old('youtube_start_seconds', $youtubeStartParts['seconds']) }}" class="ui-input mt-1 text-xs tabular-nums">
                            </div>
                        </div>
                        <p class="text-[11px] text-cocoa-500">Hanya suaranya yang diputar saat tamu membuka undangan; video YouTube tidak ditampilkan.</p>
                    </div>

                    <div>
                        <label class="ui-label">Atau Pilih Musik Latar Koleksi</label>
                        <select name="music_track_id" x-model="musicTrackId" class="ui-input mt-1 text-xs">
                            <option value="">Tanpa musik koleksi</option>
                            @foreach ($musicTracks as $track)
                                <option value="{{ $track->id }}">{{ $track->title }} ({{ $track->artist }})</option>
                            @endforeach
                        </select>
                        @if ($musicTracks->isNotEmpty())
                            <div class="mt-2 space-y-1.5">
                                @foreach ($musicTracks as $track)
                                    <div class="flex items-center justify-between rounded-lg bg-cream-200/70 px-3 py-2 text-xs dark:bg-cocoa-900/60">
                                        <span class="truncate">{{ $track->title }}</span>
                                        <button type="button" x-on:click="previewTrack('{{ $track->id }}', '{{ asset('storage/'.$track->file_path) }}')" class="font-medium text-crimson-700 hover:underline">
                                            <span x-text="playingTrackId === '{{ $track->id }}' ? 'Jeda' : 'Putar'"></span>
                                        </button>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <div>
                        <label class="ui-label">Atau Unggah Musik Sendiri (MP3/M4A maks 10MB)</label>
                        <input name="custom_music" type="file" accept="audio/*" class="ui-file mt-1.5">
                        @if ($invitation->custom_music_path)
                            <label class="mt-2 flex items-center gap-2 text-xs text-red-600">
                                <input type="checkbox" name="remove_custom_music" value="1">
                                <span>Hapus musik custom saat ini</span>
                            </label>
                        @endif
                    </div>

                    <x-ui.button type="submit" class="w-full">Simpan Media &amp; Pengaturan</x-ui.button>
                </form>

                <form x-show="drawer === 'events'" method="POST" action="{{ route('customer.invitations.events.store', $invitation) }}" class="space-y-3">
                    @csrf
                    <div>
                        <label class="ui-label">Nama Sesi Acara</label>
                        <input name="name" type="text" required placeholder="Akad Nikah / Resepsi" class="ui-input mt-1">
                    </div>
                    <div class="grid gap-3 sm:grid-cols-3">
                        <div>
                            <label class="ui-label">Tanggal</label>
                            <input name="event_date" type="date" required class="ui-input mt-1">
                        </div>
                        <div>
                            <label class="ui-label">Mulai</label>
                            <input name="start_time" type="time" required class="ui-input mt-1">
                        </div>
                        <div>
                            <label class="ui-label">Selesai</label>
                            <input name="end_time" type="time" class="ui-input mt-1">
                        </div>
                    </div>
                    <div>
                        <label class="ui-label">Nama Lokasi / Gedung</label>
                        <input name="venue_name" type="text" required placeholder="Pendopo Ciumbuleuit" class="ui-input mt-1">
                    </div>
                    <div>
                        <label class="ui-label">Alamat Lengkap</label>
                        <textarea name="venue_address" rows="2" required class="ui-input mt-1"></textarea>
                    </div>
                    <div>
                        <label class="ui-label">Link Google Maps</label>
                        <input name="map_url" type="url" placeholder="https://maps.google.com/?q=-6.8794,107.6048" class="ui-input mt-1">
                        <p class="mt-1 text-[11px] text-cocoa-500">Koordinat peta otomatis dibaca dari link Google Maps atau isi manual di bawah.</p>
                    </div>
                    <div class="grid gap-3 sm:grid-cols-2">
                        <div>
                            <label class="ui-label">Latitude (Opsional)</label>
                            <input name="latitude" type="number" step="any" placeholder="-6.879412" class="ui-input mt-1">
                        </div>
                        <div>
                            <label class="ui-label">Longitude (Opsional)</label>
                            <input name="longitude" type="number" step="any" placeholder="107.604891" class="ui-input mt-1">
                        </div>
                    </div>
                    <x-ui.button type="submit" class="w-full">Tambah Jadwal &amp; Peta</x-ui.button>
                </form>

                <form x-show="drawer === 'gallery'" method="POST" action="{{ route('customer.invitations.galleries.store', $invitation) }}" enctype="multipart/form-data" class="space-y-3">
                    @csrf
                    <div>
                        <label class="ui-label">Pilih &amp; Crop Foto Galeri (Otomatis Kompres)</label>
                        <div class="mt-1.5">
                            <x-ui.image-cropper name="photo" aspect="4:5" :required="true" />
                        </div>
                    </div>
                    <div>
                        <label class="ui-label">Keterangan Foto (Opsional)</label>
                        <input name="caption" type="text" placeholder="Momen lamaran" class="ui-input mt-1">
                    </div>
                    <x-ui.button type="submit" class="w-full">Unggah Foto</x-ui.button>
                </form>

                <form x-show="drawer === 'gifts'" method="POST" action="{{ route('customer.invitations.gifts.store', $invitation) }}" enctype="multipart/form-data" class="space-y-3">
                    @csrf
                    <div class="grid gap-3 sm:grid-cols-2">
                        <div>
                            <label class="ui-label">Jenis</label>
                            <select name="type" class="ui-input mt-1">
                                <option value="bank">Rekening Bank</option>
                                <option value="ewallet">Dompet Digital</option>
                                <option value="qris">QRIS Pribadi</option>
                                <option value="address">Alamat Kirim Kado</option>
                            </select>
                        </div>
                        <div>
                            <label class="ui-label">Bank / Penyedia</label>
                            <input name="provider_name" type="text" required placeholder="Bank BCA / GoPay" class="ui-input mt-1">
                        </div>
                    </div>
                    <div>
                        <label class="ui-label">Nomor Rekening / HP / Alamat</label>
                        <input name="account_number" type="text" required class="ui-input mt-1">
                    </div>
                    <div>
                        <label class="ui-label">Atas Nama</label>
                        <input name="account_holder" type="text" required class="ui-input mt-1">
                    </div>
                    <div>
                        <label class="ui-label">Gambar QRIS (Opsional, Otomatis Kompres)</label>
                        <div class="mt-1.5">
                            <x-ui.image-cropper name="qris_image" aspect="1:1" />
                        </div>
                    </div>
                    <x-ui.button type="submit" class="w-full">Simpan Rekening / Kado</x-ui.button>
                </form>

                <div x-show="drawer === 'sections'" class="space-y-3">
                    <p class="text-xs text-cocoa-500">Nyalakan atau matikan halaman tertentu di undangan, lalu klik Simpan Kanvas.</p>
                    <template x-for="sec in Object.values(sections)" :key="sec.section_key">
                        <label class="flex items-center justify-between rounded-xl bg-cream-200/70 px-3.5 py-2.5 text-xs dark:bg-cocoa-900/60">
                            <span class="font-medium" x-text="sec.title"></span>
                            <input type="checkbox" :checked="sec.is_enabled" x-on:change="toggleSection(sec.section_key)">
                        </label>
                    </template>
                    <x-ui.button type="button" x-on:click="saveCanvas()" class="w-full">Simpan Susunan Blok</x-ui.button>
                </div>
            </div>
        </div>
    </div>
</x-layouts.dashboard>
