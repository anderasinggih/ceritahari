@php
    use App\Support\MoneyFormatter;
@endphp
<x-layouts.public :title="$siteTagline" :siteName="$siteName">
    <header class="sticky top-0 z-30 border-b border-cream-300 bg-cream-100/95">
        <div class="mx-auto flex h-16 max-w-6xl items-center justify-between px-6">
            <a href="{{ route('landing') }}" class="text-lg font-semibold tracking-tight text-cocoa-900">{{ $siteName }}</a>
            <nav class="hidden items-center gap-8 text-sm font-medium text-cocoa-700 md:flex">
                <a href="#acara" class="hover:text-cocoa-900">Jenis Acara</a>
                <a href="#tema" class="hover:text-cocoa-900">Tema</a>
                <a href="#paket" class="hover:text-cocoa-900">Harga</a>
                <a href="#cara-buat" class="hover:text-cocoa-900">Cara Buat</a>
            </nav>
            <div class="flex items-center gap-3 text-sm">
                @auth
                    <x-ui.button :href="auth()->user()->isAdmin() ? route('admin.dashboard') : route('customer.dashboard')" size="sm">
                        Buka Dashboard
                    </x-ui.button>
                @else
                    <a href="{{ route('login') }}" class="px-3 py-2 font-medium text-cocoa-700 hover:text-cocoa-900">Masuk</a>
                    <x-ui.button :href="route('register')" size="sm">{{ $ctaPrimaryLabel }}</x-ui.button>
                @endauth
            </div>
        </div>
    </header>

    <main>
        <section class="border-b border-cream-300 bg-cream-100">
            <div class="mx-auto grid max-w-6xl gap-12 px-6 py-16 lg:grid-cols-12 lg:items-center lg:py-24">
                <div class="lg:col-span-7">
                    <h1 class="text-4xl font-semibold leading-[1.15] tracking-tight text-cocoa-900 sm:text-5xl">
                        {{ $heroHeadline }}
                    </h1>
                    <p class="mt-5 max-w-xl text-base leading-relaxed text-cocoa-600">
                        {{ $heroSubheadline }}
                    </p>
                    <div class="mt-8 flex flex-wrap items-center gap-3">
                        <x-ui.button :href="auth()->check() ? route('customer.dashboard') : route('register')">
                            {{ $ctaPrimaryLabel }}
                        </x-ui.button>
                        <x-ui.button variant="secondary" href="#paket">
                            {{ $ctaSecondaryLabel }}
                        </x-ui.button>
                    </div>
                </div>

                <div class="lg:col-span-5">
                    <div class="rounded-2xl border border-cocoa-800 bg-cocoa-800 p-5 text-cream-50">
                        <div class="rounded-xl border border-cream-300 bg-[#fffdf9] p-7 text-center text-cocoa-900">
                            <div class="text-xs font-medium text-cocoa-500">Undangan Pernikahan</div>
                            <div class="mt-3 text-3xl font-semibold tracking-tight text-cocoa-900">Raka &amp; Naya</div>
                            <div class="mt-1.5 text-sm text-cocoa-600">Sabtu, 14 November · Bandung</div>

                            <div class="mt-6 rounded-lg border border-cream-200 bg-cream-100 px-4 py-3.5">
                                <div class="text-xs text-cocoa-500">Kepada Yth.</div>
                                <div class="mt-0.5 text-sm font-semibold text-cocoa-900">Budi Santoso</div>
                            </div>

                            <div class="mt-5">
                                <span class="ui-btn ui-btn-primary ui-btn-sm">Buka Undangan</span>
                            </div>
                        </div>
                        <div class="mt-4 flex items-center justify-between px-1 text-xs text-cream-200">
                            <span class="font-mono">/raka-naya</span>
                            <span>Bayar sekali via QRIS</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        @if ($activePromos->isNotEmpty())
            <section class="border-b border-cocoa-900 bg-cocoa-800 text-cream-50" x-data="copyControl">
                <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-4 px-6 py-4 text-sm">
                    @foreach ($activePromos->take(2) as $promo)
                        <div class="flex flex-wrap items-center gap-3">
                            <span class="rounded bg-cocoa-700 px-2 py-0.5 text-xs font-medium text-cream-100">Promo</span>
                            <span class="font-medium">{{ $promo->name }}</span>
                            <span class="text-cream-200">
                                {{ $promo->discount_type === 'percent' ? $promo->discount_value.'%' : MoneyFormatter::rupiah($promo->discount_value) }}
                            </span>
                            <button type="button" x-on:click="copy('{{ $promo->code }}', 'promo-{{ $promo->id }}')" class="rounded border border-cocoa-500 bg-cocoa-900 px-2.5 py-1 font-mono text-xs text-cream-50 hover:border-cream-200">
                                <span x-text="copiedKey === 'promo-{{ $promo->id }}' ? 'Tersalin' : '{{ $promo->code }}'"></span>
                            </button>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        <section id="acara" class="border-b border-cream-300 bg-[#fffdf9]">
            <div class="mx-auto max-w-6xl px-6 py-18">
                <x-ui.section-header title="Jenis acara yang didukung" description="Setiap jenis acara sudah punya susunan bagian bawaan yang bisa dinyalakan atau dimatikan sesuai kebutuhan." />

                <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($eventTypes as $eventType)
                        <x-ui.card muted class="p-6">
                            <h3 class="text-base font-semibold text-cocoa-900">{{ $eventType->name }}</h3>
                            <p class="mt-2 text-sm leading-relaxed text-cocoa-600">{{ $eventType->description }}</p>
                        </x-ui.card>
                    @endforeach
                </div>
            </div>
        </section>

        <section id="tema" class="border-b border-cream-300 bg-cream-100">
            <div class="mx-auto max-w-6xl px-6 py-18">
                <x-ui.section-header title="Pilihan tema" description="Tampilan bersih yang enak dibaca di layar HP tanpa ornamen berlebihan." />

                <div class="mt-10 grid gap-6 md:grid-cols-3">
                    @foreach ($themes as $theme)
                        <x-ui.card class="overflow-hidden">
                            <div class="{{ $theme->style_token }} inv-canvas border-b border-cream-300 p-7">
                                <div class="inv-surface rounded-lg border p-6 text-center">
                                    <div class="inv-accent-text text-xs font-medium">{{ $theme->eventType?->name ?? 'Semua Acara' }}</div>
                                    <div class="mt-2 text-2xl font-semibold tracking-tight">Andi &amp; Sari</div>
                                    <div class="inv-muted mt-1 text-xs">Minggu, 20 Desember</div>
                                    <div class="mt-4 inline-block rounded-md px-3.5 py-1.5 text-xs font-medium inv-accent-btn">Buka Undangan</div>
                                </div>
                            </div>
                            <div class="flex items-center justify-between px-5 py-4">
                                <div class="text-sm font-semibold text-cocoa-900">{{ $theme->name }}</div>
                                <x-ui.badge tone="brand">Tier {{ ucfirst($theme->tier_level) }}</x-ui.badge>
                            </div>
                        </x-ui.card>
                    @endforeach
                </div>
            </div>
        </section>

        <section id="cara-buat" class="border-b border-cream-300 bg-cream-200">
            <div class="mx-auto max-w-6xl px-6 py-18">
                <x-ui.section-header title="Coba buat dulu, bayar kalau sudah cocok" />
                <div class="mt-10 grid gap-6 md:grid-cols-3">
                    <x-ui.card class="p-6">
                        <h3 class="text-base font-semibold text-cocoa-900">Susun isi undangan</h3>
                        <p class="mt-2 text-sm leading-relaxed text-cocoa-600">Pilih jenis acara, isi nama, jadwal, peta lokasi, foto, dan rekening. Cek pratinjau langsung di layar HP.</p>
                    </x-ui.card>
                    <x-ui.card class="p-6">
                        <h3 class="text-base font-semibold text-cocoa-900">Bayar lewat QRIS</h3>
                        <p class="mt-2 text-sm leading-relaxed text-cocoa-600">Pilih paket dan masukkan kode promo bila ada. Pindai QRIS dengan nominal otomatis, lalu unggah bukti transfer.</p>
                    </x-ui.card>
                    <x-ui.card class="p-6">
                        <h3 class="text-base font-semibold text-cocoa-900">Bagikan ke tamu</h3>
                        <p class="mt-2 text-sm leading-relaxed text-cocoa-600">Begitu admin menyetujui pembayaran, tautan langsung aktif. Kirim link personal per nama tamu dan pantau RSVP.</p>
                    </x-ui.card>
                </div>
            </div>
        </section>

        <section id="paket" class="border-b border-cream-300 bg-[#fffdf9]">
            <div class="mx-auto max-w-6xl px-6 py-18">
                <x-ui.section-header title="Paket harga" description="Bayar sekali per undangan, tanpa biaya bulanan." />

                <div class="mt-10 grid gap-6 lg:grid-cols-3">
                    @foreach ($packages as $package)
                        <div class="flex flex-col justify-between rounded-xl border p-6 {{ $package->is_featured ? 'border-cocoa-700 bg-cream-100' : 'border-cream-300 bg-[#fffdf9]' }}">
                            <div>
                                <div class="flex items-center justify-between gap-2">
                                    <h3 class="text-lg font-semibold text-cocoa-900">{{ $package->name }}</h3>
                                    @if ($package->is_featured)
                                        <span class="rounded-md bg-cocoa-700 px-2.5 py-0.5 text-xs font-medium text-cream-50">Populer</span>
                                    @endif
                                </div>
                                <p class="mt-2 text-sm text-cocoa-600">{{ $package->tagline }}</p>
                                <div class="mt-6 border-y border-cream-300 py-4">
                                    <div class="font-mono text-3xl font-semibold tracking-tight text-cocoa-900 tabular-nums">{{ MoneyFormatter::rupiah($package->price) }}</div>
                                    <div class="mt-1 text-xs text-cocoa-500">
                                        Masa aktif {{ $package->active_days ? $package->active_days.' hari' : 'selamanya' }}
                                    </div>
                                </div>

                                <ul class="mt-5 space-y-2.5 text-sm text-cocoa-700">
                                    <li>Tamu terdaftar: {{ $package->max_guests ? number_format($package->max_guests, 0, ',', '.').' tamu' : 'Tanpa batas' }}</li>
                                    <li>Galeri foto: maksimal {{ $package->max_gallery_photos }} foto</li>
                                    <li>Akses tema: {{ implode(', ', array_map('ucfirst', $package->allowed_theme_tiers_json ?? [])) }}</li>
                                    <li>RSVP &amp; Ucapan: {{ $package->allow_rsvp ? 'Termasuk' : 'Tidak termasuk' }}</li>
                                    <li>Amplop Digital: {{ $package->allow_digital_gift ? 'Termasuk' : 'Tidak termasuk' }}</li>
                                    <li>Musik Custom: {{ $package->allow_custom_music ? 'Termasuk' : 'Library bawaan' }}</li>
                                    <li>QR Check-in Tamu: {{ $package->allow_qr_checkin ? 'Termasuk' : 'Tidak termasuk' }}</li>
                                    <li>Watermark {{ $siteName }}: {{ $package->remove_branding ? 'Tanpa watermark' : 'Ditampilkan di bawah' }}</li>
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
    </main>

    <footer class="bg-cocoa-900 text-cream-200">
        <div class="mx-auto flex max-w-6xl flex-col justify-between gap-6 px-6 py-12 text-sm md:flex-row md:items-center">
            <div>
                <div class="text-lg font-semibold text-cream-50">{{ $siteName }}</div>
                <p class="mt-1 max-w-md text-xs text-cream-300">{{ $footerNote }}</p>
            </div>
            <div class="flex flex-wrap items-center gap-6 text-xs text-cream-300">
                <span>Email: {{ $supportEmail }}</span>
                <span>WhatsApp: {{ $adminWhatsapp }}</span>
            </div>
        </div>
    </footer>
</x-layouts.public>
