<x-layouts.dashboard title="Semua Undangan" :siteName="$siteName" area="admin">
    <div class="ui-card overflow-hidden">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-cream-300 px-5 py-4 dark:border-cocoa-800">
            <div>
                <h2 class="text-sm font-semibold">Pantau Undangan Pelanggan</h2>
                <p class="mt-0.5 text-xs text-cocoa-500 dark:text-cocoa-400">Lihat pratinjau, cek status aktif, atau tangguhkan undangan bila perlu.</p>
            </div>
            <form method="GET" action="{{ route('admin.invitations.index') }}" class="flex flex-wrap items-center gap-2">
                <input name="q" type="text" value="{{ $search }}" placeholder="Cari judul, slug, pemilik" class="ui-input w-48 py-1.5 text-xs">
                <select name="status" class="ui-input w-36 py-1.5 text-xs">
                    <option value="all" {{ $status === 'all' ? 'selected' : '' }}>Semua Status</option>
                    <option value="draft" {{ $status === 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="pending_payment" {{ $status === 'pending_payment' ? 'selected' : '' }}>Menunggu Bayar</option>
                    <option value="active" {{ $status === 'active' ? 'selected' : '' }}>Aktif</option>
                    <option value="suspended" {{ $status === 'suspended' ? 'selected' : '' }}>Ditangguhkan</option>
                    <option value="expired" {{ $status === 'expired' ? 'selected' : '' }}>Kedaluwarsa</option>
                </select>
                <x-ui.button type="submit" size="sm">Filter</x-ui.button>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-cream-300 bg-cream-50 text-xs uppercase tracking-wider text-cocoa-500 dark:border-cocoa-800 dark:bg-cocoa-950/60 dark:text-cocoa-400">
                    <tr>
                        <th class="px-4 py-3">Undangan</th>
                        <th class="px-4 py-3">Pemilik</th>
                        <th class="px-4 py-3">Tema &amp; Paket</th>
                        <th class="px-4 py-3">Tamu &amp; Ucapan</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Kontrol</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-cream-300 dark:divide-cocoa-800">
                    @forelse ($invitations as $inv)
                        <tr>
                            <td class="px-4 py-3">
                                <div class="font-medium">{{ $inv->title }}</div>
                                <div class="font-mono text-xs text-cocoa-500 dark:text-cocoa-400">/{{ $inv->slug }}</div>
                            </td>
                            <td class="px-4 py-3 text-xs">
                                <div class="font-medium">{{ $inv->user?->name }}</div>
                                <div class="text-cocoa-500 dark:text-cocoa-400">{{ $inv->user?->email }}</div>
                            </td>
                            <td class="px-4 py-3 text-xs">
                                <div>{{ $inv->theme?->name }}</div>
                                <div class="text-cocoa-500 dark:text-cocoa-400">{{ $inv->package?->name ?? 'Belum pilih paket' }}</div>
                            </td>
                            <td class="px-4 py-3 text-xs text-cocoa-600 dark:text-cocoa-300">
                                <div>{{ $inv->guests_count }} tamu</div>
                                <div>{{ $inv->wishes_count }} ucapan</div>
                            </td>
                            <td class="px-4 py-3">
                                <x-ui.badge :tone="$inv->status === 'active' ? 'success' : ($inv->status === 'suspended' ? 'danger' : 'neutral')">
                                    {{ strtoupper(str_replace('_', ' ', $inv->status)) }}
                                </x-ui.badge>
                            </td>
                            <td class="px-4 py-3 text-right">
                                <div class="flex flex-wrap items-center justify-end gap-2 text-xs">
                                    <a href="{{ route('customer.invitations.preview', $inv) }}" target="_blank" class="font-medium underline">Pratinjau</a>
                                    <form method="POST" action="{{ route('admin.invitations.status', $inv) }}" class="inline-flex items-center gap-1">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status" class="ui-input py-1 text-xs">
                                            <option value="draft" {{ $inv->status === 'draft' ? 'selected' : '' }}>Draft</option>
                                            <option value="active" {{ $inv->status === 'active' ? 'selected' : '' }}>Aktif</option>
                                            <option value="suspended" {{ $inv->status === 'suspended' ? 'selected' : '' }}>Tangguhkan</option>
                                        </select>
                                        <x-ui.button type="submit" size="sm" variant="secondary">Simpan</x-ui.button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-10 text-center text-sm text-cocoa-500 dark:text-cocoa-400">
                                Belum ada undangan yang tercatat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($invitations->hasPages())
            <div class="border-t border-cream-300 px-5 py-3 dark:border-cocoa-800">
                {{ $invitations->links() }}
            </div>
        @endif
    </div>
</x-layouts.dashboard>
