@props(['tone' => 'neutral'])
@php
    $classes = match ($tone) {
        'success' => 'bg-emerald-50 text-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-300',
        'warning' => 'bg-amber-50 text-amber-900 dark:bg-amber-950/60 dark:text-amber-300',
        'danger' => 'bg-red-50 text-red-800 dark:bg-red-950/60 dark:text-red-300',
        'brand' => 'bg-crimson-50 text-crimson-800 dark:bg-crimson-900/50 dark:text-crimson-100',
        default => 'bg-cream-200 text-cocoa-700 dark:bg-cocoa-900 dark:text-cream-200',
    };
@endphp
<span {{ $attributes->merge(['class' => "inline-flex items-center rounded-full px-3 py-0.5 text-xs font-medium {$classes}"]) }}>
    {{ $slot }}
</span>
