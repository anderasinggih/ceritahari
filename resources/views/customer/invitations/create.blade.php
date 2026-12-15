<x-layouts.dashboard title="Buat Undangan Baru" :siteName="$siteName" area="customer">
    <form method="POST" action="{{ route('customer.invitations.store') }}" class="max-w-2xl space-y-5 rounded-xl border border-stone-200 bg-white p-6 dark:border-stone-800 dark:bg-stone-900">
        @csrf

        <div>
            <label for="title" class="block text-xs font-medium uppercase tracking-wider text-stone-600 dark:text-stone-400">Judul Acara</label>
            <input id="title" name="title" type="text" value="{{ old('title') }}" required placeholder="Pernikahan Raka & Naya" class="mt-1.5 w-full rounded-lg border border-stone-300 bg-white px-3.5 py-2.5 text-sm dark:border-stone-700 dark:bg-stone-950">
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="slug" class="block text-xs font-medium uppercase tracking-wider text-stone-600 dark:text-stone-400">Alamat Tautan (Slug)</label>
                <div class="mt-1.5 flex items-center rounded-lg border border-stone-300 bg-white dark:border-stone-700 dark:bg-stone-950">
                    <span class="pl-3 font-mono text-xs text-stone-400">/</span>
                    <input id="slug" name="slug" type="text" value="{{ old('slug') }}" required placeholder="raka-naya" class="w-full bg-transparent px-2 py-2.5 font-mono text-sm focus:outline-none">
                </div>
            </div>
            <div>
                <label for="event_date" class="block text-xs font-medium uppercase tracking-wider text-stone-600 dark:text-stone-400">Tanggal Utama Acara</label>
                <input id="event_date" name="event_date" type="date" value="{{ old('event_date') }}" class="mt-1.5 w-full rounded-lg border border-stone-300 bg-white px-3.5 py-2.5 text-sm dark:border-stone-700 dark:bg-stone-950">
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="event_type_id" class="block text-xs font-medium uppercase tracking-wider text-stone-600 dark:text-stone-400">Jenis Acara</label>
                <select id="event_type_id" name="event_type_id" required class="mt-1.5 w-full rounded-lg border border-stone-300 bg-white px-3.5 py-2.5 text-sm dark:border-stone-700 dark:bg-stone-950">
                    @foreach ($eventTypes as $eventType)
                        <option value="{{ $eventType->id }}" {{ (string) old('event_type_id') === (string) $eventType->id ? 'selected' : '' }}>
                            {{ $eventType->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="theme_id" class="block text-xs font-medium uppercase tracking-wider text-stone-600 dark:text-stone-400">Tema Awal</label>
                <select id="theme_id" name="theme_id" required class="mt-1.5 w-full rounded-lg border border-stone-300 bg-white px-3.5 py-2.5 text-sm dark:border-stone-700 dark:bg-stone-950">
                    @foreach ($themes as $theme)
                        <option value="{{ $theme->id }}" {{ (string) old('theme_id') === (string) $theme->id ? 'selected' : '' }}>
                            {{ $theme->name }} (Tier {{ ucfirst($theme->tier_level) }})
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="flex items-center gap-3 pt-2">
            <button type="submit" class="rounded-lg bg-stone-900 px-5 py-2.5 text-sm font-medium text-white hover:bg-stone-800 dark:bg-stone-100 dark:text-stone-900">
                Buat Draft Gratis
            </button>
            <a href="{{ route('customer.dashboard') }}" class="text-sm text-stone-500 hover:underline">Batal</a>
        </div>
    </form>
</x-layouts.dashboard>
