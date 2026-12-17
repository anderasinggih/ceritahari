'use client';

import { useRouter } from 'next/navigation';
import { useState } from 'react';
import { formatRupiah } from '@/lib/format';

interface OrderCreateClientProps {
    invitationId: number;
    invitationTitle: string;
    theme: {
        name: string;
        basePrice: number;
        strikePrice: number | null;
        photoPrice: number;
        videoPrice: number;
    };
}

export function OrderCreateClient({ invitationId, invitationTitle, theme }: OrderCreateClientProps) {
    const router = useRouter();
    const [includePhoto, setIncludePhoto] = useState(theme.photoPrice <= 0);
    const [includeVideo, setIncludeVideo] = useState(false);
    const [promoCode, setPromoCode] = useState('');
    const [discount, setDiscount] = useState(0);
    const [promoNote, setPromoNote] = useState('');
    const [error, setError] = useState('');
    const [busy, setBusy] = useState(false);

    const baseAmount = theme.basePrice + (includePhoto ? theme.photoPrice : 0) + (includeVideo ? theme.videoPrice : 0);
    const total = Math.max(0, baseAmount - discount);

    const checkPromo = async () => {
        setError('');
        setPromoNote('');
        setDiscount(0);
        if (!promoCode.trim()) return;
        const res = await fetch('/api/customer/orders/preview-promo', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ invitationId, includePhoto, includeVideo, code: promoCode.trim() }),
        });
        const data = await res.json();
        if (!res.ok) {
            setError(data.error || 'Kode promo tidak berlaku.');
            return;
        }
        setDiscount(data.discountAmount);
        setPromoNote(`Promo ${data.code} aktif: potongan ${formatRupiah(data.discountAmount)}`);
    };

    const submitOrder = async (e: React.FormEvent) => {
        e.preventDefault();
        setError('');
        setBusy(true);
        try {
            const res = await fetch('/api/customer/orders', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ invitationId, includePhoto, includeVideo, promoCode: promoCode.trim() || null }),
            });
            const data = await res.json();
            if (!res.ok) {
                setError(data.error || 'Gagal membuat pesanan.');
                return;
            }
            router.push(`/orders/${data.id}`);
        } finally {
            setBusy(false);
        }
    };

    return (
        <form onSubmit={submitOrder} className="max-w-3xl space-y-6 pb-28">
            <div className="ui-card p-5">
                <div className="text-xs text-cocoa-500">Aktivasi Undangan</div>
                <div className="mt-1 text-lg font-semibold">{invitationTitle}</div>
                <div className="mt-1 text-sm text-cocoa-600 dark:text-zinc-400">Tema dipilih: {theme.name}</div>
            </div>

            {error && <div className="rounded-xl bg-red-50 px-4 py-3 text-xs font-medium text-red-800">{error}</div>}

            <div className="ui-card space-y-4 p-5">
                <div className="text-sm font-semibold text-cocoa-900 dark:text-zinc-100">Pilih isi undangan</div>
                <label className={`flex cursor-pointer items-start justify-between gap-4 rounded-xl border px-4 py-3 ${!includePhoto ? 'border-crimson-200 bg-crimson-50/40' : 'border-cream-300 dark:border-zinc-700'}`}>
                    <div>
                        <div className="text-sm font-medium text-cocoa-900 dark:text-zinc-100">Tanpa foto</div>
                        <div className="mt-0.5 text-xs text-cocoa-500 dark:text-zinc-400">Fokus ke teks, jadwal, lokasi, dan RSVP.</div>
                    </div>
                    <input type="radio" name="photoOption" checked={!includePhoto} onChange={() => setIncludePhoto(false)} className="mt-1" />
                </label>
                <label className={`flex cursor-pointer items-start justify-between gap-4 rounded-xl border px-4 py-3 ${includePhoto ? 'border-crimson-200 bg-crimson-50/40' : 'border-cream-300 dark:border-zinc-700'}`}>
                    <div>
                        <div className="text-sm font-medium text-cocoa-900 dark:text-zinc-100">Dengan foto</div>
                        <div className="mt-0.5 text-xs text-cocoa-500 dark:text-zinc-400">Tambah galeri foto dan tampilan lebih personal.</div>
                    </div>
                    <div className="flex items-center gap-3">
                        <span className="text-xs font-medium text-crimson-700 dark:text-crimson-300">+{formatRupiah(theme.photoPrice)}</span>
                        <input type="radio" name="photoOption" checked={includePhoto} onChange={() => setIncludePhoto(true)} className="mt-0.5" />
                    </div>
                </label>
                <label className={`flex cursor-pointer items-start justify-between gap-4 rounded-xl border px-4 py-3 ${includeVideo ? 'border-crimson-200 bg-crimson-50/40' : 'border-cream-300 dark:border-zinc-700'}`}>
                    <div>
                        <div className="text-sm font-medium text-cocoa-900 dark:text-zinc-100">Tambah video</div>
                        <div className="mt-0.5 text-xs text-cocoa-500 dark:text-zinc-400">Cocok untuk video singkat/pembuka. Add-on opsional.</div>
                    </div>
                    <div className="flex items-center gap-3">
                        <span className="text-xs font-medium text-crimson-700 dark:text-crimson-300">+{formatRupiah(theme.videoPrice)}</span>
                        <input type="checkbox" checked={includeVideo} onChange={(e) => setIncludeVideo(e.target.checked)} className="mt-0.5" />
                    </div>
                </label>
            </div>

            <div className="ui-card space-y-3 p-5">
                <label className="ui-label">Kode Promo (opsional)</label>
                <div className="flex gap-2">
                    <input value={promoCode} onChange={(e) => setPromoCode(e.target.value.toUpperCase())} placeholder="Misal: CERITA20" className="ui-input uppercase" />
                    <button type="button" onClick={checkPromo} className="ui-btn ui-btn-secondary ui-btn-sm shrink-0">
                        Cek Promo
                    </button>
                </div>
                {promoNote && <div className="text-xs font-medium text-emerald-700">{promoNote}</div>}

                <div className="space-y-1.5 border-t border-cream-300 pt-3 text-sm dark:border-zinc-800">
                    <div className="flex justify-between text-cocoa-600 dark:text-zinc-400">
                        <span>Harga tema</span>
                        <span className="tabular-nums">{formatRupiah(theme.basePrice)}</span>
                    </div>
                    {includePhoto && (
                        <div className="flex justify-between text-cocoa-600 dark:text-zinc-400">
                            <span>Add-on foto</span>
                            <span className="tabular-nums">{formatRupiah(theme.photoPrice)}</span>
                        </div>
                    )}
                    {includeVideo && (
                        <div className="flex justify-between text-cocoa-600 dark:text-zinc-400">
                            <span>Add-on video</span>
                            <span className="tabular-nums">{formatRupiah(theme.videoPrice)}</span>
                        </div>
                    )}
                    {discount > 0 && (
                        <div className="flex justify-between text-emerald-700">
                            <span>Potongan promo</span>
                            <span className="tabular-nums">-{formatRupiah(discount)}</span>
                        </div>
                    )}
                    <div className="flex justify-between border-t border-cream-200 pt-2 font-semibold dark:border-zinc-800">
                        <span>Estimasi total (sebelum kode unik)</span>
                        <strong className="tabular-nums">{formatRupiah(total)}</strong>
                    </div>
                </div>
            </div>

            <div className="ui-card flex flex-wrap items-center justify-between gap-3 p-4 sm:p-5">
                <div className="min-w-0">
                    <div className="truncate text-[11px] text-cocoa-500 dark:text-zinc-400">
                        {theme.name}{includePhoto ? ' + foto' : ' tanpa foto'}{includeVideo ? ' + video' : ''}
                    </div>
                    <div className="text-sm font-semibold text-cocoa-900 tabular-nums dark:text-zinc-100">
                        {formatRupiah(total)}
                    </div>
                </div>
                <button type="submit" disabled={busy} className="ui-btn ui-btn-primary ui-btn-md shrink-0">
                    {busy ? 'Menyiapkan QRIS...' : 'Lanjut Bayar QRIS →'}
                </button>
            </div>
        </form>
    );
}
