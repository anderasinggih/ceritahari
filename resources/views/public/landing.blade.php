@php
    use App\Support\MoneyFormatter;
@endphp
<x-layouts.public :title="$siteTagline" :siteName="$siteName">
    <header class="border-b border-stone-200/80 bg-[#faf9f6]/95 sticky top-0 z-30">
        <div class="mx-auto flex h-16 max-w-6xl items-center justify-between px-6">
            <a href="{{ route('landing') }}" class="font-serif text-2xl tracking-tight text-stone-900">{{ $siteName }}</a>
            <nav class="hidden items-center gap-8 text-sm text-stone-600 md:flex">
                <a href="#acara" class="hover:text-stone-900">Jenis Acara</a>
                <a href="#tema" class="hover:text-stone-900">Tema</a>
                <a href="#paket" class="hover:text-stone-900">Paket</a>
                <a href="#cara-kerja" class="hover:text-stone-900">Cara Kerja</a>
            </nav>
            <div class="flex items-center gap-3 text-sm">
                @auth
                    <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('customer.dashboard') }}" class="rounded-lg bg-stone-900 px-4 py-2 font-medium text-white transition hover:bg-stone-800">
                        Buka Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="px-3 py-2 font-medium text-stone-700 hover:text-stone-900">Masuk</a>
                    <a href="{{ route('register') }}" class="rounded-lg bg-stone-900 px-4 py-2 font-medium text-white transition hover:bg-stone-800">{{ $ctaPrimaryLabel }}</a>
                @endauth
            </div>
        </div>
    </header>

    <main>
        <section class="border-b border-stone-200/80">
            <div class="mx-auto grid max-w-6xl gap-12 px-6 py-20 lg:grid-cols-12 lg:items-center lg:py-28">
                <div class="lg:col-span-7">
                    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#7c5a3c]">{{ $heroEyebrow }}</p>
                    <h1 class="mt-4 font-serif text-5xl leading-[1.06] tracking-tight text-stone-900 sm:text-6xl">
                        {{ $heroHeadline }}
                    </h1>
                    <p class="mt-6 max-w-xl text-base leading-relaxed text-stone-600">
                        {{ $heroSubheadline }}
                    </p>
                    <div class="mt-8 flex flex-wrap items-center gap-3">
                        <a href="{{ auth()->check() ? route('customer.dashboard') : route('register') }}" class="rounded-lg bg-stone-900 px-5 py-3 text-sm font-medium text-white transition hover:bg-stone-800">
                            {{ $ctaPrimaryLabel }}
                        </a>
                        <a href="#paket" class="rounded-lg border border-stone-300 bg-white px-5 py-3 text-sm font-medium text-stone-800 transition hover:border-stone-900">
                            {{ $ctaSecondaryLabel }}
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-5">
                    <div class="rounded-2xl border border-stone-200 bg-white p-8">
                        <div class="flex items-center justify-between border-b border-stone-200 pb-4 text-xs uppercase tracking-[0.14em] text-stone-500">
                            <span>Pratinjau Struktur</span>
                            <span class="font-mono text-stone-700">/nama-acara</span>
                        </div>
                        <div class="mt-6 space-y-5">
                            <div>
                                <div class="text-[11px] uppercase tracking-[0.16em] text-[#7c5a3c]">Blok 01 · Sampul</div>
                                <div class="mt-1 font-serif text-3xl text-stone-900">Raka &amp; Naya</div>
                                <div class="mt-1 text-xs text-stone-500">Sabtu, 14 November · Bandung</div>
                            </div>
                            <div class="grid grid-cols-2 gap-3 border-y border-stone-200 py-4 text-xs">
                                <div>
                                    <div class="text-stone-400">Blok Aktif</div>
                                    <div class="mt-1 font-medium text-stone-900">Jadwal, Peta, Galeri, Amplop, RSVP</div>
                                </div>
                                <div>
                                    <div class="text-stone-400">Link Tamu Personal</div>
                                    <div class="mt-1 font-mono text-stone-900">?to=Budi+Santoso</div>
                                </div>
                            </div>
                            <div class="flex items-center justify-between text-xs text-stone-600">
                                <span>Tanpa iklan, ringan di jaringan seluler</span>
                                <span class="font-medium text-stone-900">QRIS Dinamis</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        @if ($activePromos->isNotEmpty())
            <section class="border-b border-stone-200/80 bg-stone-900 text-stone-100" x-data="copyControl">
                <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-4 px-6 py-4 text-sm">
                    @foreach ($activePromos->take(2) as $promo)
                        <div class="flex flex-wrap items-center gap-3">
                            <span class="text-xs uppercase tracking-wider text-stone-400">Promo Aktif</span>
                            <span class="font-medium">{{ $promo->name }}</span>
                            <span class="text-stone-300">
                                {{ $promo->discount_type === 'percent' ? $promo->discount_value.'%' : MoneyFormatter::rupiah($promo->discount_value) }}
                            </span>
                            <button type="button" x-on:click="copy('{{ $promo->code }}', 'promo-{{ $promo->id }}')" class="rounded border border-stone-700 bg-stone-800 px-2.5 py-1 font-mono text-xs text-stone-100 hover:border-stone-500">
                                <span x-text="copiedKey === 'promo-{{ $promo->id }}' ? 'Tersalin' : '{{ $promo->code }}'"></span>
                            </button>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        <section id="acara" class="border-b border-stone-200/80">
            <div class="mx-auto max-w-6xl px-6 py-20">
                <div class="max-w-xl">
                    <p class="text-xs font-semibold uppercase tracking-[0.16em] text-stone-500">Modular Multi-Acara</p>
                    <h2 class="mt-2 font-serif text-4xl tracking-tight text-stone-900">Satu sistem untuk pernikahan dan acara keluarga lain.</h2>
                </div>

                <div class="mt-12 grid gap-px overflow-hidden rounded-xl border border-stone-200 bg-stone-200 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($eventTypes as $eventType)
                        <div class="bg-white p-6">
                            <div class="font-mono text-xs text-stone-400">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</div>
                            <h3 class="mt-3 text-lg font-semibold text-stone-900">{{ $eventType->name }}</h3>
                            <p class="mt-2 text-sm leading-relaxed text-stone-600">{{ $eventType->description }}</p>
                            <div class="mt-4 text-xs text-stone-500">
                                {{ count($eventType->default_sections_json ?? []) }} blok bawaan dapat diatur
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <section id="tema" class="border-b border-stone-200/80 bg-white">
            <div class="mx-auto max-w-6xl px-6 py-20">
                <div class="flex flex-wrap items-end justify-between gap-4">
                    <div class="max-w-xl">
                        <p class="text-xs font-semibold uppercase tracking-[0.16em] text-stone-500">Katalog Tema</p>
                        <h2 class="mt-2 font-serif text-4xl tracking-tight text-stone-900">Tipografi bersih yang mudah dibaca di semua layar ponsel.</h2>
                    </div>
                </div>

                <div class="mt-12 grid gap-6 md:grid-cols-3">
                    @foreach ($themes as $theme)
                        <div class="overflow-hidden rounded-xl border border-stone-200">
                            <div class="{{ $theme->style_token }} inv-canvas border-b border-stone-200 p-8">
                                <div class="inv-surface rounded-lg border p-6 text-center">
                                    <div class="inv-accent-text text-[11px] uppercase tracking-[0.18em]">{{ $theme->eventType?->name ?? 'Semua Acara' }}</div>
                                    <div class="mt-2 font-serif text-3xl">Andi &amp; Sari</div>
                                    <div class="inv-muted mt-1 text-xs">Minggu, 20 Desember</div>
                                    <div class="mt-4 inline-block rounded px-3 py-1 text-xs font-medium inv-accent-btn">Buka Undangan</div>
                                </div>
                            </div>
                            <div class="flex items-center justify-between bg-white px-5 py-4">
                                <div>
                                    <div class="text-sm font-semibold text-stone-900">{{ $theme->name }}</div>
                                    <div class="text-xs text-stone-500">Tier {{ ucfirst($theme->tier_level) }}</div>
                                </div>
                                <span class="font-mono text-xs text-stone-400">{{ $theme->code }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <section id="cara-kerja" class="border-b border-stone-200/80">
            <div class="mx-auto max-w-6xl px-6 py-20">
                <p class="text-xs font-semibold uppercase tracking-[0.16em] text-stone-500">Alur Sederhana</p>
                <h2 class="mt-2 font-serif text-4xl tracking-tight text-stone-900">Susun dulu tanpa biaya, aktifkan saat siap.</h2>
                <div class="mt-12 grid gap-8 md:grid-cols-3">
                    <div class="border-t border-stone-300 pt-5">
                        <div class="font-mono text-xs text-stone-400">01</div>
                        <h3 class="mt-2 text-base font-semibold text-stone-900">Isi konten per blok</h3>
                        <p class="mt-2 text-sm leading-relaxed text-stone-600">Aktifkan bagian yang dibutuhkan saja, atur urutan tampil, dan pratinjau langsung tampilan ponsel.</p>
                    </div>
                    <div class="border-t border-stone-300 pt-5">
                        <div class="font-mono text-xs text-stone-400">02</div>
                        <h3 class="mt-2 text-base font-semibold text-stone-900">Bayar lewat QRIS Dinamis</h3>
                        <p class="mt-2 text-sm leading-relaxed text-stone-600">Pilih paket, masukkan kode promo bila ada, pindai QRIS dengan nominal otomatis, lalu unggah bukti bayar.</p>
                    </div>
                    <div class="border-t border-stone-300 pt-5">
                        <div class="font-mono text-xs text-stone-400">03</div>
                        <h3 class="mt-2 text-base font-semibold text-stone-900">Sebarkan &amp; pantau tamu</h3>
                        <p class="mt-2 text-sm leading-relaxed text-stone-600">Setelah diverifikasi admin, tautan aktif dan siap dikirim per nama tamu lengkap dengan rekap RSVP.</p>
                    </div>
                </div>
            </div>
        </section>

        <section id="paket" class="border-b border-stone-200/80 bg-white">
            <div class="mx-auto max-w-6xl px-6 py-20">
                <div class="max-w-xl">
                    <p class="text-xs font-semibold uppercase tracking-[0.16em] text-stone-500">Harga Transparan</p>
                    <h2 class="mt-2 font-serif text-4xl tracking-tight text-stone-900">Bayar sekali per undangan sesuai skala acara.</h2>
                </div>

                <div class="mt-12 grid gap-6 lg:grid-cols-3">
                    @foreach ($packages as $package)
                        <div class="flex flex-col justify-between rounded-xl border p-6 {{ $package->is_featured ? 'border-stone-900 bg-[#faf9f6]' : 'border-stone-200 bg-white' }}">
                            <div>
                                <div class="flex items-center justify-between">
                                    <h3 class="text-lg font-semibold text-stone-900">{{ $package->name }}</h3>
                                    @if ($package->is_featured)
                                        <span class="rounded bg-stone-900 px-2 py-0.5 text-[11px] font-medium text-white">Populer</span>
                                    @endif
                                </div>
                                <p class="mt-2 text-sm text-stone-600">{{ $package->tagline }}</p>
                                <div class="mt-6 border-y border-stone-200 py-4">
                                    <div class="font-mono text-3xl font-semibold tracking-tight text-stone-900 tabular-nums">{{ MoneyFormatter::rupiah($package->price) }}</div>
                                    <div class="mt-1 text-xs text-stone-500">
                                        Masa aktif: {{ $package->active_days ? $package->active_days.' hari' : 'Selamanya' }}
                                    </div>
                                </div>

                                <ul class="mt-5 space-y-2.5 text-sm text-stone-700">
                                    <li>Tamu terdaftar: {{ $package->max_guests ? number_format($package->max_guests, 0, ',', '.').' tamu' : 'Tanpa batas' }}</li>
                                    <li>Galeri foto: maksimal {{ $package->max_gallery_photos }} foto</li>
                                    <li>Tier tema: {{ implode(', ', array_map('ucfirst', $package->allowed_theme_tiers_json ?? [])) }}</li>
                                    <li>RSVP &amp; Ucapan: {{ $package->allow_rsvp ? 'Tersedia' : 'Tidak termasuk' }}</li>
                                    <li>Amplop Digital: {{ $package->allow_digital_gift ? 'Tersedia' : 'Tidak termasuk' }}</li>
                                    <li>Musik Custom: {{ $package->allow_custom_music ? 'Tersedia' : 'Library standar' }}</li>
                                    <li>QR Check-in Tamu: {{ $package->allow_qr_checkin ? 'Tersedia' : 'Tidak termasuk' }}</li>
                                    <li>Branding {{ $siteName }}: {{ $package->remove_branding ? 'Disembunyikan' : 'Ditampilkan di footer' }}</li>
                                </ul>
                            </div>

                            <a href="{{ auth()->check() ? route('customer.invitations.create') : route('register') }}" class="mt-8 block rounded-lg px-4 py-2.5 text-center text-sm font-medium transition {{ $package->is_featured ? 'bg-stone-900 text-white hover:bg-stone-800' : 'border border-stone-300 bg-white text-stone-900 hover:border-stone-900' }}">
                                Pilih {{ $package->name }}
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    </main>

    <footer class="bg-[#faf9f6]">
        <div class="mx-auto flex max-w-6xl flex-col justify-between gap-6 px-6 py-12 text-sm text-stone-600 md:flex-row md:items-center">
            <div>
                <div class="font-serif text-2xl text-stone-900">{{ $siteName }}</div>
                <p class="mt-1 max-w-md text-xs text-stone-500">{{ $footerNote }}</p>
            </div>
            <div class="flex flex-wrap items-center gap-6 text-xs">
                <span>Email: {{ $supportEmail }}</span>
                <span>WhatsApp: {{ $adminWhatsapp }}</span>
            </div>
        </div>
    </footer>
</x-layouts.public>
