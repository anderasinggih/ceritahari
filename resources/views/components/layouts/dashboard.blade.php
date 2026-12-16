@props(['title', 'siteName', 'area' => 'customer'])
@php
    $unreadChatCount = 0;
    $pendingPaymentsCount = 0;
    if (auth()->check()) {
        if ($area === 'admin') {
            $unreadChatCount = (int) \App\Models\ChatConversation::query()->sum('admin_unread_count');
            $pendingPaymentsCount = (int) \App\Models\Order::query()->where('status', 'pending_verification')->count();
        } else {
            $unreadChatCount = (int) \App\Models\ChatConversation::query()
                ->where('user_id', auth()->id())
                ->value('customer_unread_count');
        }
    }
@endphp
<!DOCTYPE html>
<html lang="id" x-data x-init="$store.dashboardTheme.init(); $store.pwaInstall.init()">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <x-ui.pwa-head />
    <title>{{ $title }} | {{ $siteName }}</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="ui-shell-dashboard min-h-screen font-sans antialiased">
    <div x-data="{ mobileNavOpen: false }" class="min-h-screen lg:grid lg:grid-cols-[232px_1fr]">
        <aside class="hidden border-r border-cream-300 bg-white lg:flex lg:flex-col dark:border-zinc-800 dark:bg-[#141418]">
            <div class="flex h-16 items-center justify-between border-b border-cream-300 px-5 dark:border-zinc-800">
                <a href="{{ $area === 'admin' ? route('admin.dashboard') : route('customer.dashboard') }}" class="flex items-center">
                    <x-ui.brand-logo size="sm" />
                </a>
                @if ($area === 'admin')
                    <span class="rounded-full bg-crimson-50 px-2 py-0.5 text-[10px] font-semibold text-crimson-700 dark:bg-[#232329] dark:text-crimson-300">Admin</span>
                @endif
            </div>

            <nav class="flex-1 space-y-0.5 overflow-y-auto p-3.5">
                @if ($area === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="ui-nav-link {{ request()->routeIs('admin.dashboard') ? 'ui-nav-link-active' : '' }}">Ringkasan</a>
                    <a href="{{ route('admin.chat.index') }}" class="ui-nav-link flex items-center justify-between {{ request()->routeIs('admin.chat.*') ? 'ui-nav-link-active' : '' }}">
                        <span>Chat</span>
                        @if ($unreadChatCount > 0)
                            <span class="rounded-full bg-crimson-700 px-2 py-0.5 text-[10px] font-semibold text-white">{{ $unreadChatCount }}</span>
                        @endif
                    </a>
                    <a href="{{ route('admin.payments.index') }}" class="ui-nav-link flex items-center justify-between {{ request()->routeIs('admin.payments.*') ? 'ui-nav-link-active' : '' }}">
                        <span>Pembayaran</span>
                        @if ($pendingPaymentsCount > 0)
                            <span class="rounded-full bg-crimson-700 px-2 py-0.5 text-[10px] font-semibold text-white">{{ $pendingPaymentsCount }}</span>
                        @endif
                    </a>
                    <a href="{{ route('admin.invitations.index') }}" class="ui-nav-link {{ request()->routeIs('admin.invitations.*') ? 'ui-nav-link-active' : '' }}">Undangan</a>
                    <a href="{{ route('admin.users.index') }}" class="ui-nav-link {{ request()->routeIs('admin.users.*') ? 'ui-nav-link-active' : '' }}">Pengguna</a>
                    <div class="pt-4 pb-1 px-3 text-[11px] font-medium text-cocoa-400 dark:text-zinc-500">Katalog</div>
                    <a href="{{ route('admin.packages.index') }}" class="ui-nav-link {{ request()->routeIs('admin.packages.*') ? 'ui-nav-link-active' : '' }}">Paket</a>
                    <a href="{{ route('admin.promos.index') }}" class="ui-nav-link {{ request()->routeIs('admin.promos.*') ? 'ui-nav-link-active' : '' }}">Promo</a>
                    <a href="{{ route('admin.event-types.index') }}" class="ui-nav-link {{ request()->routeIs('admin.event-types.*') ? 'ui-nav-link-active' : '' }}">Jenis Acara</a>
                    <a href="{{ route('admin.themes.index') }}" class="ui-nav-link {{ request()->routeIs('admin.themes.*') ? 'ui-nav-link-active' : '' }}">Tema</a>
                    <a href="{{ route('admin.music-tracks.index') }}" class="ui-nav-link {{ request()->routeIs('admin.music-tracks.*') ? 'ui-nav-link-active' : '' }}">Musik</a>
                    <div class="pt-4 pb-1 px-3 text-[11px] font-medium text-cocoa-400 dark:text-zinc-500">Pengaturan</div>
                    <a href="{{ route('admin.qris.edit') }}" class="ui-nav-link {{ request()->routeIs('admin.qris.*') ? 'ui-nav-link-active' : '' }}">QRIS Statis</a>
                    <a href="{{ route('admin.settings.edit') }}" class="ui-nav-link {{ request()->routeIs('admin.settings.*') ? 'ui-nav-link-active' : '' }}">Situs</a>
                    <a href="{{ route('customer.dashboard') }}" class="ui-nav-link mt-3">Studio Saya</a>
                @else
                    <a href="{{ route('customer.dashboard') }}" class="ui-nav-link {{ request()->routeIs('customer.dashboard') ? 'ui-nav-link-active' : '' }}">Undangan Saya</a>
                    <a href="{{ route('customer.invitations.create') }}" class="ui-nav-link {{ request()->routeIs('customer.invitations.create') ? 'ui-nav-link-active' : '' }}">Buat Undangan</a>
                    <a href="{{ route('customer.orders.index') }}" class="ui-nav-link {{ request()->routeIs('customer.orders.*') ? 'ui-nav-link-active' : '' }}">Pesanan</a>
                    <a href="{{ route('customer.chat.index') }}" class="ui-nav-link flex items-center justify-between {{ request()->routeIs('customer.chat.*') ? 'ui-nav-link-active' : '' }}">
                        <span>Chat Admin</span>
                        @if ($unreadChatCount > 0)
                            <span class="rounded-full bg-crimson-700 px-2 py-0.5 text-[10px] font-semibold text-white">{{ $unreadChatCount }}</span>
                        @endif
                    </a>
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="ui-nav-link mt-3">Panel Admin</a>
                    @endif
                @endif
            </nav>

            <div class="border-t border-cream-300 p-4 dark:border-zinc-800">
                <div class="mb-3 text-xs">
                    <div class="truncate font-medium text-cocoa-900 dark:text-zinc-100">{{ auth()->user()->name }}</div>
                    <div class="truncate text-cocoa-500 dark:text-zinc-400">{{ auth()->user()->email }}</div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-ui.button variant="secondary" size="sm" type="submit" class="w-full">Keluar</x-ui.button>
                </form>
            </div>
        </aside>

        <div class="flex min-w-0 flex-col">
            <header class="sticky top-0 z-30 flex h-14 items-center justify-between border-b border-cream-300 bg-white/95 px-4 backdrop-blur-sm lg:h-16 lg:px-8 dark:border-zinc-800 dark:bg-[#141418]/95">
                <div class="flex min-w-0 items-center gap-2.5">
                    @if ($area !== 'admin')
                        <button
                            type="button"
                            x-on:click="mobileNavOpen = !mobileNavOpen"
                            aria-label="Menu"
                            class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-crimson-50 text-crimson-700 lg:hidden dark:bg-[#232329] dark:text-zinc-200"
                        >
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M4 12h16M4 17h16" />
                            </svg>
                        </button>
                    @endif
                    <h1 class="truncate text-sm font-semibold tracking-tight text-cocoa-900 sm:text-base dark:text-zinc-100">{{ $title }}</h1>
                </div>
                <div class="flex shrink-0 items-center gap-2.5">
                    <button
                        type="button"
                        x-show="$store.pwaInstall.canInstall"
                        x-cloak
                        x-on:click="$store.pwaInstall.prompt()"
                        class="inline-flex items-center gap-1.5 rounded-lg bg-crimson-700 px-3 py-1.5 text-xs font-medium text-white transition hover:bg-crimson-800"
                    >
                        Pasang App
                    </button>
                    <button
                        type="button"
                        x-on:click="$store.dashboardTheme.toggle()"
                        :aria-label="$store.dashboardTheme.dark ? 'Aktifkan mode terang' : 'Aktifkan mode gelap'"
                        :title="$store.dashboardTheme.dark ? 'Mode Terang' : 'Mode Gelap'"
                        class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-crimson-50 text-crimson-700 transition hover:bg-crimson-100 dark:bg-[#232329] dark:text-amber-300 dark:hover:bg-[#2e2e35]"
                    >
                        <svg x-show="!$store.dashboardTheme.dark" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                        </svg>
                        <svg x-show="$store.dashboardTheme.dark" x-cloak class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </button>
                    <a href="{{ route('landing') }}" class="text-xs font-medium text-cocoa-600 hover:text-crimson-700 dark:text-zinc-400 dark:hover:text-zinc-100">
                        Beranda
                    </a>
                </div>
            </header>

            <div x-show="mobileNavOpen" x-cloak class="border-b border-cream-300 bg-white p-4 lg:hidden dark:border-zinc-800 dark:bg-[#141418]">
                <div class="grid grid-cols-2 gap-1.5">
                    @if ($area === 'admin')
                        <a href="{{ route('admin.invitations.index') }}" class="ui-nav-link">Undangan</a>
                        <a href="{{ route('admin.users.index') }}" class="ui-nav-link">Pengguna</a>
                        <a href="{{ route('admin.packages.index') }}" class="ui-nav-link">Paket</a>
                        <a href="{{ route('admin.promos.index') }}" class="ui-nav-link">Promo</a>
                        <a href="{{ route('admin.event-types.index') }}" class="ui-nav-link">Jenis Acara</a>
                        <a href="{{ route('admin.themes.index') }}" class="ui-nav-link">Tema</a>
                        <a href="{{ route('admin.music-tracks.index') }}" class="ui-nav-link">Musik</a>
                        <a href="{{ route('admin.qris.edit') }}" class="ui-nav-link">QRIS Statis</a>
                        <a href="{{ route('admin.settings.edit') }}" class="ui-nav-link">Situs</a>
                        <a href="{{ route('customer.dashboard') }}" class="ui-nav-link">Studio Saya</a>
                    @else
                        <a href="{{ route('customer.dashboard') }}" class="ui-nav-link">Undangan Saya</a>
                        <a href="{{ route('customer.invitations.create') }}" class="ui-nav-link">Buat Undangan</a>
                        <a href="{{ route('customer.orders.index') }}" class="ui-nav-link">Pesanan</a>
                        <a href="{{ route('customer.chat.index') }}" class="ui-nav-link">Chat Admin</a>
                    @endif
                </div>
                <div class="mt-3 border-t border-cream-300 pt-3 dark:border-zinc-800">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <x-ui.button variant="secondary" size="sm" type="submit" class="w-full">Keluar</x-ui.button>
                    </form>
                </div>
            </div>

            <main class="flex-1 p-4 {{ $area === 'admin' ? 'pb-24 lg:pb-8' : '' }} lg:p-8">
                <x-ui.flash />
                {{ $slot }}
            </main>
        </div>

        @if ($area === 'admin')
            <nav class="pwa-bottom-bar fixed inset-x-0 bottom-0 z-40 grid grid-cols-4 border-t border-cream-300 bg-white/95 backdrop-blur-md lg:hidden dark:border-zinc-800 dark:bg-[#141418]/95">
                <a href="{{ route('admin.dashboard') }}" class="flex flex-col items-center justify-center gap-0.5 py-2.5 text-[11px] font-medium {{ request()->routeIs('admin.dashboard') ? 'text-crimson-700 dark:text-crimson-400' : 'text-cocoa-500 dark:text-zinc-400' }}">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l9-9 9 9M5 10v10h14V10"/></svg>
                    <span>Ringkasan</span>
                </a>
                <a href="{{ route('admin.chat.index') }}" class="relative flex flex-col items-center justify-center gap-0.5 py-2.5 text-[11px] font-medium {{ request()->routeIs('admin.chat.*') ? 'text-crimson-700 dark:text-crimson-400' : 'text-cocoa-500 dark:text-zinc-400' }}">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                    <span>Chat</span>
                    @if ($unreadChatCount > 0)
                        <span class="absolute top-1.5 right-5 inline-flex h-4 min-w-4 items-center justify-center rounded-full bg-crimson-700 px-1 text-[9px] font-semibold text-white">{{ $unreadChatCount }}</span>
                    @endif
                </a>
                <a href="{{ route('admin.payments.index') }}" class="relative flex flex-col items-center justify-center gap-0.5 py-2.5 text-[11px] font-medium {{ request()->routeIs('admin.payments.*') ? 'text-crimson-700 dark:text-crimson-400' : 'text-cocoa-500 dark:text-zinc-400' }}">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5-2a2 2 0 012 2v8a2 2 0 01-2 2H4a2 2 0 01-2-2v-8a2 2 0 012-2h16z"/></svg>
                    <span>Bayar</span>
                    @if ($pendingPaymentsCount > 0)
                        <span class="absolute top-1.5 right-5 inline-flex h-4 min-w-4 items-center justify-center rounded-full bg-crimson-700 px-1 text-[9px] font-semibold text-white">{{ $pendingPaymentsCount }}</span>
                    @endif
                </a>
                <button type="button" x-on:click="mobileNavOpen = !mobileNavOpen" class="flex flex-col items-center justify-center gap-0.5 py-2.5 text-[11px] font-medium text-cocoa-500 dark:text-zinc-400">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    <span>Menu</span>
                </button>
            </nav>
        @endif
    </div>
</body>
</html>
