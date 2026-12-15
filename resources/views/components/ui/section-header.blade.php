@props(['title', 'description' => null])
<div class="max-w-xl">
    <h2 class="text-2xl font-semibold tracking-tight text-cocoa-900 sm:text-3xl">{{ $title }}</h2>
    @if ($description)
        <p class="mt-2 text-sm leading-relaxed text-cocoa-600">{{ $description }}</p>
    @endif
</div>
