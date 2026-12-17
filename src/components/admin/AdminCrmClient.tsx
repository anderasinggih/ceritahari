'use client';

import Link from 'next/link';
import { useRouter } from 'next/navigation';
import { useState } from 'react';
import { formatRupiah, toWhatsappIntl } from '@/lib/format';

export interface CrmCustomerRow {
    id: number;
    name: string;
    email: string;
    phone: string | null;
    crmStage: 'baru' | 'prospek' | 'aktif' | 'prioritas' | 'tidak_aktif';
    crmNote: string | null;
    isActive: boolean;
    invitationCount: number;
    activeInvitationCount: number;
    orderCount: number;
    totalSpend: number;
    joinedAt: string;
}

const STAGE_LABELS: Record<CrmCustomerRow['crmStage'], string> = {
    baru: 'Baru',
    prospek: 'Prospek',
    aktif: 'Aktif',
    prioritas: 'Prioritas',
    tidak_aktif: 'Tidak Aktif',
};

export function AdminCrmClient({ customers }: { customers: CrmCustomerRow[] }) {
    const router = useRouter();
    const [search, setSearch] = useState('');
    const [stageFilter, setStageFilter] = useState<string>('all');
    const [notes, setNotes] = useState<Record<number, string>>(
        Object.fromEntries(customers.map((c) => [c.id, c.crmNote ?? ''])),
    );
    const [busyId, setBusyId] = useState<number | null>(null);
    const [feedback, setFeedback] = useState('');

    const saveCrm = async (
        id: number,
        payload: { crmStage?: CrmCustomerRow['crmStage']; crmNote?: string },
    ) => {
        setBusyId(id);
        setFeedback('');
        try {
            const res = await fetch(`/api/admin/crm/${id}`, {
                method: 'PATCH',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload),
            });
            if (res.ok) {
                setFeedback('Data CRM diperbarui.');
                router.refresh();
            }
        } finally {
            setBusyId(null);
        }
    };

    const filtered = customers.filter((c) => {
        const matchStage = stageFilter === 'all' || c.crmStage === stageFilter;
        const q = search.trim().toLowerCase();
        const matchQuery =
            !q ||
            c.name.toLowerCase().includes(q) ||
            c.email.toLowerCase().includes(q) ||
            (c.phone || '').toLowerCase().includes(q);
        return matchStage && matchQuery;
    });

    const totalRevenue = customers.reduce((s, c) => s + c.totalSpend, 0);
    const activeCustomers = customers.filter((c) => c.activeInvitationCount > 0 || c.crmStage === 'aktif' || c.crmStage === 'prioritas').length;
    const prospectCustomers = customers.filter((c) => c.crmStage === 'prospek' || (c.invitationCount > 0 && c.totalSpend === 0)).length;

    return (
        <div className="space-y-5">
            <div className="grid grid-cols-2 gap-3 lg:grid-cols-4">
                <div className="ui-card p-4">
                    <div className="text-xs text-cocoa-500 dark:text-zinc-400">Total Pelanggan</div>
                    <div className="mt-1.5 text-2xl font-semibold tabular-nums">{customers.length}</div>
                </div>
                <div className="ui-card p-4">
                    <div className="text-xs text-cocoa-500 dark:text-zinc-400">Pelanggan Aktif</div>
                    <div className="mt-1.5 text-2xl font-semibold text-crimson-700 tabular-nums dark:text-crimson-400">{activeCustomers}</div>
                </div>
                <div className="ui-card p-4">
                    <div className="text-xs text-cocoa-500 dark:text-zinc-400">Prospek Follow-up</div>
                    <div className="mt-1.5 text-2xl font-semibold tabular-nums">{prospectCustomers}</div>
                </div>
                <div className="ui-card p-4">
                    <div className="text-xs text-cocoa-500 dark:text-zinc-400">Nilai Belanja Total</div>
                    <div className="mt-1.5 truncate text-xl font-semibold tabular-nums">{formatRupiah(totalRevenue)}</div>
                </div>
            </div>

            <div className="ui-card space-y-4 p-4 sm:p-5">
                <div className="flex flex-wrap items-center justify-between gap-3">
                    <input
                        value={search}
                        onChange={(e) => setSearch(e.target.value)}
                        placeholder="Cari nama, email, atau nomor WhatsApp..."
                        className="ui-input w-full sm:max-w-xs"
                    />
                    <div className="no-scrollbar flex gap-1.5 overflow-x-auto">
                        {[
                            { k: 'all', l: 'Semua' },
                            { k: 'baru', l: 'Baru' },
                            { k: 'prospek', l: 'Prospek' },
                            { k: 'aktif', l: 'Aktif' },
                            { k: 'prioritas', l: 'Prioritas' },
                            { k: 'tidak_aktif', l: 'Tidak Aktif' },
                        ].map((tab) => (
                            <button
                                key={tab.k}
                                type="button"
                                onClick={() => setStageFilter(tab.k)}
                                className={`shrink-0 rounded-full px-3 py-1.5 text-xs font-medium transition ${
                                    stageFilter === tab.k
                                        ? 'bg-crimson-700 text-white'
                                        : 'bg-crimson-50 text-cocoa-700 dark:bg-zinc-800 dark:text-zinc-300'
                                }`}
                            >
                                {tab.l}
                            </button>
                        ))}
                    </div>
                </div>

                {feedback && (
                    <div className="rounded-xl bg-emerald-50 px-3.5 py-2 text-xs font-medium text-emerald-800 dark:bg-emerald-950/50 dark:text-emerald-200">
                        {feedback}
                    </div>
                )}

                {filtered.length === 0 ? (
                    <div className="py-10 text-center text-xs text-cocoa-500">Tidak ada pelanggan yang cocok dengan pencarian.</div>
                ) : (
                    <div className="divide-y divide-cream-300 dark:divide-zinc-800">
                        {filtered.map((c) => {
                            const waPhone = c.phone ? toWhatsappIntl(c.phone) : '';
                            return (
                                <div key={c.id} className="space-y-3 py-4 first:pt-1 last:pb-1">
                                    <div className="flex flex-wrap items-start justify-between gap-3">
                                        <div className="min-w-0 space-y-0.5">
                                            <div className="flex flex-wrap items-center gap-2">
                                                <span className="text-sm font-semibold">{c.name}</span>
                                                <span className="rounded-full bg-crimson-50 px-2 py-0.5 text-[10px] font-semibold text-crimson-700 dark:bg-zinc-800 dark:text-crimson-300">
                                                    {STAGE_LABELS[c.crmStage]}
                                                </span>
                                                {!c.isActive && (
                                                    <span className="rounded-full bg-zinc-200 px-2 py-0.5 text-[10px] font-medium text-zinc-700 dark:bg-zinc-800 dark:text-zinc-400">
                                                        Nonaktif
                                                    </span>
                                                )}
                                            </div>
                                            <div className="text-xs text-cocoa-500 dark:text-zinc-400">
                                                {c.email}{c.phone ? ` | ${c.phone}` : ''}
                                            </div>
                                            <div className="text-[11px] text-cocoa-500 dark:text-zinc-400">
                                                Gabung {c.joinedAt} | {c.invitationCount} undangan ({c.activeInvitationCount} aktif) | {c.orderCount} pesanan | Belanja {formatRupiah(c.totalSpend)}
                                            </div>
                                        </div>

                                        <div className="flex flex-wrap items-center gap-2">
                                            {waPhone && (
                                                <a
                                                    href={`https://wa.me/${waPhone}`}
                                                    target="_blank"
                                                    rel="noopener noreferrer"
                                                    className="ui-btn ui-btn-secondary ui-btn-sm"
                                                >
                                                    WhatsApp
                                                </a>
                                            )}
                                            <Link href="/admin/chat" className="ui-btn ui-btn-secondary ui-btn-sm">
                                                Chat
                                            </Link>
                                            <select
                                                value={c.crmStage}
                                                disabled={busyId === c.id}
                                                onChange={(e) => saveCrm(c.id, { crmStage: e.target.value as CrmCustomerRow['crmStage'] })}
                                                className="ui-input ui-select w-auto py-1.5 text-xs"
                                            >
                                                {Object.entries(STAGE_LABELS).map(([k, label]) => (
                                                    <option key={k} value={k}>{label}</option>
                                                ))}
                                            </select>
                                        </div>
                                    </div>

                                    <div className="flex flex-col gap-2 sm:flex-row">
                                        <input
                                            value={notes[c.id] ?? ''}
                                            onChange={(e) => setNotes((prev) => ({ ...prev, [c.id]: e.target.value }))}
                                            placeholder="Catatan follow-up admin..."
                                            className="ui-input text-xs"
                                        />
                                        <button
                                            type="button"
                                            disabled={busyId === c.id}
                                            onClick={() => saveCrm(c.id, { crmNote: notes[c.id] ?? '' })}
                                            className="ui-btn ui-btn-primary ui-btn-sm shrink-0"
                                        >
                                            Simpan Catatan
                                        </button>
                                    </div>
                                </div>
                            );
                        })}
                    </div>
                )}
            </div>
        </div>
    );
}
