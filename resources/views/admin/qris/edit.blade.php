<x-layouts.dashboard title="QRIS Statis" :siteName="$siteName" area="admin">
    <div class="grid gap-8 lg:grid-cols-12" x-data="qrisDecoder(@js(old('qris_static_payload', $qrisInfo['payload'] ?? '')))">
        <div class="lg:col-span-7">
            <form method="POST" action="{{ route('admin.qris.update') }}" class="space-y-5 rounded-xl border border-stone-200 bg-white p-6 dark:border-stone-800 dark:bg-stone-900">
                @csrf
                @method('PUT')

                <div>
                    <h2 class="text-sm font-semibold">Konfigurasi Payload QRIS Statis</h2>
                    <p class="mt-1 text-xs text-stone-500 dark:text-stone-400">
                        Unggah gambar QRIS Statis merchant Anda untuk dibaca otomatis di browser, atau tempel string EMVCo QRIS secara langsung.
                    </p>
                </div>

                <div class="rounded-lg border border-dashed border-stone-300 bg-stone-50 p-4 dark:border-stone-700 dark:bg-stone-950/60">
                    <label class="block text-xs font-medium text-stone-700 dark:text-stone-300">Baca dari Gambar QRIS (PNG/JPG)</label>
                    <input type="file" accept="image/*" x-on:change="decodeFile($event)" class="mt-2 block w-full text-xs text-stone-600 file:mr-3 file:rounded-md file:border file:border-stone-300 file:bg-white file:px-3 file:py-1.5 file:text-xs file:font-medium dark:text-stone-300 dark:file:border-stone-700 dark:file:bg-stone-900">
                    <p x-show="statusMessage" x-text="statusMessage" :class="isError ? 'text-red-600 dark:text-red-400' : 'text-emerald-700 dark:text-emerald-400'" class="mt-2 text-xs"></p>
                </div>

                <div>
                    <label for="qris_static_payload" class="block text-xs font-medium text-stone-600 dark:text-stone-400">Payload EMVCo QRIS Statis</label>
                    <textarea id="qris_static_payload" name="qris_static_payload" rows="5" x-model="payload" required class="mt-1.5 w-full rounded-lg border border-stone-300 bg-white px-3 py-2 font-mono text-xs dark:border-stone-700 dark:bg-stone-950"></textarea>
                </div>

                <div class="flex items-center gap-3">
                    <button type="submit" class="rounded-lg bg-stone-900 px-5 py-2.5 text-sm font-medium text-white hover:bg-stone-800 dark:bg-stone-100 dark:text-stone-900">
                        Simpan &amp; Validasi QRIS
                    </button>
                </div>
            </form>
        </div>

        <div class="lg:col-span-5">
            <div class="rounded-xl border border-stone-200 bg-white p-6 dark:border-stone-800 dark:bg-stone-900">
                <h2 class="text-sm font-semibold">Status QRIS Tersimpan</h2>

                @if ($qrisError)
                    <div class="mt-4 rounded-lg border border-red-200 bg-red-50 p-4 text-xs text-red-800 dark:border-red-900/60 dark:bg-red-950/60 dark:text-red-300">
                        {{ $qrisError }}
                    </div>
                @elseif ($qrisInfo)
                    <dl class="mt-4 space-y-3 text-sm">
                        <div class="flex justify-between border-b border-stone-200 pb-2 dark:border-stone-800">
                            <dt class="text-stone-500 dark:text-stone-400">Nama Merchant</dt>
                            <dd class="font-medium">{{ $qrisInfo['merchant_name'] }}</dd>
                        </div>
                        <div class="flex justify-between border-b border-stone-200 pb-2 dark:border-stone-800">
                            <dt class="text-stone-500 dark:text-stone-400">Kota Merchant</dt>
                            <dd class="font-medium">{{ $qrisInfo['merchant_city'] }}</dd>
                        </div>
                        <div class="flex justify-between border-b border-stone-200 pb-2 dark:border-stone-800">
                            <dt class="text-stone-500 dark:text-stone-400">Checksum CRC16</dt>
                            <dd><x-ui.badge tone="success">Valid</x-ui.badge></dd>
                        </div>
                    </dl>

                    <form method="POST" action="{{ route('admin.qris.destroy') }}" class="mt-6">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="rounded-lg border border-red-200 px-3.5 py-2 text-xs font-medium text-red-700 hover:bg-red-50 dark:border-red-900/60 dark:text-red-400 dark:hover:bg-red-950/40">
                            Hapus QRIS Statis
                        </button>
                    </form>
                @else
                    <p class="mt-4 text-xs leading-relaxed text-stone-500 dark:text-stone-400">
                        Belum ada payload QRIS Statis tersimpan. Saat checkout, sistem mengubah payload statis ini menjadi QRIS Dinamis sesuai nominal order dan kode unik.
                    </p>
                @endif
            </div>
        </div>
    </div>
</x-layouts.dashboard>
