<x-layouts.dashboard title="Undangan Saya" :siteName="$siteName" area="customer">
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <p class="text-sm text-stone-600 dark:text-stone-400">Kelola draft, pratinjau tampilan ponsel, daftar tamu, dan status tayang undangan Anda.</p>
        <a href="{{ route('customer.invitations.create') }}" class="rounded-lg bg-stone-900 px-4 py-2 text-sm font-medium text-white hover:bg-stone-800 dark:bg-stone-100 dark:text-stone-900">
            Buat Undangan Baru
        </a>
    </div>

    @if ($invitations->isEmpty())
        <div class="rounded-xl border border-stone-200 bg-white px-6 py-16 text-center dark:border-stone-800 dark:bg-stone-900">
            <h2 class="text-xl font-semibold tracking-tight text-cocoa-900 dark:text-cream-100">Belum ada undangan</h2>
            <p class="mt-2 text-sm text-stone-500 dark:text-stone-400">Mulai buat draft undangan gratis, lengkapi detail acara, lalu publikasikan saat siap.</p>
            <a href="{{ route('customer.invitations.create') }}" class="mt-6 inline-block rounded-lg bg-stone-900 px-5 py-2.5 text-sm font-medium text-white dark:bg-stone-100 dark:text-stone-900">
                Buat Draft Pertama
            </a>
        </div>
    @else
        <div class="grid gap-5 md:grid-cols-2">
            @foreach ($invitations as $invitation)
                @php
                    $tone = match ($invitation->status) {
                        'active' => 'success',
                        'pending_payment' => 'warning',
                        'expired', 'suspended' => 'danger',
                        default => 'neutral',
                    };
                    $statusLabel = match ($invitation->status) {
                        'active' => 'Aktif',
                        'pending_payment' => 'Menunggu Verifikasi',
                        'expired' => 'Kedaluwarsa',
                        'suspended' => 'Ditangguhkan',
                        default => 'Draft',
                    };
                @endphp
                <div class="flex flex-col justify-between rounded-xl border border-stone-200 bg-white p-5 dark:border-stone-800 dark:bg-stone-900">
                    <div>
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <h2 class="text-base font-semibold">{{ $invitation->title }}</h2>
                                <div class="mt-0.5 font-mono text-xs text-stone-500 dark:text-stone-400">/{{ $invitation->slug }}</div>
                            </div>
                            <x-ui.badge :tone="$tone">{{ $statusLabel }}</x-ui.badge>
                        </div>

                        <div class="mt-4 grid grid-cols-3 gap-2 border-y border-stone-200 py-3 text-xs dark:border-stone-800">
                            <div>
                                <div class="text-stone-400">Acara</div>
                                <div class="mt-0.5 font-medium">{{ $invitation->eventType->name }}</div>
                            </div>
                            <div>
                                <div class="text-stone-400">Tamu / Hadir</div>
                                <div class="mt-0.5 font-mono font-medium tabular-nums">{{ $invitation->guests_count }} / {{ $invitation->attending_guests_count }}</div>
                            </div>
                            <div>
                                <div class="text-stone-400">Ucapan</div>
                                <div class="mt-0.5 font-mono font-medium tabular-nums">{{ $invitation->wishes_count }}</div>
                            </div>
                        </div>

                        <div class="mt-3 text-xs text-stone-500 dark:text-stone-400">
                            Tema: {{ $invitation->theme->name }}
                            @if ($invitation->package)
                                · Paket {{ $invitation->package->name }}
                            @endif
                            @if ($invitation->expires_at)
                                · Aktif hingga {{ $invitation->expires_at->format('d M Y') }}
                            @endif
                        </div>
                    </div>

                    <div class="mt-5 flex flex-wrap items-center gap-2 text-xs">
                        <a href="{{ route('customer.invitations.edit', $invitation) }}" class="rounded-lg border border-stone-300 px-3 py-1.5 font-medium hover:border-stone-900 dark:border-stone-700 dark:hover:border-stone-400">
                            Edit Konten
                        </a>
                        <a href="{{ route('customer.guests.index', $invitation) }}" class="rounded-lg border border-stone-300 px-3 py-1.5 font-medium hover:border-stone-900 dark:border-stone-700 dark:hover:border-stone-400">
                            Tamu &amp; RSVP
                        </a>
                        <a href="{{ route('customer.invitations.preview', $invitation) }}" target="_blank" class="rounded-lg border border-stone-300 px-3 py-1.5 font-medium hover:border-stone-900 dark:border-stone-700 dark:hover:border-stone-400">
                            Pratinjau
                        </a>
                        @if ($invitation->isCurrentlyActive())
                            <a href="{{ route('public.invitation', $invitation->slug) }}" target="_blank" class="rounded-lg bg-stone-900 px-3 py-1.5 font-medium text-white dark:bg-stone-100 dark:text-stone-900">
                                Buka Tautan
                            </a>
                        @else
                            <a href="{{ route('customer.orders.create', $invitation) }}" class="rounded-lg bg-stone-900 px-3 py-1.5 font-medium text-white dark:bg-stone-100 dark:text-stone-900">
                                Aktifkan / Bayar
                            </a>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</x-layouts.dashboard>
