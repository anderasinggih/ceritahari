@props(['variant' => 'auto', 'size' => 'md'])
@php
    $iconSize = match ($size) {
        'sm' => 'h-6 w-6',
        'lg' => 'h-9 w-9',
        default => 'h-7 w-7',
    };
    $textSize = match ($size) {
        'sm' => 'text-sm',
        'lg' => 'text-xl',
        default => 'text-base',
    };
    $colorClasses = match ($variant) {
        'light' => 'text-white',
        'dark', 'crimson' => 'text-crimson-700',
        default => 'text-crimson-700 dark:text-white',
    };
    $wordClasses = match ($variant) {
        'light' => 'text-white',
        'dark', 'crimson' => 'text-cocoa-900',
        default => 'text-cocoa-900 dark:text-zinc-100',
    };
@endphp
<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-2 select-none']) }}>
    <svg class="{{ $iconSize }} {{ $colorClasses }} shrink-0" viewBox="0 0 36 36" fill="none" aria-hidden="true">
        <path d="M18 17.5C14.5 11.2 8.2 9.4 6.6 13.4C5.1 17.1 10.6 20.6 18 17.5Z" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
        <path d="M18 17.5C21.5 11.2 27.8 9.4 29.4 13.4C30.9 17.1 25.4 20.6 18 17.5Z" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
        <path d="M18 17.5C15.8 22.8 12.6 26.8 9.2 30.2" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/>
        <path d="M18 17.5C20.2 22.8 23.4 26.8 26.8 30.2" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/>
        <circle cx="18" cy="17.5" r="2.4" fill="currentColor"/>
    </svg>
    <span class="{{ $textSize }} {{ $wordClasses }} font-semibold tracking-tight whitespace-nowrap">
        Cerita <span class="{{ $variant === 'light' ? 'text-crimson-200' : 'text-crimson-700 dark:text-crimson-400' }}">Hari Ini</span>
    </span>
</span>
