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
    $eventYear = $invitation->event_date ? $invitation->event_date->format('Y') : now()->format('Y');
@endphp
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $invitation->title }} | {{ $siteName }}</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="{{ $invitation->theme->style_token }} inv-stage min-h-screen font-sans antialiased">
    @if ($isPreview)
        <div class="fixed top-0 right-0 left-0 z-50 bg-cocoa-950/95 px-4 py-2 text-center text-xs text-cream-100 shadow-md">
            @if ($isDemo)
                <span>Demo Tema <strong>{{ $invitation->theme->name }}</strong></span>
                <a href="{{ auth()->check() ? route('customer.invitations.create') : route('register') }}" class="ml-3 rounded-md bg-crimson-700 px-3 py-1 font-medium text-white">Pakai Tema</a>
                <a href="{{ route('landing') }}" class="ml-2 underline">Kembali</a>
            @else
                <span>Mode Pratinjau | Status: <strong class="uppercase">{{ $invitation->status }}</strong></span>
                <a href="{{ route('customer.invitations.edit', $invitation) }}" class="ml-3 underline">Kembali ke Editor</a>
            @endif
        </div>
    @endif

    <div
        x-data="{
            opened: false,
            openingAnim: false,
            playing: false,
            lightboxUrl: '',
            openInvitation() {
                if (this.opened || this.openingAnim) return;
                this.openingAnim = true;
                const el = this.$refs.bgm;
                if (el && !this.playing) {
                    el.play().then(() => { this.playing = true; }).catch(() => {});
                }
                window.setTimeout(() => {
                    this.opened = true;
                    this.$nextTick(() => {
                        const firstContent = this.$refs.firstSlide;
                        if (firstContent) {
                            firstContent.scrollIntoView({ behavior: 'smooth', block: 'start' });
                        }
                    });
                }, 480);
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
        class="inv-sheet relative mx-auto max-w-[440px]"
    >
        @if ($overlayVariant === 'falling_petals')
            <div x-show="opened" x-cloak class="petal-field">
                <span class="petal-piece petal-1"></span>
                <span class="petal-piece petal-2"></span>
                <span class="petal-piece petal-3"></span>
                <span class="petal-piece petal-4"></span>
                <span class="petal-piece petal-5"></span>
            </div>
        @endif

        @if ($openingVariant === 'ribbon_curtain')
            <div :class="openingAnim ? 'curtain-left-open' : ''" class="curtain-panel curtain-left"></div>
            <div :class="openingAnim ? 'curtain-right-open' : ''" class="curtain-panel curtain-right"></div>
        @endif

        @if ($audioUrl)
            <audio x-ref="bgm" loop preload="none">
                <source src="{{ $audioUrl }}">
            </audio>
            <button type="button" x-show="opened" x-cloak x-on:click="toggleAudio()" aria-label="Putar atau jeda musik" class="fixed right-4 bottom-5 z-40 inline-flex h-11 w-11 items-center justify-center rounded-full inv-accent-btn shadow-lg">
                <svg x-show="!playing" class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                <svg x-show="playing" x-cloak class="anim-vinyl-spin h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="2.5"/></svg>
            </button>
        @endif

        <div :class="opened ? 'inv-snap-root no-scrollbar' : 'h-dvh overflow-hidden'" x-data="copyControl">
            <section class="inv-slide relative flex flex-col justify-between overflow-hidden {{ $isPreview ? 'pt-10' : '' }}">
                @if ($layoutStyle === 'netflix')
                    @if ($coverVideoUrl)
                        <video autoplay muted loop playsinline class="absolute inset-0 h-full w-full object-cover">
                            <source src="{{ $coverVideoUrl }}">
                        </video>
                    @elseif ($coverUrl)
                        <img src="{{ $coverUrl }}" alt="{{ $invitation->title }}" class="anim-cover-zoom absolute inset-0 h-full w-full object-cover">
                    @endif
                    <div class="inv-cover-scrim absolute inset-0"></div>
                    <div class="relative z-10 flex min-h-dvh flex-col justify-between px-6 py-10 text-white">
                        <div class="flex items-center justify-between pt-2">
                            <span class="text-xs font-bold tracking-[0.26em] text-red-500">NIKAHFLIX</span>
                            <span class="rounded bg-white/15 px-2 py-0.5 text-[10px] font-semibold tracking-wider">ORIGINAL {{ $eventYear }}</span>
                        </div>

                        <div class="space-y-4 pb-4">
                            <div class="flex flex-wrap items-center gap-2 text-xs font-medium text-neutral-200">
                                <span class="font-semibold text-emerald-400">99% Cocok</span>
                                <span>{{ $eventYear }}</span>
                                <span class="rounded border border-white/40 px-1.5 py-0.5 text-[10px]">HD</span>
                                <span>{{ $invitation->eventType->name }}</span>
                            </div>

                            <h1 class="text-4xl font-bold leading-tight tracking-tight">{{ $coverHeading }}</h1>
                            @if ($coverSubheading !== '')
                                <p class="text-sm text-neutral-200">{{ $coverSubheading }}</p>
                            @endif
                            @if (! empty($coverContent['body']))
                                <p class="text-xs leading-relaxed text-neutral-300">{{ $coverContent['body'] }}</p>
                            @endif

                            @if ($guestName)
                                <div class="rounded-xl bg-black/60 px-4 py-3 ring-1 ring-white/15">
                                    <div class="text-[10px] uppercase tracking-wider text-neutral-400">Tamu Kehormatan</div>
                                    <div class="mt-0.5 text-sm font-semibold text-white">{{ $guestName }}</div>
                                </div>
                            @endif

                            <div class="pt-1">
                                <button type="button" x-show="!opened" x-on:click="openInvitation()" class="inv-accent-btn inline-flex w-full items-center justify-center gap-2 rounded-lg py-3.5 text-sm font-semibold">
                                    <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                                    <span>Putar Undangan</span>
                                </button>
                                <div x-show="opened" x-cloak class="pt-2 text-center text-xs text-neutral-300">Geser ke bawah untuk episode berikutnya</div>
                            </div>
                        </div>
                    </div>
                @elseif ($layoutStyle === 'spotify')
                    <div class="relative z-10 flex min-h-dvh flex-col justify-between px-6 py-10 text-white">
                        <div class="flex items-center justify-between pt-2 text-xs">
                            <span class="font-semibold uppercase tracking-[0.2em] text-emerald-400">Playlist Cinta</span>
                            <div class="eq-bars">
                                <span class="eq-bar"></span>
                                <span class="eq-bar eq-bar-2"></span>
                                <span class="eq-bar eq-bar-3"></span>
                                <span class="eq-bar eq-bar-4"></span>
                            </div>
                        </div>

                        <div class="my-auto space-y-5 py-4">
                            <div class="mx-auto aspect-square w-64 overflow-hidden rounded-2xl shadow-2xl ring-1 ring-white/15">
                                @if ($coverVideoUrl)
                                    <video autoplay muted loop playsinline class="h-full w-full object-cover">
                                        <source src="{{ $coverVideoUrl }}">
                                    </video>
                                @elseif ($coverUrl)
                                    <img src="{{ $coverUrl }}" alt="{{ $invitation->title }}" class="anim-cover-zoom h-full w-full object-cover">
                                @endif
                            </div>

                            <div>
                                <div class="text-xs font-medium text-emerald-400">{{ $invitation->eventType->name }}</div>
                                <h1 class="mt-1 text-3xl font-bold tracking-tight">{{ $coverHeading }}</h1>
                                @if ($coverSubheading !== '')
                                    <p class="mt-1 text-xs text-neutral-300">{{ $coverSubheading }}</p>
                                @endif
                            </div>

                            <div>
                                <div class="h-1.5 w-full overflow-hidden rounded-full bg-white/20">
                                    <div class="h-full w-2/5 rounded-full bg-emerald-400"></div>
                                </div>
                                <div class="mt-1.5 flex justify-between text-[10px] text-neutral-400 tabular-nums">
                                    <span>01:24</span>
                                    <span>04:12</span>
                                </div>
                            </div>

                            @if ($guestName)
                                <div class="rounded-xl inv-surface px-4 py-3 text-center">
                                    <div class="text-[10px] text-neutral-400">Disiapkan khusus untuk</div>
                                    <div class="mt-0.5 text-sm font-semibold">{{ $guestName }}</div>
                                </div>
                            @endif
                        </div>

                        <div class="pb-2 text-center">
                            <button type="button" x-show="!opened" x-on:click="openInvitation()" class="inv-accent-btn inline-flex w-full items-center justify-center gap-2 rounded-full py-3.5 text-sm font-semibold">
                                <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                                <span>Putar &amp; Buka Undangan</span>
                            </button>
                            <div x-show="opened" x-cloak class="text-xs text-neutral-400">Geser ke bawah untuk daftar acara</div>
                        </div>
                    </div>
                @elseif ($openingVariant === 'envelope' && ! $coverVideoUrl)
                    @if ($coverUrl)
                        <img src="{{ $coverUrl }}" alt="{{ $invitation->title }}" class="anim-cover-zoom absolute inset-0 h-full w-full object-cover">
                        <div class="inv-cover-scrim absolute inset-0"></div>
                    @endif
                    <div class="relative z-10 flex min-h-dvh flex-col justify-between px-6 py-10 text-center text-white">
                        <div class="flex flex-col items-center pt-2">
                            @if ($ribbonVariant === 'bookmark')
                                <x-ui.ribbon variant="bookmark" class="-mt-10 mb-3" />
                            @elseif ($ribbonVariant === 'bow_top')
                                <x-ui.ribbon variant="bow_top" class="mb-2" />
                            @endif
                            <span class="rounded-full bg-black/30 px-4 py-1 text-[11px] font-medium uppercase tracking-[0.2em]">{{ $invitation->eventType->name }}</span>
                        </div>

                        <div class="envelope-wrap my-auto py-4">
                            <div class="envelope-card inv-surface mx-auto max-w-xs px-6 pt-16 pb-7 text-center">
                                <div :class="openingAnim ? 'envelope-flap-open' : ''" class="envelope-flap"></div>

                                <div class="relative z-20 -mt-6 mb-3 flex justify-center">
                                    <x-ui.ribbon variant="wax_seal" />
                                </div>

                                <h1 class="text-2xl font-semibold tracking-tight">{{ $coverHeading }}</h1>
                                @if ($coverSubheading !== '')
                                    <p class="inv-muted mt-1 text-xs">{{ $coverSubheading }}</p>
                                @endif

                                @if ($guestName)
                                    <div class="mt-4 rounded-xl inv-tint px-4 py-3">
                                        <div class="inv-muted text-[10px]">Kepada Yth.</div>
                                        <div class="mt-0.5 text-sm font-semibold">{{ $guestName }}</div>
                                        @if ($guest && $invitation->package?->allow_qr_checkin)
                                            <div class="inv-muted mt-1 text-[11px]">Kode Check-in: <strong>{{ $guest->checkin_token }}</strong></div>
                                        @endif
                                    </div>
                                @endif

                                <button type="button" x-show="!opened" x-on:click="openInvitation()" class="inv-accent-btn mt-5 inline-flex w-full items-center justify-center gap-2 rounded-full py-3 text-xs font-semibold">
                                    <span>Buka Undangan</span>
                                </button>
                            </div>
                        </div>

                        <div class="pb-2 text-xs text-cream-200">
                            <span x-show="!opened">Ketuk tombol di atas untuk membuka segel</span>
                            <span x-show="opened" x-cloak>Geser ke bawah untuk membaca undangan</span>
                        </div>
                    </div>
                @else
                    @if ($coverVideoUrl)
                        <video autoplay muted loop playsinline class="absolute inset-0 h-full w-full object-cover">
                            <source src="{{ $coverVideoUrl }}">
                        </video>
                        <div class="inv-cover-scrim absolute inset-0"></div>
                    @elseif ($coverUrl)
                        <img src="{{ $coverUrl }}" alt="{{ $invitation->title }}" class="anim-cover-zoom absolute inset-0 h-full w-full object-cover">
                        <div class="inv-cover-scrim absolute inset-0"></div>
                    @endif

                    <div class="relative z-10 flex min-h-dvh flex-col justify-between px-6 py-12 text-center {{ ($coverUrl || $coverVideoUrl) ? 'text-white' : '' }}">
                        <div class="flex flex-col items-center pt-2">
                            @if ($ribbonVariant === 'bookmark')
                                <x-ui.ribbon variant="bookmark" class="-mt-12 mb-4" />
                            @elseif ($ribbonVariant === 'bow_top')
                                <x-ui.ribbon variant="bow_top" class="mb-2" />
                            @elseif ($ribbonVariant === 'corner_satin')
                                <x-ui.ribbon variant="corner_satin" class="mb-3" />
                            @endif
                            <span class="rounded-full bg-black/25 px-4 py-1 text-[11px] font-medium uppercase tracking-[0.2em]">{{ $invitation->eventType->name }}</span>
                        </div>

                        <div class="space-y-4 pb-2">
                            <h1 class="text-4xl font-semibold leading-tight tracking-tight">{{ $coverHeading }}</h1>
                            @if ($coverSubheading !== '')
                                <p class="text-sm opacity-90">{{ $coverSubheading }}</p>
                            @endif

                            @if ($guestName)
                                <div class="mx-auto mt-4 max-w-xs rounded-2xl bg-white/95 px-5 py-4 text-cocoa-900 shadow-xl">
                                    <div class="text-[11px] text-cocoa-500">Kepada Yth.</div>
                                    <div class="mt-0.5 text-base font-semibold">{{ $guestName }}</div>
                                    @if ($guest && $invitation->package?->allow_qr_checkin)
                                        <div class="mt-1 text-xs text-cocoa-500">Kode Check-in: <strong class="text-cocoa-900">{{ $guest->checkin_token }}</strong></div>
                                    @endif
                                </div>
                            @endif

                            @if (! empty($coverContent['body']))
                                <p class="mx-auto max-w-xs text-xs leading-relaxed opacity-85">{{ $coverContent['body'] }}</p>
                            @endif

                            <div class="pt-2">
                                <button type="button" x-show="!opened" x-on:click="openInvitation()" class="inv-accent-btn inline-flex items-center gap-2 rounded-full px-7 py-3 text-sm font-medium shadow-xl">
                                    <span>Buka Undangan</span>
                                </button>
                                <div x-show="opened" x-cloak class="text-xs opacity-80">Geser ke bawah untuk melanjutkan</div>
                            </div>
                        </div>
                    </div>
                @endif
            </section>

            <div x-show="opened" x-cloak>
                @php
                    $quoteSection = $invitation->sections->firstWhere('section_key', 'quote');
                    $quoteData = $quoteSection?->content_json ?? [];
                @endphp

                @if ($countdownIso || ($quoteSection && (! empty($quoteData['body']) || ! empty($quoteData['heading']))))
                    <section x-ref="firstSlide" class="inv-slide flex flex-col justify-center px-6 py-12">
                        <x-ui.flash />
                        <div class="space-y-6">
                            @if ($quoteSection && (! empty($quoteData['body']) || ! empty($quoteData['heading'])))
                                <div x-reveal class="{{ $animationClass }} {{ $elevationClass }} inv-surface rounded-2xl px-6 py-7 text-center">
                                    <div class="inv-accent-text text-xs font-semibold uppercase tracking-[0.16em]">
                                        {{ $layoutStyle === 'netflix' ? 'Sinopsis Cerita' : ($layoutStyle === 'spotify' ? 'Lirik Pembuka' : $quoteSection->title) }}
                                    </div>
                                    @if (! empty($quoteData['heading']))
                                        <h2 class="mt-2 text-xl font-semibold tracking-tight">{{ $quoteData['heading'] }}</h2>
                                    @endif
                                    @if (! empty($quoteData['body']))
                                        <p class="inv-muted mt-3 whitespace-pre-line text-sm leading-relaxed">{{ $quoteData['body'] }}</p>
                                    @endif
                                    @if (! empty($quoteData['subheading']))
                                        <p class="inv-accent-text mt-3 text-xs font-semibold">{{ $quoteData['subheading'] }}</p>
                                    @endif
                                </div>
                            @endif

                            @if ($countdownIso)
                                <div x-reveal x-data="countdownTimer('{{ $countdownIso }}')" class="{{ $animationClass }} {{ $elevationClass }} inv-surface rounded-2xl p-6 text-center">
                                    <div class="inv-muted text-xs font-medium">
                                        {{ $layoutStyle === 'netflix' ? 'Hitung Mundur Tayang Perdana' : 'Menuju Hari Acara' }}
                                    </div>
                                    <div class="mt-4 grid grid-cols-4 gap-2 tabular-nums">
                                        <div class="rounded-xl inv-tint py-3">
                                            <div class="text-xl font-semibold" x-text="days">00</div>
                                            <div class="inv-muted text-[11px]">Hari</div>
                                        </div>
                                        <div class="rounded-xl inv-tint py-3">
                                            <div class="text-xl font-semibold" x-text="hours">00</div>
                                            <div class="inv-muted text-[11px]">Jam</div>
                                        </div>
                                        <div class="rounded-xl inv-tint py-3">
                                            <div class="text-xl font-semibold" x-text="minutes">00</div>
                                            <div class="inv-muted text-[11px]">Menit</div>
                                        </div>
                                        <div class="rounded-xl inv-tint py-3">
                                            <div class="text-xl font-semibold" x-text="seconds">00</div>
                                            <div class="inv-muted text-[11px]">Detik</div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </section>
                @endif

                @foreach ($invitation->sections as $section)
                    @php
                        $c = $section->content_json ?? [];
                    @endphp

                    @if ($section->section_key === 'hosts' && (! empty($c['heading']) || ! empty($c['body']) || ! empty($c['primary_name']) || ! empty($c['secondary_name'])))
                        <section class="inv-slide flex flex-col justify-center px-6 py-12">
                            <div x-reveal class="{{ $animationClass }} {{ $elevationClass }} inv-surface rounded-2xl px-6 py-9 text-center">
                                @if ($ribbonVariant === 'wax_seal' && $layoutStyle === 'editorial')
                                    <x-ui.ribbon variant="wax_seal" class="mb-4" />
                                @endif
                                <div class="inv-accent-text text-xs font-semibold uppercase tracking-[0.16em]">
                                    {{ $layoutStyle === 'netflix' ? 'Pemeran Utama' : ($layoutStyle === 'spotify' ? 'Dinyanyikan Oleh' : $section->title) }}
                                </div>
                                @if (! empty($c['body']))
                                    <p class="inv-muted mt-3 text-xs leading-relaxed">{{ $c['body'] }}</p>
                                @endif

                                @if (! empty($c['primary_name']) || ! empty($c['secondary_name']))
                                    <div class="mt-7 space-y-6">
                                        @if (! empty($c['primary_name']))
                                            <div class="{{ $layoutStyle !== 'editorial' ? 'rounded-xl inv-tint p-4' : '' }}">
                                                <div class="text-2xl font-semibold tracking-tight">{{ $c['primary_name'] }}</div>
                                                @if (! empty($c['primary_detail']))
                                                    <div class="inv-muted mt-1.5 text-xs leading-relaxed">{{ $c['primary_detail'] }}</div>
                                                @endif
                                            </div>
                                        @endif
                                        @if (! empty($c['primary_name']) && ! empty($c['secondary_name']))
                                            <div class="flex items-center justify-center gap-3">
                                                <span class="h-px w-10 bg-current opacity-20"></span>
                                                <span class="inv-accent-text text-lg font-semibold">&amp;</span>
                                                <span class="h-px w-10 bg-current opacity-20"></span>
                                            </div>
                                        @endif
                                        @if (! empty($c['secondary_name']))
                                            <div class="{{ $layoutStyle !== 'editorial' ? 'rounded-xl inv-tint p-4' : '' }}">
                                                <div class="text-2xl font-semibold tracking-tight">{{ $c['secondary_name'] }}</div>
                                                @if (! empty($c['secondary_detail']))
                                                    <div class="inv-muted mt-1.5 text-xs leading-relaxed">{{ $c['secondary_detail'] }}</div>
                                                @endif
                                            </div>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        </section>
                    @elseif ($section->section_key === 'events' && $invitation->events->isNotEmpty())
                        @foreach ($invitation->events as $event)
                            @php
                                $calStart = $event->event_date->format('Ymd').'T'.str_replace(':', '', substr($event->start_time, 0, 5)).'00';
                                $calEnd = $event->event_date->format('Ymd').'T'.str_replace(':', '', substr($event->end_time ?: $event->start_time, 0, 5)).'00';
                                $gcalUrl = 'https://calendar.google.com/calendar/render?action=TEMPLATE&text='.rawurlencode($invitation->title.' - '.$event->name).'&dates='.$calStart.'/'.$calEnd.'&location='.rawurlencode($event->venue_name.', '.$event->venue_address);
                            @endphp
                            <section class="inv-slide flex flex-col justify-center px-6 py-12">
                                <div x-reveal class="{{ $animationClass }} {{ $elevationClass }} inv-surface rounded-2xl p-6 text-center">
                                    <div class="inv-accent-text text-xs font-semibold uppercase tracking-[0.16em]">
                                        @if ($layoutStyle === 'netflix')
                                            Episode {{ $loop->iteration }}
                                        @elseif ($layoutStyle === 'spotify')
                                            Track 0{{ $loop->iteration }}
                                        @else
                                            {{ $section->title }}
                                        @endif
                                    </div>
                                    <h2 class="mt-1.5 text-2xl font-semibold tracking-tight">{{ $event->name }}</h2>

                                    <div class="inv-muted mt-3 flex items-center justify-center gap-1.5 text-xs font-medium">
                                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        <span>{{ $event->event_date->translatedFormat('l, d F Y') }}</span>
                                    </div>
                                    <div class="inv-muted mt-1 text-xs">
                                        {{ substr($event->start_time, 0, 5) }} {{ $event->end_time ? 'sampai '.substr($event->end_time, 0, 5) : 'selesai' }} WIB
                                    </div>

                                    <div class="mt-4 pt-3">
                                        <div class="text-sm font-semibold">{{ $event->venue_name }}</div>
                                        <p class="inv-muted mt-1 text-xs leading-relaxed">{{ $event->venue_address }}</p>
                                    </div>

                                    <x-ui.theme-map
                                        :latitude="$event->latitude"
                                        :longitude="$event->longitude"
                                        :venueName="$event->venue_name"
                                        :venueAddress="$event->venue_address"
                                        :mapUrl="$event->map_url"
                                        :toneClass="$mapToneClass"
                                    />

                                    <div class="mt-4 flex flex-wrap justify-center gap-2">
                                        @if ($event->map_url)
                                            <a href="{{ $event->map_url }}" target="_blank" rel="noopener" class="inv-accent-btn rounded-lg px-4 py-2 text-xs font-medium">
                                                Buka Google Maps
                                            </a>
                                        @endif
                                        <a href="{{ $gcalUrl }}" target="_blank" rel="noopener" class="rounded-lg inv-tint px-4 py-2 text-xs font-medium">
                                            Simpan Kalender
                                        </a>
                                    </div>
                                </div>
                            </section>
                        @endforeach
                    @elseif ($section->section_key === 'story' && (! empty($c['heading']) || ! empty($c['body'])))
                        <section class="inv-slide flex flex-col justify-center px-6 py-12">
                            <div x-reveal class="{{ $animationClass }} {{ $elevationClass }} inv-surface rounded-2xl px-6 py-8 text-center">
                                <div class="inv-accent-text text-xs font-semibold uppercase tracking-[0.16em]">
                                    {{ $layoutStyle === 'netflix' ? 'Alur Cerita' : ($layoutStyle === 'spotify' ? 'Catatan Album' : $section->title) }}
                                </div>
                                @if (! empty($c['heading']))
                                    <h2 class="mt-2 text-xl font-semibold tracking-tight">{{ $c['heading'] }}</h2>
                                @endif
                                @if (! empty($c['subheading']))
                                    <p class="inv-accent-text mt-1 text-xs font-medium">{{ $c['subheading'] }}</p>
                                @endif
                                @if (! empty($c['body']))
                                    <p class="inv-muted mt-4 whitespace-pre-line text-sm leading-relaxed">{{ $c['body'] }}</p>
                                @endif
                            </div>
                        </section>
                    @elseif ($section->section_key === 'gallery' && $invitation->galleries->isNotEmpty())
                        <section class="inv-slide flex flex-col justify-center px-6 py-12">
                            <div x-reveal class="{{ $animationClass }} space-y-5">
                                <div class="text-center">
                                    <div class="inv-accent-text text-xs font-semibold uppercase tracking-[0.16em]">
                                        {{ $layoutStyle === 'netflix' ? 'Cuplikan Adegan' : ($layoutStyle === 'spotify' ? 'Galeri Album' : $section->title) }}
                                    </div>
                                    @if (! empty($c['heading']))
                                        <h2 class="mt-1 text-xl font-semibold tracking-tight">{{ $c['heading'] }}</h2>
                                    @endif
                                </div>
                                <div class="grid grid-cols-2 gap-3">
                                    @foreach ($invitation->galleries as $photo)
                                        @php
                                            $photoUrl = str_starts_with($photo->image_path, 'images/') ? asset($photo->image_path) : asset('storage/'.$photo->image_path);
                                        @endphp
                                        <button type="button" x-on:click="lightboxUrl = '{{ $photoUrl }}'" class="overflow-hidden rounded-2xl shadow-md transition hover:scale-[1.02] {{ $loop->first && $invitation->galleries->count() % 2 === 1 ? 'col-span-2' : '' }}">
                                            <img src="{{ $photoUrl }}" alt="{{ $photo->caption ?? $invitation->title }}" loading="lazy" class="{{ $loop->first && $invitation->galleries->count() % 2 === 1 ? 'h-56' : 'h-40' }} w-full object-cover">
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                        </section>
                    @elseif ($section->section_key === 'gifts' && $allowDigitalGift && $invitation->gifts->isNotEmpty())
                        <section class="inv-slide flex flex-col justify-center px-6 py-12">
                            <div x-reveal class="{{ $animationClass }} {{ $elevationClass }} inv-surface rounded-2xl p-6">
                                <div class="text-center">
                                    <div class="inv-accent-text text-xs font-semibold uppercase tracking-[0.16em]">{{ $section->title }}</div>
                                    @if (! empty($c['body']))
                                        <p class="inv-muted mt-2 text-xs leading-relaxed">{{ $c['body'] }}</p>
                                    @endif
                                </div>
                                <div class="mt-5 space-y-3">
                                    @foreach ($invitation->gifts as $gift)
                                        <div class="rounded-xl inv-tint p-4">
                                            <div class="flex items-center justify-between gap-3">
                                                <div class="min-w-0">
                                                    <div class="inv-muted text-[11px] font-medium uppercase">{{ $gift->provider_name }}</div>
                                                    <div class="mt-0.5 truncate text-sm font-semibold tabular-nums">{{ $gift->account_number }}</div>
                                                    <div class="inv-muted text-xs">a.n. {{ $gift->account_holder }}</div>
                                                </div>
                                                <button type="button" x-on:click="copy(@js($gift->account_number), 'gift-{{ $loop->iteration }}')" class="inv-accent-btn shrink-0 rounded-lg px-3.5 py-2 text-xs font-medium">
                                                    <span x-text="copiedKey === 'gift-{{ $loop->iteration }}' ? 'Tersalin' : 'Salin'"></span>
                                                </button>
                                            </div>
                                            @if ($gift->qris_image_path)
                                                @php
                                                    $giftQrisUrl = asset('storage/'.$gift->qris_image_path);
                                                @endphp
                                                <button type="button" x-on:click="lightboxUrl = '{{ $giftQrisUrl }}'" class="mt-3 block w-full overflow-hidden rounded-xl bg-white p-3 text-center shadow-sm">
                                                    <img src="{{ $giftQrisUrl }}" alt="QRIS {{ $gift->provider_name }}" class="mx-auto max-h-44 object-contain">
                                                    <span class="mt-1.5 block text-[11px] text-cocoa-500">Ketuk untuk perbesar QRIS</span>
                                                </button>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </section>
                    @elseif ($section->section_key === 'rsvp' && $allowRsvp)
                        <section class="inv-slide flex flex-col justify-center px-6 py-12">
                            <div x-reveal class="{{ $animationClass }} {{ $elevationClass }} inv-surface space-y-6 rounded-2xl p-6">
                                <div class="text-center">
                                    <div class="inv-accent-text text-xs font-semibold uppercase tracking-[0.16em]">{{ $section->title }}</div>
                                    @if (! empty($c['heading']))
                                        <h2 class="mt-1 text-xl font-semibold tracking-tight">{{ $c['heading'] }}</h2>
                                    @endif
                                </div>

                                @if (! $isPreview)
                                    <form method="POST" action="{{ route('public.invitation.rsvp', $invitation->slug) }}" class="space-y-3 border-b inv-border pb-5">
                                        @csrf
                                        <input type="hidden" name="guest_token" value="{{ $guest?->slug_token }}">
                                        <input name="name" type="text" value="{{ old('name', $guestName) }}" required placeholder="Nama Lengkap" class="w-full rounded-xl border inv-border bg-transparent px-3.5 py-2.5 text-sm">
                                        <div class="grid grid-cols-2 gap-2.5">
                                            <select name="rsvp_status" class="rounded-xl border inv-border bg-transparent px-3 py-2.5 text-sm">
                                                <option value="attending">Hadir</option>
                                                <option value="declined">Berhalangan</option>
                                            </select>
                                            <input name="attending_count" type="number" min="0" max="{{ $guest?->quota ?? 10 }}" value="{{ old('attending_count', 1) }}" required class="rounded-xl border inv-border bg-transparent px-3 py-2.5 text-sm tabular-nums">
                                        </div>
                                        @if ($invitation->events->isNotEmpty())
                                            <select name="rsvp_session" class="w-full rounded-xl border inv-border bg-transparent px-3 py-2.5 text-sm">
                                                <option value="">Pilih sesi kehadiran (opsional)</option>
                                                @foreach ($invitation->events as $ev)
                                                    <option value="{{ $ev->name }}">{{ $ev->name }}</option>
                                                @endforeach
                                                @if ($invitation->events->count() > 1)
                                                    <option value="Semua Sesi">Semua Sesi</option>
                                                @endif
                                            </select>
                                        @endif
                                        <input name="rsvp_note" type="text" value="{{ old('rsvp_note') }}" placeholder="Catatan singkat (opsional)" class="w-full rounded-xl border inv-border bg-transparent px-3.5 py-2.5 text-sm">
                                        <button type="submit" class="inv-accent-btn w-full rounded-xl py-2.5 text-sm font-medium">
                                            Kirim Konfirmasi Kehadiran
                                        </button>
                                    </form>

                                    <form id="wishes" method="POST" action="{{ route('public.invitation.wishes', $invitation->slug) }}" class="space-y-3">
                                        @csrf
                                        <input type="hidden" name="guest_token" value="{{ $guest?->slug_token }}">
                                        <input name="sender_name" type="text" value="{{ old('sender_name', $guestName) }}" required placeholder="Nama Anda" class="w-full rounded-xl border inv-border bg-transparent px-3.5 py-2.5 text-sm">
                                        <textarea name="message" rows="2" required placeholder="Tulis ucapan atau doa..." class="w-full rounded-xl border inv-border bg-transparent px-3.5 py-2.5 text-sm">{{ old('message') }}</textarea>
                                        <button type="submit" class="inv-accent-btn w-full rounded-xl py-2.5 text-sm font-medium">
                                            Kirim Ucapan
                                        </button>
                                    </form>
                                @endif

                                @if ($invitation->wishes->isNotEmpty())
                                    <div class="max-h-72 space-y-3 overflow-y-auto pr-1 {{ $isPreview ? '' : 'border-t inv-border pt-5' }}">
                                        @foreach ($invitation->wishes as $idx => $wish)
                                            @php
                                                $wishKey = $wish->id ?? ('demo-'.$idx);
                                                $reactUrl = ! $isPreview && $wish->id
                                                    ? route('public.invitation.wishes.react', [$invitation->slug, $wish->id])
                                                    : '';
                                            @endphp
                                            <div
                                                x-data="wishReaction(@js($reactUrl), @js($reactionCountsByWish[$wishKey] ?? []), @js($activeEmojisByWish[$wishKey] ?? []))"
                                                class="rounded-xl inv-tint p-3.5 text-sm"
                                            >
                                                <div class="flex items-center justify-between gap-2">
                                                    <span class="font-semibold">{{ $wish->sender_name }}</span>
                                                    <span class="inv-muted text-[11px]">{{ $wish->created_at?->diffForHumans() }}</span>
                                                </div>
                                                <p class="inv-muted mt-1 text-xs leading-relaxed">{{ $wish->message }}</p>

                                                <div class="mt-2.5 flex flex-wrap gap-1.5">
                                                    @foreach ($allowedEmojis as $emojiKey => $emojiChar)
                                                        <button
                                                            type="button"
                                                            x-on:click="endpoint ? toggle('{{ $emojiKey }}') : (counts['{{ $emojiKey }}'] = (counts['{{ $emojiKey }}'] || 0) + 1)"
                                                            :class="isActive('{{ $emojiKey }}') ? 'inv-accent-btn' : 'inv-surface shadow-sm'"
                                                            class="inline-flex items-center gap-1 rounded-full px-2.5 py-1 text-xs transition active:scale-95"
                                                        >
                                                            <span>{{ $emojiChar }}</span>
                                                            <span class="tabular-nums text-[11px]" x-show="(counts['{{ $emojiKey }}'] || 0) > 0" x-text="counts['{{ $emojiKey }}']"></span>
                                                        </button>
                                                    @endforeach
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </section>
                    @elseif ($section->section_key === 'closing' && (! empty($c['heading']) || ! empty($c['body'])))
                        <section class="inv-slide flex flex-col justify-center px-6 py-12">
                            <div x-reveal class="{{ $animationClass }} {{ $elevationClass }} inv-surface rounded-2xl px-6 py-10 text-center">
                                <div class="inv-accent-text text-xs font-semibold uppercase tracking-[0.16em]">{{ $section->title }}</div>
                                @if (! empty($c['heading']))
                                    <h2 class="mt-2 text-2xl font-semibold tracking-tight">{{ $c['heading'] }}</h2>
                                @endif
                                @if (! empty($c['body']))
                                    <p class="inv-muted mt-3 whitespace-pre-line text-sm leading-relaxed">{{ $c['body'] }}</p>
                                @endif
                                <div class="mt-6 text-lg font-semibold">{{ $coverHeading }}</div>

                                @if ($showBranding)
                                    <div class="mt-8 flex flex-col items-center gap-2 border-t inv-border pt-6 text-xs inv-muted">
                                        <span>Dibuat dengan</span>
                                        <a href="{{ route('landing') }}" class="opacity-95 hover:opacity-100">
                                            <x-ui.brand-logo :variant="$isDarkTheme ? 'light' : 'crimson'" size="sm" />
                                        </a>
                                    </div>
                                @endif
                            </div>
                        </section>
                    @endif
                @endforeach
            </div>
        </div>

        <div x-show="lightboxUrl !== ''" x-cloak x-on:click="lightboxUrl = ''" class="fixed inset-0 z-50 flex items-center justify-center bg-black/85 p-4">
            <img :src="lightboxUrl" alt="Foto diperbesar" class="max-h-[85vh] max-w-full rounded-xl object-contain">
        </div>
    </div>
</body>
</html>
