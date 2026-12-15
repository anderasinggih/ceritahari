<x-layouts.dashboard title="Tema Undangan" :siteName="$siteName" area="admin">
    <div class="grid gap-8 lg:grid-cols-12">
        <div class="lg:col-span-7 space-y-4">
            @foreach ($themes as $theme)
                <form method="POST" action="{{ route('admin.themes.update', $theme) }}" class="space-y-3 rounded-xl border border-stone-200 bg-white p-5 dark:border-stone-800 dark:bg-stone-900">
                    @csrf
                    @method('PUT')
                    <div class="grid gap-3 sm:grid-cols-3">
                        <div>
                            <label class="block text-xs text-stone-500">Kode</label>
                            <input name="code" type="text" value="{{ $theme->code }}" required class="mt-1 w-full rounded-lg border border-stone-300 bg-white px-3 py-1.5 font-mono text-xs dark:border-stone-700 dark:bg-stone-950">
                        </div>
                        <div>
                            <label class="block text-xs text-stone-500">Nama Tema</label>
                            <input name="name" type="text" value="{{ $theme->name }}" required class="mt-1 w-full rounded-lg border border-stone-300 bg-white px-3 py-1.5 text-sm dark:border-stone-700 dark:bg-stone-950">
                        </div>
                        <div>
                            <label class="block text-xs text-stone-500">Urutan</label>
                            <input name="sort_order" type="number" min="0" value="{{ $theme->sort_order }}" required class="mt-1 w-full rounded-lg border border-stone-300 bg-white px-3 py-1.5 font-mono text-xs dark:border-stone-700 dark:bg-stone-950">
                        </div>
                    </div>
                    <div class="grid gap-3 sm:grid-cols-3">
                        <div>
                            <label class="block text-xs text-stone-500">Token Gaya CSS</label>
                            <select name="style_token" class="mt-1 w-full rounded-lg border border-stone-300 bg-white px-3 py-1.5 text-xs dark:border-stone-700 dark:bg-stone-950">
                                @foreach ($styleTokens as $token => $label)
                                    <option value="{{ $token }}" {{ $theme->style_token === $token ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs text-stone-500">Tier Paket</label>
                            <select name="tier_level" class="mt-1 w-full rounded-lg border border-stone-300 bg-white px-3 py-1.5 text-xs dark:border-stone-700 dark:bg-stone-950">
                                @foreach (['basic' => 'Basic', 'plus' => 'Plus', 'exclusive' => 'Exclusive'] as $val => $lbl)
                                    <option value="{{ $val }}" {{ $theme->tier_level === $val ? 'selected' : '' }}>{{ $lbl }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs text-stone-500">Kategori Acara</label>
                            <select name="event_type_id" class="mt-1 w-full rounded-lg border border-stone-300 bg-white px-3 py-1.5 text-xs dark:border-stone-700 dark:bg-stone-950">
                                <option value="">Semua Acara</option>
                                @foreach ($eventTypes as $et)
                                    <option value="{{ $et->id }}" {{ $theme->event_type_id === $et->id ? 'selected' : '' }}>{{ $et->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="flex items-center justify-between pt-2">
                        <label class="flex items-center gap-2 text-xs">
                            <input type="checkbox" name="is_active" value="1" {{ $theme->is_active ? 'checked' : '' }}>
                            <span>Aktif</span>
                        </label>
                        <button type="submit" class="rounded-lg bg-stone-900 px-3.5 py-1.5 text-xs font-medium text-white dark:bg-stone-100 dark:text-stone-900">Simpan</button>
                    </div>
                </form>
            @endforeach
        </div>

        <div class="lg:col-span-5">
            <form method="POST" action="{{ route('admin.themes.store') }}" class="space-y-4 rounded-xl border border-stone-200 bg-white p-6 dark:border-stone-800 dark:bg-stone-900">
                @csrf
                <h2 class="text-sm font-semibold">Tambah Tema Baru</h2>
                <div class="grid gap-3 sm:grid-cols-2">
                    <div>
                        <label class="block text-xs text-stone-500">Kode Tema</label>
                        <input name="code" type="text" required class="mt-1 w-full rounded-lg border border-stone-300 bg-white px-3 py-2 font-mono text-xs dark:border-stone-700 dark:bg-stone-950">
                    </div>
                    <div>
                        <label class="block text-xs text-stone-500">Nama Tema</label>
                        <input name="name" type="text" required class="mt-1 w-full rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm dark:border-stone-700 dark:bg-stone-950">
                    </div>
                </div>
                <div>
                    <label class="block text-xs text-stone-500">Token Gaya CSS</label>
                    <select name="style_token" class="mt-1 w-full rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm dark:border-stone-700 dark:bg-stone-950">
                        @foreach ($styleTokens as $token => $label)
                            <option value="{{ $token }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="grid gap-3 sm:grid-cols-2">
                    <div>
                        <label class="block text-xs text-stone-500">Tier Paket</label>
                        <select name="tier_level" class="mt-1 w-full rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm dark:border-stone-700 dark:bg-stone-950">
                            <option value="basic">Basic</option>
                            <option value="plus">Plus</option>
                            <option value="exclusive">Exclusive</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs text-stone-500">Urutan</label>
                        <input name="sort_order" type="number" min="0" value="10" required class="mt-1 w-full rounded-lg border border-stone-300 bg-white px-3 py-2 font-mono text-xs dark:border-stone-700 dark:bg-stone-950">
                    </div>
                </div>
                <div>
                    <label class="block text-xs text-stone-500">Kategori Acara</label>
                    <select name="event_type_id" class="mt-1 w-full rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm dark:border-stone-700 dark:bg-stone-950">
                        <option value="">Semua Acara</option>
                        @foreach ($eventTypes as $et)
                            <option value="{{ $et->id }}">{{ $et->name }}</option>
                        @endforeach
                    </select>
                </div>
                <label class="flex items-center gap-2 text-xs">
                    <input type="checkbox" name="is_active" value="1" checked>
                    <span>Aktif</span>
                </label>
                <button type="submit" class="w-full rounded-lg bg-stone-900 px-4 py-2.5 text-sm font-medium text-white dark:bg-stone-100 dark:text-stone-900">
                    Simpan Tema
                </button>
            </form>
        </div>
    </div>
</x-layouts.dashboard>
