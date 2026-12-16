<x-layouts.chat-fullscreen title="Chat Admin" :siteName="$siteName">
    <div
        x-data="chatRoom({
            viewerRole: 'customer',
            pollUrl: @js(route('customer.chat.messages')),
            sendUrl: @js(route('customer.chat.store')),
            initialMessages: @js($initialMessages)
        })"
        class="flex h-dvh w-full flex-col bg-[#f7f0f1] dark:bg-[#0b0b0e]"
    >
        <header class="flex h-16 shrink-0 items-center justify-between border-b border-cream-300 bg-white px-4 sm:px-6 dark:border-zinc-800 dark:bg-[#141418]">
            <div class="flex min-w-0 items-center gap-3">
                <a
                    href="{{ route('customer.dashboard') }}"
                    aria-label="Kembali ke dashboard"
                    class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-full text-cocoa-700 transition hover:bg-crimson-50 hover:text-crimson-700 dark:text-zinc-300 dark:hover:bg-[#232329]"
                >
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                    </svg>
                </a>
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-crimson-700 text-xs font-semibold text-white">
                    CH
                </div>
                <div class="min-w-0">
                    <div class="truncate text-sm font-semibold text-cocoa-900 dark:text-zinc-100">Admin {{ $siteName }}</div>
                    <div class="truncate text-xs text-cocoa-500 dark:text-zinc-400">Siap membantu tema, edit, dan pembayaran</div>
                </div>
            </div>

            <button
                type="button"
                x-on:click="$store.dashboardTheme.toggle()"
                :aria-label="$store.dashboardTheme.dark ? 'Mode Terang' : 'Mode Gelap'"
                class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-crimson-50 text-crimson-700 transition hover:bg-crimson-100 dark:bg-[#232329] dark:text-amber-300 dark:hover:bg-[#2e2e35]"
            >
                <svg x-show="!$store.dashboardTheme.dark" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                </svg>
                <svg x-show="$store.dashboardTheme.dark" x-cloak class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
            </button>
        </header>

        <div x-ref="scroller" class="chat-wa-wallpaper flex-1 overflow-y-auto px-4 py-5 sm:px-8">
            <div class="mx-auto max-w-3xl space-y-2.5">
                <template x-if="messages.length === 0">
                    <div class="mx-auto my-10 max-w-xs rounded-2xl bg-white/95 px-4 py-4 text-center text-xs text-cocoa-500 shadow-sm dark:bg-[#19191f] dark:text-zinc-400">
                        Halo, ada yang bisa kami bantu? Tulis pesan di bawah.
                    </div>
                </template>

                <template x-for="(msg, idx) in messages" :key="msg.id">
                    <div>
                        <template x-if="idx === 0 || messages[idx - 1].date !== msg.date">
                            <div class="my-3 flex justify-center">
                                <span class="rounded-full bg-white/90 px-3 py-1 text-[11px] font-medium text-cocoa-500 shadow-xs dark:bg-[#1c1c22] dark:text-zinc-400" x-text="msg.date"></span>
                            </div>
                        </template>
                        <div :class="msg.sender_role === 'customer' ? 'justify-end' : 'justify-start'" class="flex">
                            <div
                                :class="msg.sender_role === 'customer'
                                    ? 'bg-crimson-700 text-white rounded-2xl rounded-tr-xs'
                                    : 'bg-white text-cocoa-900 rounded-2xl rounded-tl-xs dark:bg-[#1e1e24] dark:text-zinc-100'"
                                class="max-w-[84%] px-3.5 py-2 text-sm shadow-xs sm:max-w-[70%]"
                            >
                                <div class="whitespace-pre-line break-words leading-relaxed" x-text="msg.body"></div>
                                <div :class="msg.sender_role === 'customer' ? 'text-crimson-100/90' : 'text-cocoa-400 dark:text-zinc-500'" class="mt-1 flex items-center justify-end gap-1 text-[10px] tabular-nums">
                                    <span x-text="msg.time"></span>
                                    <span x-show="msg.sender_role === 'customer'" x-text="msg.read ? '✓✓' : '✓'"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        <form x-on:submit.prevent="send()" class="shrink-0 border-t border-cream-300 bg-white px-3.5 py-3 sm:px-6 dark:border-zinc-800 dark:bg-[#141418]">
            <div class="mx-auto flex max-w-3xl items-end gap-2.5">
                <textarea
                    x-model="draft"
                    x-on:keydown.enter.prevent="if (!$event.shiftKey) send()"
                    rows="1"
                    placeholder="Ketik pesan..."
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
            </div>
        </form>
    </div>
</x-layouts.chat-fullscreen>
