@php
    $coverSection = $invitation->sections->firstWhere('section_key', 'cover');
    $coverContent = $coverSection?->content_json ?? [];
    $coverHeading = ! empty($coverContent['heading']) ? $coverContent['heading'] : $invitation->title;
    $coverSubheading = ! empty($coverContent['subheading'])
        ? $coverContent['subheading']
        : ($invitation->event_date ? $invitation->event_date->translatedFormat('l, d F Y') : '');
    $countdownIso = $invitation->event_date
        ? $invitation->event_date->copy()->setTime(9, 0)->toIso8601String()
        : null;
@endphp
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $invitation->title }} — {{ $siteName }}</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="{{ $invitation->theme->style_token }} inv-stage min-h-screen font-sans antialiased">
    @if ($isPreview)
        <div class="sticky top-0 z-50 border-b border-cocoa-800 bg-cocoa-900 px-4 py-2.5 text-center text-xs text-cream-100">
            @if ($isDemo)
                <span>Demo Tema <strong>{{ $invitation->theme->name }}</strong></span>
                <a href="{{ auth()->check() ? route('customer.invitations.create') : route('register') }}" class="ml-3 rounded bg-cream-100 px-2.5 py-1 font-medium text-cocoa-900">Pakai Tema Ini</a>
                <a href="{{ route('landing') }}" class="ml-2 underline">Kembali</a>
            @else
                <span>Mode Pratinjau · Status: <strong class="uppercase">{{ $invitation->status }}</strong></span>
                <a href="{{ route('customer.invitations.edit', $invitation) }}" class="ml-3 underline">Kembali ke Editor</a>
            @endif
        </div>
    @endif

    <div
        x-data="{
            opened: false,
            playing: false,
            lightboxUrl: '',
            openInvitation() {
                this.opened = true;
                const el = this.$refs.bgm;
                if (el && !this.playing) {
                    el.play().then(() => { this.playing = true; }).catch(() => {});
                }
            },
            toggleAudio() {
                const el = this.$refs.bgm;
                if (!el) return;
                if (this.playing) {
                    el.pause();
                    this.playing = false;
                } else {
                    el.play().then(() => { this.playing = true; }).catch(() => {});
                }
            }
        }"
        class="inv-sheet relative mx-auto min-h-dvh max-w-[440px] border-x inv-border"
    >
        @if ($audioUrl)
            <audio x-ref="bgm" loop preload="none">
                <source src="{{ $audioUrl }}">
            </audio>
            <button type="button" x-show="opened" x-cloak x-on:click="toggleAudio()" aria-label="Putar atau jeda musik" class="fixed right-4 bottom-20 z-40 inline-flex h-10 w-10 items-center justify-center rounded-full border inv-surface shadow-md">
                <svg x-show="!playing" class="h-4 w-4 inv-accent-text" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                <svg x-show="playing" x-cloak class="h-4 w-4 inv-accent-text" fill="currentColor" viewBox="0 0 24 24"><path d="M6 5h4v14H6zm8 0h4v14h-4z"/></svg>
            </button>
        @endif

        <section id="sampul" class="relative flex min-h-dvh flex-col justify-between overflow-hidden">
            @if ($coverUrl)
                <img src="{{ $coverUrl }}" alt="{{ $invitation->title }}" class="absolute inset-0 h-full w-full object-cover">
                <div class="inv-cover-scrim absolute inset-0"></div>
                <div class="relative z-10 flex min-h-dvh flex-col justify-between px-6 py-12 text-center text-white">
                    <div class="pt-4">
                        <span class="inline-block rounded-full border border-white/30 bg-black/20 px-4 py-1 text-[11px] font-medium uppercase tracking-[0.2em] text-cream-100">
                            {{ $invitation->eventType->name }}
                        </span>
                    </div>

                    <div class="space-y-4 pb-4">
                        <h1 class="text-4xl font-semibold leading-tight tracking-tight">{{ $coverHeading }}</h1>
                        @if ($coverSubheading !== '')
                            <p class="text-sm text-cream-200">{{ $coverSubheading }}</p>
                        @endif

                        @if ($guestName)
                            <div class="mx-auto mt-5 max-w-xs rounded-2xl bg-white/95 px-5 py-4 text-cocoa-900">
                                <div class="text-[11px] text-cocoa-500">Kepada Yth.</div>
                                <div class="mt-0.5 text-base font-semibold">{{ $guestName }}</div>
                                @if ($guest && $invitation->package?->allow_qr_checkin)
                                    <div class="mt-1 text-xs text-cocoa-500">Kode Check-in: <strong class="text-cocoa-900">{{ $guest->checkin_token }}</strong></div>
                                @endif
                            </div>
                        @endif

                        @if (! empty($coverContent['body']))
                            <p class="mx-auto max-w-xs text-xs leading-relaxed text-cream-200">{{ $coverContent['body'] }}</p>
                        @endif

                        <div x-show="!opened" class="pt-2">
                            <button type="button" x-on:click="openInvitation()" class="inv-accent-btn inline-flex items-center gap-2 rounded-full px-7 py-3 text-sm font-medium shadow-lg transition">
                                <span>Buka Undangan</span>
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                            </button>
                        </div>
                    </div>
                </div>
            @else
                <div class="flex min-h-dvh flex-col justify-between px-6 py-14 text-center">
                    <div class="pt-6">
                        <span class="inv-accent-text text-xs font-medium uppercase tracking-[0.2em]">{{ $invitation->eventType->name }}</span>
                    </div>

                    <div class="space-y-4">
                        <h1 class="text-4xl font-semibold leading-tight tracking-tight">{{ $coverHeading }}</h1>
                        @if ($coverSubheading !== '')
                            <p class="inv-muted text-sm">{{ $coverSubheading }}</p>
                        @endif
                        @if ($guestName)
                            <div class="mx-auto mt-6 max-w-xs rounded-2xl border inv-border bg-cream-200/40 px-5 py-4">
                                <div class="inv-muted text-[11px]">Kepada Yth.</div>
                                <div class="mt-0.5 text-base font-semibold">{{ $guestName }}</div>
                            </div>
                        @endif
                        @if (! empty($coverContent['body']))
                            <p class="inv-muted mx-auto max-w-xs text-xs leading-relaxed">{{ $coverContent['body'] }}</p>
                        @endif
                    </div>

                    <div class="pb-4">
                        <button type="button" x-show="!opened" x-on:click="openInvitation()" class="inv-accent-btn inline-flex items-center gap-2 rounded-full px-7 py-3 text-sm font-medium transition">
                            <span>Buka Undangan</span>
                        </button>
                    </div>
                </div>
            @endif
        </section>

        <div x-show="opened" x-cloak class="space-y-8 px-5 pt-8 pb-28" x-data="copyControl">
            <x-ui.flash />

            @if ($countdownIso)
                <section x-data="countdownTimer('{{ $countdownIso }}')" class="rounded-2xl border inv-border bg-cream-200/40 p-5 text-center">
                    <div class="inv-muted text-xs font-medium">Menuju Hari Acara</div>
                    <div class="mt-3 grid grid-cols-4 gap-2 tabular-nums">
                        <div class="rounded-xl border inv-border bg-white py-3">
                            <div class="text-xl font-semibold" x-text="days">00</div>
                            <div class="inv-muted text-[11px]">Hari</div>
                        </div>
                        <div class="rounded-xl border inv-border bg-white py-3">
                            <div class="text-xl font-semibold" x-text="hours">00</div>
                            <div class="inv-muted text-[11px]">Jam</div>
                        </div>
                        <div class="rounded-xl border inv-border bg-white py-3">
                            <div class="text-xl font-semibold" x-text="minutes">00</div>
                            <div class="inv-muted text-[11px]">Menit</div>
                        </div>
                        <div class="rounded-xl border inv-border bg-white py-3">
                            <div class="text-xl font-semibold" x-text="seconds">00</div>
                            <div class="inv-muted text-[11px]">Detik</div>
                        </div>
                    </div>
                </section>
            @endif

            @foreach ($invitation->sections as $section)
                @php
                    $c = $section->content_json ?? [];
                @endphp

                @if ($section->section_key === 'hosts' && (! empty($c['heading']) || ! empty($c['body']) || ! empty($c['primary_name']) || ! empty($c['secondary_name'])))
                    <section id="mempelai" class="rounded-2xl border inv-border bg-white px-6 py-8 text-center">
                        <div class="inv-accent-text text-xs font-medium uppercase tracking-[0.16em]">{{ $section->title }}</div>
                        @if (! empty($c['body']))
                            <p class="inv-muted mt-3 text-xs leading-relaxed">{{ $c['body'] }}</p>
                        @endif

                        @if (! empty($c['primary_name']) || ! empty($c['secondary_name']))
                            <div class="mt-6 space-y-5">
                                @if (! empty($c['primary_name']))
                                    <div>
                                        <div class="text-2xl font-semibold tracking-tight">{{ $c['primary_name'] }}</div>
                                        @if (! empty($c['primary_detail']))
                                            <div class="inv-muted mt-1 text-xs leading-relaxed">{{ $c['primary_detail'] }}</div>
                                        @endif
                                    </div>
                                @endif
                                @if (! empty($c['primary_name']) && ! empty($c['secondary_name']))
                                    <div class="flex items-center justify-center gap-3">
                                        <span class="h-px w-10 bg-cream-300"></span>
                                        <span class="inv-accent-text text-base font-medium">&amp;</span>
                                        <span class="h-px w-10 bg-cream-300"></span>
                                    </div>
                                @endif
                                @if (! empty($c['secondary_name']))
                                    <div>
                                        <div class="text-2xl font-semibold tracking-tight">{{ $c['secondary_name'] }}</div>
                                        @if (! empty($c['secondary_detail']))
                                            <div class="inv-muted mt-1 text-xs leading-relaxed">{{ $c['secondary_detail'] }}</div>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        @endif
                    </section>
                @elseif (($section->section_key === 'quote' || $section->section_key === 'story' || $section->section_key === 'closing') && (! empty($c['heading']) || ! empty($c['subheading']) || ! empty($c['body'])))
                    <section class="rounded-2xl border inv-border bg-white px-6 py-7 text-center">
                        <div class="inv-accent-text text-xs font-medium uppercase tracking-[0.16em]">{{ $section->title }}</div>
                        @if (! empty($c['heading']))
                            <h2 class="mt-2 text-xl font-semibold tracking-tight">{{ $c['heading'] }}</h2>
                        @endif
                        @if (! empty($c['body']))
                            <p class="inv-muted mt-3 whitespace-pre-line text-sm leading-relaxed">{{ $c['body'] }}</p>
                        @endif
                        @if (! empty($c['subheading']))
                            <p class="inv-accent-text mt-3 text-xs font-medium">{{ $c['subheading'] }}</p>
                        @endif
                    </section>
                @elseif ($section->section_key === 'events' && $invitation->events->isNotEmpty())
                    <section id="acara" class="space-y-4">
                        <div class="text-center">
                            <div class="inv-accent-text text-xs font-medium uppercase tracking-[0.16em]">{{ $section->title }}</div>
                            @if (! empty($c['heading']))
                                <h2 class="mt-1 text-xl font-semibold tracking-tight">{{ $c['heading'] }}</h2>
                            @endif
                        </div>

                        @foreach ($invitation->events as $event)
                            @php
                                $calStart = $event->event_date->format('Ymd').'T'.str_replace(':', '', substr($event->start_time, 0, 5)).'00';
                                $calEnd = $event->event_date->format('Ymd').'T'.str_replace(':', '', substr($event->end_time ?: $event->start_time, 0, 5)).'00';
                                $gcalUrl = 'https://calendar.google.com/calendar/render?action=TEMPLATE&text='.rawurlencode($invitation->title.' - '.$event->name).'&dates='.$calStart.'/'.$calEnd.'&location='.rawurlencode($event->venue_name.', '.$event->venue_address);
                            @endphp
                            <div class="rounded-2xl border inv-border bg-white p-6 text-center">
                                <div class="text-lg font-semibold tracking-tight">{{ $event->name }}</div>
                                <div class="inv-muted mt-2 flex items-center justify-center gap-1.5 text-xs font-medium">
                                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    <span>{{ $event->event_date->translatedFormat('l, d F Y') }}</span>
                                </div>
                                <div class="inv-muted mt-1 text-xs">
                                    {{ substr($event->start_time, 0, 5) }} {{ $event->end_time ? '- '.substr($event->end_time, 0, 5) : 'selesai' }} WIB
                                </div>
                                <div class="mt-4 border-t inv-border pt-4">
                                    <div class="text-sm font-semibold">{{ $event->venue_name }}</div>
                                    <p class="inv-muted mt-1 text-xs leading-relaxed">{{ $event->venue_address }}</p>
                                </div>
                                <div class="mt-4 flex flex-wrap justify-center gap-2">
                                    @if ($event->map_url)
                                        <a href="{{ $event->map_url }}" target="_blank" rel="noopener" class="inv-accent-btn rounded-lg px-4 py-2 text-xs font-medium">
                                            Buka Peta
                                        </a>
                                    @endif
                                    <a href="{{ $gcalUrl }}" target="_blank" rel="noopener" class="rounded-lg border inv-border bg-white px-4 py-2 text-xs font-medium">
                                        Simpan Kalender
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </section>
                @elseif ($section->section_key === 'gallery' && $invitation->galleries->isNotEmpty())
                    <section id="galeri" class="space-y-4">
                        <div class="text-center">
                            <div class="inv-accent-text text-xs font-medium uppercase tracking-[0.16em]">{{ $section->title }}</div>
                            @if (! empty($c['heading']))
                                <h2 class="mt-1 text-xl font-semibold tracking-tight">{{ $c['heading'] }}</h2>
                            @endif
                        </div>
                        <div class="grid grid-cols-2 gap-2.5">
                            @foreach ($invitation->galleries as $photo)
                                @php
                                    $photoUrl = str_starts_with($photo->image_path, 'images/') ? asset($photo->image_path) : asset('storage/'.$photo->image_path);
                                @endphp
                                <button type="button" x-on:click="lightboxUrl = '{{ $photoUrl }}'" class="overflow-hidden rounded-xl border inv-border {{ $loop->first && $invitation->galleries->count() % 2 === 1 ? 'col-span-2' : '' }}">
                                    <img src="{{ $photoUrl }}" alt="{{ $photo->caption ?? $invitation->title }}" loading="lazy" class="{{ $loop->first && $invitation->galleries->count() % 2 === 1 ? 'h-56' : 'h-40' }} w-full object-cover">
                                </button>
                            @endforeach
                        </div>
                    </section>
                @elseif ($section->section_key === 'gifts' && $allowDigitalGift && $invitation->gifts->isNotEmpty())
                    <section class="rounded-2xl border inv-border bg-white p-6">
                        <div class="text-center">
                            <div class="inv-accent-text text-xs font-medium uppercase tracking-[0.16em]">{{ $section->title }}</div>
                            @if (! empty($c['body']))
                                <p class="inv-muted mt-2 text-xs leading-relaxed">{{ $c['body'] }}</p>
                            @endif
                        </div>
                        <div class="mt-5 space-y-3">
                            @foreach ($invitation->gifts as $gift)
                                <div class="flex items-center justify-between gap-3 rounded-xl border inv-border bg-cream-200/35 p-4">
                                    <div class="min-w-0">
                                        <div class="inv-muted text-[11px] font-medium uppercase">{{ $gift->provider_name }}</div>
                                        <div class="mt-0.5 truncate text-sm font-semibold tabular-nums">{{ $gift->account_number }}</div>
                                        <div class="inv-muted text-xs">a.n. {{ $gift->account_holder }}</div>
                                    </div>
                                    <button type="button" x-on:click="copy(@js($gift->account_number), 'gift-{{ $loop->iteration }}')" class="inv-accent-btn shrink-0 rounded-lg px-3.5 py-2 text-xs font-medium">
                                        <span x-text="copiedKey === 'gift-{{ $loop->iteration }}' ? 'Tersalin' : 'Salin'"></span>
                                    </button>
                                </div>
                            @endforeach
                        </div>
                    </section>
                @elseif ($section->section_key === 'rsvp' && $allowRsvp)
                    <section id="ucapan" class="rounded-2xl border inv-border bg-white p-6 space-y-6">
                        <div class="text-center">
                            <div class="inv-accent-text text-xs font-medium uppercase tracking-[0.16em]">{{ $section->title }}</div>
                            @if (! empty($c['heading']))
                                <h2 class="mt-1 text-xl font-semibold tracking-tight">{{ $c['heading'] }}</h2>
                            @endif
                        </div>

                        @if (! $isPreview)
                            <form method="POST" action="{{ route('public.invitation.rsvp', $invitation->slug) }}" class="space-y-3 border-b inv-border pb-6">
                                @csrf
                                <input type="hidden" name="guest_token" value="{{ $guest?->slug_token }}">
                                <input name="name" type="text" value="{{ old('name', $guestName) }}" required placeholder="Nama Lengkap" class="w-full rounded-lg border inv-border bg-white px-3.5 py-2.5 text-sm">
                                <div class="grid grid-cols-2 gap-2.5">
                                    <select name="rsvp_status" class="rounded-lg border inv-border bg-white px-3 py-2.5 text-sm">
                                        <option value="attending">Hadir</option>
                                        <option value="declined">Berhalangan</option>
                                    </select>
                                    <input name="attending_count" type="number" min="0" max="{{ $guest?->quota ?? 10 }}" value="{{ old('attending_count', 1) }}" required class="rounded-lg border inv-border bg-white px-3 py-2.5 text-sm tabular-nums">
                                </div>
                                <button type="submit" class="inv-accent-btn w-full rounded-lg px-4 py-2.5 text-sm font-medium">
                                    Kirim Konfirmasi
                                </button>
                            </form>

                            <form id="wishes" method="POST" action="{{ route('public.invitation.wishes', $invitation->slug) }}" class="space-y-3">
                                @csrf
                                <input type="hidden" name="guest_token" value="{{ $guest?->slug_token }}">
                                <input name="sender_name" type="text" value="{{ old('sender_name', $guestName) }}" required placeholder="Nama Anda" class="w-full rounded-lg border inv-border bg-white px-3.5 py-2.5 text-sm">
                                <textarea name="message" rows="3" required placeholder="Tulis ucapan atau doa..." class="w-full rounded-lg border inv-border bg-white px-3.5 py-2.5 text-sm">{{ old('message') }}</textarea>
                                <button type="submit" class="inv-accent-btn w-full rounded-lg px-4 py-2.5 text-sm font-medium">
                                    Kirim Ucapan
                                </button>
                            </form>
                        @endif

                        @if ($invitation->wishes->isNotEmpty())
                            <div class="space-y-3 {{ $isPreview ? '' : 'border-t inv-border pt-6' }}">
                                @foreach ($invitation->wishes as $wish)
                                    <div class="rounded-xl border inv-border bg-cream-200/35 p-4 text-sm">
                                        <div class="flex items-center justify-between gap-2">
                                            <span class="font-semibold">{{ $wish->sender_name }}</span>
                                            <span class="inv-muted text-[11px]">{{ $wish->created_at?->diffForHumans() }}</span>
                                        </div>
                                        <p class="inv-muted mt-1 text-xs leading-relaxed">{{ $wish->message }}</p>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </section>
                @endif
            @endforeach

            @if ($showBranding)
                <footer class="flex flex-col items-center gap-2 pt-2 text-center text-xs inv-muted">
                    <span>Dibuat dengan</span>
                    <a href="{{ route('landing') }}" class="opacity-85 hover:opacity-100">
                        <x-ui.brand-logo variant="dark" size="sm" />
                    </a>
                </footer>
            @endif
        </div>

        <nav x-show="opened" x-cloak class="fixed right-0 bottom-0 left-0 z-30 mx-auto max-w-[440px] border-t inv-border bg-white/95 px-2 py-2">
            <div class="grid grid-cols-5 text-center text-[11px] font-medium text-cocoa-700">
                <a href="#sampul" class="rounded-lg py-1.5 hover:bg-cream-200">Sampul</a>
                <a href="#mempelai" class="rounded-lg py-1.5 hover:bg-cream-200">Mempelai</a>
                <a href="#acara" class="rounded-lg py-1.5 hover:bg-cream-200">Acara</a>
                <a href="#galeri" class="rounded-lg py-1.5 hover:bg-cream-200">Galeri</a>
                <a href="#ucapan" class="rounded-lg py-1.5 hover:bg-cream-200">Ucapan</a>
            </div>
        </nav>

        <div x-show="lightboxUrl !== ''" x-cloak x-on:click="lightboxUrl = ''" class="fixed inset-0 z-50 flex items-center justify-center bg-black/85 p-4">
            <img :src="lightboxUrl" alt="Foto diperbesar" class="max-h-[85vh] max-w-full rounded-xl object-contain">
        </div>
    </div>
</body>
</html>
