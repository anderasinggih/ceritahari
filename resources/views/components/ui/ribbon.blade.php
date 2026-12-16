@props(['variant' => 'bow_top', 'brand' => false])
@php
    $fillClass = $brand ? 'ribbon-brand-fill' : 'ribbon-fill';
    $strokeClass = $brand ? 'ribbon-brand-stroke' : 'ribbon-stroke';
@endphp
@if ($variant === 'bow_top')
    <div {{ $attributes->merge(['class' => 'anim-ribbon-sway inline-flex justify-center']) }}>
        <svg class="h-9 w-20" viewBox="0 0 120 56" fill="none" aria-hidden="true">
            <path class="{{ $strokeClass }}" stroke-width="2.6" stroke-linecap="round" d="M60 22 C44 6, 18 10, 22 25 C25 36, 46 32, 60 22 Z"/>
            <path class="{{ $strokeClass }}" stroke-width="2.6" stroke-linecap="round" d="M60 22 C76 6, 102 10, 98 25 C95 36, 74 32, 60 22 Z"/>
            <path class="{{ $strokeClass }}" stroke-width="2.4" stroke-linecap="round" d="M56 26 C48 38, 42 46, 36 52"/>
            <path class="{{ $strokeClass }}" stroke-width="2.4" stroke-linecap="round" d="M64 26 C72 38, 78 46, 84 52"/>
            <circle cx="60" cy="22" r="5" class="{{ $fillClass }}"/>
        </svg>
    </div>
@elseif ($variant === 'bookmark')
    <div {{ $attributes->merge(['class' => 'ribbon-bookmark-flag h-12 w-7 shadow-md']) }}></div>
@elseif ($variant === 'wax_seal')
    <div {{ $attributes->merge(['class' => 'inline-flex items-center gap-3']) }}>
        <span class="h-px w-12 bg-current opacity-25"></span>
        <span class="inline-flex h-8 w-8 items-center justify-center rounded-full shadow-md {{ $brand ? 'bg-crimson-700 text-white' : 'inv-accent-btn' }}">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
            </svg>
        </span>
        <span class="h-px w-12 bg-current opacity-25"></span>
    </div>
@elseif ($variant === 'corner_satin')
    <div {{ $attributes->merge(['class' => 'pointer-events-none flex items-center gap-1.5']) }}>
        <span class="ribbon-corner-strip h-1.5 w-8 rounded-full opacity-90"></span>
        <span class="ribbon-corner-strip h-1.5 w-2 rounded-full opacity-60"></span>
    </div>
@endif
