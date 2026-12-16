<x-layouts.dashboard title="Chat Admin" :siteName="$siteName" area="customer">
    <div
        x-data="chatRoom({
            viewerRole: 'customer',
            pollUrl: @js(route('customer.chat.messages')),
            sendUrl: @js(route('customer.chat.store')),
            initialMessages: @js($initialMessages)
        })"
        class="ui-card mx-auto flex h-[calc(100vh-10rem)] min-h-[480px] max-w-3xl flex-col overflow-hidden"
    >
        <div class="flex items-center justify-between border-b border-cream-300 px-5 py-3.5 dark:border-zinc-800">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-crimson-700 text-sm font-semibold text-white">
                    CH
                </div>
                <div>
                    <div class="text-sm font-semibold text-cocoa-900 dark:text-zinc-100">Admin {{ $siteName }}</div>
                    <div class="text-xs text-cocoa-500 dark:text-zinc-400">Tanya seputar tema, edit undangan, atau pembayaran</div>
                </div>
            </div>
        </div>

        <div x-ref="scroller" class="flex-1 space-y-3 overflow-y-auto bg-[#f5f0ea] p-4 sm:p-5 dark:bg-[#111113]">
            <template x-if="messages.length === 0">
                <div class="mx-auto max-w-sm rounded-xl bg-white px-4 py-5 text-center text-xs text-cocoa-600 shadow-sm dark:bg-[#1d1d22] dark:text-zinc-300">
                    Belum ada percakapan. Tulis pesan di bawah untuk mulai chat dengan admin.
                </div>
            </template>

            <template x-for="msg in messages" :key="msg.id">
                <div :class="msg.sender_role === 'customer' ? 'justify-end' : 'justify-start'" class="flex">
                    <div
                        :class="msg.sender_role === 'customer'
                            ? 'bg-crimson-700 text-white rounded-2xl rounded-br-sm'
                            : 'bg-white text-cocoa-900 rounded-2xl rounded-bl-sm dark:bg-[#232329] dark:text-zinc-100'"
                        class="max-w-[82%] px-4 py-2.5 text-sm shadow-sm sm:max-w-[72%]"
                    >
                        <div class="whitespace-pre-line break-words leading-relaxed" x-text="msg.body"></div>
                        <div :class="msg.sender_role === 'customer' ? 'text-crimson-100' : 'text-cocoa-400 dark:text-zinc-400'" class="mt-1 flex items-center justify-end gap-1 text-[10px] tabular-nums">
                            <span x-text="msg.time"></span>
                            <span x-show="msg.sender_role === 'customer'" x-text="msg.read ? '✓✓' : '✓'"></span>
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
                placeholder="Tulis pesan untuk admin..."
                class="ui-input max-h-28 flex-1 resize-none py-2.5 text-sm"
            ></textarea>
            <x-ui.button type="submit" x-bind:disabled="sending || draft.trim() === ''" class="shrink-0">
                <span x-text="sending ? 'Mengirim...' : 'Kirim'"></span>
            </x-ui.button>
        </form>
    </div>
</x-layouts.dashboard>
