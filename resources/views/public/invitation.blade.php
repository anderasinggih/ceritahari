@php
    $freshLayouts = \App\Services\Themes\ThemeTemplateCatalog::freshLayouts();
    $specialCovers = \App\Services\Themes\ThemeTemplateCatalog::specialCoverLayouts();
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
    $hasAnyAudio = $audioUrl !== null || $youtubeVideoId !== null;
    $photoPoolCount = count($slidePhotoPool);
    $slideIndex = 0;
    $pickSlidePhotos = function (int $idx) use ($slidePhotoPool, $photoPoolCount, $slideBgMode): array {
        if ($photoPoolCount === 0 || $slideBgMode === 'editorial_clean') {
            return [null, null];
        }
        $a = $slidePhotoPool[$idx % $photoPoolCount];
        $b = $photoPoolCount > 1 ? $slidePhotoPool[($idx + 1) % $photoPoolCount] : null;
        if ($slideBgMode === 'photo_alternate' && $idx % 2 === 1) {
            return [$a, null];
        }

        return [$a, $b];
    };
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
<body class="{{ $invitation->theme->style_token }} inv-lay-{{ $layoutStyle }} inv-stage min-h-screen font-sans antialiased">
    @if ($isPreview)
        <div class="fixed top-0 right-0 left-0 z-50 bg-cocoa-950/95 px-3 py-2 text-[11px] text-white shadow-md">
            <div class="mx-auto flex max-w-[440px] items-center justify-between gap-2">
                @if ($isDemo)
                    <span class="truncate">Demo Tema <strong>{{ $invitation->theme->name }}</strong></span>
                    <div class="flex shrink-0 items-center gap-2">
                        <a href="{{ auth()->check() ? route('customer.invitations.create') : route('register') }}" class="rounded-md bg-crimson-700 px-2.5 py-1 font-medium text-white">Pakai</a>
                        <a href="{{ route('landing') }}" class="underline">Tutup</a>
                    </div>
                @else
                    <span class="truncate">Mode Pratinjau | <strong>{{ ucfirst(str_replace('_', ' ', $invitation->status)) }}</strong></span>
                    <a href="{{ route('customer.invitations.edit', $invitation) }}" class="shrink-0 underline">Editor</a>
                @endif
            </div>
        </div>
    @endif

    <div
        x-data="invitationExperience({
            audioUrl: @js($audioUrl),
            youtubeId: @js($youtubeVideoId),
            startSeconds: @js($youtubeStartSeconds),
            isEnvelope: @js(($openingVariant === 'envelope' && ! in_array($layoutStyle, $specialCovers, true)) || $layoutStyle === 'boarding_pass'),
            swipeOnly: @js($layoutStyle === 'boarding_pass')
        })"
        x-on:wheel="onWheelTrigger($event)"
        x-on:touchstart="onTouchStart($event)"
        x-on:touchmove="onTouchMove($event)"
        class="inv-sheet relative mx-auto max-w-[440px]"
    >
        <div x-show="opened" x-cloak class="inv-tilt-blur-edges" aria-hidden="true"></div>
        <div x-show="opened" x-cloak class="inv-light-leak" aria-hidden="true"></div>

        @if ($overlayVariant === 'satin_ribbon' || $layoutStyle === 'editorial' || $layoutStyle === 'tasyakuran')
            <svg x-show="opened" x-cloak class="inv-corner-tl ribbon-stroke" viewBox="0 0 80 80" fill="none" aria-hidden="true">
                <path d="M6 6 C28 6, 44 18, 46 42 C32 38, 18 26, 6 6 Z" class="ribbon-fill" opacity="0.22"/>
                <path d="M4 18 C22 18, 36 32, 36 58" stroke-width="1.6" stroke-linecap="round"/>
                <path d="M18 4 C20 22, 34 36, 60 36" stroke-width="1.4" stroke-linecap="round"/>
            </svg>
            <svg x-show="opened" x-cloak class="inv-corner-br ribbon-stroke" viewBox="0 0 80 80" fill="none" aria-hidden="true">
                <path d="M6 6 C28 6, 44 18, 46 42 C32 38, 18 26, 6 6 Z" class="ribbon-fill" opacity="0.22"/>
                <path d="M4 18 C22 18, 36 32, 36 58" stroke-width="1.6" stroke-linecap="round"/>
                <path d="M18 4 C20 22, 34 36, 60 36" stroke-width="1.4" stroke-linecap="round"/>
            </svg>
        @endif

        @if ($overlayVariant === 'falling_petals')
            <div x-show="opened" x-cloak class="petal-field">
                <span class="petal-piece petal-1"></span>
                <span class="petal-piece petal-2"></span>
                <span class="petal-piece petal-3"></span>
                <span class="petal-piece petal-4"></span>
                <span class="petal-piece petal-5"></span>
            </div>
        @endif

        <x-ui.theme-decor :layout="$layoutStyle" />

        @if ($openingVariant === 'ribbon_curtain' && ! in_array($layoutStyle, $specialCovers, true))
            <div :class="envStage >= 1 ? 'curtain-left-open' : ''" class="curtain-panel curtain-left"></div>
            <div :class="envStage >= 1 ? 'curtain-right-open' : ''" class="curtain-panel curtain-right"></div>
        @endif

        @if ($youtubeVideoId)
            <div class="sr-only-player" aria-hidden="true">
                <div x-ref="ytMount"></div>
            </div>
        @elseif ($audioUrl)
            <audio x-ref="bgm" loop preload="none">
                <source src="{{ $audioUrl }}">
            </audio>
        @endif

        <div x-show="opened" x-cloak class="fixed right-4 bottom-5 z-40 flex flex-col gap-2">
            <button
                type="button"
                x-on:click="toggleAutoScroll()"
                :aria-label="autoScrolling ? 'Hentikan gulir otomatis' : 'Mulai gulir otomatis'"
                :title="autoScrolling ? 'Jeda Auto-Scroll' : 'Auto-Scroll'"
                class="inline-flex h-10 w-10 items-center justify-center rounded-full inv-surface shadow-lg ring-1 inv-border"
            >
                <svg x-show="autoScrolling" class="h-4 w-4 inv-accent-text" fill="currentColor" viewBox="0 0 24 24"><path d="M6 5h4v14H6zm8 0h4v14h-4z"/></svg>
                <svg x-show="!autoScrolling" x-cloak class="h-4 w-4 inv-accent-text" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
            </button>

            @if ($hasAnyAudio)
                <button type="button" x-on:click="toggleAudio()" aria-label="Putar atau jeda musik" class="inline-flex h-10 w-10 items-center justify-center rounded-full inv-accent-btn shadow-lg">
                    <svg x-show="!playing" class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                    <svg x-show="playing" x-cloak class="anim-vinyl-spin h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="2.5"/></svg>
                </button>
            @endif
        </div>

        <div x-ref="snapRoot" :class="opened ? 'inv-snap-root no-scrollbar' : 'h-dvh overflow-hidden'" x-data="copyControl">
            <section class="inv-slide relative flex flex-col justify-between overflow-hidden {{ $isPreview ? 'pt-10' : '' }}">
                @if ($layoutStyle === 'newspaper')
                    <div class="relative z-10 flex min-h-dvh flex-col justify-between px-6 py-8">
                        <div class="text-center">
                            <div class="flex items-center justify-between text-[11px] font-medium inv-muted">
                                <span>Edisi Khusus</span>
                                <span>No. 01/{{ $eventYear }}</span>
                                <span>{{ $invitation->eventType->name }}</span>
                            </div>
                            <div class="news-rule-double mt-2 py-2.5">
                                <div class="text-2xl font-bold tracking-tight">Kabar Bahagia</div>
                            </div>
                        </div>

                        <div class="my-auto space-y-4 py-4">
                            <h1 class="text-center text-3xl font-bold leading-tight tracking-tight">{{ $coverHeading }}</h1>
                            @if ($coverSubheading !== '')
                                <p class="text-center text-xs font-medium inv-accent-text">{{ $coverSubheading }}</p>
                            @endif

                            @if ($coverVideoUrl)
                                <div class="overflow-hidden border inv-border">
                                    <video autoplay muted loop playsinline class="h-52 w-full object-cover">
                                        <source src="{{ $coverVideoUrl }}">
                                    </video>
                                </div>
                            @elseif ($coverUrl)
                                <div class="overflow-hidden border inv-border bg-white p-1.5 shadow-sm">
                                    <img src="{{ $coverUrl }}" alt="{{ $invitation->title }}" class="h-52 w-full object-cover grayscale-[30%] contrast-105">
                                </div>
                            @endif

                            @if (! empty($coverContent['body']))
                                <p class="news-dropcap text-xs leading-relaxed inv-muted">{{ $coverContent['body'] }}</p>
                            @endif

                            @if ($guestName)
                                <div class="flex items-center justify-between border-y inv-border py-2.5 text-xs">
                                    <span class="inv-muted">Tamu Terhormat</span>
                                    <strong class="font-semibold">{{ $guestName }}</strong>
                                </div>
                            @endif
                        </div>

                        <div class="pb-2 text-center">
                            <button type="button" x-show="!opened" x-on:click="openInvitation()" class="inv-accent-btn w-full rounded-md py-3 text-sm font-semibold">
                                Buka Undangan
                            </button>
                            <div x-show="opened" x-cloak class="text-xs inv-muted">Geser ke bawah untuk membaca edisi lengkap</div>
                        </div>
                    </div>
                @elseif ($layoutStyle === 'boarding_pass')
                    @if ($coverUrl)
                        <img src="{{ $coverUrl }}" alt="" aria-hidden="true" class="inv-slide-photo-bg">
                        <div class="inv-slide-photo-scrim-light"></div>
                        <div class="inv-slide-feather-bottom"></div>
                    @endif
                    <div class="relative z-10 flex min-h-dvh flex-col justify-center px-5 py-10">
                        <div class="ticket-card">
                            <div x-ref="ticketTop" class="ticket-top-half">
                                <div class="bg-crimson-700 px-5 py-3.5 text-white">
                                    <div class="flex items-center justify-between text-xs font-medium">
                                        <span>Boarding Pass</span>
                                        <span>{{ $invitation->eventType->name }}</span>
                                    </div>
                                </div>

                                <div class="space-y-4 p-5">
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <div class="text-[11px] inv-muted">Dari</div>
                                            <div class="text-2xl font-bold tracking-tight">CINTA</div>
                                        </div>
                                        <div class="plane-route-track">
                                            <div class="plane-route-line"></div>
                                            <span :class="envStage >= 1 ? 'plane-icon-takeoff' : 'plane-icon-fly'" class="plane-icon-fly">
                                                <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24"><path d="M21 16v-2l-8-5V3.5a1.5 1.5 0 00-3 0V9l-8 5v2l8-2.5V19l-2 1.5V22l3.5-1 3.5 1v-1.5L13 19v-5.5l8 2.5z"/></svg>
                                            </span>
                                        </div>
                                        <div class="text-right">
                                            <div class="text-[11px] inv-muted">Tujuan</div>
                                            <div class="text-2xl font-bold tracking-tight">SAH</div>
                                        </div>
                                    </div>

                                    @if ($coverUrl)
                                        <div class="overflow-hidden rounded-xl">
                                            <img src="{{ $coverUrl }}" alt="{{ $invitation->title }}" class="h-44 w-full object-cover">
                                        </div>
                                    @endif

                                    <div>
                                        <div class="text-[11px] inv-muted">Acara</div>
                                        <h1 class="text-2xl font-bold tracking-tight">{{ $coverHeading }}</h1>
                                        @if ($coverSubheading !== '')
                                            <p class="mt-0.5 text-xs inv-muted">{{ $coverSubheading }}</p>
                                        @endif
                                    </div>

                                    <div class="grid grid-cols-2 gap-3 rounded-xl inv-tint p-3 text-xs">
                                        <div>
                                            <div class="text-[10px] inv-muted">Nama Tamu</div>
                                            <div class="mt-0.5 font-semibold">{{ $guestName ?: 'Tamu Undangan' }}</div>
                                        </div>
                                        <div class="text-right">
                                            <div class="text-[10px] inv-muted">Akses</div>
                                            <div class="mt-0.5 font-semibold inv-accent-text">Tamu Spesial</div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="ticket-stub-half ticket-tear px-5 py-4" x-ref="stub">
                                <span class="ticket-rip" x-ref="rip"></span>
                                <div class="ticket-barcode"></div>
                                <div class="mt-4">
                                    <div x-show="!opened" class="ticket-swipe-track" x-ref="swipeTrack">
                                        <span class="ticket-swipe-label" x-ref="swipeLabel">Geser ke kanan untuk menyobek tiket</span>
                                        <button
                                            type="button"
                                            x-ref="swipeHandle"
                                            aria-label="Geser ke kanan untuk menyobek tiket"
                                            class="ticket-swipe-handle"
                                            x-on:pointerdown="tearStart($event)"
                                            x-on:pointermove="tearMove($event)"
                                            x-on:pointerup="tearEnd($event)"
                                            x-on:pointercancel="tearEnd($event)"
                                            x-on:keydown.enter.prevent="tearComplete()"
                                        >
                                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6"/></svg>
                                        </button>
                                    </div>
                                    <div x-show="opened" x-cloak class="text-center text-xs inv-muted">Geser ke bawah untuk jadwal</div>
                                </div>
                            </div>
                        </div>
                    </div>

                @elseif ($layoutStyle === 'retro')
                    <div class="relative z-10 flex min-h-dvh flex-col justify-center px-6 py-12">
                        <div class="retro-cassette">
                            <div class="retro-stripes"><span></span><span></span><span></span></div>
                            <div class="flex items-center justify-between text-[11px] font-semibold">
                                <span>{{ $invitation->eventType->name }}</span>
                                <span class="tabular-nums">{{ $eventYear }}</span>
                            </div>
                            <div class="retro-window mt-3">
                                <x-ui.cover-media :url="$coverUrl" :video="$coverVideoUrl" :alt="$invitation->title" class="h-52 w-full object-cover" />
                            </div>
                            <h1 class="mt-4 text-3xl font-semibold leading-tight tracking-tight">{{ $coverHeading }}</h1>
                            @if ($coverSubheading !== '')
                                <p class="inv-muted mt-1 text-xs font-medium">{{ $coverSubheading }}</p>
                            @endif
                            <div class="mt-4 flex items-center justify-between">
                                <span class="retro-reel"></span>
                                <div class="mx-3 h-3 flex-1 rounded-full border-2 border-current opacity-70"></div>
                                <span class="retro-reel"></span>
                            </div>
                            @if ($guestName)
                                <div class="mt-4 rounded-lg border-2 border-dashed border-current px-3 py-2 text-xs">
                                    <span class="inv-muted">Untuk</span> <strong>{{ $guestName }}</strong>
                                </div>
                            @endif
                        </div>
                        <div class="mt-7 text-center">
                            <button type="button" x-show="!opened" x-on:click="openInvitation()" class="inv-accent-btn rounded-full border-2 border-[#2b2d42] px-8 py-3 text-sm font-semibold shadow-[4px_4px_0_#2b2d42]">Putar Kaset</button>
                            <div x-show="opened" x-cloak class="text-xs inv-muted">Kaset sedang diputar</div>
                        </div>
                    </div>
                @elseif ($layoutStyle === 'mono')
                    <div class="relative z-10 flex min-h-dvh flex-col justify-between px-6 py-10">
                        <div class="flex items-center justify-between text-xs font-medium">
                            <span>{{ $invitation->eventType->name }}</span>
                            <span class="tabular-nums">{{ $eventYear }}</span>
                        </div>
                        <div>
                            <div class="mono-photo-frame mx-auto w-4/5 -rotate-2">
                                <x-ui.cover-media :url="$coverUrl" :video="$coverVideoUrl" :alt="$invitation->title" class="h-72 w-full object-cover" />
                            </div>
                            <h1 class="mt-8 text-5xl font-semibold leading-[0.95] tracking-tighter">{{ $coverHeading }}</h1>
                            @if ($coverSubheading !== '')
                                <p class="inv-muted mt-3 text-xs font-medium">{{ $coverSubheading }}</p>
                            @endif
                        </div>
                        <div>
                            <div class="h-px w-full bg-current"></div>
                            <div class="mt-4 flex items-end justify-between gap-4">
                                <div class="min-w-0">
                                    @if ($guestName)
                                        <div class="inv-muted text-[11px]">Kepada Yth.</div>
                                        <div class="truncate text-sm font-semibold">{{ $guestName }}</div>
                                    @endif
                                </div>
                                <button type="button" x-show="!opened" x-on:click="openInvitation()" class="inv-accent-btn shrink-0 rounded-none px-6 py-3 text-sm font-medium">Buka Undangan</button>
                                <div x-show="opened" x-cloak class="text-xs inv-muted">Auto-scroll aktif</div>
                            </div>
                        </div>
                    </div>
                @elseif ($layoutStyle === 'red_black')
                    <div class="relative z-10 flex min-h-dvh flex-col">
                        <div class="relative h-[58dvh] w-full">
                            <div class="rb-photo-cut absolute inset-0 overflow-hidden">
                                <x-ui.cover-media :url="$coverUrl" :video="$coverVideoUrl" :alt="$invitation->title" class="h-full w-full object-cover" />
                                <div class="absolute inset-0 bg-gradient-to-b from-black/55 via-transparent to-black/30"></div>
                            </div>
                            <div class="rb-red-band"></div>
                            <div class="absolute top-6 left-6 text-xs font-semibold text-white">{{ $invitation->eventType->name }}</div>
                        </div>
                        <div class="flex flex-1 flex-col justify-between px-6 pt-2 pb-9">
                            <div>
                                <h1 class="text-4xl font-semibold leading-tight tracking-tight">{{ $coverHeading }}</h1>
                                @if ($coverSubheading !== '')
                                    <p class="inv-accent-text mt-1.5 text-sm font-medium">{{ $coverSubheading }}</p>
                                @endif
                                @if ($guestName)
                                    <div class="mt-4 border-l-4 border-[#e11d2e] pl-3">
                                        <div class="inv-muted text-[11px]">Kepada Yth.</div>
                                        <div class="text-base font-semibold">{{ $guestName }}</div>
                                    </div>
                                @endif
                            </div>
                            <div class="pt-6">
                                <button type="button" x-show="!opened" x-on:click="openInvitation()" class="inv-accent-btn w-full rounded-sm py-3.5 text-sm font-semibold">Buka Undangan</button>
                                <div x-show="opened" x-cloak class="text-center text-xs inv-muted">Auto-scroll aktif</div>
                            </div>
                        </div>
                    </div>
                @elseif ($layoutStyle === 'rose_garden')
                    <div class="relative z-10 flex min-h-dvh flex-col items-center justify-center px-6 py-8 text-center">
                        <x-ui.rose-garland class="rose-sway h-16 w-56" />
                        <div class="rose-sway relative mt-3">
                            <div class="rose-arch mx-auto h-72 w-56">
                                <x-ui.cover-media :url="$coverUrl" :video="$coverVideoUrl" :alt="$invitation->title" class="h-full w-full object-cover" />
                            </div>
                        </div>
                        <div class="mt-6 space-y-1.5">
                            <div class="inv-accent-text text-xs font-semibold">{{ $invitation->eventType->name }}</div>
                            <h1 class="text-4xl font-semibold leading-tight tracking-tight">{{ $coverHeading }}</h1>
                            @if ($coverSubheading !== '')
                                <p class="inv-muted text-xs font-medium">{{ $coverSubheading }}</p>
                            @endif
                        </div>
                        @if ($guestName)
                            <div class="inv-surface mt-4 rounded-full px-5 py-2 text-xs shadow-md">
                                <span class="inv-muted">Untuk</span> <strong class="ml-1">{{ $guestName }}</strong>
                            </div>
                        @endif
                        <div class="mt-5">
                            <button type="button" x-show="!opened" x-on:click="openInvitation()" class="inv-accent-btn rounded-full px-8 py-3 text-sm font-medium shadow-xl">Buka Undangan</button>
                            <div x-show="opened" x-cloak class="text-xs inv-muted">Auto-scroll aktif</div>
                        </div>
                    </div>
                @elseif ($layoutStyle === 'forest')
                    <x-ui.cover-media :url="$coverUrl" :video="$coverVideoUrl" :alt="$invitation->title" class="absolute inset-0 h-full w-full object-cover" />
                    <div class="absolute inset-0 bg-gradient-to-b from-[#0f2a18]/75 via-[#0f2a18]/15 to-[#0f2a18]/80"></div>
                    <div class="forest-beam"></div>
                    <svg class="forest-leaf forest-leaf-left" viewBox="0 0 160 160" fill="none" aria-hidden="true">
                        <path d="M0 0C40 20 70 50 120 140" stroke="#bfe3c4" stroke-width="2.5" stroke-linecap="round"/>
                        <path d="M30 22C50 6 78 12 84 34C62 44 40 38 30 22Z" fill="#2f6b3f"/>
                        <path d="M52 52C76 38 104 48 106 72C82 80 60 72 52 52Z" fill="#3f8a52"/>
                        <path d="M80 88C104 78 130 90 128 112C104 118 86 108 80 88Z" fill="#2f6b3f"/>
                        <path d="M14 40C4 62 12 84 34 88C42 66 32 48 14 40Z" fill="#4a9b5f"/>
                    </svg>
                    <svg class="forest-leaf forest-leaf-right scale-x-[-1]" viewBox="0 0 160 160" fill="none" aria-hidden="true">
                        <path d="M0 0C40 20 70 50 120 140" stroke="#bfe3c4" stroke-width="2.5" stroke-linecap="round"/>
                        <path d="M30 22C50 6 78 12 84 34C62 44 40 38 30 22Z" fill="#3f8a52"/>
                        <path d="M52 52C76 38 104 48 106 72C82 80 60 72 52 52Z" fill="#2f6b3f"/>
                        <path d="M80 88C104 78 130 90 128 112C104 118 86 108 80 88Z" fill="#4a9b5f"/>
                        <path d="M14 40C4 62 12 84 34 88C42 66 32 48 14 40Z" fill="#2f6b3f"/>
                    </svg>
                    <span class="forest-firefly"></span>
                    <span class="forest-firefly"></span>
                    <span class="forest-firefly"></span>
                    <div class="relative z-10 flex min-h-dvh flex-col items-center justify-center px-7 pb-32 text-center text-white">
                        <div class="rounded-full bg-white/15 px-4 py-1 text-xs font-medium backdrop-blur-sm">{{ $invitation->eventType->name }}</div>
                        <h1 class="mt-5 text-4xl font-semibold leading-tight tracking-tight">{{ $coverHeading }}</h1>
                        @if ($coverSubheading !== '')
                            <p class="mt-2 text-sm text-white/90">{{ $coverSubheading }}</p>
                        @endif
                        @if ($guestName)
                            <div class="mt-5 rounded-2xl bg-black/25 px-5 py-3 backdrop-blur-sm">
                                <div class="text-[11px] text-white/80">Kepada Yth.</div>
                                <div class="text-base font-semibold">{{ $guestName }}</div>
                            </div>
                        @endif
                        <div class="mt-6">
                            <button type="button" x-show="!opened" x-on:click="openInvitation()" class="inv-accent-btn rounded-full px-8 py-3 text-sm font-medium shadow-xl">Buka Undangan</button>
                            <div x-show="opened" x-cloak class="text-xs text-white/85">Auto-scroll aktif</div>
                        </div>
                    </div>
                    <svg class="absolute inset-x-0 bottom-0 z-[5] h-32 w-full" viewBox="0 0 440 120" preserveAspectRatio="none" aria-hidden="true">
                        <path d="M0 70Q110 20 220 60T440 50V120H0Z" fill="#3f8a52"/>
                        <path d="M0 90Q130 40 250 85T440 75V120H0Z" fill="#2f6b3f"/>
                        <path d="M0 105Q120 70 240 100T440 95V120H0Z" fill="#1f4d2c"/>
                    </svg>
                @elseif ($layoutStyle === 'ocean')
                    <div class="absolute inset-0 bg-gradient-to-b from-[#d8f0fa] via-[#9fd5ea] to-[#0a7ea4]"></div>
                    <span class="ocean-bubble"></span>
                    <span class="ocean-bubble"></span>
                    <span class="ocean-bubble"></span>
                    <span class="ocean-bubble"></span>
                    <div class="relative z-10 flex min-h-dvh flex-col items-center px-6 pt-14 pb-28 text-center">
                        <div class="h-56 w-56 overflow-hidden rounded-full shadow-2xl ring-8 ring-white">
                            <x-ui.cover-media :url="$coverUrl" :video="$coverVideoUrl" :alt="$invitation->title" class="h-full w-full object-cover" />
                        </div>
                        <div class="mt-7 space-y-1.5">
                            <div class="text-xs font-semibold text-[#075a77]">{{ $invitation->eventType->name }}</div>
                            <h1 class="text-4xl font-semibold leading-tight tracking-tight text-[#0c2a3d]">{{ $coverHeading }}</h1>
                            @if ($coverSubheading !== '')
                                <p class="text-xs font-medium text-[#0c2a3d]/80">{{ $coverSubheading }}</p>
                            @endif
                        </div>
                        @if ($guestName)
                            <div class="mt-4 rounded-2xl bg-white/85 px-5 py-2.5 text-[#0c2a3d] shadow-md">
                                <div class="text-[11px] text-[#4a6b80]">Kepada Yth.</div>
                                <div class="text-sm font-semibold">{{ $guestName }}</div>
                            </div>
                        @endif
                        <div class="mt-5">
                            <button type="button" x-show="!opened" x-on:click="openInvitation()" class="inv-accent-btn rounded-full px-8 py-3 text-sm font-medium shadow-xl">Buka Undangan</button>
                            <div x-show="opened" x-cloak class="text-xs font-medium text-white">Auto-scroll aktif</div>
                        </div>
                    </div>
                    <svg class="ocean-wave ocean-wave-cover ocean-wave-back" viewBox="0 0 1200 120" preserveAspectRatio="none" aria-hidden="true">
                        <path d="M0 60C150 20 450 100 600 60C750 20 1050 100 1200 60L1200 120L0 120Z" fill="#ffffff" fill-opacity="0.5"/>
                    </svg>
                    <svg class="ocean-wave ocean-wave-cover" viewBox="0 0 1200 120" preserveAspectRatio="none" aria-hidden="true">
                        <path d="M0 70C150 30 450 110 600 70C750 30 1050 110 1200 70L1200 120L0 120Z" fill="#ffffff"/>
                    </svg>
                @elseif ($layoutStyle === 'netflix')
                    @if ($coverVideoUrl)
                        <video autoplay muted loop playsinline class="absolute inset-0 h-full w-full object-cover">
                            <source src="{{ $coverVideoUrl }}">
                        </video>
                    @else
                        @php
                            $reel1 = $slidePhotoPool[0] ?? $coverUrl;
                            $reel2 = $slidePhotoPool[1] ?? $reel1;
                            $reel3 = $slidePhotoPool[2] ?? $reel1;
                        @endphp
                        @if ($reel1)
                            <img src="{{ $reel1 }}" alt="{{ $invitation->title }}" class="cinema-reel-slide cinema-reel-1">
                            <img src="{{ $reel2 }}" alt="{{ $invitation->title }}" class="cinema-reel-slide cinema-reel-2">
                            <img src="{{ $reel3 }}" alt="{{ $invitation->title }}" class="cinema-reel-slide cinema-reel-3">
                        @endif
                    @endif
                    <div class="inv-cover-scrim absolute inset-0"></div>
                    <div class="inv-slide-feather-bottom"></div>
                    <div class="relative z-10 flex min-h-dvh flex-col justify-between px-6 py-10 text-white">
                        <div class="flex items-center justify-between pt-2">
                            <span class="text-sm font-bold text-red-500">Nikahflix</span>
                            <span class="rounded bg-white/15 px-2.5 py-0.5 text-[11px] font-medium">Cuplikan {{ $eventYear }}</span>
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
                                    <div class="text-[11px] text-neutral-400">Tamu Kehormatan</div>
                                    <div class="mt-0.5 text-sm font-semibold text-white">{{ $guestName }}</div>
                                </div>
                            @endif

                            <div class="pt-1">
                                <button type="button" x-show="!opened" x-on:click="openInvitation()" class="inv-accent-btn inline-flex w-full items-center justify-center gap-2 rounded-lg py-3.5 text-sm font-semibold">
                                    <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                                    <span>Putar Undangan</span>
                                </button>
                                <div x-show="opened" x-cloak class="pt-2 text-center text-xs text-neutral-300">Auto-scroll aktif</div>
                            </div>
                        </div>
                    </div>
                @elseif ($layoutStyle === 'spotify')
                    <div class="relative z-10 flex min-h-dvh flex-col justify-between px-6 py-10 text-white">
                        <div class="flex items-center justify-between pt-2 text-xs">
                            <span class="font-semibold text-emerald-400">Playlist Cinta</span>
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
                                    <div class="text-[11px] text-neutral-400">Disiapkan khusus untuk</div>
                                    <div class="mt-0.5 text-sm font-semibold">{{ $guestName }}</div>
                                </div>
                            @endif
                        </div>

                        <div class="pb-2 text-center">
                            <button type="button" x-show="!opened" x-on:click="openInvitation()" class="inv-accent-btn inline-flex w-full items-center justify-center gap-2 rounded-full py-3.5 text-sm font-semibold">
                                <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                                <span>Putar &amp; Buka</span>
                            </button>
                            <div x-show="opened" x-cloak class="text-xs text-neutral-400">Auto-scroll aktif</div>
                        </div>
                    </div>
                @elseif ($openingVariant === 'envelope' && ! $coverVideoUrl)
                    @if ($coverUrl)
                        <img src="{{ $coverUrl }}" alt="{{ $invitation->title }}" class="anim-cover-zoom absolute inset-0 h-full w-full object-cover">
                        <div class="inv-cover-scrim absolute inset-0"></div>
                        <div class="inv-slide-feather-bottom"></div>
                    @endif
                    <div class="relative z-10 flex min-h-dvh flex-col justify-between px-6 py-10 text-center text-white">
                        <div class="flex flex-col items-center pt-2">
                            @if ($ribbonVariant === 'bow_top')
                                <x-ui.ribbon variant="bow_top" class="mb-1" />
                            @endif
                            <span class="rounded-full bg-black/35 px-4 py-1 text-xs font-medium">{{ $invitation->eventType->name }}</span>
                        </div>

                        <div class="envelope-wrap my-auto py-2">
                            <div class="env-scene">
                                <div :class="envStage >= 2 ? 'env-body-opened' : ''" class="env-body">
                                    <div :class="envStage >= 2 ? 'env-letter-rise' : ''" class="env-letter-sheet text-center">
                                        @if ($coverUrl)
                                            <div class="mx-auto mb-2.5 h-16 w-16 overflow-hidden rounded-full ring-2 ring-crimson-700/25">
                                                <img src="{{ $coverUrl }}" alt="{{ $invitation->title }}" class="h-full w-full object-cover">
                                            </div>
                                        @endif
                                        <div class="text-[11px] font-medium text-crimson-700">{{ $invitation->eventType->name }}</div>
                                        <h1 class="mt-0.5 text-xl font-semibold tracking-tight text-cocoa-900">{{ $coverHeading }}</h1>
                                        @if ($coverSubheading !== '')
                                            <p class="mt-0.5 text-[11px] text-cocoa-500">{{ $coverSubheading }}</p>
                                        @endif
                                        @if ($guestName)
                                            <div class="mt-2.5 rounded-lg bg-crimson-50 px-3 py-2 text-cocoa-900">
                                                <div class="text-[10px] text-cocoa-500">Kepada Yth.</div>
                                                <div class="text-xs font-semibold">{{ $guestName }}</div>
                                            </div>
                                        @endif
                                    </div>

                                    <div class="env-pocket-left"></div>
                                    <div class="env-pocket-right"></div>
                                    <div class="env-pocket-front"></div>

                                    <div :class="envStage >= 1 ? 'env-flap-3d-open' : ''" class="env-flap-3d">
                                        <div class="env-flap-face"></div>
                                        <div class="env-flap-back"></div>
                                    </div>

                                    <button type="button" x-on:click="openInvitation()" :class="envStage >= 1 ? 'env-wax-broken' : ''" aria-label="Buka segel amplop" class="env-wax-btn cursor-pointer">
                                        <x-ui.ribbon variant="wax_seal" />
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="space-y-2.5 pb-2">
                            <button type="button" x-show="!opened" x-on:click="openInvitation()" class="inv-accent-btn inline-flex items-center gap-2 rounded-full px-7 py-3 text-sm font-semibold shadow-xl">
                                <span>Buka Undangan</span>
                            </button>
                            <div class="text-xs text-white/85">
                                <span x-show="!opened">Gulir atau ketuk segel untuk membuka</span>
                                <span x-show="opened" x-cloak>Auto-scroll aktif</span>
                            </div>
                        </div>
                    </div>
                @else
                    @if ($coverVideoUrl)
                        <video autoplay muted loop playsinline class="absolute inset-0 h-full w-full object-cover">
                            <source src="{{ $coverVideoUrl }}">
                        </video>
                        <div class="inv-cover-scrim absolute inset-0"></div>
                        <div class="inv-slide-feather-bottom"></div>
                    @elseif ($coverUrl)
                        <img src="{{ $coverUrl }}" alt="{{ $invitation->title }}" class="anim-cover-zoom absolute inset-0 h-full w-full object-cover">
                        <div class="inv-cover-scrim absolute inset-0"></div>
                        <div class="inv-slide-feather-bottom"></div>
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
                            <span class="rounded-full bg-black/25 px-4 py-1 text-xs font-medium">{{ $invitation->eventType->name }}</span>
                        </div>

                        <div class="space-y-4 pb-2">
                            <h1 class="text-4xl font-semibold leading-tight tracking-tight">{{ $coverHeading }}</h1>
                            @if ($coverSubheading !== '')
                                <p class="text-sm opacity-90">{{ $coverSubheading }}</p>
                            @endif

                            @if ($guestName)
                                <div class="mx-auto mt-4 max-w-xs rounded-2xl bg-white/95 px-5 py-4 text-cocoa-900 shadow-xl">
                                    <div class="text-xs text-cocoa-500">Kepada Yth.</div>
                                    <div class="mt-0.5 text-base font-semibold">{{ $guestName }}</div>
                                    @if ($guest && $invitation->package?->allow_qr_checkin)
                                        <div class="mt-1 text-xs text-cocoa-500">Kode Check-in: <strong class="text-cocoa-900">{{ $guest->checkin_token }}</strong></div>
                                    @endif
                                </div>
                            @endif

                            @if (! empty($coverContent['body']))
                                <p class="mx-auto max-w-xs text-xs leading-relaxed opacity-90">{{ $coverContent['body'] }}</p>
                            @endif

                            <div class="pt-2">
                                <button type="button" x-show="!opened" x-on:click="openInvitation()" class="inv-accent-btn inline-flex items-center gap-2 rounded-full px-7 py-3 text-sm font-medium shadow-xl">
                                    <span>Buka Undangan</span>
                                </button>
                                <div x-show="opened" x-cloak class="text-xs opacity-85">Auto-scroll aktif</div>
                            </div>
                        </div>
                    </div>
                @endif
            </section>

            <div x-show="opened" x-cloak>
                @php $renderedFirstSlide = false; @endphp

                @foreach ($invitation->sections as $section)
                    @php
                        $c = $section->content_json ?? [];
                        if ($section->section_key === 'cover') {
                            continue;
                        }
                        [$bgA, $bgB] = $pickSlidePhotos($slideIndex);
                        $slideIndex++;
                        $attachFirstRef = ! $renderedFirstSlide;
                    @endphp

                    @if ($section->section_key === 'quote' && ($countdownIso || ! empty($c['body']) || ! empty($c['heading'])))
                        @php $renderedFirstSlide = true; @endphp
                        <section @if ($attachFirstRef) x-ref="firstSlide" @endif class="inv-slide relative flex flex-col justify-center overflow-hidden px-6 py-14">
                            @if ($bgA)
                                <img src="{{ $bgA }}" alt="" aria-hidden="true" class="{{ $bgB ? 'inv-fade-photo-a' : 'inv-slide-photo-bg' }}">
                                @if ($bgB)
                                    <img src="{{ $bgB }}" alt="" aria-hidden="true" class="inv-fade-photo-b">
                                @endif
                                <div class="{{ $isDarkTheme ? 'inv-slide-photo-scrim-dark' : 'inv-slide-photo-scrim-light' }}"></div>
                                <div class="inv-slide-feather-top"></div>
                                <div class="inv-slide-feather-bottom"></div>
                            @endif
                            <div class="relative z-10 space-y-6">
                                <x-ui.flash />
                                @if (! empty($c['body']) || ! empty($c['heading']))
                                    <div x-reveal class="{{ $animationClass }} {{ $elevationClass }} inv-surface rounded-2xl px-6 py-7 text-center">
                                        <div class="inv-accent-text text-xs font-semibold">
                                            {{ $layoutStyle === 'netflix' ? 'Sinopsis Cerita' : ($layoutStyle === 'spotify' ? 'Lirik Pembuka' : $section->title) }}
                                        </div>
                                        @if (! empty($c['heading']))
                                            <h2 class="mt-2 text-xl font-semibold tracking-tight">{{ $c['heading'] }}</h2>
                                        @endif
                                        @if (! empty($c['body']))
                                            <p class="inv-muted mt-3 whitespace-pre-line text-sm leading-relaxed {{ $layoutStyle === 'newspaper' ? 'news-dropcap text-left' : '' }}">{{ $c['body'] }}</p>
                                        @endif
                                        @if (! empty($c['subheading']))
                                            <p class="inv-accent-text mt-3 text-xs font-semibold">{{ $c['subheading'] }}</p>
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
                    @elseif ($section->section_key === 'hosts' && (! empty($c['heading']) || ! empty($c['body']) || ! empty($c['primary_name']) || ! empty($c['secondary_name'])))
                        @php $renderedFirstSlide = true; @endphp
                        <section @if ($attachFirstRef) x-ref="firstSlide" @endif class="inv-slide relative flex flex-col justify-center overflow-hidden px-6 py-14">
                            @if ($bgA)
                                <img src="{{ $bgA }}" alt="" aria-hidden="true" class="{{ $bgB ? 'inv-fade-photo-a' : 'inv-slide-photo-bg' }}">
                                @if ($bgB)
                                    <img src="{{ $bgB }}" alt="" aria-hidden="true" class="inv-fade-photo-b">
                                @endif
                                <div class="{{ $isDarkTheme ? 'inv-slide-photo-scrim-dark' : 'inv-slide-photo-scrim-light' }}"></div>
                                <div class="inv-slide-feather-top"></div>
                                <div class="inv-slide-feather-bottom"></div>
                            @endif

                            @if ($layoutStyle === 'newspaper')
                                <div x-reveal class="{{ $animationClass }} inv-surface relative z-10 border inv-border p-6">
                                    <div class="news-rule-double py-2 text-center text-sm font-bold">Profil {{ $section->title }}</div>
                                    @if (! empty($c['body']))
                                        <p class="inv-muted mt-3 text-center text-xs leading-relaxed">{{ $c['body'] }}</p>
                                    @endif
                                    <div class="mt-5 grid gap-4 {{ $isCoupleEvent && ! empty($c['secondary_name']) ? 'grid-cols-2 divide-x inv-border' : '' }}">
                                        @if (! empty($c['primary_name']))
                                            <div class="pr-2 text-left">
                                                <div class="text-base font-bold">{{ $c['primary_name'] }}</div>
                                                @if (! empty($c['primary_detail']))
                                                    <div class="inv-muted mt-1 text-[11px] leading-relaxed">{{ $c['primary_detail'] }}</div>
                                                @endif
                                            </div>
                                        @endif
                                        @if ($isCoupleEvent && ! empty($c['secondary_name']))
                                            <div class="pl-3 text-left">
                                                <div class="text-base font-bold">{{ $c['secondary_name'] }}</div>
                                                @if (! empty($c['secondary_detail']))
                                                    <div class="inv-muted mt-1 text-[11px] leading-relaxed">{{ $c['secondary_detail'] }}</div>
                                                @endif
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @elseif (in_array($layoutStyle, $freshLayouts, true))
                                @php
                                    $hostPeople = [];
                                    if (! empty($c['primary_name'])) {
                                        $hostPeople[] = ['name' => $c['primary_name'], 'detail' => $c['primary_detail'] ?? '', 'photo' => $coverUrl];
                                    }
                                    if ($isCoupleEvent && ! empty($c['secondary_name'])) {
                                        $hostPeople[] = ['name' => $c['secondary_name'], 'detail' => $c['secondary_detail'] ?? '', 'photo' => $bgB ?? $bgA ?? $coverUrl];
                                    }
                                @endphp
                                <div x-reveal class="{{ $animationClass }} host-{{ $layoutStyle }} relative z-10 space-y-5 text-center">
                                    <div class="inv-surface {{ $elevationClass }} px-5 py-5">
                                        <div class="inv-accent-text text-xs font-semibold">{{ $section->title }}</div>
                                        @if (! empty($c['heading']) && $c['heading'] !== $section->title)
                                            <h2 class="mt-1.5 text-xl font-semibold tracking-tight">{{ $c['heading'] }}</h2>
                                        @endif
                                        @if (! empty($c['body']))
                                            <p class="inv-muted mt-2 text-xs leading-relaxed">{{ $c['body'] }}</p>
                                        @endif
                                    </div>
                                    <div class="grid gap-4 {{ count($hostPeople) > 1 ? 'grid-cols-2' : 'mx-auto w-3/5' }}">
                                        @foreach ($hostPeople as $person)
                                            <div class="space-y-2.5">
                                                @if ($person['photo'])
                                                    <div class="host-photo">
                                                        <img src="{{ $person['photo'] }}" alt="{{ $person['name'] }}" loading="lazy">
                                                    </div>
                                                @endif
                                                <div class="inv-surface {{ $elevationClass }} px-3 py-3">
                                                    <div class="text-base font-semibold leading-snug">{{ $person['name'] }}</div>
                                                    @if ($person['detail'] !== '')
                                                        <div class="inv-muted mt-1 text-[11px] leading-relaxed">{{ $person['detail'] }}</div>
                                                    @endif
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @elseif ($layoutStyle === 'netflix' || $layoutStyle === 'spotify')
                                <div x-reveal class="{{ $animationClass }} {{ $elevationClass }} inv-surface relative z-10 rounded-2xl p-6">
                                    <div class="inv-accent-text text-xs font-semibold">
                                        {{ $layoutStyle === 'netflix' ? 'Pemeran Utama' : 'Dinyanyikan Oleh' }}
                                    </div>
                                    @if (! empty($c['body']))
                                        <p class="inv-muted mt-2 text-xs leading-relaxed">{{ $c['body'] }}</p>
                                    @endif
                                    <div class="mt-5 space-y-3">
                                        @if (! empty($c['primary_name']))
                                            <div class="flex items-center gap-3.5 rounded-xl inv-tint p-3.5 text-left">
                                                @if ($coverUrl)
                                                    <img src="{{ $coverUrl }}" alt="{{ $c['primary_name'] }}" class="h-14 w-14 shrink-0 rounded-full object-cover">
                                                @endif
                                                <div>
                                                    <div class="text-base font-semibold">{{ $c['primary_name'] }}</div>
                                                    @if (! empty($c['primary_detail']))
                                                        <div class="inv-muted mt-0.5 text-[11px] leading-relaxed">{{ $c['primary_detail'] }}</div>
                                                    @endif
                                                </div>
                                            </div>
                                        @endif
                                        @if ($isCoupleEvent && ! empty($c['secondary_name']))
                                            <div class="flex items-center gap-3.5 rounded-xl inv-tint p-3.5 text-left">
                                                @if ($bgB || $coverUrl)
                                                    <img src="{{ $bgB ?? $coverUrl }}" alt="{{ $c['secondary_name'] }}" class="h-14 w-14 shrink-0 rounded-full object-cover">
                                                @endif
                                                <div>
                                                    <div class="text-base font-semibold">{{ $c['secondary_name'] }}</div>
                                                    @if (! empty($c['secondary_detail']))
                                                        <div class="inv-muted mt-0.5 text-[11px] leading-relaxed">{{ $c['secondary_detail'] }}</div>
                                                    @endif
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @else
                                <div x-reveal class="{{ $animationClass }} {{ $elevationClass }} inv-surface relative z-10 rounded-2xl px-6 py-8 text-center">
                                    @if ($coverUrl)
                                        <div class="mx-auto mb-4 h-24 w-20 overflow-hidden rounded-t-full shadow-md ring-2 ring-crimson-700/20">
                                            <img src="{{ $coverUrl }}" alt="{{ $invitation->title }}" class="h-full w-full object-cover">
                                        </div>
                                    @endif
                                    <div class="inv-accent-text text-xs font-semibold">
                                        {{ $layoutStyle === 'boarding_pass' ? 'Penumpang Utama' : $section->title }}
                                    </div>
                                    @if (! empty($c['heading']) && $c['heading'] !== $section->title)
                                        <h2 class="mt-1.5 text-xl font-semibold">{{ $c['heading'] }}</h2>
                                    @endif
                                    @if (! empty($c['body']))
                                        <p class="inv-muted mt-2.5 text-xs leading-relaxed">{{ $c['body'] }}</p>
                                    @endif

                                    @if (! empty($c['primary_name']) || (! empty($c['secondary_name']) && $isCoupleEvent))
                                        <div class="mt-6 space-y-5">
                                            @if (! empty($c['primary_name']))
                                                <div>
                                                    <div class="text-2xl font-semibold tracking-tight">{{ $c['primary_name'] }}</div>
                                                    @if (! empty($c['primary_detail']))
                                                        <div class="inv-muted mt-1 text-xs leading-relaxed">{{ $c['primary_detail'] }}</div>
                                                    @endif
                                                </div>
                                            @endif

                                            @if ($isCoupleEvent && ! empty($c['primary_name']) && ! empty($c['secondary_name']))
                                                <div class="flex items-center justify-center gap-3">
                                                    <span class="h-px w-10 bg-current opacity-20"></span>
                                                    <span class="inv-accent-text text-lg font-semibold">&amp;</span>
                                                    <span class="h-px w-10 bg-current opacity-20"></span>
                                                </div>
                                            @endif

                                            @if ($isCoupleEvent && ! empty($c['secondary_name']))
                                                <div>
                                                    <div class="text-2xl font-semibold tracking-tight">{{ $c['secondary_name'] }}</div>
                                                    @if (! empty($c['secondary_detail']))
                                                        <div class="inv-muted mt-1 text-xs leading-relaxed">{{ $c['secondary_detail'] }}</div>
                                                    @endif
                                                </div>
                                            @endif
                                        </div>
                                    @endif
                                </div>
                            @endif
                        </section>

                        @if ($invitation->galleries->count() >= 2)
                            @php
                                $interludePhoto = $invitation->galleries[1];
                                $interludeUrl = str_starts_with($interludePhoto->image_path, 'images/')
                                    ? asset($interludePhoto->image_path)
                                    : asset('storage/'.$interludePhoto->image_path);
                                $interludeSecond = $invitation->galleries[0];
                                $interludeSecondUrl = str_starts_with($interludeSecond->image_path, 'images/')
                                    ? asset($interludeSecond->image_path)
                                    : asset('storage/'.$interludeSecond->image_path);
                            @endphp
                            <section class="inv-slide relative flex flex-col justify-end overflow-hidden">
                                <img src="{{ $interludeUrl }}" alt="{{ $interludePhoto->caption ?? $invitation->title }}" loading="lazy" class="anim-cover-zoom absolute inset-0 h-full w-full object-cover">
                                <div class="inv-cover-scrim absolute inset-0"></div>
                                <div class="inv-slide-feather-top"></div>
                                <div class="inv-slide-feather-bottom"></div>

                                <div x-reveal class="{{ $animationClass }} relative z-10 px-6 pb-16 text-white">
                                    <div class="flex items-end justify-between gap-4">
                                        <div>
                                            <div class="text-xs font-medium text-white/80">{{ $invitation->eventType->name }}</div>
                                            <div class="mt-1 text-2xl font-semibold tracking-tight">{{ $interludePhoto->caption ?: $coverHeading }}</div>
                                        </div>
                                        <button type="button" x-on:click="lightboxUrl = '{{ $interludeSecondUrl }}'" class="polaroid-card polaroid-tilt-r w-24 shrink-0">
                                            <img src="{{ $interludeSecondUrl }}" alt="{{ $interludeSecond->caption ?? $invitation->title }}" loading="lazy" class="h-24 w-full rounded-sm object-cover">
                                        </button>
                                    </div>
                                </div>
                            </section>
                        @endif
                    @elseif ($section->section_key === 'events' && $invitation->events->isNotEmpty())
                        @foreach ($invitation->events as $event)
                            @php
                                $evAttachFirst = ! $renderedFirstSlide;
                                $renderedFirstSlide = true;
                                $calStart = $event->event_date->format('Ymd').'T'.str_replace(':', '', substr($event->start_time, 0, 5)).'00';
                                $calEnd = $event->event_date->format('Ymd').'T'.str_replace(':', '', substr($event->end_time ?: $event->start_time, 0, 5)).'00';
                                $gcalUrl = 'https://calendar.google.com/calendar/render?action=TEMPLATE&text='.rawurlencode($invitation->title.' - '.$event->name).'&dates='.$calStart.'/'.$calEnd.'&location='.rawurlencode($event->venue_name.', '.$event->venue_address);
                            @endphp
                            <section @if ($evAttachFirst) x-ref="firstSlide" @endif class="inv-slide relative flex flex-col justify-center overflow-hidden px-6 py-14">
                                @if ($bgA)
                                    <img src="{{ $bgA }}" alt="" aria-hidden="true" class="inv-slide-photo-bg">
                                    <div class="{{ $isDarkTheme ? 'inv-slide-photo-scrim-dark' : 'inv-slide-photo-scrim-light' }}"></div>
                                    <div class="inv-slide-feather-top"></div>
                                    <div class="inv-slide-feather-bottom"></div>
                                @endif
                                <div x-reveal class="{{ $animationClass }} {{ $layoutStyle === 'boarding_pass' ? 'ticket-top-half' : ($layoutStyle === 'newspaper' ? 'inv-surface border inv-border' : $elevationClass.' inv-surface rounded-2xl') }} relative z-10 p-6 text-center">
                                    <div class="inv-accent-text text-xs font-semibold">
                                        @if ($layoutStyle === 'netflix')
                                            Episode {{ $loop->iteration }}
                                        @elseif ($layoutStyle === 'spotify')
                                            Track 0{{ $loop->iteration }}
                                        @elseif ($layoutStyle === 'boarding_pass')
                                            Jadwal Keberangkatan 0{{ $loop->iteration }}
                                        @elseif ($layoutStyle === 'newspaper')
                                            Pengumuman Jadwal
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
                                                Google Maps
                                            </a>
                                        @endif
                                        <a href="{{ $gcalUrl }}" target="_blank" rel="noopener" class="rounded-lg inv-tint px-4 py-2 text-xs font-medium">
                                            Kalender
                                        </a>
                                    </div>
                                </div>
                            </section>
                        @endforeach
                    @elseif ($section->section_key === 'story' && (! empty($c['heading']) || ! empty($c['body'])))
                        @php $renderedFirstSlide = true; @endphp
                        <section @if ($attachFirstRef) x-ref="firstSlide" @endif class="inv-slide relative flex flex-col justify-center overflow-hidden px-6 py-14">
                            @if ($bgA)
                                <img src="{{ $bgA }}" alt="" aria-hidden="true" class="{{ $bgB ? 'inv-fade-photo-a' : 'inv-slide-photo-bg' }}">
                                @if ($bgB)
                                    <img src="{{ $bgB }}" alt="" aria-hidden="true" class="inv-fade-photo-b">
                                @endif
                                <div class="{{ $isDarkTheme ? 'inv-slide-photo-scrim-dark' : 'inv-slide-photo-scrim-light' }}"></div>
                                <div class="inv-slide-feather-top"></div>
                                <div class="inv-slide-feather-bottom"></div>
                            @endif
                            <div x-reveal class="{{ $animationClass }} {{ $layoutStyle === 'newspaper' ? 'inv-surface border inv-border text-left' : $elevationClass.' inv-surface rounded-2xl text-center' }} relative z-10 px-6 py-8">
                                <div class="inv-accent-text text-xs font-semibold">
                                    {{ $layoutStyle === 'netflix' ? 'Alur Cerita' : ($layoutStyle === 'spotify' ? 'Catatan Album' : ($layoutStyle === 'newspaper' ? 'Berita Utama' : $section->title)) }}
                                </div>
                                @if (! empty($c['heading']))
                                    <h2 class="mt-2 text-xl font-semibold tracking-tight">{{ $c['heading'] }}</h2>
                                @endif
                                @if (! empty($c['subheading']))
                                    <p class="inv-accent-text mt-1 text-xs font-medium">{{ $c['subheading'] }}</p>
                                @endif
                                @if (! empty($c['body']))
                                    <p class="inv-muted mt-4 whitespace-pre-line text-sm leading-relaxed {{ $layoutStyle === 'newspaper' ? 'news-dropcap' : '' }}">{{ $c['body'] }}</p>
                                @endif
                            </div>
                        </section>
                    @elseif ($section->section_key === 'gallery' && $invitation->galleries->isNotEmpty())
                        @php $renderedFirstSlide = true; @endphp
                        <section @if ($attachFirstRef) x-ref="firstSlide" @endif class="inv-slide relative flex flex-col justify-center overflow-hidden px-6 py-14">
                            @if ($bgA)
                                <img src="{{ $bgA }}" alt="" aria-hidden="true" class="inv-slide-photo-bg">
                                <div class="{{ $isDarkTheme ? 'inv-slide-photo-scrim-dark' : 'inv-slide-photo-scrim-light' }}"></div>
                                <div class="inv-slide-feather-top"></div>
                                <div class="inv-slide-feather-bottom"></div>
                            @endif
                            <div x-reveal class="{{ $animationClass }} relative z-10 space-y-5">
                                <div class="text-center">
                                    <div class="inv-accent-text text-xs font-semibold">
                                        {{ $layoutStyle === 'netflix' ? 'Cuplikan Adegan' : ($layoutStyle === 'spotify' ? 'Galeri Album' : ($layoutStyle === 'boarding_pass' ? 'Kartu Pos Perjalanan' : $section->title)) }}
                                    </div>
                                    @if (! empty($c['heading']))
                                        <h2 class="mt-1 text-xl font-semibold tracking-tight">{{ $c['heading'] }}</h2>
                                    @endif
                                </div>

                                @if ($layoutStyle === 'boarding_pass')
                                    <div class="grid grid-cols-2 gap-4 pt-2">
                                        @foreach ($invitation->galleries->take(4) as $photo)
                                            @php
                                                $photoUrl = str_starts_with($photo->image_path, 'images/') ? asset($photo->image_path) : asset('storage/'.$photo->image_path);
                                            @endphp
                                            <button type="button" x-on:click="lightboxUrl = '{{ $photoUrl }}'" class="polaroid-card {{ $loop->odd ? 'polaroid-tilt-l' : 'polaroid-tilt-r' }} text-left">
                                                <img src="{{ $photoUrl }}" alt="{{ $photo->caption ?? $invitation->title }}" loading="lazy" class="h-32 w-full rounded-sm object-cover">
                                                <span class="mt-2 block truncate text-center text-[10px] font-medium text-cocoa-600">{{ $photo->caption ?? $invitation->title }}</span>
                                            </button>
                                        @endforeach
                                    </div>
                                @elseif ($layoutStyle === 'newspaper')
                                    <div class="space-y-3 border inv-border bg-white/95 p-3">
                                        @foreach ($invitation->galleries->take(3) as $photo)
                                            @php
                                                $photoUrl = str_starts_with($photo->image_path, 'images/') ? asset($photo->image_path) : asset('storage/'.$photo->image_path);
                                            @endphp
                                            <button type="button" x-on:click="lightboxUrl = '{{ $photoUrl }}'" class="block w-full text-left">
                                                <img src="{{ $photoUrl }}" alt="{{ $photo->caption ?? $invitation->title }}" loading="lazy" class="h-36 w-full object-cover grayscale-[35%]">
                                                <span class="mt-1 block text-[10px] text-cocoa-600">Foto {{ $loop->iteration }}: {{ $photo->caption ?? $invitation->title }}</span>
                                            </button>
                                        @endforeach
                                    </div>
                                @else
                                    <div class="grid grid-cols-2 gap-3">
                                        @foreach ($invitation->galleries as $photo)
                                            @php
                                                $photoUrl = str_starts_with($photo->image_path, 'images/') ? asset($photo->image_path) : asset('storage/'.$photo->image_path);
                                                $isWide = $loop->first && ($invitation->galleries->count() === 3 || $invitation->galleries->count() === 1);
                                            @endphp
                                            <button type="button" x-on:click="lightboxUrl = '{{ $photoUrl }}'" class="overflow-hidden rounded-2xl shadow-lg transition hover:scale-[1.02] {{ $isWide ? 'col-span-2' : '' }}">
                                                <img src="{{ $photoUrl }}" alt="{{ $photo->caption ?? $invitation->title }}" loading="lazy" class="{{ $isWide ? 'h-56' : 'h-40' }} w-full object-cover">
                                            </button>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </section>
                    @elseif ($section->section_key === 'gifts' && $allowDigitalGift && $invitation->gifts->isNotEmpty())
                        @php $renderedFirstSlide = true; @endphp
                        <section @if ($attachFirstRef) x-ref="firstSlide" @endif class="inv-slide relative flex flex-col justify-center overflow-hidden px-6 py-14">
                            @if ($bgA)
                                <img src="{{ $bgA }}" alt="" aria-hidden="true" class="inv-slide-photo-bg">
                                <div class="{{ $isDarkTheme ? 'inv-slide-photo-scrim-dark' : 'inv-slide-photo-scrim-light' }}"></div>
                                <div class="inv-slide-feather-top"></div>
                                <div class="inv-slide-feather-bottom"></div>
                            @endif
                            <div x-reveal class="{{ $animationClass }} {{ $elevationClass }} inv-surface relative z-10 rounded-2xl p-6">
                                <div class="text-center">
                                    <div class="inv-accent-text text-xs font-semibold">{{ $layoutStyle === 'boarding_pass' ? 'Tag Bagasi & Tanda Kasih' : $section->title }}</div>
                                    @if (! empty($c['body']))
                                        <p class="inv-muted mt-2 text-xs leading-relaxed">{{ $c['body'] }}</p>
                                    @endif
                                </div>
                                <div class="mt-5 space-y-3">
                                    @foreach ($invitation->gifts as $gift)
                                        <div class="rounded-xl inv-tint p-4">
                                            <div class="flex items-center justify-between gap-3">
                                                <div class="min-w-0">
                                                    <div class="inv-muted text-xs font-medium">{{ $gift->provider_name }}</div>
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
                                                    <span class="mt-1.5 block text-[11px] text-cocoa-500">Perbesar QRIS</span>
                                                </button>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </section>
                    @elseif ($section->section_key === 'rsvp' && $allowRsvp)
                        @php $renderedFirstSlide = true; @endphp
                        <section @if ($attachFirstRef) x-ref="firstSlide" @endif class="inv-slide relative flex flex-col justify-center overflow-hidden px-6 py-14">
                            @if ($bgA)
                                <img src="{{ $bgA }}" alt="" aria-hidden="true" class="inv-slide-photo-bg">
                                <div class="{{ $isDarkTheme ? 'inv-slide-photo-scrim-dark' : 'inv-slide-photo-scrim-light' }}"></div>
                                <div class="inv-slide-feather-top"></div>
                                <div class="inv-slide-feather-bottom"></div>
                            @endif
                            <div x-reveal class="{{ $animationClass }} {{ $elevationClass }} inv-surface relative z-10 space-y-6 rounded-2xl p-6">
                                <div class="text-center">
                                    <div class="inv-accent-text text-xs font-semibold">{{ $section->title }}</div>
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
                                            <select name="rsvp_status" class="ui-select rounded-xl border inv-border bg-transparent px-3 py-2.5 text-sm">
                                                <option value="attending">Hadir</option>
                                                <option value="declined">Berhalangan</option>
                                            </select>
                                            <input name="attending_count" type="number" min="0" max="{{ $guest?->quota ?? 10 }}" value="{{ old('attending_count', 1) }}" required class="rounded-xl border inv-border bg-transparent px-3 py-2.5 text-sm tabular-nums">
                                        </div>
                                        @if ($invitation->events->isNotEmpty())
                                            <select name="rsvp_session" class="ui-select w-full rounded-xl border inv-border bg-transparent px-3 py-2.5 text-sm">
                                                <option value="">Pilih sesi (opsional)</option>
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
                                            Kirim RSVP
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

                                @if ($isDemo || ($guest && $invitation->package?->allow_qr_checkin))
                                    @php $qrToken = $guest?->checkin_token ?? 'DEMO0TIKET01'; @endphp
                                    <div x-reveal x-data="guestQr(@js($qrToken), @js($guestName ?: 'Tamu Undangan'))" class="{{ $animationClass }} border-t inv-border pt-5 text-center">
                                        <div class="inv-accent-text text-xs font-semibold">Tiket Masuk Digital</div>
                                        <p class="inv-muted mt-1 text-xs leading-relaxed">Tunjukkan kode ini ke penerima tamu saat tiba di lokasi acara.</p>
                                        <div class="mx-auto mt-4 w-fit rounded-2xl bg-white p-3 shadow-lg ring-1 ring-black/5">
                                            <canvas x-ref="canvas" class="h-44 w-44" aria-label="Kode QR check-in"></canvas>
                                        </div>
                                        <div class="mt-2 text-sm font-semibold">{{ $guestName ?: 'Tamu Undangan' }}</div>
                                        <div class="inv-muted text-[11px] tabular-nums">Kode {{ $qrToken }}</div>
                                        <button type="button" x-on:click="download()" class="inv-accent-btn mt-3 rounded-full px-5 py-2 text-xs font-medium">Simpan QR</button>
                                    </div>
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
                        @php $renderedFirstSlide = true; @endphp
                        <section @if ($attachFirstRef) x-ref="firstSlide" @endif class="inv-slide relative flex flex-col justify-center overflow-hidden px-6 py-14">
                            @if ($bgA)
                                <img src="{{ $bgA }}" alt="" aria-hidden="true" class="{{ $bgB ? 'inv-fade-photo-a' : 'inv-slide-photo-bg' }}">
                                @if ($bgB)
                                    <img src="{{ $bgB }}" alt="" aria-hidden="true" class="inv-fade-photo-b">
                                @endif
                                <div class="{{ $isDarkTheme ? 'inv-slide-photo-scrim-dark' : 'inv-slide-photo-scrim-light' }}"></div>
                                <div class="inv-slide-feather-top"></div>
                            @endif
                            <div x-reveal class="{{ $animationClass }} {{ $elevationClass }} inv-surface relative z-10 rounded-2xl px-6 py-10 text-center">
                                <div class="inv-accent-text text-xs font-semibold">{{ $section->title }}</div>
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
