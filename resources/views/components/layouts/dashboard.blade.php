@props(['title', 'siteName', 'area' => 'customer'])
<!DOCTYPE html>
<html lang="id" x-data x-init="$store.dashboardTheme.init()">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} — {{ $siteName }}</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-stone-50 font-sans text-stone-900 antialiased dark:bg-stone-950 dark:text-stone-100">
    <div x-data="{ mobileNavOpen: false }" class="min-h-screen lg:grid lg:grid-cols-[248px_1fr]">
        <aside class="hidden border-r border-stone-200 bg-white lg:flex lg:flex-col dark:border-stone-800 dark:bg-stone-900">
            <div class="flex h-16 items-center justify-between border-b border-stone-200 px-6 dark:border-stone-800">
                <a href="{{ route('landing') }}" class="font-serif text-2xl tracking-tight text-stone-900 dark:text-stone-100">{{ $siteName }}</a>
                <span class="rounded border border-stone-200 px-2 py-0.5 text-[11px] font-medium uppercase tracking-wider text-stone-500 dark:border-stone-700 dark:text-stone-400">
                    {{ $area === 'admin' ? 'Admin' : 'Studio' }}
                </span>
            </div>

            <nav class="flex-1 space-y-1 p-4 text-sm">
                @if ($area === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center justify-between rounded-lg px-3 py-2 font-medium transition {{ request()->routeIs('admin.dashboard') ? 'bg-stone-900 text-white dark:bg-stone-100 dark:text-stone-900' : 'text-stone-600 hover:bg-stone-100 dark:text-stone-300 dark:hover:bg-stone-800' }}">
                        <span>Ringkasan</span>
                    </a>
                    <a href="{{ route('admin.payments.index') }}" class="flex items-center justify-between rounded-lg px-3 py-2 font-medium transition {{ request()->routeIs('admin.payments.*') ? 'bg-stone-900 text-white dark:bg-stone-100 dark:text-stone-900' : 'text-stone-600 hover:bg-stone-100 dark:text-stone-300 dark:hover:bg-stone-800' }}">
                        <span>Validasi Pembayaran</span>
                    </a>
                    <div class="pt-4 pb-1 px-3 text-[11px] font-semibold uppercase tracking-wider text-stone-400">Katalog Dinamis</div>
                    <a href="{{ route('admin.packages.index') }}" class="block rounded-lg px-3 py-2 font-medium transition {{ request()->routeIs('admin.packages.*') ? 'bg-stone-900 text-white dark:bg-stone-100 dark:text-stone-900' : 'text-stone-600 hover:bg-stone-100 dark:text-stone-300 dark:hover:bg-stone-800' }}">
                        Paket & Harga
                    </a>
                    <a href="{{ route('admin.promos.index') }}" class="block rounded-lg px-3 py-2 font-medium transition {{ request()->routeIs('admin.promos.*') ? 'bg-stone-900 text-white dark:bg-stone-100 dark:text-stone-900' : 'text-stone-600 hover:bg-stone-100 dark:text-stone-300 dark:hover:bg-stone-800' }}">
                        Kode Promo
                    </a>
                    <a href="{{ route('admin.event-types.index') }}" class="block rounded-lg px-3 py-2 font-medium transition {{ request()->routeIs('admin.event-types.*') ? 'bg-stone-900 text-white dark:bg-stone-100 dark:text-stone-900' : 'text-stone-600 hover:bg-stone-100 dark:text-stone-300 dark:hover:bg-stone-800' }}">
                        Jenis Acara
                    </a>
                    <a href="{{ route('admin.themes.index') }}" class="block rounded-lg px-3 py-2 font-medium transition {{ request()->routeIs('admin.themes.*') ? 'bg-stone-900 text-white dark:bg-stone-100 dark:text-stone-900' : 'text-stone-600 hover:bg-stone-100 dark:text-stone-300 dark:hover:bg-stone-800' }}">
                        Tema Undangan
                    </a>
                    <a href="{{ route('admin.music-tracks.index') }}" class="block rounded-lg px-3 py-2 font-medium transition {{ request()->routeIs('admin.music-tracks.*') ? 'bg-stone-900 text-white dark:bg-stone-100 dark:text-stone-900' : 'text-stone-600 hover:bg-stone-100 dark:text-stone-300 dark:hover:bg-stone-800' }}">
                        Musik Latar
                    </a>
                    <div class="pt-4 pb-1 px-3 text-[11px] font-semibold uppercase tracking-wider text-stone-400">Sistem</div>
                    <a href="{{ route('admin.qris.edit') }}" class="block rounded-lg px-3 py-2 font-medium transition {{ request()->routeIs('admin.qris.*') ? 'bg-stone-900 text-white dark:bg-stone-100 dark:text-stone-900' : 'text-stone-600 hover:bg-stone-100 dark:text-stone-300 dark:hover:bg-stone-800' }}">
                        QRIS Statis
                    </a>
                    <a href="{{ route('admin.settings.edit') }}" class="block rounded-lg px-3 py-2 font-medium transition {{ request()->routeIs('admin.settings.*') ? 'bg-stone-900 text-white dark:bg-stone-100 dark:text-stone-900' : 'text-stone-600 hover:bg-stone-100 dark:text-stone-300 dark:hover:bg-stone-800' }}">
                        Pengaturan Situs
                    </a>
                @else
                    <a href="{{ route('customer.dashboard') }}" class="block rounded-lg px-3 py-2 font-medium transition {{ request()->routeIs('customer.dashboard') ? 'bg-stone-900 text-white dark:bg-stone-100 dark:text-stone-900' : 'text-stone-600 hover:bg-stone-100 dark:text-stone-300 dark:hover:bg-stone-800' }}">
                        Undangan Saya
                    </a>
                    <a href="{{ route('customer.invitations.create') }}" class="block rounded-lg px-3 py-2 font-medium transition {{ request()->routeIs('customer.invitations.create') ? 'bg-stone-900 text-white dark:bg-stone-100 dark:text-stone-900' : 'text-stone-600 hover:bg-stone-100 dark:text-stone-300 dark:hover:bg-stone-800' }}">
                        Buat Undangan Baru
                    </a>
                    <a href="{{ route('customer.orders.index') }}" class="block rounded-lg px-3 py-2 font-medium transition {{ request()->routeIs('customer.orders.*') ? 'bg-stone-900 text-white dark:bg-stone-100 dark:text-stone-900' : 'text-stone-600 hover:bg-stone-100 dark:text-stone-300 dark:hover:bg-stone-800' }}">
                        Riwayat Pesanan
                    </a>
                @endif
            </nav>

            <div class="border-t border-stone-200 p-4 dark:border-stone-800">
                <div class="mb-3 text-xs">
                    <div class="font-medium text-stone-900 dark:text-stone-100">{{ auth()->user()->name }}</div>
                    <div class="truncate text-stone-500 dark:text-stone-400">{{ auth()->user()->email }}</div>
                </div>
                <div class="flex items-center gap-2">
                    <button type="button" x-on:click="$store.dashboardTheme.toggle()" class="flex-1 rounded-lg border border-stone-200 px-3 py-1.5 text-xs font-medium text-stone-700 hover:bg-stone-100 dark:border-stone-700 dark:text-stone-300 dark:hover:bg-stone-800">
                        <span x-text="$store.dashboardTheme.dark ? 'Mode Terang' : 'Mode Gelap'"></span>
                    </button>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="rounded-lg border border-stone-200 px-3 py-1.5 text-xs font-medium text-stone-700 hover:bg-stone-100 dark:border-stone-700 dark:text-stone-300 dark:hover:bg-stone-800">
                            Keluar
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <div class="flex min-w-0 flex-col">
            <header class="flex h-16 items-center justify-between border-b border-stone-200 bg-white px-4 lg:px-8 dark:border-stone-800 dark:bg-stone-900">
                <div class="flex items-center gap-3">
                    <button type="button" x-on:click="mobileNavOpen = !mobileNavOpen" class="rounded-lg border border-stone-200 px-2.5 py-1.5 text-xs font-medium lg:hidden dark:border-stone-700">
                        Menu
                    </button>
                    <h1 class="text-base font-semibold tracking-tight text-stone-900 dark:text-stone-100">{{ $title }}</h1>
                </div>
                <div class="flex items-center gap-3">
                    <a href="{{ route('landing') }}" class="text-xs font-medium text-stone-500 hover:text-stone-900 dark:text-stone-400 dark:hover:text-stone-100">
                        Halaman Utama
                    </a>
                </div>
            </header>

            <div x-show="mobileNavOpen" x-cloak class="border-b border-stone-200 bg-white p-4 lg:hidden dark:border-stone-800 dark:bg-stone-900">
                <div class="flex flex-col gap-1 text-sm">
                    @if ($area === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="rounded-lg px-3 py-2 font-medium hover:bg-stone-100 dark:hover:bg-stone-800">Ringkasan</a>
                        <a href="{{ route('admin.payments.index') }}" class="rounded-lg px-3 py-2 font-medium hover:bg-stone-100 dark:hover:bg-stone-800">Validasi Pembayaran</a>
                        <a href="{{ route('admin.packages.index') }}" class="rounded-lg px-3 py-2 font-medium hover:bg-stone-100 dark:hover:bg-stone-800">Paket & Harga</a>
                        <a href="{{ route('admin.promos.index') }}" class="rounded-lg px-3 py-2 font-medium hover:bg-stone-100 dark:hover:bg-stone-800">Kode Promo</a>
                        <a href="{{ route('admin.event-types.index') }}" class="rounded-lg px-3 py-2 font-medium hover:bg-stone-100 dark:hover:bg-stone-800">Jenis Acara</a>
                        <a href="{{ route('admin.themes.index') }}" class="rounded-lg px-3 py-2 font-medium hover:bg-stone-100 dark:hover:bg-stone-800">Tema Undangan</a>
                        <a href="{{ route('admin.music-tracks.index') }}" class="rounded-lg px-3 py-2 font-medium hover:bg-stone-100 dark:hover:bg-stone-800">Musik Latar</a>
                        <a href="{{ route('admin.qris.edit') }}" class="rounded-lg px-3 py-2 font-medium hover:bg-stone-100 dark:hover:bg-stone-800">QRIS Statis</a>
                        <a href="{{ route('admin.settings.edit') }}" class="rounded-lg px-3 py-2 font-medium hover:bg-stone-100 dark:hover:bg-stone-800">Pengaturan Situs</a>
                    @else
                        <a href="{{ route('customer.dashboard') }}" class="rounded-lg px-3 py-2 font-medium hover:bg-stone-100 dark:hover:bg-stone-800">Undangan Saya</a>
                        <a href="{{ route('customer.invitations.create') }}" class="rounded-lg px-3 py-2 font-medium hover:bg-stone-100 dark:hover:bg-stone-800">Buat Undangan Baru</a>
                        <a href="{{ route('customer.orders.index') }}" class="rounded-lg px-3 py-2 font-medium hover:bg-stone-100 dark:hover:bg-stone-800">Riwayat Pesanan</a>
                    @endif
                    <div class="mt-2 flex items-center gap-2 border-t border-stone-200 pt-3 dark:border-stone-800">
                        <button type="button" x-on:click="$store.dashboardTheme.toggle()" class="flex-1 rounded-lg border border-stone-200 px-3 py-1.5 text-xs font-medium dark:border-stone-700">
                            <span x-text="$store.dashboardTheme.dark ? 'Mode Terang' : 'Mode Gelap'"></span>
                        </button>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="rounded-lg border border-stone-200 px-3 py-1.5 text-xs font-medium dark:border-stone-700">Keluar</button>
                        </form>
                    </div>
                </div>
            </div>

            <main class="flex-1 p-4 lg:p-8">
                <x-ui.flash />
                {{ $slot }}
            </main>
        </div>
    </div>
</body>
</html>
