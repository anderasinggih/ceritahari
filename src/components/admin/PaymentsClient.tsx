'use client';

import { useRouter } from 'next/navigation';
import { useState } from 'react';
import { formatRupiah } from '@/lib/format';

interface PaymentRow {
    id: number;
    orderCode: string;
    customerName: string;
    invitationTitle: string;
    packageName: string;
    totalAmount: number;
    status: string;
    proofUrl: string | null;
    payerName: string | null;
    note: string | null;
}

export function PaymentsClient({ orders }: { orders: PaymentRow[] }) {
    const router = useRouter();
    const [busyId, setBusyId] = useState<number | null>(null);
    const [err, setErr] = useState('');
    const [lightbox, setLightbox] = useState('');

    const handleAction = async (orderId: number, action: 'approve' | 'reject') => {
        let reason = '';
        if (action === 'reject') {
            reason = window.prompt('Alasan penolakan pembayaran:') || '';
            if (reason.trim().length < 3) return;
        }
        setBusyId(orderId);
        setErr('');
        try {
            const res = await fetch(`/api/admin/payments/${orderId}`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ action, reason }),
            });
            const data = await res.json();
            if (!res.ok) {
                setErr(data.error || 'Gagal memproses pembayaran.');
                return;
            }
            router.refresh();
        } finally {
            setBusyId(null);
        }
    };

    return (
        <div className="space-y-4">
            {err && <div className="rounded-xl bg-red-50 px-4 py-3 text-xs font-medium text-red-800">{err}</div>}
            <div className="ui-card overflow-hidden">
                <div className="border-b border-cream-300 px-5 py-4 dark:border-zinc-800">
                    <h2 className="text-sm font-semibold">Validasi Pembayaran ({orders.length})</h2>
                </div>
                {orders.length === 0 ? (
                    <div className="px-5 py-10 text-center text-xs text-cocoa-500">Belum ada pesanan masuk.</div>
                ) : (
                    <div className="divide-y divide-cream-300 dark:divide-zinc-800">
                        {orders.map((o) => (
                            <div key={o.id} className="flex flex-wrap items-center justify-between gap-4 px-5 py-4 text-sm">
                                <div className="space-y-0.5">
                                    <div className="font-semibold">{o.orderCode} | {o.customerName}</div>
                                    <div className="text-xs text-cocoa-500 dark:text-zinc-400">
                                        {o.invitationTitle} | Paket {o.packageName} | {formatRupiah(o.totalAmount)}
                                    </div>
                                    {o.payerName && (
                                        <div className="text-xs text-cocoa-600 dark:text-zinc-300">
                                            Pengirim: {o.payerName}{o.note ? ` (${o.note})` : ''}
                                        </div>
                                    )}
                                </div>

                                <div className="flex flex-wrap items-center gap-2">
                                    <span className="rounded-full bg-crimson-50 px-2.5 py-1 text-[11px] font-medium text-crimson-700 dark:bg-zinc-800 dark:text-crimson-300">
                                        {o.status}
                                    </span>
                                    {o.proofUrl && (
                                        <button type="button" onClick={() => setLightbox(o.proofUrl!)} className="ui-btn ui-btn-secondary ui-btn-sm">
                                            Bukti
                                        </button>
                                    )}
                                    {o.status !== 'paid' && (
                                        <>
                                            <button type="button" disabled={busyId === o.id} onClick={() => handleAction(o.id, 'approve')} className="ui-btn ui-btn-primary ui-btn-sm">
                                                Setujui
                                            </button>
                                            <button type="button" disabled={busyId === o.id} onClick={() => handleAction(o.id, 'reject')} className="ui-btn ui-btn-danger ui-btn-sm">
                                                Tolak
                                            </button>
                                        </>
                                    )}
                                </div>
                            </div>
                        ))}
                    </div>
                )}
            </div>

            {lightbox && (
                <div onClick={() => setLightbox('')} className="fixed inset-0 z-50 flex items-center justify-center bg-black/85 p-4">
                    <img src={lightbox} alt="Bukti transfer" className="max-h-[85vh] max-w-full rounded-xl object-contain" />
                </div>
            )}
        </div>
    );
}
