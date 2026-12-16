<x-layouts.chat-fullscreen title="Chat Pelanggan" :siteName="$siteName">
    @php
        $totalUnread = (int) $conversations->sum('admin_unread_count');
        $mobileShowChat = $hasExplicitSelection && $activeConversation !== null;
    @endphp
    <div class="grid h-dvh w-full overflow-hidden lg:grid-cols-[360px_1fr]">
        <aside class="{{ $mobileShowChat ? 'hidden lg:flex' : 'flex' }} h-dvh min-h-0 flex-col border-r border-cream-300 bg-white dark:border-zinc-800 dark:bg-[#141418]">
            <header class="flex h-16 shrink-0 items-center justify-between border-b border-cream-300 px-4 dark:border-zinc-800">
                <div class="flex items-center gap-3">
                    <a
                        href="{{ route('admin.dashboard') }}"
                        aria-label="Kembali ke dashboard"
                        class="inline-flex h-9 w-9 items-center justify-center rounded-full text-cocoa-700 transition hover:bg-crimson-50 hover:text-crimson-700 dark:text-zinc-300 dark:hover:bg-[#232329]"
                    >
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                        </svg>
                    </a>
                    <div class="flex items-center gap-2">
                        <h1 class="text-base font-semibold tracking-tight text-cocoa-900 dark:text-zinc-100">Chat</h1>
                        @if ($totalUnread > 0)
                            <span class="inline-flex h-5 min-w-5 items-center justify-center rounded-full bg-crimson-700 px-1.5 text-[11px] font-semibold text-white">
                                {{ $totalUnread }}
                            </span>
                        @endif
                    </div>
                </div>

                <button
                    type="button"
                    x-on:click="$store.dashboardTheme.toggle()"
                    :aria-label="$store.dashboardTheme.dark ? 'Mode Terang' : 'Mode Gelap'"
                    class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-crimson-50 text-crimson-700 transition hover:bg-crimson-100 dark:bg-[#232329] dark:text-amber-300 dark:hover:bg-[#2e2e35]"
                >
                    <svg x-show="!$store.dashboardTheme.dark" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                    </svg>
                    <svg x-show="$store.dashboardTheme.dark" x-cloak class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                </button>
            </header>

            <div class="shrink-0 border-b border-cream-300 px-3.5 py-2.5 dark:border-zinc-800">
                <form method="GET" action="{{ route('admin.chat.index') }}" class="relative">
                    <svg class="pointer-events-none absolute top-1/2 left-3.5 h-4 w-4 -translate-y-1/2 text-cocoa-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M10.5 18a7.5 7.5 0 100-15 7.5 7.5 0 000 15z" />
                    </svg>
                    <input
                        name="q"
                        type="search"
                        value="{{ $search }}"
                        placeholder="Cari nama atau nomor..."
                        class="w-full rounded-full border-0 bg-[#f6eff0] py-2 pr-4 pl-10 text-xs text-cocoa-900 placeholder:text-cocoa-400 focus:ring-2 focus:ring-crimson-600 focus:outline-none dark:bg-[#202026] dark:text-zinc-100 dark:placeholder:text-zinc-500"
                    >
                </form>
            </div>

            <div class="flex-1 divide-y divide-cream-300/70 overflow-y-auto dark:divide-zinc-800/80">
                @forelse ($conversations as $conv)
                    @php
                        $isActive = $activeConversation && $activeConversation->id === $conv->id;
                        $initials = strtoupper(substr($conv->user?->name ?? 'P', 0, 2));
                    @endphp
                    <a
                        href="{{ route('admin.chat.index', ['c' => $conv->id, 'q' => $search]) }}"
                        class="flex items-center gap-3.5 px-4 py-3.5 transition {{ $isActive ? 'bg-crimson-50 dark:bg-[#222229]' : 'hover:bg-[#faf5f6] dark:hover:bg-[#1b1b21]' }}"
                    >
                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-crimson-700/12 text-xs font-semibold text-crimson-700 dark:bg-crimson-500/20 dark:text-crimson-200">
                            {{ $initials }}
                        </div>
                        <div class="min-w-0 flex-1">
                            <div class="flex items-center justify-between gap-2">
                                <span class="truncate text-sm font-semibold text-cocoa-900 dark:text-zinc-100">{{ $conv->user?->name }}</span>
                                <span class="shrink-0 text-[11px] {{ $conv->admin_unread_count > 0 ? 'font-semibold text-crimson-700 dark:text-crimson-400' : 'text-cocoa-400 dark:text-zinc-500' }} tabular-nums">
                                    {{ $conv->last_message_at?->format('H:i') }}
                                </span>
                            </div>
                            <div class="mt-0.5 flex items-center justify-between gap-2">
                                <span class="truncate text-xs text-cocoa-500 dark:text-zinc-400">
                                    {{ $conv->latestMessage?->body ?? 'Belum ada pesan' }}
                                </span>
                                @if ($conv->admin_unread_count > 0)
                                    <span class="inline-flex h-5 min-w-5 shrink-0 items-center justify-center rounded-full bg-crimson-700 px-1.5 text-[10px] font-semibold text-white">
                                        {{ $conv->admin_unread_count }}
                                    </span>
                                @endif
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="flex h-full flex-col items-center justify-center px-8 py-12 text-center">
                        <div class="text-sm font-medium text-cocoa-700 dark:text-zinc-300">Belum ada chat masuk</div>
                        <p class="mt-1 text-xs text-cocoa-500 dark:text-zinc-500">Pesan pelanggan akan tampil di sini secara otomatis.</p>
                    </div>
                @endforelse
            </div>
        </aside>

        <section class="{{ $mobileShowChat ? 'flex' : 'hidden lg:flex' }} h-dvh min-h-0 flex-col bg-[#f7f0f1] dark:bg-[#0b0b0e]">
            @if ($activeConversation)
                <div
                    x-data="chatRoom({
                        viewerRole: 'admin',
                        pollUrl: @js(route('admin.chat.messages', $activeConversation)),
                        sendUrl: @js(route('admin.chat.store', $activeConversation)),
                        initialMessages: @js($initialMessages)
                    })"
                    class="flex h-dvh min-h-0 flex-col"
                >
                    <header class="flex h-16 shrink-0 items-center justify-between border-b border-cream-300 bg-white px-4 dark:border-zinc-800 dark:bg-[#141418]">
                        <div class="flex min-w-0 items-center gap-3">
                            <a
                                href="{{ route('admin.chat.index', $search !== '' ? ['q' => $search] : []) }}"
                                aria-label="Daftar percakapan"
                                class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-full text-cocoa-700 transition hover:bg-crimson-50 lg:hidden dark:text-zinc-300 dark:hover:bg-[#232329]"
                            >
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                                </svg>
                            </a>
                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-crimson-700 text-xs font-semibold text-white">
                                {{ strtoupper(substr($activeConversation->user?->name ?? 'P', 0, 2)) }}
                            </div>
                            <div class="min-w-0">
                                <div class="truncate text-sm font-semibold text-cocoa-900 dark:text-zinc-100">{{ $activeConversation->user?->name }}</div>
                                <div class="truncate text-xs text-cocoa-500 dark:text-zinc-400">
                                    {{ $activeConversation->user?->email }}
                                    @if ($activeConversation->user?->phone)
                                        ({{ $activeConversation->user->phone }})
                                    @endif
                                </div>
                            </div>
                        </div>

                        <a
                            href="{{ route('admin.dashboard') }}"
                            class="hidden shrink-0 rounded-full bg-crimson-50 px-3.5 py-1.5 text-xs font-medium text-crimson-700 transition hover:bg-crimson-100 lg:inline-flex dark:bg-[#232329] dark:text-zinc-200 dark:hover:bg-[#2e2e35]"
                        >
                            Dashboard
                        </a>
                    </header>

                    <div x-ref="scroller" class="chat-wa-wallpaper flex-1 space-y-2.5 overflow-y-auto px-4 py-5 sm:px-8">
                        <template x-if="messages.length === 0">
                            <div class="mx-auto my-10 max-w-xs rounded-2xl bg-white/95 px-4 py-4 text-center text-xs text-cocoa-500 shadow-sm dark:bg-[#19191f] dark:text-zinc-400">
                                Belum ada pesan di percakapan ini.
                            </div>
                        </template>

                        <template x-for="(msg, idx) in messages" :key="msg.id">
                            <div>
                                <template x-if="idx === 0 || messages[idx - 1].date !== msg.date">
                                    <div class="my-3 flex justify-center">
                                        <span class="rounded-full bg-white/90 px-3 py-1 text-[11px] font-medium text-cocoa-500 shadow-xs dark:bg-[#1c1c22] dark:text-zinc-400" x-text="msg.date"></span>
                                    </div>
                                </template>
                                <div :class="msg.sender_role === 'admin' ? 'justify-end' : 'justify-start'" class="flex">
                                    <div
                                        :class="msg.sender_role === 'admin'
                                            ? 'bg-crimson-700 text-white rounded-2xl rounded-tr-xs'
                                            : 'bg-white text-cocoa-900 rounded-2xl rounded-tl-xs dark:bg-[#1e1e24] dark:text-zinc-100'"
                                        class="max-w-[84%] px-3.5 py-2 text-sm shadow-xs sm:max-w-[68%]"
                                    >
                                        <div class="whitespace-pre-line break-words leading-relaxed" x-text="msg.body"></div>
                                        <div :class="msg.sender_role === 'admin' ? 'text-crimson-100/90' : 'text-cocoa-400 dark:text-zinc-500'" class="mt-1 flex items-center justify-end gap-1 text-[10px] tabular-nums">
                                            <span x-text="msg.time"></span>
                                            <span x-show="msg.sender_role === 'admin'" x-text="msg.read ? '✓✓' : '✓'"></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>

                    <form x-on:submit.prevent="send()" class="flex shrink-0 items-end gap-2.5 border-t border-cream-300 bg-white px-3.5 py-3 sm:px-6 dark:border-zinc-800 dark:bg-[#141418]">
                        <textarea
                            x-model="draft"
                            x-on:keydown.enter.prevent="if (!$event.shiftKey) send()"
                            rows="1"
                            placeholder="Ketik balasan..."
                            class="max-h-32 flex-1 resize-none rounded-3xl border border-cream-300 bg-[#faf5f6] px-4 py-2.5 text-sm text-cocoa-900 placeholder:text-cocoa-400 focus:border-crimson-600 focus:bg-white focus:outline-none dark:border-zinc-700 dark:bg-[#1d1d23] dark:text-zinc-100 dark:placeholder:text-zinc-500 dark:focus:border-crimson-500"
                        ></textarea>
                        <button
                            type="submit"
                            x-bind:disabled="sending || draft.trim() === ''"
                            aria-label="Kirim pesan"
                            class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-crimson-700 text-white shadow-md transition hover:bg-crimson-800 disabled:opacity-45"
                        >
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 5l7 7-7 7" />
                            </svg>
                        </button>
                    </form>
                </div>
            @else
                <div class="chat-wa-wallpaper flex flex-1 flex-col items-center justify-center px-8 text-center">
                    <x-ui.brand-logo size="md" />
                    <p class="mt-3 max-w-xs text-xs leading-relaxed text-cocoa-500 dark:text-zinc-400">
                        Pilih pelanggan di sebelah kiri untuk membaca dan membalas pesan.
                    </p>
                </div>
            @endif
        </section>
    </div>
</x-layouts.chat-fullscreen>
