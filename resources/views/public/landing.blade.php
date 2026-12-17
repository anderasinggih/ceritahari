@php
    use App\Services\Invitations\DemoContentFactory;
    use App\Services\Themes\ThemeTemplateCatalog;
    use App\Support\MoneyFormatter;

    $featuredTheme = $themes->firstWhere('code', 'crimson-ribbon') ?? $themes->first();
    $koranTheme = $themes->firstWhere('code', 'koran-pernikahan');
    $boardingTheme = $themes->firstWhere('code', 'boarding-pass');
    $nikahflixTheme = $themes->firstWhere('code', 'nikahflix');
    $spotifyTheme = $themes->firstWhere('code', 'playlist-cinta');
    $storyPhotoOne = asset('images/demo/landing-hd-1.jpg');
    $storyPhotoTwo = asset('images/demo/landing-hd-2.jpg');
    $storyPhotoThree = asset('images/demo/landing-hd-3.jpg');
    $heroPortrait = asset('images/demo/couple-editorial-1.jpg');
    $hasLandingMusic = ($landingAudioUrl ?? null) !== null || ($landingYoutubeId ?? null) !== null;
@endphp
<x-layouts.public :title="$siteTagline" :siteName="$siteName">
    <div x-data="landingNav" x-on:keydown.escape.window="panelOpen = false; navOpen = false">
        <header class="relative z-40 bg-white shadow-[0_1px_0_rgba(133,27,43,0.08)]">
            <div class="mx-auto flex h-16 max-w-6xl items-center justify-between px-4 sm:px-6">
                <a href="{{ route('landing') }}" class="flex items-center">
                    <x-ui.brand-logo variant="crimson" size="md" />
                </a>

                <nav class="hidden items-center gap-8 text-sm font-medium text-cocoa-700 md:flex">
                    <a href="#cerita" class="transition hover:text-crimson-700">Preview</a>
                    <a href="#tema" class="transition hover:text-crimson-700">Tema</a>
                    <a href="#fitur" class="transition hover:text-crimson-700">Fitur</a>
                    <a href="#paket" class="transition hover:text-crimson-700">Harga</a>
                    <a href="#faq" class="transition hover:text-crimson-700">FAQ</a>
                </nav>

                <div class="hidden items-center gap-3 text-sm md:flex">
                    @auth
                        <x-ui.button :href="auth()->user()->isAdmin() ? route('admin.dashboard') : route('customer.dashboard')" size="sm">
                            Dashboard
                        </x-ui.button>
                    @else
                        <a href="{{ route('login') }}" class="px-3 py-2 font-medium text-cocoa-700 transition hover:text-crimson-700">Masuk</a>
                        <x-ui.button :href="route('register')" size="sm">Buat Gratis</x-ui.button>
                    @endauth
                </div>

                <div class="flex items-center gap-2 md:hidden">
                    @auth
                        <x-ui.button :href="auth()->user()->isAdmin() ? route('admin.dashboard') : route('customer.dashboard')" size="sm">Dashboard</x-ui.button>
                    @else
                        <x-ui.button :href="route('register')" size="sm">Buat</x-ui.button>
                    @endauth
                    <button type="button" x-on:click="navOpen = !navOpen" aria-label="Buka menu" class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-crimson-50 text-crimson-800">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M4 12h16M4 17h16" />
                        </svg>
                    </button>
                </div>
            </div>

            <div x-show="navOpen" x-cloak class="bg-white px-4 py-4 shadow-lg md:hidden">
                <div class="flex flex-col gap-1 text-sm font-medium text-cocoa-800">
                    <a href="#cerita" x-on:click="navOpen = false" class="rounded-lg px-3 py-2.5 hover:bg-crimson-50 hover:text-crimson-800">Preview</a>
                    <a href="#tema" x-on:click="navOpen = false" class="rounded-lg px-3 py-2.5 hover:bg-crimson-50 hover:text-crimson-800">Pilihan Tema</a>
                    <a href="#fitur" x-on:click="navOpen = false" class="rounded-lg px-3 py-2.5 hover:bg-crimson-50 hover:text-crimson-800">Fitur</a>
                    <a href="#paket" x-on:click="navOpen = false" class="rounded-lg px-3 py-2.5 hover:bg-crimson-50 hover:text-crimson-800">Harga</a>
                    <a href="#faq" x-on:click="navOpen = false" class="rounded-lg px-3 py-2.5 hover:bg-crimson-50 hover:text-crimson-800">FAQ</a>
                    @guest
                        <a href="{{ route('login') }}" class="mt-2 rounded-lg bg-crimson-50 px-3 py-2.5 text-center font-medium text-crimson-800">Masuk</a>
                    @endguest
                </div>
            </div>
        </header>

        <div
            x-show="floating"
            x-cloak
            x-transition.opacity.duration.250ms
            class="fixed top-4 right-4 z-50 flex flex-col items-end"
        >
            <button
                type="button"
                x-on:click="panelOpen = !panelOpen"
                :aria-expanded="panelOpen ? 'true' : 'false'"
                class="inline-flex items-center gap-2 rounded-full bg-white/95 px-4 py-2.5 text-xs font-semibold text-cocoa-900 shadow-xl ring-1 ring-black/10 backdrop-blur-md transition hover:bg-crimson-50 hover:text-crimson-800"
            >
                <svg x-show="!panelOpen" class="h-4 w-4 text-crimson-700" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M4 12h16M4 17h16" />
                </svg>
                <svg x-show="panelOpen" x-cloak class="h-4 w-4 text-crimson-700" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
                <span x-text="panelOpen ? 'Tutup' : 'Menu'"></span>
            </button>

            <div
                x-show="panelOpen"
                x-cloak
                x-transition.opacity.duration.200ms
                x-on:click.outside="panelOpen = false"
                class="mt-2.5 w-60 overflow-hidden rounded-2xl bg-white/98 p-3 text-sm text-cocoa-900 shadow-2xl ring-1 ring-black/10 backdrop-blur-md"
            >
                <div class="border-b border-cream-300 px-2 pb-2.5">
                    <a href="{{ route('landing') }}" x-on:click="panelOpen = false">
                        <x-ui.brand-logo variant="crimson" size="sm" />
                    </a>
                </div>
                <nav class="mt-2 flex flex-col gap-0.5 font-medium">
                    <a href="#cerita" x-on:click="panelOpen = false" class="rounded-xl px-3 py-2 transition hover:bg-crimson-50 hover:text-crimson-700">Preview</a>
                    <a href="#tema" x-on:click="panelOpen = false" class="rounded-xl px-3 py-2 transition hover:bg-crimson-50 hover:text-crimson-700">Tema</a>
                    <a href="#fitur" x-on:click="panelOpen = false" class="rounded-xl px-3 py-2 transition hover:bg-crimson-50 hover:text-crimson-700">Fitur</a>
                    <a href="#paket" x-on:click="panelOpen = false" class="rounded-xl px-3 py-2 transition hover:bg-crimson-50 hover:text-crimson-700">Harga</a>
                    <a href="#faq" x-on:click="panelOpen = false" class="rounded-xl px-3 py-2 transition hover:bg-crimson-50 hover:text-crimson-700">FAQ</a>
                </nav>
                <div class="mt-2.5 flex flex-col gap-2 border-t border-cream-300 pt-2.5">
                    @auth
                        <x-ui.button :href="auth()->user()->isAdmin() ? route('admin.dashboard') : route('customer.dashboard')" size="sm" class="w-full">Dashboard</x-ui.button>
                    @else
                        <x-ui.button :href="route('register')" size="sm" class="w-full">Buat Gratis</x-ui.button>
                        <a href="{{ route('login') }}" class="rounded-xl bg-crimson-50 py-2 text-center text-xs font-medium text-crimson-800 transition hover:bg-crimson-100">Masuk</a>
                    @endauth
                </div>
            </div>
        </div>
    </div>

    <main>
        <section class="apple-band relative overflow-hidden bg-white">
            <div class="landing-hero-backdrop pointer-events-none absolute inset-0"></div>

            <div class="relative mx-auto grid min-h-[calc(100dvh-4rem)] max-w-6xl gap-10 px-4 py-12 sm:px-6 lg:grid-cols-12 lg:items-center lg:py-16">
                <div class="lg:col-span-7">
                    <x-ui.ribbon variant="bow_top" brand class="-ml-2 mb-3" />

                    <h1 class="text-3xl font-semibold leading-tight tracking-tight text-cocoa-900 sm:text-5xl sm:leading-[1.14]">
                        {{ $heroHeadline }}
                    </h1>
                    <p class="mt-4 max-w-xl text-sm leading-relaxed text-cocoa-600 sm:text-base">
                        {{ $heroSubheadline }}
                    </p>

                    <div class="mt-8 flex flex-col gap-3 sm:flex-row sm:items-center">
                        <x-ui.button :href="auth()->check() ? route('customer.invitations.create') : route('register')" class="w-full sm:w-auto">
                            Buat Gratis
                        </x-ui.button>
                        <x-ui.button variant="secondary" href="#tema" class="w-full sm:w-auto">
                            Lihat Tema
                        </x-ui.button>
                    </div>

                    <div class="mt-10 grid grid-cols-3 gap-4 pt-2 text-xs text-cocoa-600 sm:max-w-lg">
                        <div>
                            <div class="font-semibold text-crimson-700">Nama Tiap Tamu</div>
                            <div class="mt-0.5">Sapa keluarga dan teman dengan nama mereka sendiri</div>
                        </div>
                        <div>
                            <div class="font-semibold text-crimson-700">Arah Lokasi</div>
                            <div class="mt-0.5">Ketuk peta untuk langsung buka rute ke gedung</div>
                        </div>
                        <div>
                            <div class="font-semibold text-crimson-700">Coba Gratis</div>
                            <div class="mt-0.5">Susun sampai pas, bayar QRIS saat siap dikirim</div>
                        </div>
                    </div>
                </div>

                <div
                    x-data="{
                        activeSlide: 0,
                        slides: [
                            { label: 'Pita Merah', title: 'Raka & Naya', sub: 'Sabtu, 14 November di Bandung', eventLabel: 'Akad & Resepsi', image: '{{ $heroPortrait }}', url: '{{ $featuredTheme ? route('public.theme.demo', $featuredTheme) : '#tema' }}' },
                            { label: 'Koran', title: 'Kabar Bahagia', sub: 'Raka & Naya Resmi Menikah', eventLabel: 'Edisi Khusus', image: '{{ asset($koranTheme?->preview_image_path ?? 'images/demo/wedding-espresso.jpg') }}', url: '{{ $koranTheme ? route('public.theme.demo', $koranTheme) : '#tema' }}' },
                            { label: 'Nikahflix', title: 'Raka & Naya', sub: 'Tayang Perdana di Bandung', eventLabel: '99% Cocok | HD', image: '{{ asset($nikahflixTheme?->preview_image_path ?? 'images/demo/wedding-cinema.jpg') }}', url: '{{ $nikahflixTheme ? route('public.theme.demo', $nikahflixTheme) : '#tema' }}' }
                        ]
                    }"
                    class="phone-ip18-stage relative mx-auto w-full max-w-[266px] sm:max-w-[288px] lg:col-span-5"
                >
                    <div class="phone-ip18-3d">
                        <span class="phone-3d-back"></span>
                        <span class="phone-3d-edge-right"></span>
                        <span class="phone-3d-edge-bottom"></span>
                        <span class="phone-ip18-btn-left-1"></span>
                        <span class="phone-ip18-btn-left-2"></span>
                        <span class="phone-ip18-btn-right"></span>

                        <div class="phone-ip18-screen">
                            <span class="phone-glass-sheen"></span>
                            <span class="phone-ip18-island"></span>

                            <template x-for="(slide, idx) in slides" :key="slide.label">
                                <div x-show="activeSlide === idx" x-transition.opacity.duration.400ms class="absolute inset-0 overflow-hidden">
                                    <div class="phone-autoplay-track h-[300%] w-full">
                                        <div class="relative h-1/3 w-full overflow-hidden">
                                            <img :src="slide.image" :alt="slide.label" class="h-full w-full object-cover">
                                            <div class="inv-cover-scrim absolute inset-0 flex flex-col justify-between px-5 pt-11 pb-5 text-center text-white">
                                                <div>
                                                    <span class="rounded-full bg-black/35 px-3 py-1 text-[10px] font-medium" x-text="slide.eventLabel"></span>
                                                </div>
                                                <div>
                                                    <div class="text-2xl font-semibold tracking-tight" x-text="slide.title"></div>
                                                    <div class="mt-1 text-[11px] text-white/85" x-text="slide.sub"></div>
                                                    <div class="mt-3 rounded-xl bg-white/95 px-3 py-2 text-cocoa-900 shadow-lg">
                                                        <div class="text-[10px] text-cocoa-500">Kepada Yth.</div>
                                                        <div class="text-xs font-semibold">Budi Santoso</div>
                                                    </div>
                                                    <a :href="slide.url" target="_blank" class="mt-2.5 block w-full rounded-lg bg-crimson-700 py-2 text-xs font-medium text-white shadow-lg">
                                                        Lihat Demo
                                                    </a>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="relative flex h-1/3 w-full flex-col justify-center bg-[#fdf5f6] px-5 pt-10 pb-5 text-center text-cocoa-900">
                                            <img :src="slide.image" alt="" aria-hidden="true" class="inv-slide-photo-bg">
                                            <div class="inv-slide-photo-scrim-light"></div>
                                            <div class="relative z-10 rounded-2xl bg-white/95 p-4 shadow-md">
                                                <div class="text-[11px] font-semibold text-crimson-700">Mempelai</div>
                                                <div class="mt-2 text-lg font-semibold">Raka Pratama</div>
                                                <div class="text-[10px] text-cocoa-500">Putra Bapak Hendra &amp; Ibu Ratna</div>
                                                <div class="my-1.5 text-sm font-semibold text-crimson-700">&amp;</div>
                                                <div class="text-lg font-semibold">Naya Putri</div>
                                                <div class="text-[10px] text-cocoa-500">Putri Bapak Bambang &amp; Ibu Sri</div>
                                            </div>
                                        </div>

                                        <div class="relative flex h-1/3 w-full flex-col justify-center bg-white px-5 pt-10 pb-5 text-center text-cocoa-900">
                                            <div class="rounded-2xl bg-crimson-50 p-4 shadow-sm">
                                                <div class="text-[11px] font-semibold text-crimson-700">Jadwal &amp; Peta Merah</div>
                                                <div class="mt-1 text-base font-semibold">Akad &amp; Resepsi</div>
                                                <div class="mt-1 text-[11px] text-cocoa-600">Pendopo Ciumbuleuit, Bandung</div>
                                                <div class="mt-3 rounded-xl bg-crimson-700/12 px-3 py-5 text-[11px] font-medium text-crimson-800">
                                                    Peta Merah Interaktif
                                                </div>
                                                <a :href="slide.url" target="_blank" class="mt-3 block rounded-lg bg-crimson-700 py-2 text-xs font-medium text-white">
                                                    Coba Demo
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>

                    <span class="phone-3d-shadow"></span>

                    <div class="mt-7 flex justify-center gap-2">
                        <template x-for="(slide, idx) in slides" :key="slide.label">
                            <button type="button" x-on:click="activeSlide = idx" :class="activeSlide === idx ? 'bg-crimson-700 text-white shadow-sm' : 'bg-crimson-50 text-cocoa-700'" class="rounded-full px-3 py-1 text-[11px] font-medium transition">
                                <span x-text="slide.label"></span>
                            </button>
                        </template>
                    </div>
                </div>
            </div>
        </section>

        <section id="cerita" x-data="appleStoryStage" x-ref="track" class="apple-band relative min-h-[260dvh] bg-cocoa-950 text-white">
            <div class="sticky top-0 flex h-dvh items-center overflow-hidden">
                <img
                    src="{{ $storyPhotoOne }}"
                    alt="Pasangan berjalan di taman"
                    loading="eager"
                    :class="step === 0 ? 'opacity-100 scale-100' : 'opacity-0 scale-105'"
                    class="apple-stage-photo absolute inset-0 h-full w-full object-cover object-center"
                >
                <img
                    src="{{ $storyPhotoTwo }}"
                    alt="Potret tawa hangat pasangan"
                    loading="lazy"
                    :class="step === 1 ? 'opacity-100 scale-100' : 'opacity-0 scale-105'"
                    class="apple-stage-photo absolute inset-0 h-full w-full object-cover object-center"
                >
                <img
                    src="{{ $storyPhotoThree }}"
                    alt="Momen bahagia bersama keluarga"
                    loading="lazy"
                    :class="step === 2 ? 'opacity-100 scale-100' : 'opacity-0 scale-105'"
                    class="apple-stage-photo absolute inset-0 h-full w-full object-cover object-center"
                >

                <div class="apple-story-scrim absolute inset-0"></div>
                <div class="apple-feather-top"></div>
                <div class="apple-feather-bottom"></div>

                <div class="relative z-20 mx-auto w-full max-w-6xl px-4 py-20 sm:px-6">
                    <div class="max-w-xl">
                        <div class="mb-6 flex items-center gap-2">
                            <span :class="step === 0 ? 'w-8 bg-white' : 'w-2 bg-white/40'" class="h-1.5 rounded-full transition-all duration-700"></span>
                            <span :class="step === 1 ? 'w-8 bg-white' : 'w-2 bg-white/40'" class="h-1.5 rounded-full transition-all duration-700"></span>
                            <span :class="step === 2 ? 'w-8 bg-white' : 'w-2 bg-white/40'" class="h-1.5 rounded-full transition-all duration-700"></span>
                        </div>

                        <div class="relative min-h-[215px] sm:min-h-[245px]">
                            <div :class="copyState(0)" class="apple-stage-copy space-y-4">
                                <span class="inline-block rounded-full bg-white/15 px-3.5 py-1 text-xs font-medium text-white">Untuk Tamu Terdekat</span>
                                <h2 class="text-3xl font-semibold leading-tight tracking-tight text-white sm:text-5xl sm:leading-[1.14]">
                                    Satu tautan yang hangat untuk keluarga dan sahabat.
                                </h2>
                                <p class="text-sm leading-relaxed text-white/90 sm:text-base">
                                    Begitu dibuka dari WhatsApp, tamu melihat nama mereka tertulis khusus, jadwal acara, hingga cerita singkat perjalanan kalian.
                                </p>
                            </div>

                            <div :class="copyState(1)" class="apple-stage-copy space-y-4">
                                <span class="inline-block rounded-full bg-white/15 px-3.5 py-1 text-xs font-medium text-white">Dari Amplop ke Galeri</span>
                                <h2 class="text-3xl font-semibold leading-tight tracking-tight text-white sm:text-5xl sm:leading-[1.14]">
                                    Buka amplop, susuri foto, lalu catat arah lokasi.
                                </h2>
                                <p class="text-sm leading-relaxed text-white/90 sm:text-base">
                                    Foto prewedding tampil penuh, musik pilihan mengiringi pelan, dan peta lokasi terhubung langsung ke Google Maps.
                                </p>
                            </div>

                            <div :class="copyState(2)" class="apple-stage-copy space-y-4">
                                <span class="inline-block rounded-full bg-white/15 px-3.5 py-1 text-xs font-medium text-white">Atur Sendiri dari HP</span>
                                <h2 class="text-3xl font-semibold leading-tight tracking-tight text-white sm:text-5xl sm:leading-[1.14]">
                                    Ubah tulisan dan foto sendiri, langsung siap dikirim.
                                </h2>
                                <p class="text-sm leading-relaxed text-white/90 sm:text-base">
                                    Ketuk teks di layar untuk mengganti nama atau jam acara, sesuaikan potongan foto, lalu kirim ke daftar tamu.
                                </p>
                            </div>
                        </div>

                        <div class="mt-7 flex flex-wrap gap-3">
                            @if ($featuredTheme)
                                <x-ui.button :href="route('public.theme.demo', $featuredTheme)" target="_blank">Coba Demo</x-ui.button>
                            @endif
                            <a href="{{ auth()->check() ? route('customer.invitations.create') : route('register') }}" class="inline-flex items-center rounded-lg bg-white/15 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-white/25">
                                Buat Gratis
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        @if ($activePromos->isNotEmpty())
            <section class="bg-crimson-800 text-white shadow-md" x-data="copyControl">
                <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-3 px-4 py-3.5 text-xs sm:px-6 sm:text-sm">
                    @foreach ($activePromos->take(2) as $promo)
                        <div class="flex flex-wrap items-center gap-2.5">
                            <span class="rounded-full bg-white/15 px-2.5 py-0.5 text-[11px] font-medium">Promo</span>
                            <span class="font-medium">{{ $promo->name }}</span>
                            <span class="text-crimson-100">
                                {{ $promo->discount_type === 'percent' ? $promo->discount_value.'%' : MoneyFormatter::rupiah($promo->discount_value) }}
                            </span>
                            <button type="button" x-on:click="copy('{{ $promo->code }}', 'promo-{{ $promo->id }}')" class="rounded-md bg-white px-2.5 py-1 text-xs font-semibold text-crimson-800 shadow-sm transition hover:bg-crimson-50">
                                <span x-text="copiedKey === 'promo-{{ $promo->id }}' ? 'Tersalin' : '{{ $promo->code }}'"></span>
                            </button>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        <section id="konsep" class="apple-band bg-cream-200">
            <div class="mx-auto max-w-6xl px-4 py-16 sm:px-6 sm:py-22">
                <div x-reveal class="anim-fade-up">
                    <x-ui.section-header title="Pilih gaya yang pas untuk acaramu" description="Setiap tema punya suasana pembuka, susunan foto, dan tampilan jadwal yang berbeda." />
                </div>

                <div class="mt-9 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                    <div x-reveal class="anim-fade-up ui-card flex flex-col justify-between p-6">
                        <div>
                            <div class="text-xs font-semibold text-crimson-700">Amplop Pita</div>
                            <h3 class="mt-1.5 text-base font-semibold text-cocoa-900">Pita Merah</h3>
                            <p class="mt-2 text-xs leading-relaxed text-cocoa-600">Segel lilin terbuka saat digulir, kartu undangan meluncur keluar, dilanjutkan galeri foto dan jadwal.</p>
                        </div>
                        @if ($featuredTheme)
                            <a href="{{ route('public.theme.demo', $featuredTheme) }}" target="_blank" class="mt-4 inline-block text-xs font-semibold text-crimson-700 underline underline-offset-4">Lihat Demo</a>
                        @endif
                    </div>

                    <div x-reveal class="anim-fade-up anim-delay-1 ui-card flex flex-col justify-between p-6">
                        <div>
                            <div class="text-xs font-semibold text-crimson-700">Surat Kabar</div>
                            <h3 class="mt-1.5 text-base font-semibold text-cocoa-900">Edisi Khusus</h3>
                            <p class="mt-2 text-xs leading-relaxed text-cocoa-600">Tajuk koran klasik, kisah cinta dua kolom berita, dan kotak jadwal bergaya pengumuman cetak.</p>
                        </div>
                        @if ($koranTheme)
                            <a href="{{ route('public.theme.demo', $koranTheme) }}" target="_blank" class="mt-4 inline-block text-xs font-semibold text-crimson-700 underline underline-offset-4">Lihat Demo</a>
                        @endif
                    </div>

                    <div x-reveal class="anim-fade-up anim-delay-2 ui-card flex flex-col justify-between p-6">
                        <div>
                            <div class="text-xs font-semibold text-crimson-700">Tiket Pesawat</div>
                            <h3 class="mt-1.5 text-base font-semibold text-cocoa-900">Tiket Bahagia</h3>
                            <p class="mt-2 text-xs leading-relaxed text-cocoa-600">Pesawat melintas di jalur rute, potongan tiket sobek saat dibuka, dilengkapi foto polaroid.</p>
                        </div>
                        @if ($boardingTheme)
                            <a href="{{ route('public.theme.demo', $boardingTheme) }}" target="_blank" class="mt-4 inline-block text-xs font-semibold text-crimson-700 underline underline-offset-4">Lihat Demo</a>
                        @endif
                    </div>

                    <div x-reveal class="anim-fade-up anim-delay-3 ui-card flex flex-col justify-between p-6">
                        <div>
                            <div class="text-xs font-semibold text-crimson-700">Sinema &amp; Musik</div>
                            <h3 class="mt-1.5 text-base font-semibold text-cocoa-900">Nikahflix &amp; Playlist</h3>
                            <p class="mt-2 text-xs leading-relaxed text-cocoa-600">Poster film berisi rangkaian acara atau tampilan album lagu lengkap dengan daftar momen.</p>
                        </div>
                        <div class="mt-4 flex gap-4 text-xs font-semibold text-crimson-700">
                            @if ($nikahflixTheme)
                                <a href="{{ route('public.theme.demo', $nikahflixTheme) }}" target="_blank" class="underline underline-offset-4">Nikahflix</a>
                            @endif
                            @if ($spotifyTheme)
                                <a href="{{ route('public.theme.demo', $spotifyTheme) }}" target="_blank" class="underline underline-offset-4">Playlist</a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="tema" x-data="{ activeFilter: 'all' }" class="apple-band bg-white">
            <div class="mx-auto max-w-6xl px-4 py-16 sm:px-6 sm:py-22">
                <div class="space-y-5">
                    <x-ui.section-header title="Koleksi tema sesuai acara" description="Pilih jenis acara untuk melihat tema dan contoh isi yang sesuai." />
                    <div class="no-scrollbar flex gap-2 overflow-x-auto pb-1 sm:flex-wrap sm:overflow-visible">
                        <button type="button" x-on:click="activeFilter = 'all'" :class="activeFilter === 'all' ? 'bg-crimson-700 text-white shadow-md' : 'bg-crimson-50 text-cocoa-700'" class="shrink-0 rounded-full px-4 py-2 text-xs font-medium transition">
                            Semua ({{ $themes->count() }})
                        </button>
                        @foreach ($eventTypes as $et)
                            <button type="button" x-on:click="activeFilter = '{{ $et->id }}'" :class="activeFilter === '{{ $et->id }}' ? 'bg-crimson-700 text-white shadow-md' : 'bg-crimson-50 text-cocoa-700'" class="shrink-0 rounded-full px-4 py-2 text-xs font-medium transition">
                                {{ $et->name }}
                            </button>
                        @endforeach
                    </div>
                </div>

                <div class="mt-9 grid gap-7 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($themes as $theme)
                        @php
                            $previewMeta = DemoContentFactory::cardPreviewForTheme($theme);
                            $conceptText = ThemeTemplateCatalog::conceptLabel($theme->layout_style ?? 'editorial');
                            $photoTone = ThemeTemplateCatalog::photoToneClass($theme->layout_style ?? 'editorial');
                        @endphp
                        <article
                            x-reveal
                            x-show="activeFilter === 'all' || activeFilter === '{{ $theme->event_type_id }}'"
                            class="{{ $theme->style_token }} anim-fade-up ui-elevated ui-hover-lift flex flex-col overflow-hidden rounded-2xl bg-white"
                        >
                            <div class="relative aspect-[4/5] w-full overflow-hidden inv-canvas">
                                @if ($theme->preview_image_path)
                                    <img src="{{ str_starts_with($theme->preview_image_path, 'images/') ? asset($theme->preview_image_path) : asset('storage/'.$theme->preview_image_path) }}" alt="Tema {{ $theme->name }}" loading="lazy" class="{{ $photoTone }} h-full w-full object-cover transition duration-500 hover:scale-105">
                                    <div class="inv-cover-scrim absolute inset-0 flex flex-col justify-between p-4 text-white">
                                        <div class="flex items-start justify-between gap-2">
                                            <span class="rounded-full bg-white/90 px-2.5 py-0.5 text-[10px] font-medium text-cocoa-900">
                                                {{ $theme->eventType?->name ?? 'Semua Acara' }}
                                            </span>
                                            <span class="rounded-full inv-accent-btn px-2.5 py-0.5 text-[10px] font-medium">
                                                {{ $conceptText }}
                                            </span>
                                        </div>
                                        <div class="pb-1 text-center">
                                            <div class="text-[11px] text-white/85">{{ $previewMeta['subtitle'] }}</div>
                                            <div class="mt-0.5 text-xl font-semibold tracking-tight">{{ $previewMeta['title'] }}</div>
                                        </div>
                                    </div>
                                @else
                                    <div class="flex h-full flex-col items-center justify-center p-6 text-center">
                                        <div class="inv-accent-text text-xs font-medium">{{ $previewMeta['badge'] }}</div>
                                        <div class="mt-2 text-2xl font-semibold">{{ $previewMeta['title'] }}</div>
                                    </div>
                                @endif
                            </div>

                            <div class="flex flex-1 flex-col justify-between p-4">
                                <div class="flex items-center justify-between gap-2">
                                    <div>
                                        <h3 class="text-sm font-semibold text-cocoa-900">{{ $theme->name }}</h3>
                                        <div class="text-[11px] text-cocoa-500">Tier {{ ucfirst($theme->tier_level) }}</div>
                                    </div>
                                    <span class="h-3.5 w-3.5 rounded-full inv-accent-btn shadow-sm"></span>
                                </div>
                                <div class="mt-4 grid grid-cols-2 gap-2">
                                    <x-ui.button variant="secondary" size="sm" :href="route('public.theme.demo', $theme)" target="_blank" class="w-full">
                                        Demo
                                    </x-ui.button>
                                    <x-ui.button size="sm" :href="auth()->check() ? route('customer.invitations.create') : route('register')" class="w-full">
                                        Pakai
                                    </x-ui.button>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        <section id="fitur" class="apple-band bg-cream-200">
            <div class="mx-auto max-w-6xl px-4 py-16 sm:px-6 sm:py-22">
                <x-ui.section-header title="Semua kebutuhan acaramu di satu tempat" description="Dari daftar tamu, arah lokasi, sampai ucapan doa yang bisa dibaca kembali kapan saja." />

                <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    <div x-reveal class="anim-fade-up ui-card ui-hover-lift p-6">
                        <div class="inline-flex h-11 w-11 items-center justify-center rounded-xl bg-crimson-50 text-crimson-700">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                        </div>
                        <h3 class="mt-4 text-base font-semibold text-cocoa-900">Ubah Langsung di Layar</h3>
                        <p class="mt-1.5 text-sm leading-relaxed text-cocoa-600">Ganti nama mempelai, jam akad, atau sambutan cukup dengan mengetuk tulisannya langsung di layar.</p>
                    </div>

                    <div x-reveal class="anim-fade-up anim-delay-1 ui-card ui-hover-lift p-6">
                        <div class="inline-flex h-11 w-11 items-center justify-center rounded-xl bg-crimson-50 text-crimson-700">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                        <h3 class="mt-4 text-base font-semibold text-cocoa-900">Peta Lokasi &amp; Kalender</h3>
                        <p class="mt-1.5 text-sm leading-relaxed text-cocoa-600">Tamu langsung tahu rute menuju lokasi lewat Google Maps dan bisa menyimpan tanggal acara di kalender HP.</p>
                    </div>

                    <div x-reveal class="anim-fade-up anim-delay-2 ui-card ui-hover-lift p-6">
                        <div class="inline-flex h-11 w-11 items-center justify-center rounded-xl bg-crimson-50 text-crimson-700">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2z"/></svg>
                        </div>
                        <h3 class="mt-4 text-base font-semibold text-cocoa-900">Lagu Pilihan dari YouTube</h3>
                        <p class="mt-1.5 text-sm leading-relaxed text-cocoa-600">Tempel tautan lagu favorit kalian dari YouTube dan atur detik mulainya. Hanya lagunya yang mengalun pelan.</p>
                    </div>

                    <div x-reveal class="anim-fade-up ui-card ui-hover-lift p-6">
                        <div class="inline-flex h-11 w-11 items-center justify-center rounded-xl bg-crimson-50 text-crimson-700">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8V7m0 10v1m8-6a8 8 0 11-16 0 8 8 0 0116 0z"/></svg>
                        </div>
                        <h3 class="mt-4 text-base font-semibold text-cocoa-900">Amplop &amp; Kirim Hadiah</h3>
                        <p class="mt-1.5 text-sm leading-relaxed text-cocoa-600">Sertakan nomor rekening, QRIS pribadi, atau alamat kirim kado untuk sahabat yang berhalangan datang.</p>
                    </div>

                    <div x-reveal class="anim-fade-up anim-delay-1 ui-card ui-hover-lift p-6">
                        <div class="inline-flex h-11 w-11 items-center justify-center rounded-xl bg-crimson-50 text-crimson-700">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                        </div>
                        <h3 class="mt-4 text-base font-semibold text-cocoa-900">Ucapan, Doa &amp; Kehadiran</h3>
                        <p class="mt-1.5 text-sm leading-relaxed text-cocoa-600">Tamu dapat mengirim doa, memberi reaksi, dan mengonfirmasi jumlah yang hadir. Rekapnya siap diunduh.</p>
                    </div>

                    <div x-reveal class="anim-fade-up anim-delay-2 ui-card ui-hover-lift p-6">
                        <div class="inline-flex h-11 w-11 items-center justify-center rounded-xl bg-crimson-50 text-crimson-700">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                        </div>
                        <h3 class="mt-4 text-base font-semibold text-cocoa-900">Dibantu Langsung Admin</h3>
                        <p class="mt-1.5 text-sm leading-relaxed text-cocoa-600">Bingung memilih tema atau butuh bantuan merapikan isi? Chat admin langsung dari akunmu.</p>
                    </div>
                </div>
            </div>
        </section>

        <section id="paket" class="apple-band bg-white">
            <div class="mx-auto max-w-6xl px-4 py-16 sm:px-6 sm:py-22">
                <div class="flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-end">
                    <x-ui.section-header title="Paket harga" description="Bayar sekali per undangan lewat QRIS, tanpa biaya langganan." />
                    <x-ui.ribbon variant="wax_seal" brand />
                </div>

                <div class="mt-10 grid gap-7 lg:grid-cols-3">
                    @foreach ($packages as $package)
                        <div x-reveal class="anim-fade-up relative flex flex-col justify-between rounded-2xl p-7 transition {{ $package->is_featured ? 'bg-crimson-50 ui-elevated-lg ring-2 ring-crimson-700' : 'bg-white ui-elevated' }}">
                            @if ($package->is_featured)
                                <span class="ribbon-bookmark-flag absolute top-0 right-6 h-10 w-6"></span>
                            @endif

                            <div>
                                <div class="flex items-center gap-2">
                                    <h3 class="text-lg font-semibold text-cocoa-900">{{ $package->name }}</h3>
                                    @if ($package->is_featured)
                                        <x-ui.badge tone="brand">Populer</x-ui.badge>
                                    @endif
                                </div>
                                <p class="mt-2 text-sm text-cocoa-600">{{ $package->tagline }}</p>

                                <div class="mt-6 border-y border-cream-300 py-4">
                                    <div class="text-3xl font-semibold tracking-tight text-cocoa-900 tabular-nums">{{ MoneyFormatter::rupiah($package->price) }}</div>
                                    <div class="mt-1 text-xs text-cocoa-500">
                                        Masa aktif {{ $package->active_days ? $package->active_days.' hari' : 'selamanya' }}
                                    </div>
                                </div>

                                <ul class="mt-5 space-y-2.5 text-sm text-cocoa-700">
                                    <li class="flex items-start gap-2.5">
                                        <svg class="mt-0.5 h-4 w-4 shrink-0 text-crimson-700" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                        <span>Tamu: {{ $package->max_guests ? number_format($package->max_guests, 0, ',', '.').' tamu' : 'Tanpa batas' }}</span>
                                    </li>
                                    <li class="flex items-start gap-2.5">
                                        <svg class="mt-0.5 h-4 w-4 shrink-0 text-crimson-700" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                        <span>Galeri maks {{ $package->max_gallery_photos }} foto</span>
                                    </li>
                                    <li class="flex items-start gap-2.5">
                                        <svg class="mt-0.5 h-4 w-4 shrink-0 text-crimson-700" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                        <span>Tema: {{ implode(', ', array_map('ucfirst', $package->allowed_theme_tiers_json ?? [])) }}</span>
                                    </li>
                                    <li class="flex items-start gap-2.5 {{ $package->allow_rsvp ? '' : 'text-cocoa-400' }}">
                                        <svg class="mt-0.5 h-4 w-4 shrink-0 {{ $package->allow_rsvp ? 'text-crimson-700' : '' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $package->allow_rsvp ? 'M5 13l4 4L19 7' : 'M6 18L18 6M6 6l12 12' }}"/></svg>
                                        <span>RSVP, Ucapan &amp; Reaksi Emoji</span>
                                    </li>
                                    <li class="flex items-start gap-2.5 {{ $package->allow_youtube_music ? '' : 'text-cocoa-400' }}">
                                        <svg class="mt-0.5 h-4 w-4 shrink-0 {{ $package->allow_youtube_music ? 'text-crimson-700' : '' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $package->allow_youtube_music ? 'M5 13l4 4L19 7' : 'M6 18L18 6M6 6l12 12' }}"/></svg>
                                        <span>Musik YouTube (Audio Saja)</span>
                                    </li>
                                    <li class="flex items-start gap-2.5 {{ $package->allow_digital_gift ? '' : 'text-cocoa-400' }}">
                                        <svg class="mt-0.5 h-4 w-4 shrink-0 {{ $package->allow_digital_gift ? 'text-crimson-700' : '' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $package->allow_digital_gift ? 'M5 13l4 4L19 7' : 'M6 18L18 6M6 6l12 12' }}"/></svg>
                                        <span>Amplop Digital &amp; QRIS</span>
                                    </li>
                                    <li class="flex items-start gap-2.5 {{ $package->allow_custom_music ? '' : 'text-cocoa-400' }}">
                                        <svg class="mt-0.5 h-4 w-4 shrink-0 {{ $package->allow_custom_music ? 'text-crimson-700' : '' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $package->allow_custom_music ? 'M5 13l4 4L19 7' : 'M6 18L18 6M6 6l12 12' }}"/></svg>
                                        <span>Unggah Musik Sendiri</span>
                                    </li>
                                    <li class="flex items-start gap-2.5 {{ $package->allow_cover_video ? '' : 'text-cocoa-400' }}">
                                        <svg class="mt-0.5 h-4 w-4 shrink-0 {{ $package->allow_cover_video ? 'text-crimson-700' : '' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $package->allow_cover_video ? 'M5 13l4 4L19 7' : 'M6 18L18 6M6 6l12 12' }}"/></svg>
                                        <span>Video Sampul Looping</span>
                                    </li>
                                    <li class="flex items-start gap-2.5 {{ $package->allow_qr_checkin ? '' : 'text-cocoa-400' }}">
                                        <svg class="mt-0.5 h-4 w-4 shrink-0 {{ $package->allow_qr_checkin ? 'text-crimson-700' : '' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $package->allow_qr_checkin ? 'M5 13l4 4L19 7' : 'M6 18L18 6M6 6l12 12' }}"/></svg>
                                        <span>Check-in Tamu di Lokasi</span>
                                    </li>
                                    <li class="flex items-start gap-2.5 {{ $package->remove_branding ? '' : 'text-cocoa-400' }}">
                                        <svg class="mt-0.5 h-4 w-4 shrink-0 {{ $package->remove_branding ? 'text-crimson-700' : '' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $package->remove_branding ? 'M5 13l4 4L19 7' : 'M6 18L18 6M6 6l12 12' }}"/></svg>
                                        <span>Tanpa Watermark {{ $siteName }}</span>
                                    </li>
                                </ul>
                            </div>

                            <x-ui.button :href="auth()->check() ? route('customer.invitations.create') : route('register')" :variant="$package->is_featured ? 'primary' : 'secondary'" class="mt-8 w-full">
                                Pilih {{ $package->name }}
                            </x-ui.button>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <section id="faq" x-data="{ openIndex: 0 }" class="apple-band bg-cream-200">
            <div class="mx-auto max-w-3xl px-4 py-16 sm:px-6 sm:py-20">
                <x-ui.section-header title="Pertanyaan umum" />

                <div class="mt-8 divide-y divide-cream-300 rounded-2xl bg-white ui-elevated">
                    <div class="p-5 sm:p-6">
                        <button type="button" x-on:click="openIndex = openIndex === 0 ? -1 : 0" class="flex w-full items-center justify-between gap-4 text-left text-sm font-semibold text-cocoa-900">
                            <span>Apakah bisa coba buat dulu sebelum bayar?</span>
                            <span x-text="openIndex === 0 ? '-' : '+'" class="text-lg text-crimson-700"></span>
                        </button>
                        <p x-show="openIndex === 0" class="mt-2.5 text-sm leading-relaxed text-cocoa-600">
                            Bisa. Daftar akun gratis, ketik teks dan pasang foto langsung di kanvas undangan, lalu lihat hasilnya di HP. Pembayaran baru dilakukan saat undangan siap dibagikan ke tamu.
                        </p>
                    </div>

                    <div class="p-5 sm:p-6">
                        <button type="button" x-on:click="openIndex = openIndex === 1 ? -1 : 1" class="flex w-full items-center justify-between gap-4 text-left text-sm font-semibold text-cocoa-900">
                            <span>Apakah musik bisa ambil langsung dari YouTube?</span>
                            <span x-text="openIndex === 1 ? '-' : '+'" class="text-lg text-crimson-700"></span>
                        </button>
                        <p x-show="openIndex === 1" x-cloak class="mt-2.5 text-sm leading-relaxed text-cocoa-600">
                            Bisa. Di editor undangan, tempel tautan YouTube lalu tentukan menit dan detik mulai yang diinginkan. Hanya audio yang berputar, tanpa kotak video di layar.
                        </p>
                    </div>

                    <div class="p-5 sm:p-6">
                        <button type="button" x-on:click="openIndex = openIndex === 2 ? -1 : 2" class="flex w-full items-center justify-between gap-4 text-left text-sm font-semibold text-cocoa-900">
                            <span>Bagaimana cara pembayarannya?</span>
                            <span x-text="openIndex === 2 ? '-' : '+'" class="text-lg text-crimson-700"></span>
                        </button>
                        <p x-show="openIndex === 2" x-cloak class="mt-2.5 text-sm leading-relaxed text-cocoa-600">
                            Pembayaran memakai QRIS dengan nominal otomatis yang bisa dipindai dari semua aplikasi bank dan dompet digital, lalu unggah bukti bayar agar admin segera mengaktifkan link undangan Anda.
                        </p>
                    </div>
                </div>
            </div>
        </section>
    </main>

    @if ($hasLandingMusic)
        <div
            x-data="landingMusicPlayer({
                audioUrl: @js($landingAudioUrl),
                youtubeId: @js($landingYoutubeId),
                startSeconds: @js($landingYoutubeStart)
            })"
            class="fixed right-4 bottom-5 z-40"
        >
            @if ($landingYoutubeId)
                <div class="sr-only-player" aria-hidden="true">
                    <div x-ref="ytMount"></div>
                </div>
            @elseif ($landingAudioUrl)
                <audio x-ref="bgm" loop preload="none">
                    <source src="{{ $landingAudioUrl }}">
                </audio>
            @endif
            <button type="button" x-on:click="toggle()" class="inline-flex items-center gap-2 rounded-full bg-crimson-700 px-4 py-2.5 text-xs font-medium text-white shadow-xl transition hover:bg-crimson-800">
                <svg x-show="!playing" class="h-3.5 w-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                <svg x-show="playing" x-cloak class="anim-vinyl-spin h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="2.5"/></svg>
                <span x-text="playing ? 'Jeda' : 'Putar Musik'"></span>
            </button>
        </div>
    @endif

    <x-ui.site-footer />
</x-layouts.public>
