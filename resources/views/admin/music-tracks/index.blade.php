<x-layouts.dashboard title="Musik Latar" :siteName="$siteName" area="admin">
    <div class="grid gap-8 lg:grid-cols-12">
        <div class="lg:col-span-7">
            <div class="ui-card overflow-hidden">
                <div class="border-b border-cream-300 px-5 py-4 dark:border-cocoa-800">
                    <h2 class="text-sm font-semibold">Koleksi Musik Tersedia ({{ $tracks->count() }})</h2>
                </div>
                <div class="divide-y divide-cream-300 dark:divide-cocoa-800">
                    @forelse ($tracks as $track)
                        <div class="space-y-3 px-5 py-4 text-sm">
                            <div class="flex flex-wrap items-center justify-between gap-3">
                                <div>
                                    <div class="font-semibold">{{ $track->title }}</div>
                                    <div class="text-xs text-cocoa-500 dark:text-zinc-400">{{ $track->artist }} ({{ $track->category }})</div>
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
                            <audio controls preload="none" class="h-9 w-full">
                                <source src="{{ asset('storage/'.$track->file_path) }}">
                            </audio>
                        </div>
                    @empty
                        <div class="px-5 py-10 text-center text-sm text-cocoa-500 dark:text-zinc-400">Belum ada musik latar diunggah.</div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="lg:col-span-5">
            <form method="POST" action="{{ route('admin.music-tracks.store') }}" enctype="multipart/form-data" class="ui-card space-y-4 p-6">
                @csrf
                <h2 class="text-sm font-semibold">Unggah Musik Latar Baru</h2>
                <div>
                    <label class="ui-label">Judul Lagu</label>
                    <input name="title" type="text" required class="ui-input mt-1">
                </div>
                <div class="grid gap-3 sm:grid-cols-2">
                    <div>
                        <label class="ui-label">Artis / Instrumen</label>
                        <input name="artist" type="text" required class="ui-input mt-1">
                    </div>
                    <div>
                        <label class="ui-label">Kategori</label>
                        <input name="category" type="text" required placeholder="Akustik / Piano" class="ui-input mt-1">
                    </div>
                </div>
                <div class="grid gap-3 sm:grid-cols-2">
                    <div>
                        <label class="ui-label">File Audio (MP3/WAV/OGG/M4A, maks 10MB)</label>
                        <input name="audio_file" type="file" accept="audio/*" required class="ui-file mt-1.5">
                    </div>
                    <div>
                        <label class="ui-label">Urutan</label>
                        <input name="sort_order" type="number" min="0" value="0" required class="ui-input mt-1 tabular-nums">
                    </div>
                </div>
                <label class="flex items-center gap-2 text-xs">
                    <input type="checkbox" name="is_active" value="1" checked>
                    <span>Langsung aktif untuk dipilih pelanggan</span>
                </label>
                <x-ui.button type="submit" class="w-full">Simpan Musik</x-ui.button>
            </form>
        </div>
    </div>
</x-layouts.dashboard>
