'use client';

import { useRouter } from 'next/navigation';
import { useState } from 'react';
import { formatRupiah } from '@/lib/format';

interface PaymentRow {
    id: number;
    orderCode: string;
    customerName: string;
    customerEmail: string;
    invitationTitle: string;
    packageName: string;
    baseAmount: number;
    discountAmount: number;
    uniqueCode: number;
    totalAmount: number;
    status: string;
    createdAt: string;
    paidAt: string | null;
    proofUrl: string | null;
    payerName: string | null;
    note: string | null;
}

export function PaymentsClient({ orders }: { orders: PaymentRow[] }) {
    const router = useRouter();
    const [busyId, setBusyId] = useState<number | null>(null);
    const [err, setErr] = useState('');
    const [lightbox, setLightbox] = useState('');
    const [search, setSearch] = useState('');
    const [statusFilter, setStatusFilter] = useState('all');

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

    const filtered = orders.filter((o) => {
        const matchStatus = statusFilter === 'all' || o.status === statusFilter;
        const q = search.trim().toLowerCase();
        const matchSearch =
            !q ||
            o.orderCode.toLowerCase().includes(q) ||
            o.customerName.toLowerCase().includes(q) ||
            o.customerEmail.toLowerCase().includes(q) ||
            o.invitationTitle.toLowerCase().includes(q);
        return matchStatus && matchSearch;
    });

    const totalPaid = orders.filter((o) => o.status === 'paid').reduce((s, o) => s + o.totalAmount, 0);
    const pendingCount = orders.filter((o) => o.status === 'pending_verification').length;
    const paidCount = orders.filter((o) => o.status === 'paid').length;

    const exportCsv = () => {
        const header = ['OrderCode', 'Pelanggan', 'Email', 'Undangan', 'Paket', 'HargaPaket', 'Diskon', 'KodeUnik', 'Total', 'Status', 'Dibuat', 'Lunas'];
        const lines = filtered.map((o) =>
            [
                o.orderCode,
                o.customerName,
                o.customerEmail,
                o.invitationTitle,
                o.packageName,
                o.baseAmount,
                o.discountAmount,
                o.uniqueCode,
                o.totalAmount,
                o.status,
                o.createdAt,
                o.paidAt || '-',
            ]
                .map((cell) => `"${String(cell).replace(/"/g, '""')}"`)
                .join(','),
        );
        const blob = new Blob([[header.join(','), ...lines].join('\n')], { type: 'text/csv;charset=utf-8;' });
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = `transaksi-ceritahariini-${new Date().toISOString().slice(0, 10)}.csv`;
        a.click();
        URL.revokeObjectURL(url);
    };

    return (
        <div className="space-y-5">
            {err && <div className="rounded-xl bg-red-50 px-4 py-3 text-xs font-medium text-red-800">{err}</div>}

            <div className="grid grid-cols-2 gap-3 lg:grid-cols-4">
                <div className="ui-card p-4">
                    <div className="text-xs text-cocoa-500 dark:text-zinc-400">Total Omzet Lunas</div>
                    <div className="mt-1.5 truncate text-xl font-semibold text-crimson-700 tabular-nums dark:text-crimson-400">{formatRupiah(totalPaid)}</div>
                </div>
                <div className="ui-card p-4">
                    <div className="text-xs text-cocoa-500 dark:text-zinc-400">Perlu Validasi</div>
                    <div className="mt-1.5 text-2xl font-semibold tabular-nums">{pendingCount}</div>
                </div>
                <div className="ui-card p-4">
                    <div className="text-xs text-cocoa-500 dark:text-zinc-400">Transaksi Lunas</div>
                    <div className="mt-1.5 text-2xl font-semibold tabular-nums">{paidCount}</div>
                </div>
                <div className="ui-card p-4">
                    <div className="text-xs text-cocoa-500 dark:text-zinc-400">Total Pesanan</div>
                    <div className="mt-1.5 text-2xl font-semibold tabular-nums">{orders.length}</div>
                </div>
            </div>

            <div className="ui-card overflow-hidden">
                <div className="space-y-3 border-b border-cream-300 px-5 py-4 dark:border-zinc-800">
                    <div className="flex flex-wrap items-center justify-between gap-2">
                        <h2 className="text-sm font-semibold">Buku Transaksi ({filtered.length})</h2>
                        <button type="button" onClick={exportCsv} className="ui-btn ui-btn-secondary ui-btn-sm">
                            Ekspor CSV
                        </button>
                    </div>
                    <div className="flex flex-wrap items-center justify-between gap-3">
                        <input
                            value={search}
                            onChange={(e) => setSearch(e.target.value)}
                            placeholder="Cari kode order, pelanggan, atau undangan..."
                            className="ui-input w-full sm:max-w-xs"
                        />
                        <div className="no-scrollbar flex gap-1.5 overflow-x-auto">
                            {[
                                { k: 'all', l: 'Semua' },
                                { k: 'pending_verification', l: 'Perlu Cek' },
                                { k: 'paid', l: 'Lunas' },
                                { k: 'unpaid', l: 'Belum Bayar' },
                                { k: 'rejected', l: 'Ditolak' },
                                { k: 'expired', l: 'Kedaluwarsa' },
                            ].map((st) => (
                                <button
                                    key={st.k}
                                    type="button"
                                    onClick={() => setStatusFilter(st.k)}
                                    className={`shrink-0 rounded-full px-3 py-1.5 text-xs font-medium transition ${
                                        statusFilter === st.k
                                            ? 'bg-crimson-700 text-white'
                                            : 'bg-crimson-50 text-cocoa-700 dark:bg-zinc-800 dark:text-zinc-300'
                                    }`}
                                >
                                    {st.l}
                                </button>
                            ))}
                        </div>
                    </div>
                </div>
                {filtered.length === 0 ? (
                    <div className="px-5 py-10 text-center text-xs text-cocoa-500">Belum ada transaksi yang sesuai filter.</div>
                ) : (
                    <div className="divide-y divide-cream-300 dark:divide-zinc-800">
                        {filtered.map((o) => (
                            <div key={o.id} className="flex flex-wrap items-center justify-between gap-4 px-5 py-4 text-sm">
                                <div className="space-y-0.5">
                                    <div className="font-semibold">{o.orderCode} | {o.customerName}</div>
                                    <div className="text-xs text-cocoa-500 dark:text-zinc-400">
                                        {o.invitationTitle} | Paket {o.packageName} | {formatRupiah(o.totalAmount)}
                                    </div>
                                    <div className="text-[11px] text-cocoa-400">
                                        Dibuat {o.createdAt}{o.paidAt ? ` | Lunas ${o.paidAt}` : ''}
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
