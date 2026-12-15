<x-layouts.dashboard title="Musik Latar" :siteName="$siteName" area="admin">
    <div class="grid gap-8 lg:grid-cols-12">
        <div class="lg:col-span-7">
            <div class="overflow-hidden rounded-xl border border-stone-200 bg-white dark:border-stone-800 dark:bg-stone-900">
                <div class="border-b border-stone-200 px-5 py-4 dark:border-stone-800">
                    <h2 class="text-sm font-semibold">Library Musik Tersedia</h2>
                </div>
                <div class="divide-y divide-stone-200 dark:divide-stone-800">
                    @forelse ($tracks as $track)
                        <div class="flex flex-wrap items-center justify-between gap-4 px-5 py-4 text-sm">
                            <div>
                                <div class="font-medium">{{ $track->title }}</div>
                                <div class="text-xs text-stone-500">{{ $track->artist }} · {{ $track->category }}</div>
                            </div>
                            <div class="flex items-center gap-3 text-xs">
                                <x-ui.badge :tone="$track->is_active ? 'success' : 'neutral'">
                                    {{ $track->is_active ? 'Aktif' : 'Nonaktif' }}
                                </x-ui.badge>
                                <form method="POST" action="{{ route('admin.music-tracks.toggle', $track) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="underline">{{ $track->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                                </form>
                                <form method="POST" action="{{ route('admin.music-tracks.destroy', $track) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline dark:text-red-400">Hapus</button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="px-5 py-10 text-center text-sm text-stone-500">Belum ada musik latar diunggah.</div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="lg:col-span-5">
            <form method="POST" action="{{ route('admin.music-tracks.store') }}" enctype="multipart/form-data" class="space-y-4 rounded-xl border border-stone-200 bg-white p-6 dark:border-stone-800 dark:bg-stone-900">
                @csrf
                <h2 class="text-sm font-semibold">Unggah Musik Latar</h2>
                <div>
                    <label class="block text-xs text-stone-500">Judul Lagu</label>
                    <input name="title" type="text" required class="mt-1 w-full rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm dark:border-stone-700 dark:bg-stone-950">
                </div>
                <div class="grid gap-3 sm:grid-cols-2">
                    <div>
                        <label class="block text-xs text-stone-500">Artis / Instrumen</label>
                        <input name="artist" type="text" required class="mt-1 w-full rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm dark:border-stone-700 dark:bg-stone-950">
                    </div>
                    <div>
                        <label class="block text-xs text-stone-500">Kategori</label>
                        <input name="category" type="text" required placeholder="Akustik / Piano" class="mt-1 w-full rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm dark:border-stone-700 dark:bg-stone-950">
                    </div>
                </div>
                <div class="grid gap-3 sm:grid-cols-2">
                    <div>
                        <label class="block text-xs text-stone-500">File Audio (MP3/WAV/OGG/M4A, maks 10MB)</label>
                        <input name="audio_file" type="file" accept="audio/*" required class="mt-1 block w-full text-xs">
                    </div>
                    <div>
                        <label class="block text-xs text-stone-500">Urutan</label>
                        <input name="sort_order" type="number" min="0" value="0" required class="mt-1 w-full rounded-lg border border-stone-300 bg-white px-3 py-2 font-mono text-xs dark:border-stone-700 dark:bg-stone-950">
                    </div>
                </div>
                <label class="flex items-center gap-2 text-xs">
                    <input type="checkbox" name="is_active" value="1" checked>
                    <span>Aktif</span>
                </label>
                <button type="submit" class="w-full rounded-lg bg-stone-900 px-4 py-2.5 text-sm font-medium text-white dark:bg-stone-100 dark:text-stone-900">
                    Simpan Musik
                </button>
            </form>
        </div>
    </div>
</x-layouts.dashboard>
