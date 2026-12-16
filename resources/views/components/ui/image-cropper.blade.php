@props(['name', 'accept' => 'image/*', 'aspect' => '3:4', 'required' => false, 'label' => 'Pilih Foto'])
<div
    x-data="imageCropper({ defaultAspect: @js($aspect) })"
    class="space-y-2"
>
    <input
        x-ref="input"
        type="file"
        name="{{ $name }}"
        accept="{{ $accept }}"
        @if ($required) required @endif
        x-on:change="openFromEvent($event)"
        class="ui-file"
    >

    <div x-show="previewDataUrl !== ''" x-cloak class="flex items-center gap-3 rounded-xl bg-crimson-50 p-2.5 dark:bg-[#202026]">
        <img :src="previewDataUrl" alt="Hasil crop" class="h-14 w-14 rounded-lg object-cover shadow-sm">
        <div class="min-w-0 flex-1 text-xs">
            <div class="font-medium text-cocoa-900 dark:text-zinc-100">Foto siap diunggah</div>
            <div class="text-[11px] text-cocoa-500 dark:text-zinc-400" x-text="sizeInfo"></div>
        </div>
        <button type="button" x-on:click="reopen()" class="rounded-lg bg-white px-2.5 py-1.5 text-[11px] font-medium text-crimson-700 shadow-sm hover:bg-crimson-50 dark:bg-[#2a2a32] dark:text-crimson-300">
            Atur Ulang
        </button>
    </div>

    <div x-show="open" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/75 p-4">
        <div class="ui-card w-full max-w-md space-y-4 p-5">
            <div class="flex items-center justify-between">
                <h3 class="text-sm font-semibold text-cocoa-900 dark:text-zinc-100">Sesuaikan &amp; Crop Foto</h3>
                <button type="button" x-on:click="cancel()" class="text-xs text-cocoa-500 hover:text-cocoa-900 dark:text-zinc-400">Batal</button>
            </div>

            <div class="flex flex-wrap gap-1.5">
                <template x-for="preset in presets" :key="preset.id">
                    <button
                        type="button"
                        x-on:click="setAspect(preset.id)"
                        :class="aspect === preset.id ? 'bg-crimson-700 text-white' : 'bg-crimson-50 text-cocoa-700 dark:bg-[#24242b] dark:text-zinc-300'"
                        class="rounded-full px-3 py-1 text-[11px] font-medium transition"
                        x-text="preset.label"
                    ></button>
                </template>
            </div>

            <div class="relative mx-auto flex justify-center overflow-hidden rounded-xl bg-zinc-950 p-2">
                <canvas
                    x-ref="previewCanvas"
                    x-on:pointerdown="startDrag($event)"
                    x-on:pointermove="onDrag($event)"
                    x-on:pointerup="endDrag()"
                    x-on:pointerleave="endDrag()"
                    class="max-h-[320px] max-w-full cursor-grab rounded-lg touch-none active:cursor-grabbing"
                ></canvas>
            </div>

            <div class="space-y-1.5">
                <div class="flex items-center justify-between text-xs text-cocoa-500 dark:text-zinc-400">
                    <span>Geser foto untuk atur posisi</span>
                    <span class="tabular-nums" x-text="'Zoom ' + zoom.toFixed(1) + 'x'"></span>
                </div>
                <input type="range" min="1" max="3" step="0.05" x-model.number="zoom" x-on:input="draw()" class="w-full accent-crimson-700">
            </div>

            <div class="flex items-center justify-end gap-2 pt-1">
                <x-ui.button variant="secondary" size="sm" x-on:click="cancel()">Batal</x-ui.button>
                <x-ui.button size="sm" x-on:click="apply()">Terapkan</x-ui.button>
            </div>
        </div>
    </div>
</div>
