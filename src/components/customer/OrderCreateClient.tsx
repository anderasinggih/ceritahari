'use client';

import Link from 'next/link';
import { useRouter } from 'next/navigation';
import { useState } from 'react';
import { formatRupiah } from '@/lib/format';

interface OrderCreateClientProps {
    invitationId: number;
    invitationTitle: string;
    initialIncludePhoto?: boolean;
    initialIncludeVideo?: boolean;
    theme: {
        name: string;
        basePrice: number;
        strikePrice: number | null;
        photoPrice: number;
        videoPrice: number;
        previewUrl: string | null;
    };
}

export function OrderCreateClient({
    invitationId,
    invitationTitle,
    initialIncludePhoto = true,
    initialIncludeVideo = false,
    theme,
}: OrderCreateClientProps) {
    const router = useRouter();
    const [includePhoto, setIncludePhoto] = useState(initialIncludePhoto);
    const [includeVideo, setIncludeVideo] = useState(initialIncludeVideo);
    const [promoCode, setPromoCode] = useState('');
    const [discount, setDiscount] = useState(0);
    const [promoNote, setPromoNote] = useState('');
    const [error, setError] = useState('');
    const [busy, setBusy] = useState(false);

    const hasStrike = !!theme.strikePrice && theme.strikePrice > theme.basePrice;
    const baseAmount = theme.basePrice + (includePhoto ? theme.photoPrice : 0) + (includeVideo ? theme.videoPrice : 0);
    const total = Math.max(0, baseAmount - discount);

    const resetPromo = () => {
        setDiscount(0);
        setPromoNote('');
    };

    const checkPromo = async () => {
        setError('');
        resetPromo();
        if (!promoCode.trim()) return;
        const res = await fetch('/api/customer/orders/preview-promo', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                invitationId,
                includePhoto,
                includeVideo,
                code: promoCode.trim(),
            }),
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
                body: JSON.stringify({
                    invitationId,
                    includePhoto,
                    includeVideo,
                    promoCode: promoCode.trim() || null,
                }),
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
            <div className="ui-card flex flex-wrap items-center justify-between gap-4 p-5">
                <div className="flex items-center gap-4">
                    {theme.previewUrl && (
                        <img src={theme.previewUrl} alt={theme.name} className="h-16 w-14 shrink-0 rounded-xl object-cover shadow-sm" />
                    )}
                    <div>
                        <div className="text-xs text-cocoa-500 dark:text-zinc-400">Aktivasi Undangan</div>
                        <div className="mt-0.5 text-lg font-semibold">{invitationTitle}</div>
                        <div className="mt-1 flex flex-wrap items-center gap-2 text-xs">
                            <span className="font-medium text-cocoa-700 dark:text-zinc-300">Tema {theme.name}</span>
                            {hasStrike && (
                                <span className="text-cocoa-400 line-through tabular-nums">{formatRupiah(theme.strikePrice!)}</span>
                            )}
                            <span className="font-semibold text-crimson-700 tabular-nums dark:text-crimson-300">{formatRupiah(theme.basePrice)}</span>
                        </div>
                    </div>
                </div>
                <Link href={`/invitations/${invitationId}/edit`} className="text-xs font-medium text-crimson-700 underline dark:text-crimson-400">
                    Ubah Tema di Editor
                </Link>
            </div>

            {error && <div className="rounded-xl bg-red-50 px-4 py-3 text-xs font-medium text-red-800">{error}</div>}

            <div className="ui-card space-y-3.5 p-5">
                <div>
                    <h2 className="text-sm font-semibold text-cocoa-900 dark:text-zinc-100">Pilih Isi Undangan</h2>
                    <p className="mt-0.5 text-xs text-cocoa-500 dark:text-zinc-400">
                        Semua pilihan sudah termasuk RSVP, ucapan doa, peta lokasi, musik YouTube, dan check-in QR tamu.
                    </p>
                </div>

                <label className={`flex cursor-pointer items-start justify-between gap-4 rounded-xl border px-4 py-3.5 transition ${!includePhoto ? 'border-crimson-500 bg-crimson-50/50 dark:border-crimson-700 dark:bg-crimson-950/25' : 'border-cream-300 dark:border-zinc-700'}`}>
                    <div>
                        <div className="text-sm font-semibold text-cocoa-900 dark:text-zinc-100">Tanpa foto</div>
                        <div className="mt-0.5 text-xs text-cocoa-500 dark:text-zinc-400">
                            Fokus ke teks pembuka, jadwal acara, peta Google Maps, tanda kasih, RSVP, dan doa.
                        </div>
                    </div>
                    <div className="flex shrink-0 items-center gap-3">
                        <span className="text-xs font-semibold text-cocoa-700 tabular-nums dark:text-zinc-300">Harga tema</span>
                        <input
                            type="radio"
                            name="photoOption"
                            checked={!includePhoto}
                            onChange={() => {
                                setIncludePhoto(false);
                                resetPromo();
                            }}
                            className="mt-0.5"
                        />
                    </div>
                </label>

                <label className={`flex cursor-pointer items-start justify-between gap-4 rounded-xl border px-4 py-3.5 transition ${includePhoto ? 'border-crimson-500 bg-crimson-50/50 dark:border-crimson-700 dark:bg-crimson-950/25' : 'border-cream-300 dark:border-zinc-700'}`}>
                    <div>
                        <div className="text-sm font-semibold text-cocoa-900 dark:text-zinc-100">Dengan foto</div>
                        <div className="mt-0.5 text-xs text-cocoa-500 dark:text-zinc-400">
                            Tampilkan foto sampul, foto tiap halaman, serta galeri slideshow momen spesial kalian.
                        </div>
                    </div>
                    <div className="flex shrink-0 items-center gap-3">
                        <span className="text-xs font-semibold text-crimson-700 tabular-nums dark:text-crimson-300">
                            {theme.photoPrice > 0 ? `+${formatRupiah(theme.photoPrice)}` : 'Termasuk'}
                        </span>
                        <input
                            type="radio"
                            name="photoOption"
                            checked={includePhoto}
                            onChange={() => {
                                setIncludePhoto(true);
                                resetPromo();
                            }}
                            className="mt-0.5"
                        />
                    </div>
                </label>

                <label className={`flex cursor-pointer items-start justify-between gap-4 rounded-xl border px-4 py-3.5 transition ${includeVideo ? 'border-crimson-500 bg-crimson-50/50 dark:border-crimson-700 dark:bg-crimson-950/25' : 'border-cream-300 dark:border-zinc-700'}`}>
                    <div>
                        <div className="text-sm font-semibold text-cocoa-900 dark:text-zinc-100">Add-on Video Sampul</div>
                        <div className="mt-0.5 text-xs text-cocoa-500 dark:text-zinc-400">
                            Tambahkan video pendek looping otomatis di halaman pembuka undangan.
                        </div>
                    </div>
                    <div className="flex shrink-0 items-center gap-3">
                        <span className="text-xs font-semibold text-crimson-700 tabular-nums dark:text-crimson-300">
                            {theme.videoPrice > 0 ? `+${formatRupiah(theme.videoPrice)}` : 'Termasuk'}
                        </span>
                        <input
                            type="checkbox"
                            checked={includeVideo}
                            onChange={(e) => {
                                setIncludeVideo(e.target.checked);
                                resetPromo();
                            }}
                            className="mt-0.5"
                        />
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
                {promoNote && <div className="text-xs font-medium text-emerald-700 dark:text-emerald-400">{promoNote}</div>}

                <div className="space-y-1.5 border-t border-cream-300 pt-3 text-sm dark:border-zinc-800">
                    <div className="flex justify-between text-cocoa-600 dark:text-zinc-400">
                        <span>Tema {theme.name}</span>
                        <span className="tabular-nums">{formatRupiah(theme.basePrice)}</span>
                    </div>
                    {includePhoto && theme.photoPrice > 0 && (
                        <div className="flex justify-between text-cocoa-600 dark:text-zinc-400">
                            <span>Add-on foto</span>
                            <span className="tabular-nums">+{formatRupiah(theme.photoPrice)}</span>
                        </div>
                    )}
                    {includeVideo && theme.videoPrice > 0 && (
                        <div className="flex justify-between text-cocoa-600 dark:text-zinc-400">
                            <span>Add-on video</span>
                            <span className="tabular-nums">+{formatRupiah(theme.videoPrice)}</span>
                        </div>
                    )}
                    {discount > 0 && (
                        <div className="flex justify-between text-emerald-700 dark:text-emerald-400">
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
                        {theme.name} • {includePhoto ? 'Dengan foto' : 'Tanpa foto'}{includeVideo ? ' + Video' : ''}
                    </div>
                    <div className="text-sm font-semibold text-cocoa-900 tabular-nums dark:text-zinc-100">
                        {formatRupiah(total)}
                    </div>
                </div>
                <button type="submit" disabled={busy} className="ui-btn ui-btn-primary ui-btn-md shrink-0 disabled:opacity-60">
                    {busy ? 'Membuat QRIS...' : 'Lanjut Bayar QRIS →'}
                </button>
            </div>
        </form>
    );
}
