<x-layouts.dashboard :title="'Tamu & RSVP | '.$invitation->title" :siteName="$siteName" area="customer">
    <div class="mb-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-xl border border-stone-200 bg-white p-4 dark:border-stone-800 dark:bg-stone-900">
            <div class="text-xs text-stone-500">Total Tamu</div>
            <div class="mt-1 font-mono text-2xl font-semibold tabular-nums">{{ $summary['total'] }}</div>
        </div>
        <div class="rounded-xl border border-stone-200 bg-white p-4 dark:border-stone-800 dark:bg-stone-900">
            <div class="text-xs text-stone-500">Konfirmasi Hadir</div>
            <div class="mt-1 font-mono text-2xl font-semibold tabular-nums">{{ $summary['attending'] }} <span class="text-xs font-normal text-stone-400">({{ $summary['total_pax'] }} orang)</span></div>
        </div>
        <div class="rounded-xl border border-stone-200 bg-white p-4 dark:border-stone-800 dark:bg-stone-900">
            <div class="text-xs text-stone-500">Tidak Hadir</div>
            <div class="mt-1 font-mono text-2xl font-semibold tabular-nums">{{ $summary['declined'] }}</div>
        </div>
        <div class="rounded-xl border border-stone-200 bg-white p-4 dark:border-stone-800 dark:bg-stone-900">
            <div class="text-xs text-stone-500">Sudah Check-in</div>
            <div class="mt-1 font-mono text-2xl font-semibold tabular-nums">{{ $summary['checked_in'] }}</div>
        </div>
    </div>

    <div class="grid gap-8 lg:grid-cols-12" x-data="copyControl">
        <div class="space-y-6 lg:col-span-8">
            <div class="overflow-hidden rounded-xl border border-stone-200 bg-white dark:border-stone-800 dark:bg-stone-900">
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-cream-300 px-5 py-4 dark:border-cocoa-800">
                    <h2 class="text-sm font-semibold">Daftar Tamu &amp; Tautan Personal</h2>
                    <div class="flex items-center gap-3 text-xs">
                        <a href="{{ route('customer.guests.export', $invitation) }}" class="font-medium text-crimson-700 underline">Unduh CSV RSVP</a>
                        <a href="{{ route('customer.invitations.edit', $invitation) }}" class="underline">Kembali ke Editor</a>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="border-b border-stone-200 bg-stone-50 text-xs uppercase tracking-wider text-stone-500 dark:border-stone-800 dark:bg-stone-950/60 dark:text-stone-400">
                            <tr>
                                <th class="px-4 py-3">Tamu</th>
                                <th class="px-4 py-3">RSVP</th>
                                <th class="px-4 py-3">Kode Check-in</th>
                                <th class="px-4 py-3 text-right">Bagikan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-200 dark:divide-stone-800">
                            @forelse ($invitation->guests as $guest)
                                <tr>
                                    <td class="px-4 py-3">
                                        <div class="font-medium">{{ $guest->name }}</div>
                                        <div class="text-xs text-stone-500">{{ $guest->group_label ?: 'Umum' }} | Kuota {{ $guest->quota }}</div>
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
                                    <td class="px-4 py-3 font-mono text-xs">
                                        <div>{{ $guest->checkin_token }}</div>
                                        @if ($guest->checked_in_at)
                                            <div class="text-emerald-700 dark:text-emerald-400">Hadir {{ $guest->checked_in_at->format('H:i') }}</div>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-right text-xs">
                                        <div class="flex justify-end gap-2">
                                            <button type="button" x-on:click="copy(@js($shareLinks[$guest->id]['url']), 'g-{{ $guest->id }}')" class="rounded border border-stone-300 px-2.5 py-1 hover:border-stone-900 dark:border-stone-700">
                                                <span x-text="copiedKey === 'g-{{ $guest->id }}' ? 'Tersalin' : 'Salin Link'"></span>
                                            </button>
                                            <a href="{{ $shareLinks[$guest->id]['whatsapp'] }}" target="_blank" rel="noopener" class="rounded bg-stone-900 px-2.5 py-1 text-white dark:bg-stone-100 dark:text-stone-900">WhatsApp</a>
                                            <form method="POST" action="{{ route('customer.guests.destroy', [$invitation, $guest]) }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="px-1.5 py-1 text-red-600 hover:underline dark:text-red-400">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-4 py-8 text-center text-sm text-stone-500">Belum ada tamu ditambahkan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="overflow-hidden rounded-xl border border-stone-200 bg-white dark:border-stone-800 dark:bg-stone-900">
                <div class="border-b border-stone-200 px-5 py-4 dark:border-stone-800">
                    <h2 class="text-sm font-semibold">Moderasi Buku Ucapan ({{ $invitation->wishes->count() }})</h2>
                </div>
                <div class="divide-y divide-stone-200 dark:divide-stone-800">
                    @forelse ($invitation->wishes as $wish)
                        <div class="flex items-start justify-between gap-4 px-5 py-4 text-sm">
                            <div>
                                <div class="font-medium">{{ $wish->sender_name }}</div>
                                <p class="mt-1 text-xs text-stone-600 dark:text-stone-400">{{ $wish->message }}</p>
                            </div>
                            <div class="flex shrink-0 items-center gap-2 text-xs">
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
                        <div class="px-5 py-8 text-center text-sm text-stone-500">Belum ada ucapan masuk.</div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="space-y-6 lg:col-span-4">
            <form method="POST" action="{{ route('customer.guests.store', $invitation) }}" class="space-y-3 rounded-xl border border-stone-200 bg-white p-5 dark:border-stone-800 dark:bg-stone-900">
                @csrf
                <h2 class="text-sm font-semibold">Tambah Tamu</h2>
                <input name="name" type="text" required placeholder="Nama Tamu (mis. Budi Santoso)" class="w-full rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm dark:border-stone-700 dark:bg-stone-950">
                <input name="phone" type="text" placeholder="WhatsApp 08... (opsional)" class="w-full rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm dark:border-stone-700 dark:bg-stone-950">
                <div class="grid gap-3 sm:grid-cols-2">
                    <input name="group_label" type="text" placeholder="Grup (Keluarga/Kantor)" class="rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm dark:border-stone-700 dark:bg-stone-950">
                    <input name="quota" type="number" min="1" max="20" value="2" required class="rounded-lg border border-stone-300 bg-white px-3 py-2 font-mono text-sm dark:border-stone-700 dark:bg-stone-950">
                </div>
                <button type="submit" class="w-full rounded-lg bg-stone-900 px-4 py-2 text-sm font-medium text-white dark:bg-stone-100 dark:text-stone-900">Tambah ke Daftar</button>
            </form>

            @if ($invitation->package?->allow_qr_checkin)
                <form method="POST" action="{{ route('customer.guests.checkin', $invitation) }}" class="space-y-3 rounded-xl border border-stone-200 bg-white p-5 dark:border-stone-800 dark:bg-stone-900">
                    @csrf
                    <h2 class="text-sm font-semibold">Check-in Tamu di Lokasi</h2>
                    <input name="checkin_token" type="text" required placeholder="Masukkan kode check-in tamu" class="w-full rounded-lg border border-stone-300 bg-white px-3 py-2 font-mono text-sm uppercase dark:border-stone-700 dark:bg-stone-950">
                    <button type="submit" class="w-full rounded-lg border border-stone-900 px-4 py-2 text-sm font-medium text-stone-900 hover:bg-stone-900 hover:text-white dark:border-stone-200 dark:text-stone-100">Catat Kehadiran</button>
                </form>
            @endif
        </div>
    </div>
</x-layouts.dashboard>
