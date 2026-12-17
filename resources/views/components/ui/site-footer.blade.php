@php
    $footer = app(\App\Services\Settings\SiteFooterService::class)->build();
@endphp
<footer class="bg-cocoa-950 text-white">
    <div class="h-1 w-full bg-crimson-700"></div>
    <div class="mx-auto max-w-6xl px-4 py-14 sm:px-6">
        <div class="grid gap-10 sm:grid-cols-2 lg:grid-cols-12">
            <div class="lg:col-span-4">
                <x-ui.brand-logo variant="light" size="md" />
                @if ($footer['about'])
                    <p class="mt-4 max-w-sm text-sm leading-relaxed text-white/70">{{ $footer['about'] }}</p>
                @endif

                @if (count($footer['socials']) > 0)
                    <div class="mt-6 flex flex-wrap gap-2.5">
                        @foreach ($footer['socials'] as $social)
                            <a href="{{ $social['href'] }}" target="_blank" rel="noopener" aria-label="{{ $social['label'] }}" title="{{ $social['label'] }}" class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-white/10 text-white transition hover:bg-crimson-700">
                                @switch($social['key'])
                                    @case('instagram')
                                        <svg class="h-[18px] w-[18px]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><rect x="3.5" y="3.5" width="17" height="17" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.2" cy="6.8" r="0.9" fill="currentColor" stroke="none"/></svg>
                                        @break
                                    @case('tiktok')
                                        <svg class="h-[18px] w-[18px]" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M14 4v10.2a3.6 3.6 0 11-3.6-3.6M14 4c.3 2.4 1.9 4 4.4 4.2"/></svg>
                                        @break
                                    @case('facebook')
                                        <svg class="h-[18px] w-[18px]" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M14.5 21v-7.5h2.6l.5-3.2h-3.1V8.4c0-.9.4-1.7 1.8-1.7h1.4V3.9c-.3 0-1.2-.2-2.3-.2-2.4 0-4 1.5-4 4.1v2.5H8.3v3.2h2.6V21"/></svg>
                                        @break
                                    @case('youtube')
                                        <svg class="h-[18px] w-[18px]" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" viewBox="0 0 24 24"><rect x="2.8" y="5.5" width="18.4" height="13" rx="4"/><path d="M10 9.4v5.2l4.6-2.6z" fill="currentColor"/></svg>
                                        @break
                                    @default
                                        <svg class="h-[18px] w-[18px]" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" viewBox="0 0 24 24"><path d="M4.5 4.5l15 15M19.5 4.5l-15 15"/></svg>
                                @endswitch
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            @if (count($footer['menuLinks']) > 0)
                <div class="lg:col-span-2">
                    <div class="text-sm font-semibold">Jelajahi</div>
                    <ul class="mt-4 space-y-2.5 text-sm text-white/70">
                        @foreach ($footer['menuLinks'] as $link)
                            <li><a href="{{ $link['href'] }}" class="transition hover:text-white">{{ $link['label'] }}</a></li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (count($footer['contacts']) > 0)
                <div class="lg:col-span-3">
                    <div class="text-sm font-semibold">Hubungi Kami</div>
                    <ul class="mt-4 space-y-2.5 text-sm text-white/85">
                        @foreach ($footer['contacts'] as $contact)
                            <li>
                                <a href="{{ $contact['href'] }}" @if ($contact['external']) target="_blank" rel="noopener" @endif class="group inline-flex items-center gap-3 rounded-xl bg-white/5 px-3.5 py-2.5 transition hover:bg-crimson-700 hover:text-white">
                                    <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-white/10 transition group-hover:bg-white/20">
                                        @if ($contact['type'] === 'whatsapp')
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M4 20l1.2-4.1A8 8 0 1112 20a8 8 0 01-3.9-1L4 20z"/><path d="M9.2 8.9c.2 2.1 2.7 4.8 5 5.2.6.1 1.2-.5 1.4-1l-1.6-.9-.8.6c-.9-.4-1.9-1.3-2.3-2.2l.6-.8-.8-1.6c-.5.2-1.1.7-.5 1z"/></svg>
                                        @elseif ($contact['type'] === 'email')
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="3"/><path d="M4 7l8 6 8-6"/></svg>
                                        @else
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M5 4h3l2 5-2.2 1.4a11 11 0 005.8 5.8L15 14l5 2v3a2 2 0 01-2 2A15 15 0 013 6a2 2 0 012-2z"/></svg>
                                        @endif
                                    </span>
                                    <span class="font-medium">{{ $contact['label'] }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if ($footer['address'] || $footer['hours'])
                <div class="lg:col-span-3">
                    <div class="text-sm font-semibold">Kantor</div>
                    <div class="mt-4 space-y-3 text-sm text-white/70">
                        @if ($footer['address'])
                            <p class="whitespace-pre-line leading-relaxed">{{ $footer['address'] }}</p>
                        @endif
                        @if ($footer['hours'])
                            <p class="leading-relaxed"><span class="block text-xs text-white/50">Jam layanan</span>{{ $footer['hours'] }}</p>
                        @endif
                        @if ($footer['mapsUrl'])
                            <a href="{{ $footer['mapsUrl'] }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 text-sm font-medium text-white underline underline-offset-4">Lihat di peta</a>
                        @endif
                    </div>
                </div>
            @endif
        </div>

        <div class="mt-12 flex flex-col gap-3 border-t border-white/10 pt-6 text-xs text-white/55 sm:flex-row sm:items-center sm:justify-between">
            <span>{{ $footer['copyright'] }}</span>
            <a href="{{ auth()->check() ? (auth()->user()->isAdmin() ? route('admin.chat.index') : route('customer.chat.index')) : route('login') }}" class="font-medium text-white/80 underline underline-offset-4 hover:text-white">Chat Admin Langsung</a>
        </div>
    </div>
</footer>
