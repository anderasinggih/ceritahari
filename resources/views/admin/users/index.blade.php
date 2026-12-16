<x-layouts.dashboard title="Kelola Pengguna" :siteName="$siteName" area="admin">
    <div class="ui-card overflow-hidden">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-cream-300 px-5 py-4 dark:border-cocoa-800">
            <div>
                <h2 class="text-sm font-semibold">Daftar Pengguna</h2>
                <p class="mt-0.5 text-xs text-cocoa-500 dark:text-cocoa-400">Pantau pelanggan terdaftar, jumlah undangan, dan akses akun.</p>
            </div>
            <form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-wrap items-center gap-2">
                <input name="q" type="text" value="{{ $search }}" placeholder="Cari nama, email, HP" class="ui-input w-48 py-1.5 text-xs">
                <select name="role" class="ui-input w-32 py-1.5 text-xs">
                    <option value="all" {{ $role === 'all' ? 'selected' : '' }}>Semua Peran</option>
                    <option value="customer" {{ $role === 'customer' ? 'selected' : '' }}>Pelanggan</option>
                    <option value="admin" {{ $role === 'admin' ? 'selected' : '' }}>Admin</option>
                </select>
                <x-ui.button type="submit" size="sm">Filter</x-ui.button>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-cream-300 bg-cream-50 text-xs uppercase tracking-wider text-cocoa-500 dark:border-cocoa-800 dark:bg-cocoa-950/60 dark:text-cocoa-400">
                    <tr>
                        <th class="px-4 py-3">Pengguna</th>
                        <th class="px-4 py-3">Kontak</th>
                        <th class="px-4 py-3">Peran</th>
                        <th class="px-4 py-3">Aktivitas</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-cream-300 dark:divide-cocoa-800">
                    @forelse ($users as $account)
                        <tr>
                            <td class="px-4 py-3">
                                <div class="font-medium">{{ $account->name }}</div>
                                <div class="text-xs text-cocoa-500 dark:text-cocoa-400">Gabung {{ $account->created_at->format('d M Y') }}</div>
                            </td>
                            <td class="px-4 py-3 text-xs">
                                <div>{{ $account->email }}</div>
                                <div class="text-cocoa-500 dark:text-cocoa-400">{{ $account->phone ?? 'Tanpa nomor HP' }}</div>
                            </td>
                            <td class="px-4 py-3">
                                <x-ui.badge :tone="$account->isAdmin() ? 'brand' : 'neutral'">
                                    {{ $account->isAdmin() ? 'Admin' : 'Pelanggan' }}
                                </x-ui.badge>
                            </td>
                            <td class="px-4 py-3 text-xs text-cocoa-600 dark:text-cocoa-300">
                                <div>{{ $account->invitations_count }} undangan</div>
                                <div>{{ $account->orders_count }} pesanan</div>
                            </td>
                            <td class="px-4 py-3">
                                <x-ui.badge :tone="$account->is_active ? 'success' : 'danger'">
                                    {{ $account->is_active ? 'Aktif' : 'Nonaktif' }}
                                </x-ui.badge>
                            </td>
                            <td class="px-4 py-3 text-right">
                                @if ($account->id !== auth()->id())
                                    <form method="POST" action="{{ route('admin.users.toggle-active', $account) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="text-xs font-medium text-brand-700 hover:underline dark:text-brand-300">
                                            {{ $account->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>
                                @else
                                    <span class="text-xs text-cocoa-400">Akun Anda</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-10 text-center text-sm text-cocoa-500 dark:text-cocoa-400">
                                Tidak ada pengguna yang cocok dengan filter ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($users->hasPages())
            <div class="border-t border-cream-300 px-5 py-3 dark:border-cocoa-800">
                {{ $users->links() }}
            </div>
        @endif
    </div>
</x-layouts.dashboard>
