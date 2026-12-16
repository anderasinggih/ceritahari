@props(['title', 'siteName', 'area' => 'customer'])
<!DOCTYPE html>
<html lang="id" x-data x-init="$store.dashboardTheme.init()">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} | {{ $siteName }}</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="ui-shell-dashboard min-h-screen font-sans antialiased">
    <div x-data="{ mobileNavOpen: false }" class="min-h-screen lg:grid lg:grid-cols-[248px_1fr]">
        <aside class="hidden border-r border-cream-300 bg-[#fffdf9] lg:flex lg:flex-col dark:border-cocoa-800 dark:bg-[#1c120d]">
            <div class="flex h-16 items-center justify-between border-b border-cream-300 px-5 dark:border-cocoa-800">
                <a href="{{ route('landing') }}" class="flex items-center">
                    <x-ui.brand-logo size="sm" />
                </a>
                <x-ui.badge tone="brand">{{ $area === 'admin' ? 'Admin' : 'Akun' }}</x-ui.badge>
            </div>

            <nav class="flex-1 space-y-1 p-4">
                @if ($area === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="ui-nav-link {{ request()->routeIs('admin.dashboard') ? 'ui-nav-link-active' : '' }}">Ringkasan</a>
                    <a href="{{ route('admin.payments.index') }}" class="ui-nav-link {{ request()->routeIs('admin.payments.*') ? 'ui-nav-link-active' : '' }}">Validasi Pembayaran</a>
                    <a href="{{ route('admin.invitations.index') }}" class="ui-nav-link {{ request()->routeIs('admin.invitations.*') ? 'ui-nav-link-active' : '' }}">Semua Undangan</a>
                    <a href="{{ route('admin.users.index') }}" class="ui-nav-link {{ request()->routeIs('admin.users.*') ? 'ui-nav-link-active' : '' }}">Pengguna</a>
                    <div class="pt-4 pb-1 px-3 text-[11px] font-semibold uppercase tracking-wider text-cocoa-400">Katalog</div>
                    <a href="{{ route('admin.packages.index') }}" class="ui-nav-link {{ request()->routeIs('admin.packages.*') ? 'ui-nav-link-active' : '' }}">Paket &amp; Harga</a>
                    <a href="{{ route('admin.promos.index') }}" class="ui-nav-link {{ request()->routeIs('admin.promos.*') ? 'ui-nav-link-active' : '' }}">Kode Promo</a>
                    <a href="{{ route('admin.event-types.index') }}" class="ui-nav-link {{ request()->routeIs('admin.event-types.*') ? 'ui-nav-link-active' : '' }}">Jenis Acara</a>
                    <a href="{{ route('admin.themes.index') }}" class="ui-nav-link {{ request()->routeIs('admin.themes.*') ? 'ui-nav-link-active' : '' }}">Tema Undangan</a>
                    <a href="{{ route('admin.music-tracks.index') }}" class="ui-nav-link {{ request()->routeIs('admin.music-tracks.*') ? 'ui-nav-link-active' : '' }}">Musik Latar</a>
                    <div class="pt-4 pb-1 px-3 text-[11px] font-semibold uppercase tracking-wider text-cocoa-400">Pengaturan</div>
                    <a href="{{ route('admin.qris.edit') }}" class="ui-nav-link {{ request()->routeIs('admin.qris.*') ? 'ui-nav-link-active' : '' }}">QRIS Statis</a>
                    <a href="{{ route('admin.settings.edit') }}" class="ui-nav-link {{ request()->routeIs('admin.settings.*') ? 'ui-nav-link-active' : '' }}">Pengaturan Situs</a>
                    <div class="pt-4 pb-1 px-3 text-[11px] font-semibold uppercase tracking-wider text-cocoa-400">Studio</div>
                    <a href="{{ route('customer.dashboard') }}" class="ui-nav-link">Undangan Saya</a>
                @else
                    <a href="{{ route('customer.dashboard') }}" class="ui-nav-link {{ request()->routeIs('customer.dashboard') ? 'ui-nav-link-active' : '' }}">Undangan Saya</a>
                    <a href="{{ route('customer.invitations.create') }}" class="ui-nav-link {{ request()->routeIs('customer.invitations.create') ? 'ui-nav-link-active' : '' }}">Buat Undangan</a>
                    <a href="{{ route('customer.orders.index') }}" class="ui-nav-link {{ request()->routeIs('customer.orders.*') ? 'ui-nav-link-active' : '' }}">Riwayat Pesanan</a>
                    @if (auth()->user()->isAdmin())
                        <div class="pt-4 pb-1 px-3 text-[11px] font-semibold uppercase tracking-wider text-cocoa-400">Admin</div>
                        <a href="{{ route('admin.dashboard') }}" class="ui-nav-link">Buka Panel Admin</a>
                    @endif
                @endif
            </nav>

            <div class="border-t border-cream-300 p-4 dark:border-cocoa-800">
                <div class="mb-3 text-xs">
                    <div class="font-medium text-cocoa-900 dark:text-cream-100">{{ auth()->user()->name }}</div>
                    <div class="truncate text-cocoa-500 dark:text-cocoa-400">{{ auth()->user()->email }}</div>
                </div>
                <div class="flex items-center gap-2">
                    <x-ui.button variant="secondary" size="sm" x-on:click="$store.dashboardTheme.toggle()" class="flex-1">
                        <span x-text="$store.dashboardTheme.dark ? 'Mode Terang' : 'Mode Gelap'"></span>
                    </x-ui.button>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <x-ui.button variant="secondary" size="sm" type="submit">Keluar</x-ui.button>
                    </form>
                </div>
            </div>
        </aside>

        <div class="flex min-w-0 flex-col">
            <header class="flex h-16 items-center justify-between border-b border-cream-300 bg-white px-4 lg:px-8 dark:border-cocoa-800 dark:bg-[#1c120d]">
                <div class="flex min-w-0 items-center gap-3">
                    <div class="shrink-0 lg:hidden">
                        <x-ui.button variant="secondary" size="sm" x-on:click="mobileNavOpen = !mobileNavOpen">Menu</x-ui.button>
                    </div>
                    <h1 class="truncate text-sm font-semibold tracking-tight text-cocoa-900 sm:text-base dark:text-cream-100">{{ $title }}</h1>
                </div>
                <a href="{{ route('landing') }}" class="shrink-0 text-xs font-medium text-cocoa-600 hover:text-cocoa-900 dark:text-cocoa-400 dark:hover:text-cream-100">
                    Beranda
                </a>
            </header>

            <div x-show="mobileNavOpen" x-cloak class="border-b border-cream-300 bg-[#fffdf9] p-4 lg:hidden dark:border-cocoa-800 dark:bg-[#1c120d]">
                <div class="flex flex-col gap-1">
                    @if ($area === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="ui-nav-link">Ringkasan</a>
                        <a href="{{ route('admin.payments.index') }}" class="ui-nav-link">Validasi Pembayaran</a>
                        <a href="{{ route('admin.invitations.index') }}" class="ui-nav-link">Semua Undangan</a>
                        <a href="{{ route('admin.users.index') }}" class="ui-nav-link">Pengguna</a>
                        <a href="{{ route('admin.packages.index') }}" class="ui-nav-link">Paket &amp; Harga</a>
                        <a href="{{ route('admin.promos.index') }}" class="ui-nav-link">Kode Promo</a>
                        <a href="{{ route('admin.event-types.index') }}" class="ui-nav-link">Jenis Acara</a>
                        <a href="{{ route('admin.themes.index') }}" class="ui-nav-link">Tema Undangan</a>
                        <a href="{{ route('admin.music-tracks.index') }}" class="ui-nav-link">Musik Latar</a>
                        <a href="{{ route('admin.qris.edit') }}" class="ui-nav-link">QRIS Statis</a>
                        <a href="{{ route('admin.settings.edit') }}" class="ui-nav-link">Pengaturan Situs</a>
                    @else
                        <a href="{{ route('customer.dashboard') }}" class="ui-nav-link">Undangan Saya</a>
                        <a href="{{ route('customer.invitations.create') }}" class="ui-nav-link">Buat Undangan</a>
                        <a href="{{ route('customer.orders.index') }}" class="ui-nav-link">Riwayat Pesanan</a>
                    @endif
                    <div class="mt-2 flex items-center gap-2 border-t border-cream-300 pt-3 dark:border-cocoa-800">
                        <x-ui.button variant="secondary" size="sm" x-on:click="$store.dashboardTheme.toggle()" class="flex-1">
                            <span x-text="$store.dashboardTheme.dark ? 'Mode Terang' : 'Mode Gelap'"></span>
                        </x-ui.button>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-ui.button variant="secondary" size="sm" type="submit">Keluar</x-ui.button>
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
