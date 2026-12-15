<x-layouts.dashboard title="Pengaturan Situs" :siteName="$siteName" area="admin">
    <form method="POST" action="{{ route('admin.settings.update') }}" class="max-w-3xl space-y-6">
        @csrf
        @method('PUT')

        @foreach ($groupedSettings as $group => $items)
            <div class="rounded-xl border border-stone-200 bg-white p-6 dark:border-stone-800 dark:bg-stone-900">
                <h2 class="border-b border-stone-200 pb-3 text-xs font-semibold uppercase tracking-wider text-stone-500 dark:border-stone-800 dark:text-stone-400">
                    {{ strtoupper($group) }}
                </h2>
                <div class="mt-4 space-y-4">
                    @foreach ($items as $item)
                        <div>
                            <label for="setting_{{ $item->setting_key }}" class="block text-xs font-medium text-stone-700 dark:text-stone-300">
                                {{ $item->label }}
                                <span class="ml-1 font-mono text-[11px] text-stone-400">{{ $item->setting_key }}</span>
                            </label>
                            @if ($item->value_type === 'boolean')
                                <label class="mt-2 flex items-center gap-2 text-sm">
                                    <input id="setting_{{ $item->setting_key }}" type="checkbox" name="settings[{{ $item->setting_key }}]" value="1" {{ old('settings.'.$item->setting_key, $item->value) === '1' ? 'checked' : '' }}>
                                    <span>Aktifkan</span>
                                </label>
                            @elseif ($item->value_type === 'text')
                                <textarea id="setting_{{ $item->setting_key }}" name="settings[{{ $item->setting_key }}]" rows="4" required class="mt-1.5 w-full rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm dark:border-stone-700 dark:bg-stone-950">{{ old('settings.'.$item->setting_key, $item->value) }}</textarea>
                            @elseif ($item->value_type === 'integer')
                                <input id="setting_{{ $item->setting_key }}" type="number" name="settings[{{ $item->setting_key }}]" value="{{ old('settings.'.$item->setting_key, $item->value) }}" required class="mt-1.5 w-full rounded-lg border border-stone-300 bg-white px-3 py-2 font-mono text-sm dark:border-stone-700 dark:bg-stone-950">
                            @else
                                <input id="setting_{{ $item->setting_key }}" type="text" name="settings[{{ $item->setting_key }}]" value="{{ old('settings.'.$item->setting_key, $item->value) }}" required class="mt-1.5 w-full rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm dark:border-stone-700 dark:bg-stone-950">
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach

        <button type="submit" class="rounded-lg bg-stone-900 px-6 py-2.5 text-sm font-medium text-white hover:bg-stone-800 dark:bg-stone-100 dark:text-stone-900">
            Simpan Semua Pengaturan
        </button>
    </form>
</x-layouts.dashboard>
