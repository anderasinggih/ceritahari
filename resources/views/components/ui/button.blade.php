@props([
    'variant' => 'primary',
    'size' => 'md',
    'href' => null,
    'type' => 'button',
])
@php
    $variantClass = match ($variant) {
        'secondary' => 'ui-btn-secondary',
        'danger' => 'ui-btn-danger',
        default => 'ui-btn-primary',
    };
    $sizeClass = $size === 'sm' ? 'ui-btn-sm' : 'ui-btn-md';
    $classes = "ui-btn {$variantClass} {$sizeClass}";
@endphp
@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </button>
@endif
