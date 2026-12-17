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

const STATUS_OPTIONS = [
    { value: 'unpaid', label: 'Belum Dibayar' },
    { value: 'pending_verification', label: 'Menunggu Verifikasi' },
    { value: 'paid', label: 'Lunas' },
    { value: 'rejected', label: 'Ditolak' },
    { value: 'expired', label: 'Kedaluwarsa' },
];

const statusLabel = (status: string) => STATUS_OPTIONS.find((s) => s.value === status)?.label || status;

export function PaymentsClient({ orders }: { orders: PaymentRow[] }) {
    const router = useRouter();
    const [busyId, setBusyId] = useState<number | null>(null);
    const [err, setErr] = useState('');
    const [lightbox, setLightbox] = useState('');
    const [search, setSearch] = useState('');
    const [statusFilter, setStatusFilter] = useState('all');
    const [editingId, setEditingId] = useState<number | null>(null);
    const [draftStatus, setDraftStatus] = useState('unpaid');
    const [draftNote, setDraftNote] = useState('');

    const runAction = async (orderId: number, payload: Record<string, unknown>) => {
        setBusyId(orderId);
        setErr('');
        try {
            const res = await fetch(`/api/admin/payments/${orderId}`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload),
            });
            const data = await res.json();
            if (!res.ok) {
                setErr(data.error || 'Gagal memproses.');
                return;
            }
            setEditingId(null);
            router.refresh();
        } finally {
            setBusyId(null);
        }
    };

    const handleAction = async (orderId: number, action: 'approve' | 'reject') => {
        let reason = '';
        if (action === 'reject') {
            reason = window.prompt('Alasan penolakan pembayaran:') || '';
            if (reason.trim().length < 3) return;
        }
        await runAction(orderId, { action, reason });
    };

    const q = search.trim().toLowerCase();
    const filtered = orders.filter((o) => {
        if (statusFilter !== 'all' && o.status !== statusFilter) return false;
        if (!q) return true;
        return (
            o.orderCode.toLowerCase().includes(q) ||
            o.customerName.toLowerCase().includes(q) ||
            o.customerEmail.toLowerCase().includes(q) ||
            o.invitationTitle.toLowerCase().includes(q)
        );
    });

    return (
        <div className="ui-card overflow-hidden">
            <div className="border-b border-cream-300 px-5 py-4 dark:border-zinc-800">
                <div className="flex flex-wrap items-center justify-between gap-3">
                    <h2 className="text-sm font-semibold">Transaksi ({filtered.length})</h2>
                    <input
                        value={search}
                        onChange={(e) => setSearch(e.target.value)}
                        placeholder="Cari kode, nama, atau email..."
                        className="ui-input w-full sm:max-w-xs"
                    />
                </div>
                <div className="no-scrollbar mt-3 flex gap-1.5 overflow-x-auto">
                    {[{ value: 'all', label: 'Semua' }, ...STATUS_OPTIONS].map((st) => (
                        <button
                            key={st.value}
                            type="button"
                            onClick={() => setStatusFilter(st.value)}
                            className={`shrink-0 rounded-full px-3 py-1.5 text-xs font-medium transition ${
                                statusFilter === st.value
                                    ? 'bg-crimson-700 text-white'
                                    : 'bg-crimson-50 text-cocoa-700 dark:bg-zinc-800 dark:text-zinc-300'
                            }`}
                        >
                            {st.label}
                        </button>
                    ))}
                </div>
            </div>
            {err && <div className="border-b border-cream-300 px-5 py-3 text-xs text-red-600 dark:border-zinc-800">{err}</div>}
            <div className="divide-y divide-cream-300 dark:divide-zinc-800">
                {filtered.length === 0 ? (
                    <div className="px-5 py-10 text-center text-sm text-cocoa-500">Tidak ada transaksi yang cocok.</div>
                ) : (
                    filtered.map((o) => (
                        <div key={o.id} className="px-5 py-5 text-sm">
                            <div className="flex flex-wrap items-start justify-between gap-4">
                                <div className="space-y-1">
                                    <div className="flex flex-wrap items-center gap-2">
                                        <span className="font-semibold tabular-nums">{o.orderCode}</span>
                                        <span className="rounded-full bg-cream-200 px-2.5 py-0.5 text-[11px] font-medium text-cocoa-700 dark:bg-zinc-800 dark:text-zinc-300">
                                            {statusLabel(o.status)}
                                        </span>
                                    </div>
                                    <div className="text-xs text-cocoa-500 dark:text-zinc-400">
                                        {o.customerName} ({o.customerEmail}) • {o.invitationTitle} • Paket {o.packageName}
                                    </div>
                                    <div className="text-xs text-cocoa-500 dark:text-zinc-400">
                                        {o.createdAt}
                                        {o.paidAt ? ` • Diverifikasi ${o.paidAt}` : ''}
                                    </div>
                                    {o.note && <div className="text-xs text-cocoa-500 dark:text-zinc-400">Catatan: {o.note}</div>}
                                </div>

                                <div className="min-w-[180px] space-y-1 text-right text-xs">
                                    <div className="text-cocoa-500 dark:text-zinc-400">Paket {formatRupiah(o.baseAmount)}</div>
                                    {o.discountAmount > 0 && <div className="text-emerald-700">Diskon -{formatRupiah(o.discountAmount)}</div>}
                                    <div className="text-cocoa-500 dark:text-zinc-400">Kode unik {o.uniqueCode}</div>
                                    <div className="text-base font-semibold tabular-nums text-crimson-700 dark:text-crimson-300">{formatRupiah(o.totalAmount)}</div>
                                </div>
                            </div>

                            {o.proofUrl && (
                                <div className="mt-4 flex items-center gap-4">
                                    <button type="button" onClick={() => setLightbox(o.proofUrl || '')} className="shrink-0">
                                        <img src={o.proofUrl} alt="Bukti pembayaran" className="h-20 w-20 rounded-xl border border-cream-300 object-cover dark:border-zinc-700" />
                                    </button>
                                    <div className="text-xs text-cocoa-500 dark:text-zinc-400">
                                        <div>Pengirim: {o.payerName || '-'}</div>
                                        <div className="mt-0.5">Klik gambar untuk memperbesar.</div>
                                    </div>
                                </div>
                            )}

                            <div className="mt-4 flex flex-wrap items-center gap-2">
                                {o.status === 'pending_verification' && (
                                    <>
                                        <button type="button" disabled={busyId === o.id} onClick={() => handleAction(o.id, 'approve')} className="ui-btn ui-btn-primary ui-btn-sm disabled:opacity-60">
                                            Setujui
                                        </button>
                                        <button type="button" disabled={busyId === o.id} onClick={() => handleAction(o.id, 'reject')} className="ui-btn ui-btn-secondary ui-btn-sm disabled:opacity-60">
                                            Tolak
                                        </button>
                                    </>
                                )}
                                <button
                                    type="button"
                                    onClick={() => {
                                        setEditingId(editingId === o.id ? null : o.id);
                                        setDraftStatus(o.status);
                                        setDraftNote('');
                                    }}
                                    className="ui-btn ui-btn-secondary ui-btn-sm"
                                >
                                    {editingId === o.id ? 'Tutup Edit' : 'Ubah Status'}
                                </button>
                                <button
                                    type="button"
                                    disabled={busyId === o.id}
                                    onClick={() => {
                                        if (window.confirm('Pindahkan transaksi ini ke status dibatalkan?')) {
                                            void runAction(o.id, { action: 'soft_delete', reason: 'Dibatalkan oleh admin' });
                                        }
                                    }}
                                    className="ui-btn ui-btn-secondary ui-btn-sm disabled:opacity-60"
                                >
                                    Batalkan
                                </button>
                                <button
                                    type="button"
                                    disabled={busyId === o.id}
                                    onClick={() => {
                                        if (window.confirm('Hapus transaksi ini secara permanen? Data tidak bisa dikembalikan.')) {
                                            void runAction(o.id, { action: 'hard_delete' });
                                        }
                                    }}
                                    className="rounded-xl px-3 py-2 text-xs font-medium text-red-600 transition hover:bg-red-50 disabled:opacity-60 dark:hover:bg-red-950/30"
                                >
                                    Hapus Permanen
                                </button>
                            </div>

                            {editingId === o.id && (
                                <div className="mt-3 grid gap-2 rounded-2xl border border-cream-300 bg-cream-100/70 p-3 sm:grid-cols-[220px_1fr_auto] dark:border-zinc-800 dark:bg-zinc-900/50">
                                    <select value={draftStatus} onChange={(e) => setDraftStatus(e.target.value)} className="ui-input ui-select">
                                        {STATUS_OPTIONS.map((s) => (
                                            <option key={s.value} value={s.value}>{s.label}</option>
                                        ))}
                                    </select>
                                    <input value={draftNote} onChange={(e) => setDraftNote(e.target.value)} placeholder="Catatan internal (opsional)" className="ui-input" />
                                    <button
                                        type="button"
                                        disabled={busyId === o.id}
                                        onClick={() => runAction(o.id, { action: 'update_status', status: draftStatus, note: draftNote })}
                                        className="ui-btn ui-btn-primary ui-btn-sm disabled:opacity-60"
                                    >
                                        Simpan
                                    </button>
                                </div>
                            )}
                        </div>
                    ))
                )}
            </div>

            {lightbox && (
                <div className="fixed inset-0 z-50 flex items-center justify-center bg-black/80 p-4" onClick={() => setLightbox('')}>
                    <img src={lightbox} alt="Bukti pembayaran" className="max-h-[90vh] max-w-full rounded-2xl object-contain" />
                </div>
            )}
        </div>
    );
}
