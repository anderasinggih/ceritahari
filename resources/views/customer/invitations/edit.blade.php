<x-layouts.dashboard :title="'Editor — '.$invitation->title" :siteName="$siteName" area="customer">
    <div x-data="{ tab: 'blok' }" class="space-y-6">
        <div class="flex flex-col gap-3 rounded-xl border border-cream-300 bg-white p-3.5 sm:flex-row sm:flex-wrap sm:items-center sm:justify-between sm:p-4 dark:border-cocoa-800 dark:bg-[#21150f]">
            <div class="no-scrollbar flex gap-2 overflow-x-auto pb-1 text-xs sm:pb-0">
                <button type="button" x-on:click="tab = 'blok'" :class="tab === 'blok' ? 'bg-cocoa-700 text-white dark:bg-cocoa-400 dark:text-cocoa-950' : 'border border-cream-300 text-cocoa-700 dark:border-cocoa-800 dark:text-cream-200'" class="shrink-0 rounded-lg px-3.5 py-2 font-medium">Bagian Undangan</button>
                <button type="button" x-on:click="tab = 'dasar'" :class="tab === 'dasar' ? 'bg-cocoa-700 text-white dark:bg-cocoa-400 dark:text-cocoa-950' : 'border border-cream-300 text-cocoa-700 dark:border-cocoa-800 dark:text-cream-200'" class="shrink-0 rounded-lg px-3.5 py-2 font-medium">Identitas &amp; Tema</button>
                <button type="button" x-on:click="tab = 'jadwal'" :class="tab === 'jadwal' ? 'bg-cocoa-700 text-white dark:bg-cocoa-400 dark:text-cocoa-950' : 'border border-cream-300 text-cocoa-700 dark:border-cocoa-800 dark:text-cream-200'" class="shrink-0 rounded-lg px-3.5 py-2 font-medium">Jadwal ({{ $invitation->events->count() }})</button>
                <button type="button" x-on:click="tab = 'galeri'" :class="tab === 'galeri' ? 'bg-cocoa-700 text-white dark:bg-cocoa-400 dark:text-cocoa-950' : 'border border-cream-300 text-cocoa-700 dark:border-cocoa-800 dark:text-cream-200'" class="shrink-0 rounded-lg px-3.5 py-2 font-medium">Galeri ({{ $invitation->galleries->count() }})</button>
                <button type="button" x-on:click="tab = 'hadiah'" :class="tab === 'hadiah' ? 'bg-cocoa-700 text-white dark:bg-cocoa-400 dark:text-cocoa-950' : 'border border-cream-300 text-cocoa-700 dark:border-cocoa-800 dark:text-cream-200'" class="shrink-0 rounded-lg px-3.5 py-2 font-medium">Tanda Kasih ({{ $invitation->gifts->count() }})</button>
            </div>
            <div class="flex flex-wrap items-center gap-2 text-xs">
                <a href="{{ route('customer.guests.index', $invitation) }}" class="rounded-lg border border-cream-300 px-3 py-2 font-medium text-cocoa-800 dark:border-cocoa-700 dark:text-cream-100">Tamu &amp; RSVP</a>
                <a href="{{ route('customer.invitations.preview', $invitation) }}" target="_blank" class="rounded-lg border border-cream-300 px-3 py-2 font-medium text-cocoa-800 dark:border-cocoa-700 dark:text-cream-100">Pratinjau</a>
                @if (! $invitation->isCurrentlyActive())
                    <a href="{{ route('customer.orders.create', $invitation) }}" class="rounded-lg bg-cocoa-700 px-3.5 py-2 font-medium text-white dark:bg-cocoa-400 dark:text-cocoa-950">Aktifkan Undangan</a>
                @endif
            </div>
        </div>

        <div x-show="tab === 'blok'">
            <form method="POST" action="{{ route('customer.invitations.sections.update', $invitation) }}" class="space-y-4">
                @csrf
                @method('PUT')

                @foreach ($invitation->sections as $section)
                    @php
                        $content = $section->content_json ?? [];
                    @endphp
                    <div class="rounded-xl border border-stone-200 bg-white p-5 dark:border-stone-800 dark:bg-stone-900">
                        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-stone-200 pb-3 dark:border-stone-800">
                            <div class="flex items-center gap-3">
                                <label class="flex items-center gap-2 text-xs font-medium">
                                    <input type="checkbox" name="sections[{{ $section->id }}][is_enabled]" value="1" {{ $section->is_enabled ? 'checked' : '' }}>
                                    <span>Tampilkan</span>
                                </label>
                                <span class="font-mono text-xs text-stone-400">{{ $section->section_key }}</span>
                            </div>
                            <div class="flex items-center gap-2 text-xs">
                                <span class="text-stone-500">Urutan</span>
                                <input type="number" min="1" max="99" name="sections[{{ $section->id }}][sort_order]" value="{{ $section->sort_order }}" class="w-16 rounded border border-stone-300 bg-white px-2 py-1 font-mono text-xs dark:border-stone-700 dark:bg-stone-950">
                            </div>
                        </div>

                        <div class="mt-4 grid gap-3 sm:grid-cols-2">
                            <div>
                                <label class="block text-xs text-stone-500">Label Bagian</label>
                                <input type="text" name="sections[{{ $section->id }}][title]" value="{{ $section->title }}" required class="mt-1 w-full rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm dark:border-stone-700 dark:bg-stone-950">
                            </div>
                            <div>
                                <label class="block text-xs text-stone-500">Judul Tampil</label>
                                <input type="text" name="sections[{{ $section->id }}][heading]" value="{{ $content['heading'] ?? '' }}" class="mt-1 w-full rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm dark:border-stone-700 dark:bg-stone-950">
                            </div>
                        </div>

                        <div class="mt-3">
                            <label class="block text-xs text-stone-500">Subjudul / Tanggal Singkat</label>
                            <input type="text" name="sections[{{ $section->id }}][subheading]" value="{{ $content['subheading'] ?? '' }}" class="mt-1 w-full rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm dark:border-stone-700 dark:bg-stone-950">
                        </div>

                        @if ($section->section_key === 'hosts')
                            <div class="mt-3 grid gap-3 sm:grid-cols-2">
                                <div>
                                    <label class="block text-xs text-stone-500">Nama Pertama (Mempelai 1 / Tuan Rumah)</label>
                                    <input type="text" name="sections[{{ $section->id }}][primary_name]" value="{{ $content['primary_name'] ?? '' }}" class="mt-1 w-full rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm dark:border-stone-700 dark:bg-stone-950">
                                </div>
                                <div>
                                    <label class="block text-xs text-stone-500">Keterangan Orang Tua / Detail 1</label>
                                    <input type="text" name="sections[{{ $section->id }}][primary_detail]" value="{{ $content['primary_detail'] ?? '' }}" class="mt-1 w-full rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm dark:border-stone-700 dark:bg-stone-950">
                                </div>
                                <div>
                                    <label class="block text-xs text-stone-500">Nama Kedua (Opsional)</label>
                                    <input type="text" name="sections[{{ $section->id }}][secondary_name]" value="{{ $content['secondary_name'] ?? '' }}" class="mt-1 w-full rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm dark:border-stone-700 dark:bg-stone-950">
                                </div>
                                <div>
                                    <label class="block text-xs text-stone-500">Keterangan Orang Tua / Detail 2</label>
                                    <input type="text" name="sections[{{ $section->id }}][secondary_detail]" value="{{ $content['secondary_detail'] ?? '' }}" class="mt-1 w-full rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm dark:border-stone-700 dark:bg-stone-950">
                                </div>
                            </div>
                        @endif

                        <div class="mt-3">
                            <label class="block text-xs text-stone-500">Isi Teks / Catatan</label>
                            <textarea rows="3" name="sections[{{ $section->id }}][body]" class="mt-1 w-full rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm dark:border-stone-700 dark:bg-stone-950">{{ $content['body'] ?? '' }}</textarea>
                        </div>
                    </div>
                @endforeach

                <button type="submit" class="rounded-lg bg-stone-900 px-6 py-2.5 text-sm font-medium text-white hover:bg-stone-800 dark:bg-stone-100 dark:text-stone-900">
                    Simpan Susunan Blok
                </button>
            </form>
        </div>

        <div x-show="tab === 'dasar'" x-cloak>
            <form method="POST" action="{{ route('customer.invitations.update', $invitation) }}" enctype="multipart/form-data" class="max-w-2xl space-y-4 rounded-xl border border-stone-200 bg-white p-6 dark:border-stone-800 dark:bg-stone-900">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-xs text-stone-500">Judul Acara</label>
                    <input name="title" type="text" value="{{ old('title', $invitation->title) }}" required class="mt-1 w-full rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm dark:border-stone-700 dark:bg-stone-950">
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="block text-xs text-stone-500">Slug Tautan</label>
                        <input name="slug" type="text" value="{{ old('slug', $invitation->slug) }}" required class="mt-1 w-full rounded-lg border border-stone-300 bg-white px-3 py-2 font-mono text-sm dark:border-stone-700 dark:bg-stone-950">
                    </div>
                    <div>
                        <label class="block text-xs text-stone-500">Tanggal Utama</label>
                        <input name="event_date" type="date" value="{{ old('event_date', $invitation->event_date?->format('Y-m-d')) }}" class="mt-1 w-full rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm dark:border-stone-700 dark:bg-stone-950">
                    </div>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="block text-xs text-stone-500">Tema</label>
                        <select name="theme_id" class="mt-1 w-full rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm dark:border-stone-700 dark:bg-stone-950">
                            @foreach ($themes as $theme)
                                <option value="{{ $theme->id }}" {{ (int) old('theme_id', $invitation->theme_id) === $theme->id ? 'selected' : '' }}>
                                    {{ $theme->name }} (Tier {{ ucfirst($theme->tier_level) }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs text-stone-500">Musik dari Library</label>
                        <select name="music_track_id" class="mt-1 w-full rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm dark:border-stone-700 dark:bg-stone-950">
                            <option value="">Tanpa musik</option>
                            @foreach ($musicTracks as $track)
                                <option value="{{ $track->id }}" {{ (int) old('music_track_id', $invitation->music_track_id) === $track->id ? 'selected' : '' }}>
                                    {{ $track->title }} — {{ $track->artist }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs text-stone-500">Foto Sampul (JPG/PNG/WebP, maks 4MB)</label>
                    <input name="cover_image" type="file" accept="image/*" class="mt-1 block w-full text-xs">
                    @if ($invitation->cover_image_path)
                        <img src="{{ asset('storage/'.$invitation->cover_image_path) }}" alt="Sampul {{ $invitation->title }}" class="mt-3 h-36 rounded-lg border border-stone-200 object-cover dark:border-stone-700">
                    @endif
                </div>

                <div>
                    <label class="block text-xs text-stone-500">Unggah Musik Custom (Opsional, MP3/M4A maks 10MB)</label>
                    <input name="custom_music" type="file" accept="audio/*" class="mt-1 block w-full text-xs">
                    @if ($invitation->custom_music_path)
                        <label class="mt-2 flex items-center gap-2 text-xs text-red-600 dark:text-red-400">
                            <input type="checkbox" name="remove_custom_music" value="1">
                            <span>Hapus musik custom terpasang</span>
                        </label>
                    @endif
                </div>

                <button type="submit" class="rounded-lg bg-stone-900 px-5 py-2.5 text-sm font-medium text-white dark:bg-stone-100 dark:text-stone-900">
                    Simpan Pengaturan Dasar
                </button>
            </form>
        </div>

        <div x-show="tab === 'jadwal'" x-cloak class="grid gap-6 lg:grid-cols-12">
            <div class="space-y-3 lg:col-span-7">
                @forelse ($invitation->events as $event)
                    <div class="flex items-start justify-between gap-4 rounded-xl border border-stone-200 bg-white p-5 dark:border-stone-800 dark:bg-stone-900">
                        <div class="text-sm">
                            <div class="font-semibold">{{ $event->name }}</div>
                            <div class="mt-1 text-xs text-stone-500">{{ $event->event_date->format('d M Y') }} · {{ substr($event->start_time, 0, 5) }} {{ $event->end_time ? '- '.substr($event->end_time, 0, 5) : 'selesai' }}</div>
                            <div class="mt-2 font-medium">{{ $event->venue_name }}</div>
                            <div class="text-xs text-stone-600 dark:text-stone-400">{{ $event->venue_address }}</div>
                        </div>
                        <form method="POST" action="{{ route('customer.invitations.events.destroy', [$invitation, $event]) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs text-red-600 hover:underline dark:text-red-400">Hapus</button>
                        </form>
                    </div>
                @empty
                    <div class="rounded-xl border border-stone-200 bg-white p-8 text-center text-sm text-stone-500 dark:border-stone-800 dark:bg-stone-900">Belum ada jadwal acara ditambahkan.</div>
                @endforelse
            </div>
            <div class="lg:col-span-5">
                <form method="POST" action="{{ route('customer.invitations.events.store', $invitation) }}" class="space-y-3 rounded-xl border border-stone-200 bg-white p-5 dark:border-stone-800 dark:bg-stone-900">
                    @csrf
                    <h2 class="text-sm font-semibold">Tambah Sesi Acara</h2>
                    <input name="name" type="text" required placeholder="Akad Nikah / Resepsi" class="w-full rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm dark:border-stone-700 dark:bg-stone-950">
                    <div class="grid gap-3 sm:grid-cols-3">
                        <input name="event_date" type="date" required class="rounded-lg border border-stone-300 bg-white px-3 py-2 text-xs dark:border-stone-700 dark:bg-stone-950">
                        <input name="start_time" type="time" required class="rounded-lg border border-stone-300 bg-white px-3 py-2 text-xs dark:border-stone-700 dark:bg-stone-950">
                        <input name="end_time" type="time" class="rounded-lg border border-stone-300 bg-white px-3 py-2 text-xs dark:border-stone-700 dark:bg-stone-950">
                    </div>
                    <input name="venue_name" type="text" required placeholder="Nama Tempat / Gedung" class="w-full rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm dark:border-stone-700 dark:bg-stone-950">
                    <textarea name="venue_address" rows="2" required placeholder="Alamat lengkap lokasi" class="w-full rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm dark:border-stone-700 dark:bg-stone-950"></textarea>
                    <input name="map_url" type="url" placeholder="https://maps.google.com/..." class="w-full rounded-lg border border-stone-300 bg-white px-3 py-2 text-xs dark:border-stone-700 dark:bg-stone-950">
                    <button type="submit" class="w-full rounded-lg bg-stone-900 px-4 py-2 text-sm font-medium text-white dark:bg-stone-100 dark:text-stone-900">Tambah Jadwal</button>
                </form>
            </div>
        </div>

        <div x-show="tab === 'galeri'" x-cloak class="grid gap-6 lg:grid-cols-12">
            <div class="grid gap-4 sm:grid-cols-2 lg:col-span-7">
                @forelse ($invitation->galleries as $photo)
                    <div class="overflow-hidden rounded-xl border border-stone-200 bg-white dark:border-stone-800 dark:bg-stone-900">
                        <img src="{{ asset('storage/'.$photo->image_path) }}" alt="{{ $photo->caption ?? 'Foto galeri' }}" class="h-48 w-full object-cover">
                        <div class="flex items-center justify-between px-4 py-2.5 text-xs">
                            <span class="truncate text-stone-600 dark:text-stone-400">{{ $photo->caption ?: 'Tanpa keterangan' }}</span>
                            <form method="POST" action="{{ route('customer.invitations.galleries.destroy', [$invitation, $photo]) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline dark:text-red-400">Hapus</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="col-span-2 rounded-xl border border-stone-200 bg-white p-8 text-center text-sm text-stone-500 dark:border-stone-800 dark:bg-stone-900">Belum ada foto galeri.</div>
                @endforelse
            </div>
            <div class="lg:col-span-5">
                <form method="POST" action="{{ route('customer.invitations.galleries.store', $invitation) }}" enctype="multipart/form-data" class="space-y-3 rounded-xl border border-stone-200 bg-white p-5 dark:border-stone-800 dark:bg-stone-900">
                    @csrf
                    <h2 class="text-sm font-semibold">Unggah Foto Galeri</h2>
                    <input name="photo" type="file" accept="image/*" required class="block w-full text-xs">
                    <input name="caption" type="text" placeholder="Keterangan singkat (opsional)" class="w-full rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm dark:border-stone-700 dark:bg-stone-950">
                    <button type="submit" class="w-full rounded-lg bg-stone-900 px-4 py-2 text-sm font-medium text-white dark:bg-stone-100 dark:text-stone-900">Unggah Foto</button>
                </form>
            </div>
        </div>

        <div x-show="tab === 'hadiah'" x-cloak class="grid gap-6 lg:grid-cols-12">
            <div class="space-y-3 lg:col-span-7">
                @forelse ($invitation->gifts as $gift)
                    <div class="flex items-center justify-between rounded-xl border border-stone-200 bg-white p-5 text-sm dark:border-stone-800 dark:bg-stone-900">
                        <div>
                            <div class="text-xs uppercase tracking-wider text-stone-400">{{ $gift->type }} · {{ $gift->provider_name }}</div>
                            <div class="mt-1 font-mono font-semibold">{{ $gift->account_number }}</div>
                            <div class="text-xs text-stone-500">a.n. {{ $gift->account_holder }}</div>
                        </div>
                        <form method="POST" action="{{ route('customer.invitations.gifts.destroy', [$invitation, $gift]) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs text-red-600 hover:underline dark:text-red-400">Hapus</button>
                        </form>
                    </div>
                @empty
                    <div class="rounded-xl border border-stone-200 bg-white p-8 text-center text-sm text-stone-500 dark:border-stone-800 dark:bg-stone-900">Belum ada rekening atau alamat kado ditambahkan.</div>
                @endforelse
            </div>
            <div class="lg:col-span-5">
                <form method="POST" action="{{ route('customer.invitations.gifts.store', $invitation) }}" class="space-y-3 rounded-xl border border-stone-200 bg-white p-5 dark:border-stone-800 dark:bg-stone-900">
                    @csrf
                    <h2 class="text-sm font-semibold">Tambah Tanda Kasih</h2>
                    <select name="type" class="w-full rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm dark:border-stone-700 dark:bg-stone-950">
                        <option value="bank">Transfer Bank</option>
                        <option value="ewallet">E-Wallet</option>
                        <option value="address">Alamat Kirim Kado</option>
                    </select>
                    <input name="provider_name" type="text" required placeholder="BCA / Mandiri / GoPay / Alamat Rumah" class="w-full rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm dark:border-stone-700 dark:bg-stone-950">
                    <input name="account_number" type="text" required placeholder="Nomor rekening / nomor e-wallet / alamat" class="w-full rounded-lg border border-stone-300 bg-white px-3 py-2 font-mono text-sm dark:border-stone-700 dark:bg-stone-950">
                    <input name="account_holder" type="text" required placeholder="Nama penerima" class="w-full rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm dark:border-stone-700 dark:bg-stone-950">
                    <button type="submit" class="w-full rounded-lg bg-stone-900 px-4 py-2 text-sm font-medium text-white dark:bg-stone-100 dark:text-stone-900">Simpan Tanda Kasih</button>
                </form>
            </div>
        </div>
    </div>
</x-layouts.dashboard>
