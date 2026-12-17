'use client';

import Link from 'next/link';
import { useRouter } from 'next/navigation';
import { useState } from 'react';
import { formatRupiah } from '@/lib/format';
import { themeTierLabel } from '@/lib/themes';

interface PackageItem {
    id: number;
    name: string;
    tagline: string;
    price: number;
    activeDays: number | null;
    maxGuests: number | null;
    maxGalleryPhotos: number;
    allowCustomMusic: boolean;
    allowCoverVideo: boolean;
    allowQrCheckin: boolean;
    removeBranding: boolean;
    allowedThemeTiersJson: string[];
    isFeatured: boolean;
}

interface OrderCreateClientProps {
    invitationId: number;
    invitationTitle: string;
    theme: {
        name: string;
        tierLevel: string;
        photoPrice: number;
        videoPrice: number;
    };
    packages: PackageItem[];
}

export function OrderCreateClient({ invitationId, invitationTitle, theme, packages }: OrderCreateClientProps) {
    const router = useRouter();
    const eligiblePackages = packages.filter((p) => (p.allowedThemeTiersJson ?? []).includes(theme.tierLevel));
    const defaultPkg = eligiblePackages.find((p) => p.isFeatured) ?? eligiblePackages[0] ?? packages[0];

    const [packageId, setPackageId] = useState<number>(defaultPkg?.id ?? 0);
    const [includePhoto, setIncludePhoto] = useState(false);
    const [includeVideo, setIncludeVideo] = useState(false);
    const [promoCode, setPromoCode] = useState('');
    const [discount, setDiscount] = useState(0);
    const [promoNote, setPromoNote] = useState('');
    const [error, setError] = useState('');
    const [busy, setBusy] = useState(false);

    const selectedPkg = eligiblePackages.find((p) => p.id === packageId) ?? eligiblePackages[0] ?? null;
    const hasThemeAddons = theme.photoPrice > 0 || theme.videoPrice > 0;
    const addonTotal = (includePhoto ? theme.photoPrice : 0) + (includeVideo ? theme.videoPrice : 0);
    const baseAmount = (selectedPkg?.price ?? 0) + addonTotal;
    const total = Math.max(0, baseAmount - discount);

    const handleSelectPackage = (id: number) => {
        setPackageId(id);
        setDiscount(0);
        setPromoNote('');
    };

    const checkPromo = async () => {
        setError('');
        setPromoNote('');
        setDiscount(0);
        if (!promoCode.trim() || !selectedPkg) return;
        const res = await fetch('/api/customer/orders/preview-promo', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                invitationId,
                packageId: selectedPkg.id,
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
        if (!selectedPkg) {
            setError('Belum ada paket yang mendukung tema ini. Hubungi admin.');
            return;
        }
        setError('');
        setBusy(true);
        try {
            const res = await fetch('/api/customer/orders', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    invitationId,
                    packageId: selectedPkg.id,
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

    const tierName = themeTierLabel(theme.tierLevel);

    return (
        <form onSubmit={submitOrder} className="max-w-3xl space-y-6 pb-28">
            <div className="ui-card flex flex-wrap items-start justify-between gap-4 p-5">
                <div>
                    <div className="text-xs text-cocoa-500 dark:text-zinc-400">Aktivasi Undangan</div>
                    <div className="mt-1 text-lg font-semibold">{invitationTitle}</div>
                    <div className="mt-1.5 flex flex-wrap items-center gap-2 text-xs text-cocoa-600 dark:text-zinc-400">
                        <span>Tema: <strong className="text-cocoa-900 dark:text-zinc-100">{theme.name}</strong></span>
                        <span className="rounded-full bg-crimson-50 px-2.5 py-0.5 font-semibold text-crimson-700 dark:bg-zinc-800 dark:text-crimson-300">
                            Kategori {tierName}
                        </span>
                    </div>
                </div>
                <Link href={`/invitations/${invitationId}/edit`} className="text-xs font-medium text-crimson-700 underline dark:text-crimson-400">
                    Ubah Tema di Editor
                </Link>
            </div>

            {error && <div className="rounded-xl bg-red-50 px-4 py-3 text-xs font-medium text-red-800">{error}</div>}

            <div className="space-y-3">
                <div className="flex flex-wrap items-center justify-between gap-2">
                    <h2 className="text-sm font-semibold text-cocoa-900 dark:text-zinc-100">
                        {eligiblePackages.length === 1 ? 'Paket Sesuai Tema' : 'Pilih Paket Undangan'}
                    </h2>
                    {theme.tierLevel !== 'basic' && (
                        <span className="text-xs text-cocoa-500 dark:text-zinc-400">
                            Tema kategori {tierName} hanya bisa memakai paket {tierName}{theme.tierLevel === 'plus' ? ' ke atas' : ''}.
                        </span>
                    )}
                </div>

                {eligiblePackages.length === 0 ? (
                    <div className="ui-card p-5 text-xs text-red-700 dark:text-red-300">
                        Belum ada paket aktif untuk tema kategori {tierName}. Silakan hubungi admin lewat menu Chat.
                    </div>
                ) : (
                    <div className={`grid gap-4 ${eligiblePackages.length === 1 ? 'sm:grid-cols-1' : eligiblePackages.length === 2 ? 'sm:grid-cols-2' : 'sm:grid-cols-3'}`}>
                        {eligiblePackages.map((pkg) => {
                            const active = selectedPkg?.id === pkg.id;
                            return (
                                <button
                                    key={pkg.id}
                                    type="button"
                                    onClick={() => handleSelectPackage(pkg.id)}
                                    className={`ui-card flex flex-col justify-between p-5 text-left transition ${
                                        active ? 'ring-2 ring-crimson-700' : 'opacity-90 hover:opacity-100'
                                    }`}
                                >
                                    <div>
                                        <div className="flex items-center justify-between gap-2">
                                            <span className="text-base font-semibold">{pkg.name}</span>
                                            {active && (
                                                <span className="rounded-full bg-crimson-700 px-2.5 py-0.5 text-[10px] font-semibold text-white">
                                                    Dipilih
                                                </span>
                                            )}
                                        </div>
                                        <div className="mt-2 text-2xl font-semibold text-crimson-700 tabular-nums dark:text-crimson-300">
                                            {formatRupiah(pkg.price)}
                                        </div>
                                        <p className="mt-1.5 text-xs leading-relaxed text-cocoa-600 dark:text-zinc-400">{pkg.tagline}</p>
                                    </div>
                                    <ul className="mt-4 space-y-1 border-t border-cream-200 pt-3 text-[11px] text-cocoa-600 dark:border-zinc-800 dark:text-zinc-400">
                                        <li>Masa aktif: {pkg.activeDays ? `${pkg.activeDays} hari` : 'Selamanya'}</li>
                                        <li>Kuota tamu: {pkg.maxGuests ? `${pkg.maxGuests} tamu` : 'Tanpa batas'}</li>
                                        <li>Galeri: maks {pkg.maxGalleryPhotos} foto</li>
                                        {pkg.allowCustomMusic && <li>Musik sendiri &amp; YouTube</li>}
                                        {pkg.allowCoverVideo && <li>Video sampul looping</li>}
                                        {pkg.allowQrCheckin && <li>Pemindai QR Check-in tamu</li>}
                                    </ul>
                                </button>
                            );
                        })}
                    </div>
                )}
            </div>

            {hasThemeAddons && (
                <div className="ui-card space-y-3 p-5">
                    <div className="text-sm font-semibold text-cocoa-900 dark:text-zinc-100">Tambahan Khusus Tema</div>
                    {theme.photoPrice > 0 && (
                        <label className="flex cursor-pointer items-center justify-between gap-4 rounded-xl border border-cream-300 px-4 py-3 dark:border-zinc-700">
                            <div>
                                <div className="text-sm font-medium">Tambahan Galeri Foto</div>
                                <div className="text-xs text-cocoa-500 dark:text-zinc-400">Aktifkan tampilan galeri ekstra tema {theme.name}.</div>
                            </div>
                            <div className="flex items-center gap-3">
                                <span className="text-xs font-medium text-crimson-700 dark:text-crimson-300">+{formatRupiah(theme.photoPrice)}</span>
                                <input type="checkbox" checked={includePhoto} onChange={(e) => setIncludePhoto(e.target.checked)} />
                            </div>
                        </label>
                    )}
                    {theme.videoPrice > 0 && (
                        <label className="flex cursor-pointer items-center justify-between gap-4 rounded-xl border border-cream-300 px-4 py-3 dark:border-zinc-700">
                            <div>
                                <div className="text-sm font-medium">Tambahan Video Sampul</div>
                                <div className="text-xs text-cocoa-500 dark:text-zinc-400">Tampilkan video pembuka di halaman sampul.</div>
                            </div>
                            <div className="flex items-center gap-3">
                                <span className="text-xs font-medium text-crimson-700 dark:text-crimson-300">+{formatRupiah(theme.videoPrice)}</span>
                                <input type="checkbox" checked={includeVideo} onChange={(e) => setIncludeVideo(e.target.checked)} />
                            </div>
                        </label>
                    )}
                </div>
            )}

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
                        <span>Paket {selectedPkg?.name || '-'}</span>
                        <span className="tabular-nums">{formatRupiah(selectedPkg?.price ?? 0)}</span>
                    </div>
                    {includePhoto && theme.photoPrice > 0 && (
                        <div className="flex justify-between text-cocoa-600 dark:text-zinc-400">
                            <span>Tambahan foto</span>
                            <span className="tabular-nums">{formatRupiah(theme.photoPrice)}</span>
                        </div>
                    )}
                    {includeVideo && theme.videoPrice > 0 && (
                        <div className="flex justify-between text-cocoa-600 dark:text-zinc-400">
                            <span>Tambahan video</span>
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
                        {selectedPkg?.name || '-'} • Tema {theme.name}
                    </div>
                    <div className="text-sm font-semibold text-cocoa-900 tabular-nums dark:text-zinc-100">
                        {formatRupiah(total)}
                    </div>
                </div>
                <button type="submit" disabled={busy || !selectedPkg} className="ui-btn ui-btn-primary ui-btn-md shrink-0 disabled:opacity-60">
                    {busy ? 'Membuat QRIS...' : 'Lanjut Bayar QRIS →'}
                </button>
            </div>
        </form>
    );
}
