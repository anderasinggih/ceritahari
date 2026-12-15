<x-layouts.dashboard title="Jenis Acara" :siteName="$siteName" area="admin">
    <div class="grid gap-8 lg:grid-cols-12">
        <div class="lg:col-span-7 space-y-4">
            @foreach ($eventTypes as $eventType)
                <form method="POST" action="{{ route('admin.event-types.update', $eventType) }}" class="space-y-4 rounded-xl border border-stone-200 bg-white p-5 dark:border-stone-800 dark:bg-stone-900">
                    @csrf
                    @method('PUT')
                    <div class="grid gap-3 sm:grid-cols-3">
                        <div>
                            <label class="block text-xs text-stone-500">Kode</label>
                            <input name="code" type="text" value="{{ $eventType->code }}" required class="mt-1 w-full rounded-lg border border-stone-300 bg-white px-3 py-1.5 font-mono text-xs dark:border-stone-700 dark:bg-stone-950">
                        </div>
                        <div>
                            <label class="block text-xs text-stone-500">Nama</label>
                            <input name="name" type="text" value="{{ $eventType->name }}" required class="mt-1 w-full rounded-lg border border-stone-300 bg-white px-3 py-1.5 text-sm dark:border-stone-700 dark:bg-stone-950">
                        </div>
                        <div>
                            <label class="block text-xs text-stone-500">Urutan</label>
                            <input name="sort_order" type="number" min="0" value="{{ $eventType->sort_order }}" required class="mt-1 w-full rounded-lg border border-stone-300 bg-white px-3 py-1.5 font-mono text-xs dark:border-stone-700 dark:bg-stone-950">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs text-stone-500">Deskripsi</label>
                        <input name="description" type="text" value="{{ $eventType->description }}" required class="mt-1 w-full rounded-lg border border-stone-300 bg-white px-3 py-1.5 text-sm dark:border-stone-700 dark:bg-stone-950">
                    </div>
                    @php
                        $activeKeys = collect($eventType->default_sections_json ?? [])->pluck('key')->all();
                    @endphp
                    <div class="flex flex-wrap gap-3 text-xs">
                        @foreach ($availableSections as $secKey => $secLabel)
                            <label class="flex items-center gap-1.5">
                                <input type="checkbox" name="sections[]" value="{{ $secKey }}" {{ in_array($secKey, $activeKeys, true) ? 'checked' : '' }}>
                                <span>{{ $secLabel }}</span>
                            </label>
                        @endforeach
                    </div>
                    <div class="flex items-center justify-between pt-2">
                        <label class="flex items-center gap-2 text-xs">
                            <input type="checkbox" name="is_active" value="1" {{ $eventType->is_active ? 'checked' : '' }}>
                            <span>Aktif</span>
                        </label>
                        <div class="flex items-center gap-3">
                            <button type="submit" class="rounded-lg bg-stone-900 px-3.5 py-1.5 text-xs font-medium text-white dark:bg-stone-100 dark:text-stone-900">Simpan</button>
                        </div>
                    </div>
                </form>
            @endforeach
        </div>

        <div class="lg:col-span-5">
            <form method="POST" action="{{ route('admin.event-types.store') }}" class="space-y-4 rounded-xl border border-stone-200 bg-white p-6 dark:border-stone-800 dark:bg-stone-900">
                @csrf
                <h2 class="text-sm font-semibold">Tambah Jenis Acara</h2>
                <div class="grid gap-3 sm:grid-cols-2">
                    <div>
                        <label class="block text-xs text-stone-500">Kode</label>
                        <input name="code" type="text" required placeholder="engagement" class="mt-1 w-full rounded-lg border border-stone-300 bg-white px-3 py-2 font-mono text-xs dark:border-stone-700 dark:bg-stone-950">
                    </div>
                    <div>
                        <label class="block text-xs text-stone-500">Nama</label>
                        <input name="name" type="text" required placeholder="Lamaran" class="mt-1 w-full rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm dark:border-stone-700 dark:bg-stone-950">
                    </div>
                </div>
                <div>
                    <label class="block text-xs text-stone-500">Deskripsi</label>
                    <input name="description" type="text" required class="mt-1 w-full rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm dark:border-stone-700 dark:bg-stone-950">
                </div>
                <div>
                    <label class="block text-xs text-stone-500">Urutan</label>
                    <input name="sort_order" type="number" min="0" value="10" required class="mt-1 w-full rounded-lg border border-stone-300 bg-white px-3 py-2 font-mono text-xs dark:border-stone-700 dark:bg-stone-950">
                </div>
                <div>
                    <div class="text-xs font-medium text-stone-600 dark:text-stone-400">Blok Bawaan</div>
                    <div class="mt-2 grid grid-cols-2 gap-2 text-xs">
                        @foreach ($availableSections as $secKey => $secLabel)
                            <label class="flex items-center gap-1.5">
                                <input type="checkbox" name="sections[]" value="{{ $secKey }}" {{ in_array($secKey, ['cover', 'hosts', 'events', 'rsvp', 'closing'], true) ? 'checked' : '' }}>
                                <span>{{ $secLabel }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
                <label class="flex items-center gap-2 text-xs">
                    <input type="checkbox" name="is_active" value="1" checked>
                    <span>Aktif</span>
                </label>
                <button type="submit" class="w-full rounded-lg bg-stone-900 px-4 py-2.5 text-sm font-medium text-white dark:bg-stone-100 dark:text-stone-900">
                    Simpan Jenis Acara
                </button>
            </form>
        </div>
    </div>
</x-layouts.dashboard>
