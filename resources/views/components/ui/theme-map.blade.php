@props(['latitude' => null, 'longitude' => null, 'venueName', 'venueAddress', 'mapUrl' => null, 'toneClass' => 'map-tone-warm'])
@if ($latitude !== null && $longitude !== null)
    <div
        x-data="themeMap({{ $latitude }}, {{ $longitude }}, @js($venueName), @js($mapUrl ?? 'https://maps.google.com/?q='.$latitude.','.$longitude))"
        class="mt-4 overflow-hidden rounded-2xl {{ $toneClass }} shadow-md"
    >
        <div x-ref="canvas" class="theme-map-box"></div>
    </div>
@elseif ($mapUrl)
    <a href="{{ $mapUrl }}" target="_blank" rel="noopener" class="mt-4 flex items-center justify-between gap-3 rounded-xl inv-tint px-4 py-3 text-left text-xs transition hover:opacity-90">
        <div class="min-w-0">
            <div class="font-semibold">{{ $venueName }}</div>
            <div class="inv-muted truncate">{{ $venueAddress }}</div>
        </div>
        <span class="inv-accent-text shrink-0 font-semibold">Lihat Peta</span>
    </a>
@endif
