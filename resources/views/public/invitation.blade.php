<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $invitation->title }} — {{ $siteName }}</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="{{ $invitation->theme->style_token }} inv-canvas min-h-screen font-sans antialiased">
    @if ($isPreview)
        <div class="sticky top-0 z-40 border-b border-cocoa-800 bg-cocoa-900 px-4 py-2 text-center text-xs text-cream-100">
            Mode Pratinjau · Status undangan: <strong class="uppercase">{{ $invitation->status }}</strong>
            <a href="{{ route('customer.invitations.edit', $invitation) }}" class="ml-3 underline">Kembali ke Editor</a>
        </div>
    @endif

    <div x-data="{ opened: {{ $isPreview ? 'true' : 'false' }}, playing: false, toggleAudio() { const el = this.$refs.bgm; if (!el) return; if (this.playing) { el.pause(); this.playing = false; } else { el.play().then(() => { this.playing = true; }).catch(() => {}); } } }" class="mx-auto max-w-lg px-4 py-8 sm:py-12">
        @if ($audioUrl)
            <audio x-ref="bgm" loop preload="none">
                <source src="{{ $audioUrl }}">
            </audio>
            <button type="button" x-show="opened" x-on:click="toggleAudio()" class="fixed right-4 bottom-4 z-30 rounded-full border inv-surface px-4 py-2 text-xs font-medium shadow-sm">
                <span x-text="playing ? 'Jeda Musik' : 'Putar Musik'"></span>
            </button>
        @endif

        <x-ui.flash />

        <div class="space-y-6" x-data="copyControl">
            @foreach ($invitation->sections as $section)
                @php
                    $c = $section->content_json ?? [];
                @endphp

                @if ($section->section_key === 'cover')
                    <section class="inv-surface overflow-hidden rounded-2xl border p-8 text-center">
                        <div class="inv-accent-text text-xs font-medium">
                            {{ $invitation->eventType->name }}
                        </div>

                        @if ($invitation->cover_image_path)
                            <div class="mt-6 overflow-hidden rounded-xl border inv-border">
                                <img src="{{ asset('storage/'.$invitation->cover_image_path) }}" alt="{{ $invitation->title }}" class="h-72 w-full object-cover">
                            </div>
                        @endif

                        <h1 class="mt-5 text-3xl font-semibold leading-tight tracking-tight sm:text-4xl">
                            {{ $c['heading'] !== '' ? $c['heading'] : $invitation->title }}
                        </h1>

                        @if (! empty($c['subheading']) || $invitation->event_date)
                            <p class="inv-muted mt-3 text-sm">
                                {{ ! empty($c['subheading']) ? $c['subheading'] : $invitation->event_date->translatedFormat('l, d F Y') }}
                            </p>
                        @endif

                        @if ($guestName)
                            <div class="mt-6 border-y inv-border py-4">
                                <div class="inv-muted text-xs">Kepada Yth.</div>
                                <div class="mt-1 text-base font-semibold">{{ $guestName }}</div>
                                @if ($guest && $invitation->package?->allow_qr_checkin)
                                    <div class="inv-muted mt-1 font-mono text-xs">Kode Check-in: {{ $guest->checkin_token }}</div>
                                @endif
                            </div>
                        @endif

                        @if (! empty($c['body']))
                            <p class="inv-muted mt-5 text-sm leading-relaxed">{{ $c['body'] }}</p>
                        @endif

                        <button type="button" x-show="!opened" x-on:click="opened = true" class="inv-accent-btn mt-6 rounded-lg px-6 py-2.5 text-sm font-medium transition">
                            Buka Undangan
                        </button>
                    </section>
                @elseif ($section->section_key === 'hosts' && (! empty($c['heading']) || ! empty($c['body']) || ! empty($c['primary_name']) || ! empty($c['secondary_name'])))
                    <section x-show="opened" class="inv-surface rounded-2xl border p-8 text-center">
                        <div class="inv-accent-text text-xs font-medium">{{ $section->title }}</div>
                        @if (! empty($c['heading']))
                            <h2 class="mt-2 text-2xl font-semibold tracking-tight">{{ $c['heading'] }}</h2>
                        @endif
                        @if (! empty($c['body']))
                            <p class="inv-muted mt-3 text-sm leading-relaxed">{{ $c['body'] }}</p>
                        @endif

                        @if (! empty($c['primary_name']) || ! empty($c['secondary_name']))
                            <div class="mt-6 space-y-5">
                                @if (! empty($c['primary_name']))
                                    <div>
                                        <div class="text-2xl font-semibold tracking-tight">{{ $c['primary_name'] }}</div>
                                        @if (! empty($c['primary_detail']))
                                            <div class="inv-muted mt-1 text-xs leading-relaxed">{{ $c['primary_detail'] }}</div>
                                        @endif
                                    </div>
                                @endif
                                @if (! empty($c['primary_name']) && ! empty($c['secondary_name']))
                                    <div class="inv-accent-text text-lg font-medium">&amp;</div>
                                @endif
                                @if (! empty($c['secondary_name']))
                                    <div>
                                        <div class="text-2xl font-semibold tracking-tight">{{ $c['secondary_name'] }}</div>
                                        @if (! empty($c['secondary_detail']))
                                            <div class="inv-muted mt-1 text-xs leading-relaxed">{{ $c['secondary_detail'] }}</div>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        @endif
                    </section>
                @elseif (($section->section_key === 'quote' || $section->section_key === 'story' || $section->section_key === 'closing') && (! empty($c['heading']) || ! empty($c['subheading']) || ! empty($c['body'])))
                    <section x-show="opened" class="inv-surface rounded-2xl border p-8 text-center">
                        <div class="inv-accent-text text-xs font-medium">{{ $section->title }}</div>
                        @if (! empty($c['heading']))
                            <h2 class="mt-2 text-2xl font-semibold tracking-tight">{{ $c['heading'] }}</h2>
                        @endif
                        @if (! empty($c['subheading']))
                            <p class="inv-muted mt-1 text-xs">{{ $c['subheading'] }}</p>
                        @endif
                        @if (! empty($c['body']))
                            <p class="inv-muted mt-4 whitespace-pre-line text-sm leading-relaxed">{{ $c['body'] }}</p>
                        @endif
                    </section>
                @elseif ($section->section_key === 'events' && $invitation->events->isNotEmpty())
                    <section x-show="opened" class="inv-surface rounded-2xl border p-8">
                        <div class="text-center">
                            <div class="inv-accent-text text-xs font-medium">{{ $section->title }}</div>
                            @if (! empty($c['heading']))
                                <h2 class="mt-2 text-2xl font-semibold tracking-tight">{{ $c['heading'] }}</h2>
                            @endif
                        </div>

                        <div class="mt-6 space-y-4">
                            @foreach ($invitation->events as $event)
                                <div class="rounded-xl border inv-border p-5">
                                    <div class="text-lg font-semibold tracking-tight">{{ $event->name }}</div>
                                    <div class="inv-muted mt-2 text-xs font-medium">
                                        {{ $event->event_date->translatedFormat('l, d F Y') }} · {{ substr($event->start_time, 0, 5) }} {{ $event->end_time ? '- '.substr($event->end_time, 0, 5) : 'selesai' }} WIB
                                    </div>
                                    <div class="mt-3 text-sm font-semibold">{{ $event->venue_name }}</div>
                                    <p class="inv-muted mt-1 text-xs leading-relaxed">{{ $event->venue_address }}</p>
                                    @if ($event->map_url)
                                        <a href="{{ $event->map_url }}" target="_blank" rel="noopener" class="inv-accent-btn mt-4 inline-block rounded-lg px-4 py-2 text-xs font-medium">
                                            Buka Peta Lokasi
                                        </a>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </section>
                @elseif ($section->section_key === 'gallery' && $invitation->galleries->isNotEmpty())
                    <section x-show="opened" class="inv-surface rounded-2xl border p-8">
                        <div class="text-center">
                            <div class="inv-accent-text text-xs font-medium">{{ $section->title }}</div>
                            @if (! empty($c['heading']))
                                <h2 class="mt-2 text-2xl font-semibold tracking-tight">{{ $c['heading'] }}</h2>
                            @endif
                        </div>
                        <div class="mt-6 grid grid-cols-2 gap-3">
                            @foreach ($invitation->galleries as $photo)
                                <div class="overflow-hidden rounded-xl border inv-border">
                                    <img src="{{ asset('storage/'.$photo->image_path) }}" alt="{{ $photo->caption ?? $invitation->title }}" loading="lazy" class="h-44 w-full object-cover">
                                </div>
                            @endforeach
                        </div>
                    </section>
                @elseif ($section->section_key === 'gifts' && $allowDigitalGift && $invitation->gifts->isNotEmpty())
                    <section x-show="opened" class="inv-surface rounded-2xl border p-8">
                        <div class="text-center">
                            <div class="inv-accent-text text-xs font-medium">{{ $section->title }}</div>
                            @if (! empty($c['body']))
                                <p class="inv-muted mt-2 text-xs leading-relaxed">{{ $c['body'] }}</p>
                            @endif
                        </div>
                        <div class="mt-6 space-y-3">
                            @foreach ($invitation->gifts as $gift)
                                <div class="flex items-center justify-between gap-3 rounded-xl border inv-border p-4">
                                    <div class="min-w-0">
                                        <div class="inv-muted text-xs">{{ $gift->provider_name }}</div>
                                        <div class="mt-0.5 truncate font-mono text-sm font-semibold">{{ $gift->account_number }}</div>
                                        <div class="inv-muted text-xs">a.n. {{ $gift->account_holder }}</div>
                                    </div>
                                    <button type="button" x-on:click="copy(@js($gift->account_number), 'gift-{{ $gift->id }}')" class="inv-accent-btn shrink-0 rounded-lg px-3 py-1.5 text-xs font-medium">
                                        <span x-text="copiedKey === 'gift-{{ $gift->id }}' ? 'Tersalin' : 'Salin'"></span>
                                    </button>
                                </div>
                            @endforeach
                        </div>
                    </section>
                @elseif ($section->section_key === 'rsvp' && $allowRsvp)
                    <section id="rsvp" x-show="opened" class="inv-surface space-y-6 rounded-2xl border p-8">
                        <div class="text-center">
                            <div class="inv-accent-text text-xs font-medium">{{ $section->title }}</div>
                            @if (! empty($c['heading']))
                                <h2 class="mt-2 text-2xl font-semibold tracking-tight">{{ $c['heading'] }}</h2>
                            @endif
                        </div>

                        @if (! $isPreview)
                            <form method="POST" action="{{ route('public.invitation.rsvp', $invitation->slug) }}" class="space-y-3 border-b inv-border pb-6">
                                @csrf
                                <input type="hidden" name="guest_token" value="{{ $guest?->slug_token }}">
                                <input name="name" type="text" value="{{ old('name', $guestName) }}" required placeholder="Nama Lengkap" class="w-full rounded-lg border inv-border bg-transparent px-3.5 py-2.5 text-sm">
                                <div class="grid grid-cols-2 gap-3">
                                    <select name="rsvp_status" class="rounded-lg border inv-border bg-transparent px-3 py-2.5 text-sm">
                                        <option value="attending">Hadir</option>
                                        <option value="declined">Berhalangan</option>
                                    </select>
                                    <input name="attending_count" type="number" min="0" max="{{ $guest?->quota ?? 10 }}" value="{{ old('attending_count', 1) }}" required class="rounded-lg border inv-border bg-transparent px-3 py-2.5 font-mono text-sm">
                                </div>
                                <button type="submit" class="inv-accent-btn w-full rounded-lg px-4 py-2.5 text-sm font-medium">
                                    Kirim Konfirmasi
                                </button>
                            </form>

                            <form id="wishes" method="POST" action="{{ route('public.invitation.wishes', $invitation->slug) }}" class="space-y-3">
                                @csrf
                                <input type="hidden" name="guest_token" value="{{ $guest?->slug_token }}">
                                <input name="sender_name" type="text" value="{{ old('sender_name', $guestName) }}" required placeholder="Nama Anda" class="w-full rounded-lg border inv-border bg-transparent px-3.5 py-2.5 text-sm">
                                <textarea name="message" rows="3" required placeholder="Tulis ucapan atau doa..." class="w-full rounded-lg border inv-border bg-transparent px-3.5 py-2.5 text-sm">{{ old('message') }}</textarea>
                                <button type="submit" class="inv-accent-btn w-full rounded-lg px-4 py-2.5 text-sm font-medium">
                                    Kirim Ucapan
                                </button>
                            </form>
                        @endif

                        @if ($invitation->wishes->isNotEmpty())
                            <div class="space-y-3 border-t inv-border pt-6">
                                @foreach ($invitation->wishes as $wish)
                                    <div class="rounded-xl border inv-border p-4 text-sm">
                                        <div class="font-semibold">{{ $wish->sender_name }}</div>
                                        <p class="inv-muted mt-1 text-xs leading-relaxed">{{ $wish->message }}</p>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </section>
                @endif
            @endforeach

            @if ($showBranding)
                <footer x-show="opened" class="py-4 text-center text-xs inv-muted">
                    Dibuat dengan <a href="{{ route('landing') }}" class="underline">{{ $siteName }}</a>
                </footer>
            @endif
        </div>
    </div>
</body>
</html>
