'use client';

import { useRouter } from 'next/navigation';
import { useState } from 'react';
import { formatRupiah } from '@/lib/format';
import { QrisCanvas } from '@/components/ui/QrisCanvas';

export function OrderDetailClient({
    order,
}: {
    order: {
        id: number;
        orderCode: string;
        status: string;
        totalAmount: number;
        baseAmount: number;
        discountAmount: number;
        uniqueCode: number;
        qrisPayload: string;
        rejectionReason: string | null;
        invitationTitle: string;
        packageName: string;
    };
}) {
    const router = useRouter();
    const [payerName, setPayerName] = useState('');
    const [note, setNote] = useState('');
    const [file, setFile] = useState<File | null>(null);
    const [msg, setMsg] = useState('');
    const [err, setErr] = useState('');
    const [busy, setBusy] = useState(false);

    const submitProof = async (e: React.FormEvent) => {
        e.preventDefault();
        if (!file) {
            setErr('Pilih foto bukti bayar terlebih dahulu.');
            return;
        }
        setErr('');
        setMsg('');
        setBusy(true);
        try {
            const fd = new FormData();
            fd.append('payer_name', payerName);
            fd.append('transfer_amount', String(order.totalAmount));
            fd.append('note', note);
            fd.append('proof_image', file);

            const res = await fetch(`/api/customer/orders/${order.id}/proof`, { method: 'POST', body: fd });
            const data = await res.json();
            if (!res.ok) {
                setErr(data.error || 'Gagal mengirim bukti pembayaran.');
                return;
            }
            setMsg(data.message);
            router.refresh();
        } finally {
            setBusy(false);
        }
    };

    return (
        <div className="grid max-w-4xl gap-6 lg:grid-cols-12">
            <div className="ui-card space-y-4 p-6 text-center lg:col-span-6">
                <div className="text-xs font-semibold text-crimson-700">QRIS Pembayaran Otomatis</div>
                <div className="text-2xl font-semibold tabular-nums">{formatRupiah(order.totalAmount)}</div>
                <div className="text-xs text-cocoa-500">
                    {order.orderCode} | {order.invitationTitle} | Paket {order.packageName}
                </div>

                <QrisCanvas payload={order.qrisPayload} orderCode={order.orderCode} />

                <div className="space-y-1 border-t border-cream-300 pt-3 text-left text-xs dark:border-zinc-800">
                    <div className="flex justify-between"><span>Harga paket</span><span>{formatRupiah(order.baseAmount)}</span></div>
                    {order.discountAmount > 0 && (
                        <div className="flex justify-between text-emerald-700"><span>Diskon</span><span>-{formatRupiah(order.discountAmount)}</span></div>
                    )}
                    {order.uniqueCode > 0 && (
                        <div className="flex justify-between"><span>Kode unik</span><span>+{formatRupiah(order.uniqueCode)}</span></div>
                    )}
                </div>
            </div>

            <div className="ui-card space-y-4 p-6 lg:col-span-6">
                <div className="flex items-center justify-between">
                    <h2 className="text-sm font-semibold">Konfirmasi Pembayaran</h2>
                    <span className="rounded-full bg-crimson-50 px-2.5 py-1 text-[11px] font-medium text-crimson-700 dark:bg-zinc-800 dark:text-crimson-300">
                        {order.status}
                    </span>
                </div>

                {order.rejectionReason && (
                    <div className="rounded-xl bg-red-50 px-4 py-3 text-xs text-red-800">
                        Ditolak admin: {order.rejectionReason}
                    </div>
                )}
                {msg && <div className="rounded-xl bg-emerald-50 px-4 py-3 text-xs font-medium text-emerald-800">{msg}</div>}
                {err && <div className="rounded-xl bg-red-50 px-4 py-3 text-xs font-medium text-red-800">{err}</div>}

                {order.status === 'paid' ? (
                    <div className="rounded-xl bg-emerald-50 p-4 text-xs font-medium text-emerald-800">
                        Pembayaran sudah diverifikasi. Undangan kamu sekarang aktif dan siap dibagikan.
                    </div>
                ) : (
                    <form onSubmit={submitProof} className="space-y-3">
                        <div>
                            <label className="ui-label">Nama Pengirim</label>
                            <input value={payerName} onChange={(e) => setPayerName(e.target.value)} required className="ui-input mt-1.5" placeholder="Nama pemilik rekening / e-wallet" />
                        </div>
                        <div>
                            <label className="ui-label">Foto Bukti Transfer QRIS</label>
                            <input type="file" accept="image/*" required onChange={(e) => setFile(e.target.files?.[0] ?? null)} className="ui-file mt-1.5" />
                        </div>
                        <div>
                            <label className="ui-label">Catatan (opsional)</label>
                            <input value={note} onChange={(e) => setNote(e.target.value)} className="ui-input mt-1.5" placeholder="Misal: Bayar lewat BCA Mobile" />
                        </div>
                        <button type="submit" disabled={busy} className="ui-btn ui-btn-primary ui-btn-md w-full">
                            {busy ? 'Mengirim...' : 'Kirim Bukti Pembayaran'}
                        </button>
                    </form>
                )}
            </div>
        </div>
    );
}
