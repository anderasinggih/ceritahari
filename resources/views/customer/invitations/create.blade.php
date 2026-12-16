<x-layouts.dashboard title="Buat Undangan Baru" :siteName="$siteName" area="customer">
    <form method="POST" action="{{ route('customer.invitations.store') }}" class="ui-card max-w-2xl space-y-5 p-6">
        @csrf

        <div>
            <label for="title" class="ui-label">Judul Acara</label>
            <input id="title" name="title" type="text" value="{{ old('title') }}" required placeholder="Contoh: Pernikahan Raka & Naya atau Aqiqah Muhammad Al-Fatih" class="ui-input mt-1.5">
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="slug" class="ui-label">Alamat Tautan (Slug)</label>
                <div class="mt-1.5 flex items-center rounded-lg border border-[#e6ddd5] bg-white dark:border-[#463023] dark:bg-[#180f0a]">
                    <span class="pl-3 font-mono text-xs text-cocoa-400">/</span>
                    <input id="slug" name="slug" type="text" value="{{ old('slug') }}" required placeholder="raka-naya" class="w-full bg-transparent px-2 py-2.5 font-mono text-sm focus:outline-none">
                </div>
            </div>
            <div>
                <label for="event_date" class="ui-label">Tanggal Utama Acara</label>
                <input id="event_date" name="event_date" type="date" value="{{ old('event_date') }}" class="ui-input mt-1.5">
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="event_type_id" class="ui-label">Jenis Acara</label>
                <select id="event_type_id" name="event_type_id" required class="ui-input mt-1.5">
                    @foreach ($eventTypes as $eventType)
                        <option value="{{ $eventType->id }}" {{ (string) old('event_type_id') === (string) $eventType->id ? 'selected' : '' }}>
                            {{ $eventType->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="theme_id" class="ui-label">Tema Awal</label>
                <select id="theme_id" name="theme_id" required class="ui-input mt-1.5">
                    @foreach ($themes as $theme)
                        <option value="{{ $theme->id }}" {{ (string) old('theme_id') === (string) $theme->id ? 'selected' : '' }}>
                            {{ $theme->name }} ({{ $theme->eventType?->name ?? 'Semua Acara' }})
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="flex items-center gap-3 pt-2">
            <x-ui.button type="submit">Buat Draft Gratis</x-ui.button>
            <a href="{{ route('customer.dashboard') }}" class="text-sm text-cocoa-500 hover:underline">Batal</a>
        </div>
    </form>
</x-layouts.dashboard>
