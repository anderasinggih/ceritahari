<x-layouts.dashboard title="Pengaturan Situs" :siteName="$siteName" area="admin">
    <form method="POST" action="{{ route('admin.settings.update') }}" class="max-w-3xl space-y-6">
        @csrf
        @method('PUT')

        @foreach ($groupedSettings as $group => $items)
            <div class="ui-card p-6">
                <h2 class="border-b border-cream-300 pb-3 text-sm font-semibold text-cocoa-800 dark:border-zinc-800 dark:text-zinc-100">
                    {{ $groupLabels[$group] ?? ucfirst($group) }}
                </h2>
                <div class="mt-4 space-y-4">
                    @foreach ($items as $item)
                        <div>
                            <label for="setting_{{ $item->setting_key }}" class="ui-label">
                                {{ $item->label }}
                            </label>
                            @if (isset($hints[$item->setting_key]))
                                <p class="mt-0.5 text-[11px] text-cocoa-400">{{ $hints[$item->setting_key] }}</p>
                            @endif
                            @error($item->setting_key)
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                            @if ($item->value_type === 'boolean')
                                <label class="mt-2 flex items-center gap-2 text-sm">
                                    <input id="setting_{{ $item->setting_key }}" type="checkbox" name="settings[{{ $item->setting_key }}]" value="1" {{ old('settings.'.$item->setting_key, $item->value) === '1' ? 'checked' : '' }}>
                                    <span>Aktifkan</span>
                                </label>
                            @elseif ($item->setting_key === 'landing_music_track_id')
                                <select id="setting_{{ $item->setting_key }}" name="settings[{{ $item->setting_key }}]" class="ui-input mt-1.5">
                                    <option value="">Tidak memilih musik koleksi</option>
                                    @foreach ($musicTracks as $track)
                                        <option value="{{ $track->id }}" {{ (string) old('settings.'.$item->setting_key, $item->value) === (string) $track->id ? 'selected' : '' }}>
                                            {{ $track->title }} ({{ $track->artist }})
                                        </option>
                                    @endforeach
                                </select>
                            @elseif ($item->setting_key === 'landing_youtube_url')
                                <input id="setting_{{ $item->setting_key }}" type="text" name="settings[{{ $item->setting_key }}]" value="{{ old('settings.'.$item->setting_key, $item->value) }}" placeholder="Contoh: https://youtu.be/dQw4w9WgXcQ" class="ui-input mt-1.5">
                            @elseif ($item->value_type === 'text')
                                <textarea id="setting_{{ $item->setting_key }}" name="settings[{{ $item->setting_key }}]" rows="4" class="ui-input mt-1.5">{{ old('settings.'.$item->setting_key, $item->value) }}</textarea>
                            @elseif ($item->value_type === 'integer')
                                <input id="setting_{{ $item->setting_key }}" type="number" min="0" name="settings[{{ $item->setting_key }}]" value="{{ old('settings.'.$item->setting_key, $item->value) }}" required class="ui-input mt-1.5 font-mono">
                            @else
                                <input id="setting_{{ $item->setting_key }}" type="text" name="settings[{{ $item->setting_key }}]" value="{{ old('settings.'.$item->setting_key, $item->value) }}" class="ui-input mt-1.5">
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach

        <x-ui.button type="submit">Simpan</x-ui.button>
    </form>
</x-layouts.dashboard>
