<x-layouts.dashboard title="Chat Pelanggan" :siteName="$siteName" area="admin">
    <div class="ui-card grid h-[calc(100vh-10rem)] min-h-[520px] overflow-hidden lg:grid-cols-12">
        <aside class="flex flex-col border-b border-cream-300 bg-white lg:col-span-4 lg:border-r lg:border-b-0 dark:border-zinc-800 dark:bg-[#16161a]">
            <div class="border-b border-cream-300 p-3.5 dark:border-zinc-800">
                <form method="GET" action="{{ route('admin.chat.index') }}" class="flex gap-2">
                    <input name="q" type="text" value="{{ $search }}" placeholder="Cari nama atau email pelanggan" class="ui-input py-2 text-xs">
                    <x-ui.button type="submit" size="sm" variant="secondary">Cari</x-ui.button>
                </form>
            </div>

            <div class="flex-1 divide-y divide-cream-300 overflow-y-auto dark:divide-zinc-800">
                @forelse ($conversations as $conv)
                    @php
                        $isActive = $activeConversation && $activeConversation->id === $conv->id;
                        $initials = strtoupper(substr($conv->user?->name ?? 'P', 0, 2));
                    @endphp
                    <a
                        href="{{ route('admin.chat.index', ['c' => $conv->id, 'q' => $search]) }}"
                        class="flex items-center gap-3 px-4 py-3.5 transition {{ $isActive ? 'bg-crimson-50 dark:bg-[#2c1914]' : 'hover:bg-cream-200/70 dark:hover:bg-[#241711]' }}"
                    >
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-crimson-700/15 text-xs font-semibold text-crimson-700 dark:bg-crimson-500/20 dark:text-crimson-200">
                            {{ $initials }}
                        </div>
                        <div class="min-w-0 flex-1">
                            <div class="flex items-center justify-between gap-2">
                                <span class="truncate text-sm font-semibold text-cocoa-900 dark:text-cream-100">{{ $conv->user?->name }}</span>
                                <span class="shrink-0 text-[10px] text-cocoa-400 tabular-nums">
                                    {{ $conv->last_message_at?->format('H:i') }}
                                </span>
                            </div>
                            <div class="mt-0.5 flex items-center justify-between gap-2">
                                <span class="truncate text-xs text-cocoa-500 dark:text-cocoa-400">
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
                    <div class="p-8 text-center text-xs text-cocoa-500 dark:text-cocoa-400">
                        Belum ada pelanggan yang memulai percakapan.
                    </div>
                @endforelse
            </div>
        </aside>

        <section class="flex min-h-0 flex-col lg:col-span-8">
            @if ($activeConversation)
                <div
                    x-data="chatRoom({
                        viewerRole: 'admin',
                        pollUrl: @js(route('admin.chat.messages', $activeConversation)),
                        sendUrl: @js(route('admin.chat.store', $activeConversation)),
                        initialMessages: @js($initialMessages)
                    })"
                    class="flex h-full min-h-0 flex-col"
                >
                    <div class="flex items-center justify-between border-b border-cream-300 bg-white px-5 py-3.5 dark:border-zinc-800 dark:bg-[#16161a]">
                        <div>
                            <div class="text-sm font-semibold text-cocoa-900 dark:text-cream-100">{{ $activeConversation->user?->name }}</div>
                            <div class="text-xs text-cocoa-500 dark:text-cocoa-400">
                                {{ $activeConversation->user?->email }}
                                @if ($activeConversation->user?->phone)
                                    ({{ $activeConversation->user->phone }})
                                @endif
                            </div>
                        </div>
                    </div>

                    <div x-ref="scroller" class="flex-1 space-y-3 overflow-y-auto bg-[#f5f0ea] p-4 sm:p-5 dark:bg-[#111113]">
                        <template x-if="messages.length === 0">
                            <div class="mx-auto max-w-sm rounded-xl bg-white px-4 py-5 text-center text-xs text-cocoa-500 shadow-sm dark:bg-[#1d1d22] dark:text-zinc-300">
                                Belum ada pesan di ruang chat ini.
                            </div>
                        </template>

                        <template x-for="msg in messages" :key="msg.id">
                            <div :class="msg.sender_role === 'admin' ? 'justify-end' : 'justify-start'" class="flex">
                                <div
                                    :class="msg.sender_role === 'admin'
                                        ? 'bg-crimson-700 text-white rounded-2xl rounded-br-sm'
                                        : 'bg-white text-cocoa-900 rounded-2xl rounded-bl-sm dark:bg-[#232329] dark:text-zinc-100'"
                                    class="max-w-[82%] px-4 py-2.5 text-sm shadow-sm sm:max-w-[72%]"
                                >
                                    <div class="whitespace-pre-line break-words leading-relaxed" x-text="msg.body"></div>
                                    <div :class="msg.sender_role === 'admin' ? 'text-crimson-100' : 'text-cocoa-400 dark:text-zinc-400'" class="mt-1 flex items-center justify-end gap-1 text-[10px] tabular-nums">
                                        <span x-text="msg.time"></span>
                                        <span x-show="msg.sender_role === 'admin'" x-text="msg.read ? '✓✓' : '✓'"></span>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>

                    <form x-on:submit.prevent="send()" class="flex items-end gap-2.5 border-t border-cream-300 bg-white p-3.5 dark:border-zinc-800 dark:bg-[#16161a]">
                        <textarea
                            x-model="draft"
                            x-on:keydown.enter.prevent="if (!$event.shiftKey) send()"
                            rows="1"
                            placeholder="Balas pesan pelanggan..."
                            class="ui-input max-h-28 flex-1 resize-none py-2.5 text-sm"
                        ></textarea>
                        <x-ui.button type="submit" x-bind:disabled="sending || draft.trim() === ''" class="shrink-0">
                            <span x-text="sending ? 'Mengirim...' : 'Kirim'"></span>
                        </x-ui.button>
                    </form>
                </div>
            @else
                <div class="flex flex-1 items-center justify-center bg-[#f5f0ea] p-8 text-center text-sm text-cocoa-500 dark:bg-[#120b08] dark:text-cocoa-400">
                    Pilih percakapan pelanggan di sisi kiri untuk membalas pesan.
                </div>
            @endif
        </section>
    </div>
</x-layouts.dashboard>
