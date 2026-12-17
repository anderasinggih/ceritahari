<x-layouts.dashboard :title="'Tamu & RSVP | '.$invitation->title" :siteName="$siteName" area="customer">
    @php
        $canCheckIn = (bool) $invitation->package?->allow_qr_checkin;
    @endphp

    <div x-data="qrScanner({ url: @js(route('customer.guests.checkin', $invitation)), checkedIn: {{ $summary['checked_in'] }}, total: {{ $summary['total'] }} })">
        <div class="mb-6 grid grid-cols-2 gap-3 lg:grid-cols-4">
            <div class="ui-card p-4">
                <div class="text-xs text-cocoa-500 dark:text-zinc-400">Total Tamu</div>
                <div class="mt-1 text-2xl font-semibold tabular-nums">{{ $summary['total'] }}</div>
            </div>
            <div class="ui-card p-4">
                <div class="text-xs text-cocoa-500 dark:text-zinc-400">Konfirmasi Hadir</div>
                <div class="mt-1 text-2xl font-semibold tabular-nums">{{ $summary['attending'] }} <span class="text-xs font-normal text-cocoa-400">({{ $summary['total_pax'] }} orang)</span></div>
            </div>
            <div class="ui-card p-4">
                <div class="text-xs text-cocoa-500 dark:text-zinc-400">Tidak Hadir</div>
                <div class="mt-1 text-2xl font-semibold tabular-nums">{{ $summary['declined'] }}</div>
            </div>
            <div class="ui-card p-4">
                <div class="text-xs text-cocoa-500 dark:text-zinc-400">Sudah Check-in</div>
                <div class="mt-1 text-2xl font-semibold tabular-nums text-crimson-700 dark:text-crimson-400" x-text="checkedIn">{{ $summary['checked_in'] }}</div>
            </div>
        </div>

        <div class="grid gap-6 lg:grid-cols-12" x-data="copyControl">
            <div class="space-y-6 lg:col-span-8">
                <div class="ui-card overflow-hidden">
                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-cream-300 px-5 py-4 dark:border-zinc-800">
                        <h2 class="text-sm font-semibold">Daftar Tamu</h2>
                        <div class="flex items-center gap-3 text-xs">
                            <a href="{{ route('customer.guests.export', $invitation) }}" class="font-medium text-crimson-700 underline dark:text-crimson-400">Unduh CSV</a>
                            <a href="{{ route('customer.invitations.edit', $invitation) }}" class="underline">Kembali ke Editor</a>
                        </div>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="border-b border-cream-300 bg-cream-200/60 text-xs font-medium text-cocoa-500 dark:border-zinc-800 dark:bg-zinc-900/60 dark:text-zinc-400">
                                <tr>
                                    <th class="px-4 py-3">Tamu</th>
                                    <th class="px-4 py-3">RSVP</th>
                                    <th class="px-4 py-3">Check-in</th>
                                    <th class="px-4 py-3 text-right">Bagikan</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-cream-300 dark:divide-zinc-800">
                                @forelse ($invitation->guests as $guest)
                                    <tr>
                                        <td class="px-4 py-3">
                                            <div class="font-medium">{{ $guest->name }}</div>
                                            <div class="text-xs text-cocoa-500 dark:text-zinc-400">{{ $guest->group_label ?: 'Umum' }}, kuota {{ $guest->quota }}</div>
                                        </td>
                                        <td class="px-4 py-3 text-xs">
                                            @if ($guest->rsvp_status === 'attending')
                                                <x-ui.badge tone="success">Hadir ({{ $guest->attending_count }})</x-ui.badge>
                                            @elseif ($guest->rsvp_status === 'declined')
                                                <x-ui.badge tone="danger">Berhalangan</x-ui.badge>
                                            @else
                                                <x-ui.badge>Menunggu</x-ui.badge>
                                            @endif
                                            @if ($guest->rsvp_session)
                                                <div class="mt-1 text-[11px] text-cocoa-500">Sesi: {{ $guest->rsvp_session }}</div>
                                            @endif
                                            @if ($guest->rsvp_note)
                                                <div class="mt-0.5 text-[11px] text-cocoa-500">{{ $guest->rsvp_note }}</div>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3 text-xs">
                                            <div class="font-mono">{{ $guest->checkin_token }}</div>
                                            @if ($guest->checked_in_at)
                                                <div class="mt-0.5 text-emerald-700 dark:text-emerald-400">Hadir {{ $guest->checked_in_at->format('H:i') }}</div>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3 text-right text-xs">
                                            <div class="flex justify-end gap-2">
                                                <button type="button" x-on:click="copy(@js($shareLinks[$guest->id]['url']), 'g-{{ $guest->id }}')" class="rounded-lg bg-cream-200 px-2.5 py-1.5 font-medium text-cocoa-700 transition hover:bg-crimson-50 hover:text-crimson-700 dark:bg-zinc-800 dark:text-zinc-200">
                                                    <span x-text="copiedKey === 'g-{{ $guest->id }}' ? 'Tersalin' : 'Salin Link'"></span>
                                                </button>
                                                <a href="{{ $shareLinks[$guest->id]['whatsapp'] }}" target="_blank" rel="noopener" class="rounded-lg bg-crimson-700 px-2.5 py-1.5 font-medium text-white transition hover:bg-crimson-800">WhatsApp</a>
                                                <form method="POST" action="{{ route('customer.guests.destroy', [$invitation, $guest]) }}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="px-1.5 py-1.5 text-red-600 hover:underline dark:text-red-400">Hapus</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-4 py-8 text-center text-sm text-cocoa-500">Belum ada tamu ditambahkan.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="ui-card overflow-hidden">
                    <div class="border-b border-cream-300 px-5 py-4 dark:border-zinc-800">
                        <h2 class="text-sm font-semibold">Buku Ucapan ({{ $invitation->wishes->count() }})</h2>
                    </div>
                    <div class="divide-y divide-cream-300 dark:divide-zinc-800">
                        @forelse ($invitation->wishes as $wish)
                            <div class="flex items-start justify-between gap-4 px-5 py-4 text-sm">
                                <div>
                                    <div class="font-medium">{{ $wish->sender_name }}</div>
                                    <p class="mt-1 text-xs text-cocoa-600 dark:text-zinc-400">{{ $wish->message }}</p>
                                </div>
                                <div class="flex shrink-0 items-center gap-3 text-xs">
                                    <form method="POST" action="{{ route('customer.wishes.toggle', [$invitation, $wish]) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="underline">{{ $wish->is_approved ? 'Sembunyikan' : 'Tampilkan' }}</button>
                                    </form>
                                    <form method="POST" action="{{ route('customer.wishes.destroy', [$invitation, $wish]) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:underline dark:text-red-400">Hapus</button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <div class="px-5 py-8 text-center text-sm text-cocoa-500">Belum ada ucapan masuk.</div>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="space-y-6 lg:col-span-4">
                <form method="POST" action="{{ route('customer.guests.store', $invitation) }}" class="ui-card space-y-3 p-5">
                    @csrf
                    <h2 class="text-sm font-semibold">Tambah Tamu</h2>
                    <input name="name" type="text" required placeholder="Nama tamu" class="ui-input">
                    <input name="phone" type="text" placeholder="WhatsApp 08... (opsional)" class="ui-input">
                    <div class="grid gap-3 sm:grid-cols-2">
                        <input name="group_label" type="text" placeholder="Grup (Keluarga, Kantor)" class="ui-input">
                        <input name="quota" type="number" min="1" max="20" value="2" required class="ui-input tabular-nums">
                    </div>
                    <x-ui.button type="submit" class="w-full">Tambah</x-ui.button>
                </form>

                <div class="ui-card space-y-3 p-5">
                    <h2 class="text-sm font-semibold">Check-in di Lokasi</h2>
                    @if ($canCheckIn)
                        <p class="text-xs leading-relaxed text-cocoa-500 dark:text-zinc-400">Pindai kode QR di HP tamu lewat kamera. Setiap tamu mendapat QR sendiri di tautan undangannya.</p>
                        <x-ui.button type="button" class="w-full" x-on:click="start()">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 8V6a2 2 0 012-2h2M16 4h2a2 2 0 012 2v2M20 16v2a2 2 0 01-2 2h-2M8 20H6a2 2 0 01-2-2v-2M7 12h10"/></svg>
                            Buka Pemindai
                        </x-ui.button>
                    @else
                        <p class="text-xs leading-relaxed text-cocoa-500 dark:text-zinc-400">Pemindai QR tersedia di paket yang menyertakan check-in tamu.</p>
                    @endif
                </div>
            </div>
        </div>

        @if ($canCheckIn)
            <div x-show="open" x-cloak x-on:keydown.escape.window="stop()" class="fixed inset-0 z-[70] flex flex-col bg-black text-white">
                <video x-ref="video" playsinline muted class="absolute inset-0 h-full w-full object-cover"></video>
                <canvas x-ref="sampler" class="hidden"></canvas>
                <div class="absolute inset-0 bg-black/45"></div>

                <div class="relative z-10 flex items-center justify-between px-4 pt-4">
                    <button type="button" x-on:click="stop()" class="inline-flex h-10 items-center gap-1.5 rounded-full bg-white/15 px-4 text-sm font-medium backdrop-blur-sm">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                        Tutup
                    </button>
                    <div class="rounded-full bg-white/15 px-4 py-2 text-sm font-medium tabular-nums backdrop-blur-sm">
                        <span x-text="checkedIn"></span> dari <span x-text="total"></span> tamu hadir
                    </div>
                </div>

                <div class="relative z-10 flex flex-1 flex-col items-center justify-center gap-5 px-6">
                    <div class="scan-frame">
                        <span></span><span></span><span></span><span></span>
                        <div x-show="phase === 'scanning'" class="scan-line"></div>
                    </div>
                    <p class="max-w-xs text-center text-sm text-white/90" x-text="phase === 'denied' ? errorMessage : (phase === 'starting' ? 'Menyalakan kamera...' : 'Arahkan kamera ke kode QR tamu')"></p>
                </div>

                <form x-on:submit.prevent="submitManual()" class="relative z-10 flex gap-2 px-4 pb-6">
                    <input x-model="manualCode" type="text" placeholder="Atau ketik kode tamu" class="min-w-0 flex-1 rounded-full border-0 bg-white/15 px-4 py-3 text-sm uppercase text-white placeholder:normal-case placeholder:text-white/60 backdrop-blur-sm focus:ring-2 focus:ring-white/70 focus:outline-none">
                    <button type="submit" class="shrink-0 rounded-full bg-white px-5 py-3 text-sm font-semibold text-crimson-800">Catat</button>
                </form>

                <div x-show="result" x-cloak x-transition.opacity class="absolute inset-0 z-20 flex items-center justify-center overflow-hidden px-6">
                    <div :class="result && result.status === 'ok' ? 'bg-crimson-800' : (result && result.status === 'duplicate' ? 'bg-amber-700' : 'bg-zinc-800')" class="absolute inset-0"></div>
                    <template x-if="result && result.status === 'ok'">
                        <div class="absolute inset-0">
                            <span class="scan-confetti"></span><span class="scan-confetti"></span><span class="scan-confetti"></span><span class="scan-confetti"></span><span class="scan-confetti"></span>
                            <span class="scan-confetti"></span><span class="scan-confetti"></span><span class="scan-confetti"></span><span class="scan-confetti"></span><span class="scan-confetti"></span>
                        </div>
                    </template>
                    <div class="relative w-full max-w-sm text-center">
                        <template x-if="result && result.status === 'ok'">
                            <div class="absolute inset-x-0 top-8 h-40"><span class="scan-ring"></span><span class="scan-ring"></span><span class="scan-ring"></span></div>
                        </template>
                        <div class="scan-result-card relative rounded-3xl bg-white px-6 py-8 text-cocoa-900 shadow-2xl">
                            <div :class="result && result.status === 'ok' ? 'bg-emerald-100 text-emerald-700' : (result && result.status === 'duplicate' ? 'bg-amber-100 text-amber-700' : 'bg-red-100 text-red-700')" class="mx-auto flex h-16 w-16 items-center justify-center rounded-full">
                                <svg x-show="result && result.status === 'ok'" class="h-8 w-8" fill="none" stroke="currentColor" stroke-width="2.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                <svg x-show="result && result.status === 'duplicate'" x-cloak class="h-8 w-8" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M10.3 3.9L2.4 18a2 2 0 001.7 3h15.8a2 2 0 001.7-3L13.7 3.9a2 2 0 00-3.4 0z"/></svg>
                                <svg x-show="result && result.status === 'error'" x-cloak class="h-8 w-8" fill="none" stroke="currentColor" stroke-width="2.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                            </div>

                            <template x-if="result && result.status === 'ok'">
                                <div>
                                    <div class="mt-5 text-xs font-medium text-crimson-700">Selamat datang</div>
                                    <div class="mt-1 text-2xl font-semibold leading-tight" x-text="result.guest.name"></div>
                                    <div class="mt-2 text-xs text-cocoa-500"><span x-text="result.guest.group"></span>, <span x-text="result.guest.pax"></span> orang</div>
                                    <p class="mt-4 text-sm leading-relaxed text-cocoa-600">Terima kasih sudah hadir dan berbagi kebahagiaan hari ini. Silakan menikmati acara.</p>
                                </div>
                            </template>
                            <template x-if="result && result.status === 'duplicate'">
                                <div>
                                    <div class="mt-5 text-xs font-medium text-amber-700">Sudah tercatat</div>
                                    <div class="mt-1 text-2xl font-semibold leading-tight" x-text="result.guest.name"></div>
                                    <p class="mt-3 text-sm leading-relaxed text-cocoa-600">Tamu ini sudah check-in pukul <span class="font-semibold" x-text="result.guest.time"></span>.</p>
                                </div>
                            </template>
                            <template x-if="result && result.status === 'error'">
                                <div>
                                    <div class="mt-5 text-lg font-semibold">Kode tidak dikenali</div>
                                    <p class="mt-2 text-sm leading-relaxed text-cocoa-600" x-text="result.message"></p>
                                </div>
                            </template>
                        </div>
                        <button type="button" x-on:click="dismissResult()" class="mt-5 rounded-full bg-white/20 px-6 py-2.5 text-sm font-medium text-white backdrop-blur-sm">Pindai Berikutnya</button>
                    </div>
                </div>
            </div>
        @endif
    </div>
</x-layouts.dashboard>
