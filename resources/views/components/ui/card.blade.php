@props(['muted' => false])
<div {{ $attributes->merge(['class' => $muted ? 'ui-card-muted' : 'ui-card']) }}>
    {{ $slot }}
</div>
