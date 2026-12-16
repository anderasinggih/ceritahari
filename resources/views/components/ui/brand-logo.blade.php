@props(['variant' => 'auto', 'size' => 'md'])
@php
    $heightClass = match ($size) {
        'sm' => 'h-7 w-auto',
        'lg' => 'h-11 w-auto',
        default => 'h-9 w-auto',
    };
@endphp
@if ($variant === 'light')
    <img src="{{ asset('images/brand/logo-light.png') }}" alt="Cerita Hari" {{ $attributes->merge(['class' => $heightClass]) }}>
@elseif ($variant === 'dark')
    <img src="{{ asset('images/brand/logo-crimson.png') }}" alt="Cerita Hari" {{ $attributes->merge(['class' => $heightClass]) }}>
@else
    <img src="{{ asset('images/brand/logo-crimson.png') }}" alt="Cerita Hari" {{ $attributes->merge(['class' => $heightClass.' dark:hidden']) }}>
    <img src="{{ asset('images/brand/logo-light.png') }}" alt="Cerita Hari" {{ $attributes->merge(['class' => $heightClass.' hidden dark:block']) }}>
@endif
