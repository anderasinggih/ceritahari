@props(['url' => null, 'video' => null, 'alt' => ''])
@if ($video)
    <video autoplay muted loop playsinline {{ $attributes }}>
        <source src="{{ $video }}">
    </video>
@elseif ($url)
    <img src="{{ $url }}" alt="{{ $alt }}" {{ $attributes }}>
@endif
