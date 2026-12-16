@php
    use App\Support\MoneyFormatter;
    $waDigits = preg_replace('/[^0-9]/', '', $adminWhatsapp);
    $waIntl = str_starts_with($waDigits, '0') ? '62'.substr($waDigits, 1) : $waDigits;
    $featuredTheme = $themes->firstWhere('code', 'crimson-ribbon') ?? $themes->first();
    $nikahflixTheme = $themes->firstWhere('code', 'nikahflix');
    $spotifyTheme = $themes->firstWhere('code', 'playlist-cinta');
@endphp
<x-layouts.public :title="$siteTagline" :siteName="$siteName">
    <header x-data="{ navOpen: false }" class="sticky top-0 z-40 bg-white/95 shadow-[0_1px_0_rgba(37,23,15,0.06)]">
        <div class="mx-auto flex h-16 max-w-6xl items-center justify-between px-4 sm:px-6">
            <a href="{{ route('landing') }}" class="flex items-center">
                <x-ui.brand-logo variant="crimson" size="md" />
            </a>

            <nav class="hidden items-center gap-8 text-sm font-medium text-cocoa-700 md:flex">
                <a href="#tema" class="transition hover:text-crimson-700">Tema</a>
                <a href="#konsep" class="transition hover:text-crimson-700">Konsep Khusus</a>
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
                    <x-ui.button :href="route('register')" size="sm">{{ $ctaPrimaryLabel }}</x-ui.button>
                @endauth
            </div>

            <div class="flex items-center gap-2 md:hidden">
                @auth
                    <x-ui.button :href="auth()->user()->isAdmin() ? route('admin.dashboard') : route('customer.dashboard')" size="sm">Dashboard</x-ui.button>
                @else
                    <x-ui.button :href="route('register')" size="sm">Buat Gratis</x-ui.button>
                @endauth
                <button type="button" x-on:click="navOpen = !navOpen" aria-label="Buka menu" class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-cream-200 text-cocoa-900">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M4 12h16M4 17h16" />
                    </svg>
                </button>
            </div>
        </div>

        <div x-show="navOpen" x-cloak class="bg-white px-4 py-4 shadow-lg md:hidden">
            <div class="flex flex-col gap-1 text-sm font-medium text-cocoa-800">
                <a href="#tema" x-on:click="navOpen = false" class="rounded-lg px-3 py-2.5 hover:bg-crimson-50 hover:text-crimson-800">Pilihan Tema</a>
                <a href="#konsep" x-on:click="navOpen = false" class="rounded-lg px-3 py-2.5 hover:bg-crimson-50 hover:text-crimson-800">Konsep Khusus</a>
                <a href="#fitur" x-on:click="navOpen = false" class="rounded-lg px-3 py-2.5 hover:bg-crimson-50 hover:text-crimson-800">Fitur Undangan</a>
                <a href="#paket" x-on:click="navOpen = false" class="rounded-lg px-3 py-2.5 hover:bg-crimson-50 hover:text-crimson-800">Paket Harga</a>
                <a href="#faq" x-on:click="navOpen = false" class="rounded-lg px-3 py-2.5 hover:bg-crimson-50 hover:text-crimson-800">Pertanyaan Umum</a>
                @guest
                    <a href="{{ route('login') }}" class="mt-2 rounded-lg bg-cream-200 px-3 py-2.5 text-center font-medium text-cocoa-900">Masuk ke Akun</a>
                @endguest
            </div>
        </div>
    </header>

    <main>
        <section class="relative overflow-hidden bg-white">
            <img src="{{ asset('images/demo/wedding-krem.jpg') }}" alt="" aria-hidden="true" class="pointer-events-none absolute inset-0 h-full w-full object-cover opacity-15">
            <div class="landing-hero-backdrop pointer-events-none absolute inset-0"></div>

            <div class="relative mx-auto grid max-w-6xl gap-12 px-4 py-12 sm:px-6 lg:grid-cols-12 lg:items-center lg:py-20">
                <div class="lg:col-span-7">
                    <x-ui.ribbon variant="bow_top" brand class="-ml-2 mb-3" />

                    <h1 class="text-3xl font-semibold leading-tight tracking-tight text-cocoa-900 sm:text-5xl sm:leading-[1.15]">
                        {{ $heroHeadline }}
                    </h1>
                    <p class="mt-4 max-w-xl text-sm leading-relaxed text-cocoa-700 sm:text-base">
                        {{ $heroSubheadline }}
                    </p>

                    <div class="mt-8 flex flex-col gap-3 sm:flex-row sm:items-center">
                        <x-ui.button :href="auth()->check() ? route('customer.invitations.create') : route('register')" class="w-full sm:w-auto">
                            {{ $ctaPrimaryLabel }}
                        </x-ui.button>
                        <x-ui.button variant="secondary" href="#tema" class="w-full sm:w-auto">
                            Lihat {{ $themes->count() }} Pilihan Tema
                        </x-ui.button>
                    </div>

                    <div class="mt-10 grid grid-cols-3 gap-4 pt-2 text-xs text-cocoa-700 sm:max-w-lg">
                        <div>
                            <div class="font-semibold text-crimson-700">Edit Langsung</div>
                            <div class="mt-0.5">Ketik teks dan ganti foto langsung di undangan</div>
                        </div>
                        <div>
                            <div class="font-semibold text-crimson-700">Tampilan 1 Layar</div>
                            <div class="mt-0.5">Geser halus per halaman lengkap dengan peta dan RSVP</div>
                        </div>
                        <div>
                            <div class="font-semibold text-crimson-700">Bayar via QRIS</div>
                            <div class="mt-0.5">Coba buat gratis dulu, bayar saat siap sebar</div>
                        </div>
                    </div>
                </div>

                <div
                    x-data="{
                        activeSlide: 0,
                        slides: [
                            { label: 'Pita Merah', couple: 'Raka & Naya', meta: 'Sabtu, 14 November di Bandung', image: '{{ asset($featuredTheme?->preview_image_path ?? 'images/demo/wedding-crimson.jpg') }}', url: '{{ $featuredTheme ? route('public.theme.demo', $featuredTheme) : '#tema' }}', kind: 'editorial' },
                            { label: 'Nikahflix', couple: 'Raka & Naya', meta: '2026 Tayang Perdana di Bandung', image: '{{ asset($nikahflixTheme?->preview_image_path ?? 'images/demo/wedding-cinema.jpg') }}', url: '{{ $nikahflixTheme ? route('public.theme.demo', $nikahflixTheme) : '#tema' }}', kind: 'netflix' },
                            { label: 'Playlist Cinta', couple: 'Raka & Naya', meta: 'Lagu Pilihan Hari Bahagia', image: '{{ asset($spotifyTheme?->preview_image_path ?? 'images/demo/wedding-music.jpg') }}', url: '{{ $spotifyTheme ? route('public.theme.demo', $spotifyTheme) : '#tema' }}', kind: 'spotify' }
                        ],
                        init() {
                            window.setInterval(() => {
                                this.activeSlide = (this.activeSlide + 1) % this.slides.length;
                            }, 4600);
                        }
                    }"
                    class="phone-ip18-stage relative mx-auto w-full max-w-[272px] sm:max-w-[292px] lg:col-span-5"
                >
                    <div class="phone-ip18-3d">
                        <span class="phone-ip18-btn-left-1"></span>
                        <span class="phone-ip18-btn-left-2"></span>
                        <span class="phone-ip18-btn-right"></span>

                        <div class="phone-ip18-screen">
                            <span class="phone-ip18-island"></span>

                            <template x-for="(slide, idx) in slides" :key="slide.label">
                                <div x-show="activeSlide === idx" x-transition.opacity.duration.500ms class="absolute inset-0">
                                    <img :src="slide.image" :alt="slide.label" class="anim-cover-zoom h-full w-full object-cover">
                                    <div class="inv-cover-scrim absolute inset-0 flex flex-col justify-between px-5 pt-11 pb-5 text-center text-white">
                                        <div class="flex flex-col items-center">
                                            <span x-show="slide.kind === 'netflix'" class="text-[10px] font-bold tracking-[0.26em] text-red-500">CERITA HARI ORIGINAL</span>
                                            <span x-show="slide.kind === 'spotify'" class="inline-flex items-center gap-1.5 rounded-full bg-emerald-500/20 px-2.5 py-0.5 text-[10px] font-semibold text-emerald-300">Sedang Diputar</span>
                                            <span x-show="slide.kind === 'editorial'" class="text-[10px] font-medium uppercase tracking-[0.22em] text-cream-200">Undangan Pernikahan</span>
                                        </div>

                                        <div>
                                            <div class="text-2xl font-semibold tracking-tight" x-text="slide.couple"></div>
                                            <div class="mt-1 text-[11px] text-cream-200" x-text="slide.meta"></div>
                                            <div class="mt-3 rounded-xl bg-white/95 px-3.5 py-2.5 text-cocoa-900 shadow-lg">
                                                <div class="text-[10px] text-cocoa-500">Kepada Yth.</div>
                                                <div class="mt-0.5 text-xs font-semibold">Budi Santoso</div>
                                            </div>
                                            <a :href="slide.url" target="_blank" class="mt-2.5 block w-full rounded-lg bg-crimson-700 py-2.5 text-xs font-medium text-white shadow-lg transition hover:bg-crimson-800">
                                                Buka Demo <span x-text="slide.label"></span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>

                    <div class="mt-5 flex justify-center gap-2">
                        <template x-for="(slide, idx) in slides" :key="slide.label">
                            <button type="button" x-on:click="activeSlide = idx" :class="activeSlide === idx ? 'bg-crimson-700 text-white shadow-sm' : 'bg-white text-cocoa-700 shadow-sm'" class="rounded-full px-3 py-1 text-[11px] font-medium transition">
                                <span x-text="slide.label"></span>
                            </button>
                        </template>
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

        <section id="konsep" class="relative overflow-hidden bg-cocoa-950 text-white">
            <img src="{{ asset('images/demo/wedding-espresso.jpg') }}" alt="" aria-hidden="true" class="pointer-events-none absolute inset-0 h-full w-full object-cover opacity-35">
            <div class="landing-photo-scrim pointer-events-none absolute inset-0"></div>

            <div class="relative mx-auto max-w-6xl px-4 py-16 sm:px-6 sm:py-22">
                <div class="max-w-2xl">
                    <h2 class="text-2xl font-semibold tracking-tight text-white sm:text-3xl">Beda cerita, beda gaya undangan</h2>
                    <p class="mt-2.5 text-sm leading-relaxed text-cream-200 sm:text-base">
                        Selain gaya kartu undangan klasik dengan amplop segel lilin dan pita satin, tersedia tema konsep film layar lebar, album musik, hingga sampul video bergerak.
                    </p>
                </div>

                <div class="mt-10 grid gap-6 md:grid-cols-3">
                    <div x-reveal class="anim-fade-up overflow-hidden rounded-2xl bg-black/55 shadow-2xl ring-1 ring-white/15">
                        <div class="relative aspect-[16/10] overflow-hidden">
                            <img src="{{ asset('images/demo/wedding-crimson.jpg') }}" alt="Amplop Segel Lilin" loading="lazy" class="h-full w-full object-cover transition duration-700 hover:scale-105">
                            <div class="inv-cover-scrim absolute inset-0"></div>
                            <div class="absolute bottom-3 left-4 text-xs font-semibold text-white">Amplop &amp; Pita Satin</div>
                        </div>
                        <div class="p-5">
                            <p class="text-xs leading-relaxed text-cream-200">Tamu mengetuk segel lilin untuk membuka amplop undangan, lalu menggeser tiap bagian penuh satu layar.</p>
                            @if ($featuredTheme)
                                <a href="{{ route('public.theme.demo', $featuredTheme) }}" target="_blank" class="mt-4 inline-block text-xs font-semibold text-white underline underline-offset-4">Coba Pita Merah</a>
                            @endif
                        </div>
                    </div>

                    <div x-reveal class="anim-fade-up overflow-hidden rounded-2xl bg-black/55 shadow-2xl ring-1 ring-white/15">
                        <div class="relative aspect-[16/10] overflow-hidden">
                            <img src="{{ asset('images/demo/wedding-cinema.jpg') }}" alt="Tema Nikahflix" loading="lazy" class="h-full w-full object-cover transition duration-700 hover:scale-105">
                            <div class="inv-cover-scrim absolute inset-0"></div>
                            <div class="absolute bottom-3 left-4 text-xs font-semibold text-red-400">Nikahflix</div>
                        </div>
                        <div class="p-5">
                            <p class="text-xs leading-relaxed text-cream-200">Tampilan poster film layar lebar lengkap dengan daftar pemeran utama, episode akad dan resepsi, serta galeri cuplikan.</p>
                            @if ($nikahflixTheme)
                                <a href="{{ route('public.theme.demo', $nikahflixTheme) }}" target="_blank" class="mt-4 inline-block text-xs font-semibold text-white underline underline-offset-4">Coba Nikahflix</a>
                            @endif
                        </div>
                    </div>

                    <div x-reveal class="anim-fade-up overflow-hidden rounded-2xl bg-black/55 shadow-2xl ring-1 ring-white/15">
                        <div class="relative aspect-[16/10] overflow-hidden">
                            <img src="{{ asset('images/demo/wedding-music.jpg') }}" alt="Tema Playlist Cinta" loading="lazy" class="h-full w-full object-cover transition duration-700 hover:scale-105">
                            <div class="inv-cover-scrim absolute inset-0"></div>
                            <div class="absolute bottom-3 left-4 text-xs font-semibold text-emerald-400">Playlist Cinta</div>
                        </div>
                        <div class="p-5">
                            <p class="text-xs leading-relaxed text-cream-200">Dirancang seperti pemutar album musik lengkap dengan daftar lagu perjalanan cinta, lirik doa, dan tombol putar musik latar.</p>
                            @if ($spotifyTheme)
                                <a href="{{ route('public.theme.demo', $spotifyTheme) }}" target="_blank" class="mt-4 inline-block text-xs font-semibold text-white underline underline-offset-4">Coba Playlist Cinta</a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="tema" x-data="{ activeFilter: 'all' }" class="bg-cream-200/70">
            <div class="mx-auto max-w-6xl px-4 py-16 sm:px-6 sm:py-22">
                <div class="space-y-5">
                    <x-ui.section-header title="Koleksi tema siap pakai" description="Setiap tema punya karakter pembuka, susunan halaman, dan warna peta sendiri. Klik Lihat Demo untuk mencoba langsung." />
                    <div class="no-scrollbar flex gap-2 overflow-x-auto pb-1 sm:flex-wrap sm:overflow-visible">
                        <button type="button" x-on:click="activeFilter = 'all'" :class="activeFilter === 'all' ? 'bg-crimson-700 text-white shadow-md' : 'bg-white text-cocoa-700 shadow-sm'" class="shrink-0 rounded-full px-4 py-2 text-xs font-medium transition">
                            Semua ({{ $themes->count() }})
                        </button>
                        @foreach ($eventTypes as $et)
                            <button type="button" x-on:click="activeFilter = '{{ $et->id }}'" :class="activeFilter === '{{ $et->id }}' ? 'bg-crimson-700 text-white shadow-md' : 'bg-white text-cocoa-700 shadow-sm'" class="shrink-0 rounded-full px-4 py-2 text-xs font-medium transition">
                                {{ $et->name }}
                            </button>
                        @endforeach
                    </div>
                </div>

                <div class="mt-9 grid gap-7 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($themes as $theme)
                        <article
                            x-reveal
                            x-show="activeFilter === 'all' || activeFilter === '{{ $theme->event_type_id }}' || '{{ $theme->event_type_id }}' === ''"
                            class="{{ $theme->style_token }} anim-fade-up ui-elevated ui-hover-lift flex flex-col overflow-hidden rounded-2xl bg-white"
                        >
                            <div class="relative aspect-[4/5] w-full overflow-hidden inv-canvas">
                                @if ($theme->preview_image_path)
                                    <img src="{{ str_starts_with($theme->preview_image_path, 'images/') ? asset($theme->preview_image_path) : asset('storage/'.$theme->preview_image_path) }}" alt="Tema {{ $theme->name }}" loading="lazy" class="h-full w-full object-cover transition duration-500 hover:scale-105">
                                    <div class="inv-cover-scrim absolute inset-0 flex flex-col justify-between p-4 text-white">
                                        <div class="flex items-start justify-between gap-2">
                                            <span class="rounded-full bg-white/90 px-2.5 py-0.5 text-[10px] font-medium text-cocoa-900">
                                                {{ $theme->layout_style === 'netflix' ? 'Konsep Film' : ($theme->layout_style === 'spotify' ? 'Konsep Musik' : ($theme->eventType?->name ?? 'Semua Acara')) }}
                                            </span>
                                            @if ($theme->ribbon_variant === 'bookmark')
                                                <span class="ribbon-bookmark-flag -mt-4 h-9 w-5 shadow-md"></span>
                                            @else
                                                <span class="rounded-full inv-accent-btn px-2.5 py-0.5 text-[10px] font-medium">
                                                    {{ ucfirst($theme->tier_level) }}
                                                </span>
                                            @endif
                                        </div>
                                        <div class="pb-1 text-center">
                                            <div class="text-[11px] text-cream-200">{{ $theme->name }}</div>
                                            <div class="mt-0.5 text-xl font-semibold tracking-tight">Raka &amp; Naya</div>
                                        </div>
                                    </div>
                                @else
                                    <div class="flex h-full flex-col items-center justify-center p-6 text-center">
                                        <div class="inv-accent-text text-xs font-medium">{{ $theme->eventType?->name ?? 'Semua Acara' }}</div>
                                        <div class="mt-2 text-2xl font-semibold">Raka &amp; Naya</div>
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
                                        Lihat Demo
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

        <section id="fitur" class="bg-white">
            <div class="mx-auto max-w-6xl px-4 py-16 sm:px-6 sm:py-22">
                <x-ui.section-header title="Lengkap untuk tamu dan tuan rumah" description="Semua bagian disusun ringan, jelas di layar HP, dan bisa diubah kapan saja." />

                <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    <div x-reveal class="anim-fade-up ui-card ui-hover-lift p-6">
                        <div class="inline-flex h-11 w-11 items-center justify-center rounded-xl bg-crimson-50 text-crimson-700">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                        </div>
                        <h3 class="mt-4 text-base font-semibold text-cocoa-900">Ketik Langsung di Kanvas</h3>
                        <p class="mt-1.5 text-sm leading-relaxed text-cocoa-600">Klik langsung nama, tanggal, atau foto di tampilan undangan untuk menggantinya, sementara tata letak tetap rapi mengikuti tema.</p>
                    </div>

                    <div x-reveal class="anim-fade-up ui-card ui-hover-lift p-6">
                        <div class="inline-flex h-11 w-11 items-center justify-center rounded-xl bg-crimson-50 text-crimson-700">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                        <h3 class="mt-4 text-base font-semibold text-cocoa-900">Peta Interaktif Sesuai Tema</h3>
                        <p class="mt-1.5 text-sm leading-relaxed text-cocoa-600">Peta lokasi menyatu dengan warna tema undangan, bisa diklik langsung ke Google Maps dan simpan jadwal ke kalender.</p>
                    </div>

                    <div x-reveal class="anim-fade-up ui-card ui-hover-lift p-6">
                        <div class="inline-flex h-11 w-11 items-center justify-center rounded-xl bg-crimson-50 text-crimson-700">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                        </div>
                        <h3 class="mt-4 text-base font-semibold text-cocoa-900">Ucapan, Doa &amp; Reaksi Emoji</h3>
                        <p class="mt-1.5 text-sm leading-relaxed text-cocoa-600">Tamu bisa mengirim doa dan memberi reaksi emoji langsung di halaman ucapan tanpa membuat undangan terasa berat.</p>
                    </div>

                    <div x-reveal class="anim-fade-up ui-card ui-hover-lift p-6">
                        <div class="inline-flex h-11 w-11 items-center justify-center rounded-xl bg-crimson-50 text-crimson-700">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8V7m0 10v1m8-6a8 8 0 11-16 0 8 8 0 0116 0z"/></svg>
                        </div>
                        <h3 class="mt-4 text-base font-semibold text-cocoa-900">Amplop Digital &amp; QRIS</h3>
                        <p class="mt-1.5 text-sm leading-relaxed text-cocoa-600">Tampilkan nomor rekening bank, dompet digital, QRIS pribadi, atau alamat kirim kado lengkap dengan tombol salin.</p>
                    </div>

                    <div x-reveal class="anim-fade-up ui-card ui-hover-lift p-6">
                        <div class="inline-flex h-11 w-11 items-center justify-center rounded-xl bg-crimson-50 text-crimson-700">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <h3 class="mt-4 text-base font-semibold text-cocoa-900">Rekap RSVP &amp; Unduh Data</h3>
                        <p class="mt-1.5 text-sm leading-relaxed text-cocoa-600">Pantau siapa yang hadir, sesi pilihan, jumlah tamu, dan catatan khusus, lalu unduh daftar hadir format CSV.</p>
                    </div>

                    <div x-reveal class="anim-fade-up ui-card ui-hover-lift p-6">
                        <div class="inline-flex h-11 w-11 items-center justify-center rounded-xl bg-crimson-50 text-crimson-700">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                        </div>
                        <h3 class="mt-4 text-base font-semibold text-cocoa-900">Video Sampul &amp; Musik Latar</h3>
                        <p class="mt-1.5 text-sm leading-relaxed text-cocoa-600">Pasang lagu latar pilihan atau unggah video pendek berputar otomatis di sampul untuk paket tertentu.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="relative overflow-hidden bg-cocoa-900 text-white">
            <img src="{{ asset('images/demo/wedding-rose.jpg') }}" alt="" aria-hidden="true" class="pointer-events-none absolute inset-0 h-full w-full object-cover opacity-30">
            <div class="landing-photo-scrim pointer-events-none absolute inset-0"></div>
            <div class="relative mx-auto flex max-w-6xl flex-col items-start justify-between gap-6 px-4 py-14 sm:px-6 md:flex-row md:items-center">
                <div class="max-w-xl">
                    <h2 class="text-2xl font-semibold tracking-tight text-white">Untuk pernikahan, ulang tahun, aqiqah, dan syukuran</h2>
                    <p class="mt-2 text-sm leading-relaxed text-cream-200">Susunan undangan otomatis menyesuaikan jenis acara yang Anda pilih saat membuat draft.</p>
                </div>
                <div class="flex flex-wrap gap-2">
                    @foreach ($eventTypes as $eventType)
                        <span class="rounded-full bg-white/15 px-4 py-2 text-xs font-medium text-white">{{ $eventType->name }}</span>
                    @endforeach
                </div>
            </div>
        </section>

        <section id="paket" class="bg-white">
            <div class="mx-auto max-w-6xl px-4 py-16 sm:px-6 sm:py-22">
                <div class="flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-end">
                    <x-ui.section-header title="Paket harga" description="Bayar sekali per undangan lewat QRIS, tanpa biaya langganan." />
                    <x-ui.ribbon variant="wax_seal" brand />
                </div>

                <div class="mt-10 grid gap-7 lg:grid-cols-3">
                    @foreach ($packages as $package)
                        <div x-reveal class="anim-fade-up relative flex flex-col justify-between rounded-2xl p-7 transition {{ $package->is_featured ? 'bg-crimson-50/70 ui-elevated-lg ring-2 ring-crimson-700' : 'bg-white ui-elevated' }}">
                            @if ($package->is_featured)
                                <span class="ribbon-bookmark-flag absolute top-0 right-6 h-10 w-6"></span>
                            @endif

                            <div>
                                <div class="flex items-center gap-2">
                                    <h3 class="text-lg font-semibold text-cocoa-900">{{ $package->name }}</h3>
                                    @if ($package->is_featured)
                                        <x-ui.badge tone="brand">Paling Dipilih</x-ui.badge>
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
                                        <span>Tamu terdaftar: {{ $package->max_guests ? number_format($package->max_guests, 0, ',', '.').' tamu' : 'Tanpa batas' }}</span>
                                    </li>
                                    <li class="flex items-start gap-2.5">
                                        <svg class="mt-0.5 h-4 w-4 shrink-0 text-crimson-700" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                        <span>Galeri foto maksimal {{ $package->max_gallery_photos }} foto</span>
                                    </li>
                                    <li class="flex items-start gap-2.5">
                                        <svg class="mt-0.5 h-4 w-4 shrink-0 text-crimson-700" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                        <span>Akses tema: {{ implode(', ', array_map('ucfirst', $package->allowed_theme_tiers_json ?? [])) }}</span>
                                    </li>
                                    <li class="flex items-start gap-2.5 {{ $package->allow_rsvp ? '' : 'text-cocoa-400' }}">
                                        <svg class="mt-0.5 h-4 w-4 shrink-0 {{ $package->allow_rsvp ? 'text-crimson-700' : '' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $package->allow_rsvp ? 'M5 13l4 4L19 7' : 'M6 18L18 6M6 6l12 12' }}"/></svg>
                                        <span>RSVP, Ucapan &amp; Reaksi Emoji</span>
                                    </li>
                                    <li class="flex items-start gap-2.5 {{ $package->allow_digital_gift ? '' : 'text-cocoa-400' }}">
                                        <svg class="mt-0.5 h-4 w-4 shrink-0 {{ $package->allow_digital_gift ? 'text-crimson-700' : '' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $package->allow_digital_gift ? 'M5 13l4 4L19 7' : 'M6 18L18 6M6 6l12 12' }}"/></svg>
                                        <span>Amplop Digital, QRIS &amp; Kado</span>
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

        <section id="faq" x-data="{ openIndex: 0 }" class="bg-cream-200/60">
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
                            <span>Apakah isi undangan masih bisa diedit setelah aktif?</span>
                            <span x-text="openIndex === 1 ? '-' : '+'" class="text-lg text-crimson-700"></span>
                        </button>
                        <p x-show="openIndex === 1" x-cloak class="mt-2.5 text-sm leading-relaxed text-cocoa-600">
                            Bisa. Anda tetap bebas memperbarui jadwal, lokasi peta, foto, rekening, maupun daftar tamu kapan saja selama masa aktif berjalan.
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

    <footer class="bg-cocoa-900 text-cream-200">
        <div class="h-1 w-full bg-crimson-700"></div>
        <div class="mx-auto flex max-w-6xl flex-col justify-between gap-6 px-4 py-12 text-sm sm:px-6 md:flex-row md:items-center">
            <div>
                <x-ui.brand-logo variant="light" size="md" />
                <p class="mt-3 max-w-md text-xs leading-relaxed text-cream-300">{{ $footerNote }}</p>
            </div>
            <div class="flex flex-col gap-2 text-xs text-cream-300 sm:flex-row sm:items-center sm:gap-6">
                <span>Email: {{ $supportEmail }}</span>
                <a href="https://wa.me/{{ $waIntl }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 font-medium text-white underline underline-offset-4">
                    WhatsApp Admin ({{ $adminWhatsapp }})
                </a>
            </div>
        </div>
    </footer>
</x-layouts.public>
