<x-layouts.dashboard title="Tema & Template Undangan" :siteName="$siteName" area="admin">
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <p class="text-sm text-cocoa-600 dark:text-cocoa-400">Buat template baru atau ubah warna, gaya pita, layout sampul, shadow, animasi, dan gaya peta tema.</p>
        <x-ui.button :href="route('admin.themes.create')" size="sm">
            Buat Template Baru
        </x-ui.button>
    </div>

    <div class="grid gap-6 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($themes as $theme)
            <article class="{{ $theme->style_token }} ui-card ui-hover-lift flex flex-col overflow-hidden">
                <div class="relative aspect-[4/5] w-full overflow-hidden inv-canvas">
                    @if ($theme->preview_image_path)
                        <img src="{{ str_starts_with($theme->preview_image_path, 'images/') ? asset($theme->preview_image_path) : asset('storage/'.$theme->preview_image_path) }}" alt="{{ $theme->name }}" class="h-full w-full object-cover">
                        <div class="inv-cover-scrim absolute inset-0 flex flex-col justify-between p-4 text-white">
                            <div class="flex items-center justify-between gap-2">
                                <span class="rounded-full bg-white/90 px-2.5 py-0.5 text-[10px] font-medium text-cocoa-900">{{ $theme->eventType?->name ?? 'Semua Acara' }}</span>
                                <span class="rounded-full inv-accent-btn px-2.5 py-0.5 text-[10px] font-medium">{{ ucfirst($theme->tier_level) }}</span>
                            </div>
                            <div>
                                <div class="text-base font-semibold">{{ $theme->name }}</div>
                                <div class="text-[11px] text-cream-200">{{ $ribbonVariants[$theme->ribbon_variant] ?? $theme->ribbon_variant }}</div>
                            </div>
                        </div>
                    @else
                        <div class="flex h-full flex-col items-center justify-center p-6 text-center">
                            <div class="inv-accent-text text-xs font-medium">{{ $theme->eventType?->name ?? 'Semua Acara' }}</div>
                            <div class="mt-1 text-lg font-semibold">{{ $theme->name }}</div>
                        </div>
                    @endif
                </div>

                <div class="flex flex-1 flex-col justify-between p-4">
                    <div class="flex items-center justify-between gap-2 text-xs">
                        <span class="font-medium text-cocoa-700 dark:text-cream-200">{{ $theme->code }}</span>
                        <x-ui.badge :tone="$theme->is_active ? 'success' : 'neutral'">{{ $theme->is_active ? 'Aktif' : 'Nonaktif' }}</x-ui.badge>
                    </div>
                    <div class="mt-4 flex flex-wrap gap-2">
                        <x-ui.button :href="route('admin.themes.edit', $theme)" size="sm" class="flex-1">Edit Template</x-ui.button>
                        <x-ui.button variant="secondary" size="sm" :href="route('public.theme.demo', $theme)" target="_blank">Demo</x-ui.button>
                        <form method="POST" action="{{ route('admin.themes.destroy', $theme) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="ui-btn ui-btn-danger ui-btn-sm">Hapus</button>
                        </form>
                    </div>
                </div>
            </article>
        @endforeach
    </div>
</x-layouts.dashboard>
