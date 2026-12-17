'use client';

import { useRouter } from 'next/navigation';
import { useState } from 'react';
import { formatRupiah } from '@/lib/format';

interface OrderCreateClientProps {
    invitationId: number;
    invitationTitle: string;
    packages: Array<{ id: number; name: string; tagline: string; price: number; activeDays: number | null; isFeatured: boolean }>;
}

export function OrderCreateClient({ invitationId, invitationTitle, packages }: OrderCreateClientProps) {
    const router = useRouter();
    const [packageId, setPackageId] = useState(packages.find((p) => p.isFeatured)?.id ?? packages[0]?.id ?? 0);
    const [promoCode, setPromoCode] = useState('');
    const [discount, setDiscount] = useState(0);
    const [promoNote, setPromoNote] = useState('');
    const [error, setError] = useState('');
    const [busy, setBusy] = useState(false);

    const selectedPkg = packages.find((p) => p.id === packageId) ?? packages[0];

    const checkPromo = async () => {
        setError('');
        setPromoNote('');
        setDiscount(0);
        if (!promoCode.trim()) return;
        const res = await fetch('/api/customer/orders/preview-promo', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ packageId, code: promoCode.trim() }),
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
                body: JSON.stringify({ invitationId, packageId, promoCode: promoCode.trim() || null }),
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
            </div>

            {error && <div className="rounded-xl bg-red-50 px-4 py-3 text-xs font-medium text-red-800">{error}</div>}

            <div className="grid gap-4 sm:grid-cols-3">
                {packages.map((pkg) => (
                    <button
                        key={pkg.id}
                        type="button"
                        onClick={() => {
                            setPackageId(pkg.id);
                            setDiscount(0);
                            setPromoNote('');
                        }}
                        className={`ui-card p-5 text-left transition ${
                            packageId === pkg.id ? 'ring-2 ring-crimson-700 bg-crimson-50/40 dark:bg-zinc-900' : ''
                        }`}
                    >
                        <div className="text-sm font-semibold">{pkg.name}</div>
                        <div className="mt-1 text-xl font-semibold text-crimson-700 tabular-nums dark:text-crimson-400">
                            {formatRupiah(pkg.price)}
                        </div>
                        <div className="mt-1 text-[11px] text-cocoa-500">
                            Aktif {pkg.activeDays ? `${pkg.activeDays} hari` : 'selamanya'}
                        </div>
                        <p className="mt-2 text-xs text-cocoa-600 dark:text-zinc-400">{pkg.tagline}</p>
                    </button>
                ))}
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

                {selectedPkg && (
                    <div className="border-t border-cream-300 pt-3 text-sm dark:border-zinc-800">
                        <div className="flex justify-between">
                            <span>Estimasi total (sebelum kode unik)</span>
                            <strong className="tabular-nums">{formatRupiah(Math.max(0, selectedPkg.price - discount))}</strong>
                        </div>
                    </div>
                )}
            </div>

            <div className="safe-pb fixed inset-x-0 bottom-0 z-40 border-t border-cream-300 bg-white/95 px-4 py-3 shadow-2xl backdrop-blur-md lg:left-[232px] lg:px-8 dark:border-zinc-800 dark:bg-[#141418]/95">
                <div className="mx-auto flex max-w-3xl items-center justify-between gap-3">
                    <div className="min-w-0">
                        <div className="truncate text-[11px] text-cocoa-500 dark:text-zinc-400">
                            Paket {selectedPkg?.name || '-'}
                        </div>
                        <div className="text-sm font-semibold text-cocoa-900 tabular-nums dark:text-zinc-100">
                            {selectedPkg ? formatRupiah(Math.max(0, selectedPkg.price - discount)) : '-'}
                        </div>
                    </div>
                    <button type="submit" disabled={busy} className="ui-btn ui-btn-primary ui-btn-md shrink-0">
                        {busy ? 'Menyiapkan QRIS...' : 'Lanjut Bayar QRIS →'}
                    </button>
                </div>
            </div>
        </form>
    );
}
