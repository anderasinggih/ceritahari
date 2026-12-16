@php
    use App\Support\MoneyFormatter;
    $waDigits = preg_replace('/[^0-9]/', '', $adminWhatsapp);
    $waIntl = str_starts_with($waDigits, '0') ? '62'.substr($waDigits, 1) : $waDigits;
@endphp
<x-layouts.public :title="$siteTagline" :siteName="$siteName">
    <header x-data="{ navOpen: false }" class="sticky top-0 z-40 border-b border-cream-300 bg-white/95">
        <div class="mx-auto flex h-16 max-w-6xl items-center justify-between px-4 sm:px-6">
            <a href="{{ route('landing') }}" class="flex items-center">
                <x-ui.brand-logo variant="dark" size="md" />
            </a>

            <nav class="hidden items-center gap-8 text-sm font-medium text-cocoa-700 md:flex">
                <a href="#tema" class="hover:text-cocoa-900">Tema</a>
                <a href="#fitur" class="hover:text-cocoa-900">Fitur</a>
                <a href="#paket" class="hover:text-cocoa-900">Harga</a>
                <a href="#faq" class="hover:text-cocoa-900">FAQ</a>
            </nav>

            <div class="hidden items-center gap-3 text-sm md:flex">
                @auth
                    <x-ui.button :href="auth()->user()->isAdmin() ? route('admin.dashboard') : route('customer.dashboard')" size="sm">
                        Dashboard
                    </x-ui.button>
                @else
                    <a href="{{ route('login') }}" class="px-3 py-2 font-medium text-cocoa-700 hover:text-cocoa-900">Masuk</a>
                    <x-ui.button :href="route('register')" size="sm">{{ $ctaPrimaryLabel }}</x-ui.button>
                @endauth
            </div>

            <div class="flex items-center gap-2 md:hidden">
                @auth
                    <x-ui.button :href="auth()->user()->isAdmin() ? route('admin.dashboard') : route('customer.dashboard')" size="sm">Dashboard</x-ui.button>
                @else
                    <x-ui.button :href="route('register')" size="sm">Buat Gratis</x-ui.button>
                @endauth
                <button type="button" x-on:click="navOpen = !navOpen" aria-label="Buka menu" class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-cream-300 text-cocoa-800">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M4 12h16M4 17h16" />
                    </svg>
                </button>
            </div>
        </div>

        <div x-show="navOpen" x-cloak class="border-t border-cream-300 bg-white px-4 py-4 md:hidden">
            <div class="flex flex-col gap-1 text-sm font-medium text-cocoa-800">
                <a href="#tema" x-on:click="navOpen = false" class="rounded-lg px-3 py-2.5 hover:bg-cream-200">Pilihan Tema</a>
                <a href="#fitur" x-on:click="navOpen = false" class="rounded-lg px-3 py-2.5 hover:bg-cream-200">Fitur Undangan</a>
                <a href="#paket" x-on:click="navOpen = false" class="rounded-lg px-3 py-2.5 hover:bg-cream-200">Paket Harga</a>
                <a href="#faq" x-on:click="navOpen = false" class="rounded-lg px-3 py-2.5 hover:bg-cream-200">Pertanyaan Umum</a>
                @guest
                    <a href="{{ route('login') }}" class="mt-2 rounded-lg border border-cream-300 px-3 py-2.5 text-center font-medium text-cocoa-800">Masuk ke Akun</a>
                @endguest
            </div>
        </div>
    </header>

    <main>
        <section class="border-b border-cream-300 bg-white">
            <div class="mx-auto grid max-w-6xl gap-10 px-4 py-12 sm:px-6 lg:grid-cols-12 lg:items-center lg:gap-12 lg:py-20">
                <div class="lg:col-span-7">
                    <h1 class="text-3xl font-semibold leading-tight tracking-tight text-cocoa-900 sm:text-5xl sm:leading-[1.15]">
                        {{ $heroHeadline }}
                    </h1>
                    <p class="mt-4 max-w-xl text-sm leading-relaxed text-cocoa-600 sm:text-base">
                        {{ $heroSubheadline }}
                    </p>

                    <div class="mt-7 flex flex-col gap-3 sm:flex-row sm:items-center">
                        <x-ui.button :href="auth()->check() ? route('customer.invitations.create') : route('register')" class="w-full sm:w-auto">
                            {{ $ctaPrimaryLabel }}
                        </x-ui.button>
                        <x-ui.button variant="secondary" href="#tema" class="w-full sm:w-auto">
                            Lihat Demo Tema
                        </x-ui.button>
                    </div>

                    <div class="mt-8 grid grid-cols-3 gap-4 border-t border-cream-300 pt-6 text-xs text-cocoa-600 sm:max-w-lg">
                        <div>
                            <div class="font-semibold text-cocoa-900">Draft Gratis</div>
                            <div class="mt-0.5">Coba isi dulu sebelum bayar</div>
                        </div>
                        <div>
                            <div class="font-semibold text-cocoa-900">Ringan di HP</div>
                            <div class="mt-0.5">Cepat dibuka lewat WhatsApp</div>
                        </div>
                        <div>
                            <div class="font-semibold text-cocoa-900">Bayar via QRIS</div>
                            <div class="mt-0.5">Sekali bayar, tanpa langganan</div>
                        </div>
                    </div>
                </div>

                <div class="mx-auto w-full max-w-[300px] sm:max-w-[320px] lg:col-span-5">
                    <div class="phone-frame overflow-hidden">
                        <div class="relative aspect-[9/16] w-full overflow-hidden bg-cocoa-900">
                            <img src="{{ asset('images/demo/wedding-krem.jpg') }}" alt="Contoh tampilan undangan Cerita Hari di ponsel" class="h-full w-full object-cover">
                            <div class="inv-cover-scrim absolute inset-0 flex flex-col justify-between p-6 text-center text-white">
                                <div class="pt-4">
                                    <div class="text-[11px] font-medium uppercase tracking-[0.18em] text-cream-200">Undangan Pernikahan</div>
                                </div>
                                <div class="pb-2">
                                    <div class="text-3xl font-semibold tracking-tight">Raka &amp; Naya</div>
                                    <div class="mt-1 text-xs text-cream-200">Sabtu, 14 November · Bandung</div>
                                    <div class="mt-4 rounded-xl bg-white/95 px-4 py-3 text-cocoa-900">
                                        <div class="text-[10px] text-cocoa-500">Kepada Yth.</div>
                                        <div class="mt-0.5 text-xs font-semibold">Budi Santoso</div>
                                    </div>
                                    @if ($themes->isNotEmpty())
                                        <a href="{{ route('public.theme.demo', $themes->first()) }}" class="mt-3 block w-full rounded-lg bg-cocoa-700 py-2.5 text-xs font-medium text-white hover:bg-cocoa-800">
                                            Buka Undangan
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        @if ($activePromos->isNotEmpty())
            <section class="border-b border-cocoa-900 bg-cocoa-800 text-cream-50" x-data="copyControl">
                <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-3 px-4 py-3.5 text-xs sm:px-6 sm:text-sm">
                    @foreach ($activePromos->take(2) as $promo)
                        <div class="flex flex-wrap items-center gap-2.5">
                            <span class="rounded bg-cocoa-700 px-2 py-0.5 text-[11px] font-medium text-cream-100">Promo</span>
                            <span class="font-medium">{{ $promo->name }}</span>
                            <span class="text-cream-200">
                                {{ $promo->discount_type === 'percent' ? $promo->discount_value.'%' : MoneyFormatter::rupiah($promo->discount_value) }}
                            </span>
                            <button type="button" x-on:click="copy('{{ $promo->code }}', 'promo-{{ $promo->id }}')" class="rounded border border-cocoa-500 bg-cocoa-900 px-2.5 py-1 font-medium text-cream-50 hover:border-cream-200">
                                <span x-text="copiedKey === 'promo-{{ $promo->id }}' ? 'Tersalin' : '{{ $promo->code }}'"></span>
                            </button>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        <section id="tema" x-data="{ activeFilter: 'all' }" class="border-b border-cream-300 bg-cream-200/60">
            <div class="mx-auto max-w-6xl px-4 py-14 sm:px-6 sm:py-20">
                <div class="flex flex-col gap-5 md:flex-row md:items-end md:justify-between">
                    <x-ui.section-header title="Pilihan tema undangan" description="Klik Lihat Demo untuk mencoba langsung tampilan undangan di layar HP." />
                    <div class="no-scrollbar flex gap-2 overflow-x-auto pb-1">
                        <button type="button" x-on:click="activeFilter = 'all'" :class="activeFilter === 'all' ? 'bg-cocoa-700 text-white border-cocoa-700' : 'bg-white text-cocoa-700 border-cream-300'" class="shrink-0 rounded-full border px-4 py-1.5 text-xs font-medium transition">
                            Semua
                        </button>
                        @foreach ($eventTypes as $et)
                            <button type="button" x-on:click="activeFilter = '{{ $et->id }}'" :class="activeFilter === '{{ $et->id }}' ? 'bg-cocoa-700 text-white border-cocoa-700' : 'bg-white text-cocoa-700 border-cream-300'" class="shrink-0 rounded-full border px-4 py-1.5 text-xs font-medium transition">
                                {{ $et->name }}
                            </button>
                        @endforeach
                    </div>
                </div>

                <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($themes as $theme)
                        <div x-show="activeFilter === 'all' || activeFilter === '{{ $theme->event_type_id }}' || '{{ $theme->event_type_id }}' === ''" class="flex flex-col overflow-hidden rounded-2xl border border-cream-300 bg-white">
                            <div class="relative aspect-[4/5] w-full overflow-hidden bg-cream-200">
                                @if ($theme->preview_image_path)
                                    <img src="{{ asset($theme->preview_image_path) }}" alt="Tema {{ $theme->name }}" loading="lazy" class="h-full w-full object-cover transition duration-300 hover:scale-[1.03]">
                                    <div class="inv-cover-scrim absolute inset-0 flex flex-col justify-between p-5 text-white">
                                        <div class="flex items-center justify-between">
                                            <span class="rounded-full bg-white/90 px-2.5 py-0.5 text-[11px] font-medium text-cocoa-900">
                                                {{ $theme->eventType?->name ?? 'Semua Acara' }}
                                            </span>
                                            <span class="rounded-full bg-cocoa-900/80 px-2.5 py-0.5 text-[11px] font-medium text-cream-100">
                                                {{ ucfirst($theme->tier_level) }}
                                            </span>
                                        </div>
                                        <div class="text-center">
                                            <div class="text-xs text-cream-200">Undangan Pernikahan</div>
                                            <div class="mt-1 text-2xl font-semibold tracking-tight">Raka &amp; Naya</div>
                                            <div class="mt-0.5 text-xs text-cream-200">Sabtu, 14 November</div>
                                        </div>
                                    </div>
                                @else
                                    <div class="{{ $theme->style_token }} inv-canvas flex h-full flex-col items-center justify-center p-6 text-center">
                                        <div class="inv-accent-text text-xs font-medium">{{ $theme->eventType?->name ?? 'Semua Acara' }}</div>
                                        <div class="mt-2 text-2xl font-semibold">Raka &amp; Naya</div>
                                    </div>
                                @endif
                            </div>

                            <div class="flex flex-1 flex-col justify-between p-5">
                                <div class="flex items-center justify-between gap-2">
                                    <h3 class="text-base font-semibold text-cocoa-900">{{ $theme->name }}</h3>
                                    <x-ui.badge tone="brand">Tier {{ ucfirst($theme->tier_level) }}</x-ui.badge>
                                </div>
                                <div class="mt-4 grid grid-cols-2 gap-2.5">
                                    <x-ui.button variant="secondary" size="sm" :href="route('public.theme.demo', $theme)" target="_blank" class="w-full">
                                        Lihat Demo
                                    </x-ui.button>
                                    <x-ui.button size="sm" :href="auth()->check() ? route('customer.invitations.create') : route('register')" class="w-full">
                                        Pakai Tema
                                    </x-ui.button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <section id="fitur" class="border-b border-cream-300 bg-white">
            <div class="mx-auto max-w-6xl px-4 py-14 sm:px-6 sm:py-20">
                <x-ui.section-header title="Semua yang dibutuhkan untuk undangan acara" description="Fitur praktis yang langsung dipakai tamu saat membuka undangan di HP." />

                <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    <div class="rounded-xl border border-cream-300 bg-white p-5">
                        <div class="inline-flex h-10 w-10 items-center justify-center rounded-lg bg-cream-200 text-cocoa-700">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        </div>
                        <h3 class="mt-4 text-base font-semibold text-cocoa-900">Nama Tamu &amp; Kirim WhatsApp</h3>
                        <p class="mt-1.5 text-sm leading-relaxed text-cocoa-600">Tampilkan nama setiap tamu di sampul undangan dan kirim pesan WhatsApp langsung dari daftar tamu.</p>
                    </div>

                    <div class="rounded-xl border border-cream-300 bg-white p-5">
                        <div class="inline-flex h-10 w-10 items-center justify-center rounded-lg bg-cream-200 text-cocoa-700">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <h3 class="mt-4 text-base font-semibold text-cocoa-900">RSVP &amp; Buku Ucapan</h3>
                        <p class="mt-1.5 text-sm leading-relaxed text-cocoa-600">Tamu dapat mengonfirmasi kehadiran beserta jumlah orang dan menulis doa langsung di halaman undangan.</p>
                    </div>

                    <div class="rounded-xl border border-cream-300 bg-white p-5">
                        <div class="inline-flex h-10 w-10 items-center justify-center rounded-lg bg-cream-200 text-cocoa-700">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8V7m0 10v1m8-6a8 8 0 11-16 0 8 8 0 0116 0z"/></svg>
                        </div>
                        <h3 class="mt-4 text-base font-semibold text-cocoa-900">Amplop Digital &amp; Kado</h3>
                        <p class="mt-1.5 text-sm leading-relaxed text-cocoa-600">Sediakan nomor rekening bank, e-wallet, atau alamat kirim kado lengkap dengan tombol salin sekali ketuk.</p>
                    </div>

                    <div class="rounded-xl border border-cream-300 bg-white p-5">
                        <div class="inline-flex h-10 w-10 items-center justify-center rounded-lg bg-cream-200 text-cocoa-700">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                        <h3 class="mt-4 text-base font-semibold text-cocoa-900">Peta &amp; Pengingat Kalender</h3>
                        <p class="mt-1.5 text-sm leading-relaxed text-cocoa-600">Tautkan Google Maps untuk tiap sesi acara dan tombol simpan jadwal ke Google Calendar tamu.</p>
                    </div>

                    <div class="rounded-xl border border-cream-300 bg-white p-5">
                        <div class="inline-flex h-10 w-10 items-center justify-center rounded-lg bg-cream-200 text-cocoa-700">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        </div>
                        <h3 class="mt-4 text-base font-semibold text-cocoa-900">Galeri Foto &amp; Musik Latar</h3>
                        <p class="mt-1.5 text-sm leading-relaxed text-cocoa-600">Unggah foto momen terbaik dengan pratinjau layar penuh dan pilih musik latar yang nyaman didengar.</p>
                    </div>

                    <div class="rounded-xl border border-cream-300 bg-white p-5">
                        <div class="inline-flex h-10 w-10 items-center justify-center rounded-lg bg-cream-200 text-cocoa-700">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/></svg>
                        </div>
                        <h3 class="mt-4 text-base font-semibold text-cocoa-900">Check-in Tamu di Lokasi</h3>
                        <p class="mt-1.5 text-sm leading-relaxed text-cocoa-600">Setiap tamu terdaftar mendapat kode unik untuk pencatatan kehadiran cepat di meja penerima tamu.</p>
                    </div>
                </div>
            </div>
        </section>

        <section id="acara" class="border-b border-cream-300 bg-cream-200/50">
            <div class="mx-auto max-w-6xl px-4 py-14 sm:px-6 sm:py-16">
                <x-ui.section-header title="Untuk pernikahan dan acara lainnya" description="Bagian isi undangan otomatis menyesuaikan jenis acara yang Anda pilih." />

                <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($eventTypes as $eventType)
                        <div class="rounded-xl border border-cream-300 bg-white p-5">
                            <h3 class="text-base font-semibold text-cocoa-900">{{ $eventType->name }}</h3>
                            <p class="mt-1.5 text-sm leading-relaxed text-cocoa-600">{{ $eventType->description }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <section id="paket" class="border-b border-cream-300 bg-white">
            <div class="mx-auto max-w-6xl px-4 py-14 sm:px-6 sm:py-20">
                <x-ui.section-header title="Paket harga" description="Bayar sekali per undangan lewat QRIS, tanpa biaya bulanan." />

                <div class="mt-8 grid gap-6 lg:grid-cols-3">
                    @foreach ($packages as $package)
                        <div class="flex flex-col justify-between rounded-2xl border p-6 {{ $package->is_featured ? 'border-cocoa-700 bg-cream-200/40 ring-1 ring-cocoa-700' : 'border-cream-300 bg-white' }}">
                            <div>
                                <div class="flex items-center justify-between gap-2">
                                    <h3 class="text-lg font-semibold text-cocoa-900">{{ $package->name }}</h3>
                                    @if ($package->is_featured)
                                        <span class="rounded-full bg-cocoa-700 px-3 py-0.5 text-xs font-medium text-white">Paling Dipilih</span>
                                    @endif
                                </div>
                                <p class="mt-2 text-sm text-cocoa-600">{{ $package->tagline }}</p>

                                <div class="mt-5 border-y border-cream-300 py-4">
                                    <div class="text-3xl font-semibold tracking-tight text-cocoa-900 tabular-nums">{{ MoneyFormatter::rupiah($package->price) }}</div>
                                    <div class="mt-1 text-xs text-cocoa-500">
                                        Masa aktif {{ $package->active_days ? $package->active_days.' hari' : 'selamanya' }}
                                    </div>
                                </div>

                                <ul class="mt-5 space-y-2.5 text-sm text-cocoa-700">
                                    <li class="flex items-start gap-2.5">
                                        <svg class="mt-0.5 h-4 w-4 shrink-0 text-cocoa-700" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                        <span>Tamu terdaftar: {{ $package->max_guests ? number_format($package->max_guests, 0, ',', '.').' tamu' : 'Tanpa batas' }}</span>
                                    </li>
                                    <li class="flex items-start gap-2.5">
                                        <svg class="mt-0.5 h-4 w-4 shrink-0 text-cocoa-700" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                        <span>Galeri foto maksimal {{ $package->max_gallery_photos }} foto</span>
                                    </li>
                                    <li class="flex items-start gap-2.5">
                                        <svg class="mt-0.5 h-4 w-4 shrink-0 text-cocoa-700" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                        <span>Akses tema: {{ implode(', ', array_map('ucfirst', $package->allowed_theme_tiers_json ?? [])) }}</span>
                                    </li>
                                    <li class="flex items-start gap-2.5 {{ $package->allow_rsvp ? '' : 'text-cocoa-400' }}">
                                        <svg class="mt-0.5 h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $package->allow_rsvp ? 'M5 13l4 4L19 7' : 'M6 18L18 6M6 6l12 12' }}"/></svg>
                                        <span>RSVP &amp; Buku Ucapan</span>
                                    </li>
                                    <li class="flex items-start gap-2.5 {{ $package->allow_digital_gift ? '' : 'text-cocoa-400' }}">
                                        <svg class="mt-0.5 h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $package->allow_digital_gift ? 'M5 13l4 4L19 7' : 'M6 18L18 6M6 6l12 12' }}"/></svg>
                                        <span>Amplop Digital &amp; Alamat Kado</span>
                                    </li>
                                    <li class="flex items-start gap-2.5 {{ $package->allow_custom_music ? '' : 'text-cocoa-400' }}">
                                        <svg class="mt-0.5 h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $package->allow_custom_music ? 'M5 13l4 4L19 7' : 'M6 18L18 6M6 6l12 12' }}"/></svg>
                                        <span>Unggah Musik Sendiri</span>
                                    </li>
                                    <li class="flex items-start gap-2.5 {{ $package->allow_qr_checkin ? '' : 'text-cocoa-400' }}">
                                        <svg class="mt-0.5 h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $package->allow_qr_checkin ? 'M5 13l4 4L19 7' : 'M6 18L18 6M6 6l12 12' }}"/></svg>
                                        <span>Check-in Tamu di Lokasi</span>
                                    </li>
                                    <li class="flex items-start gap-2.5 {{ $package->remove_branding ? '' : 'text-cocoa-400' }}">
                                        <svg class="mt-0.5 h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $package->remove_branding ? 'M5 13l4 4L19 7' : 'M6 18L18 6M6 6l12 12' }}"/></svg>
                                        <span>Tanpa Watermark {{ $siteName }}</span>
                                    </li>
                                </ul>
                            </div>

                            <x-ui.button :href="auth()->check() ? route('customer.invitations.create') : route('register')" :variant="$package->is_featured ? 'primary' : 'secondary'" class="mt-7 w-full">
                                Pilih {{ $package->name }}
                            </x-ui.button>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <section id="faq" x-data="{ openIndex: 0 }" class="border-b border-cream-300 bg-cream-200/40">
            <div class="mx-auto max-w-3xl px-4 py-14 sm:px-6 sm:py-20">
                <x-ui.section-header title="Pertanyaan umum" />

                <div class="mt-8 divide-y divide-cream-300 rounded-2xl border border-cream-300 bg-white">
                    <div class="p-5">
                        <button type="button" x-on:click="openIndex = openIndex === 0 ? -1 : 0" class="flex w-full items-center justify-between gap-4 text-left text-sm font-semibold text-cocoa-900">
                            <span>Apakah bisa coba buat dulu sebelum bayar?</span>
                            <span x-text="openIndex === 0 ? '−' : '+'" class="text-lg text-cocoa-500"></span>
                        </button>
                        <p x-show="openIndex === 0" class="mt-2.5 text-sm leading-relaxed text-cocoa-600">
                            Bisa. Daftar akun gratis, isi seluruh detail acara, dan lihat pratinjau langsung di HP. Pembayaran baru dilakukan saat undangan siap dibagikan ke tamu.
                        </p>
                    </div>

                    <div class="p-5">
                        <button type="button" x-on:click="openIndex = openIndex === 1 ? -1 : 1" class="flex w-full items-center justify-between gap-4 text-left text-sm font-semibold text-cocoa-900">
                            <span>Apakah isi undangan masih bisa diedit setelah aktif?</span>
                            <span x-text="openIndex === 1 ? '−' : '+'" class="text-lg text-cocoa-500"></span>
                        </button>
                        <p x-show="openIndex === 1" x-cloak class="mt-2.5 text-sm leading-relaxed text-cocoa-600">
                            Bisa. Anda tetap bebas memperbarui jadwal, foto, rekening, maupun menambah daftar tamu kapan saja selama masa aktif undangan berjalan.
                        </p>
                    </div>

                    <div class="p-5">
                        <button type="button" x-on:click="openIndex = openIndex === 2 ? -1 : 2" class="flex w-full items-center justify-between gap-4 text-left text-sm font-semibold text-cocoa-900">
                            <span>Bagaimana cara pembayarannya?</span>
                            <span x-text="openIndex === 2 ? '−' : '+'" class="text-lg text-cocoa-500"></span>
                        </button>
                        <p x-show="openIndex === 2" x-cloak class="mt-2.5 text-sm leading-relaxed text-cocoa-600">
                            Pembayaran menggunakan QRIS dengan nominal otomatis yang bisa dipindai dari semua m-banking dan e-wallet, lalu unggah bukti transfer agar admin segera mengaktifkan tautan Anda.
                        </p>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="bg-cocoa-900 text-cream-200">
        <div class="mx-auto flex max-w-6xl flex-col justify-between gap-6 px-4 py-12 text-sm sm:px-6 md:flex-row md:items-center">
            <div>
                <x-ui.brand-logo variant="light" size="md" />
                <p class="mt-3 max-w-md text-xs leading-relaxed text-cream-300">{{ $footerNote }}</p>
            </div>
            <div class="flex flex-col gap-2 text-xs text-cream-300 sm:flex-row sm:items-center sm:gap-6">
                <span>Email: {{ $supportEmail }}</span>
                <a href="https://wa.me/{{ $waIntl }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 font-medium text-cream-50 underline underline-offset-4">
                    WhatsApp Admin ({{ $adminWhatsapp }})
                </a>
            </div>
        </div>
    </footer>
</x-layouts.public>
