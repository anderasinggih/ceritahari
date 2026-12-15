@props(['tone' => 'neutral'])
@php
    $classes = match ($tone) {
        'success' => 'border-emerald-200 bg-emerald-50 text-emerald-800 dark:border-emerald-900/60 dark:bg-emerald-950/50 dark:text-emerald-300',
        'warning' => 'border-amber-200 bg-amber-50 text-amber-900 dark:border-amber-900/60 dark:bg-amber-950/50 dark:text-amber-300',
        'danger' => 'border-red-200 bg-red-50 text-red-800 dark:border-red-900/60 dark:bg-red-950/50 dark:text-red-300',
        'brand' => 'border-cream-300 bg-cream-200 text-cocoa-800 dark:border-cocoa-700 dark:bg-cocoa-800 dark:text-cream-100',
        default => 'border-cream-300 bg-cream-100 text-cocoa-700 dark:border-cocoa-800 dark:bg-cocoa-900 dark:text-cream-200',
    };
@endphp
<span {{ $attributes->merge(['class' => "inline-flex items-center rounded-md border px-2.5 py-0.5 text-xs font-medium {$classes}"]) }}>
    {{ $slot }}
</span>
