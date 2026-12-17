'use client';

import { useRouter } from 'next/navigation';
import { useState } from 'react';
import { slugify } from '@/lib/format';

interface CreateInvitationFormProps {
    eventTypes: Array<{ id: number; name: string }>;
    themes: Array<{ id: number; name: string; slug: string; eventTypeId: number | null; tierLevel: string; previewUrl: string | null }>;
}

export function CreateInvitationForm({ eventTypes, themes }: CreateInvitationFormProps) {
    const router = useRouter();
    const [title, setTitle] = useState('');
    const [slug, setSlug] = useState('');
    const [eventTypeId, setEventTypeId] = useState<number>(eventTypes[0]?.id ?? 0);
    const [themeId, setThemeId] = useState<number>(themes[0]?.id ?? 0);
    const [eventDate, setEventDate] = useState('');
    const [error, setError] = useState('');
    const [busy, setBusy] = useState(false);

    const handleSubmit = async (e: React.FormEvent) => {
        e.preventDefault();
        setError('');
        setBusy(true);
        try {
            const res = await fetch('/api/customer/invitations', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ title, slug: slug || slugify(title), eventTypeId, themeId, eventDate: eventDate || null }),
            });
            const data = await res.json();
            if (!res.ok) {
                setError(data.error || 'Gagal membuat undangan.');
                return;
            }
            router.push(`/invitations/${data.id}/edit`);
        } finally {
            setBusy(false);
        }
    };

    return (
        <form onSubmit={handleSubmit} className="max-w-4xl space-y-6">
            {error && <div className="rounded-xl bg-red-50 px-4 py-3 text-xs font-medium text-red-800">{error}</div>}

            <div className="ui-card grid gap-4 p-6 sm:grid-cols-2">
                <div>
                    <label className="ui-label">Judul Acara / Nama Mempelai</label>
                    <input
                        value={title}
                        onChange={(e) => {
                            setTitle(e.target.value);
                            if (!slug) setSlug(slugify(e.target.value));
                        }}
                        required
                        placeholder="Misal: Raka & Naya"
                        className="ui-input mt-1.5"
                    />
                </div>
                <div>
                    <label className="ui-label">Alamat Tautan (Slug)</label>
                    <input value={slug} onChange={(e) => setSlug(slugify(e.target.value))} required placeholder="raka-naya" className="ui-input mt-1.5" />
                </div>
                <div>
                    <label className="ui-label">Jenis Acara</label>
                    <select value={eventTypeId} onChange={(e) => setEventTypeId(Number(e.target.value))} className="ui-input ui-select mt-1.5">
                        {eventTypes.map((et) => (
                            <option key={et.id} value={et.id}>{et.name}</option>
                        ))}
                    </select>
                </div>
                <div>
                    <label className="ui-label">Tanggal Acara (opsional)</label>
                    <input type="date" value={eventDate} onChange={(e) => setEventDate(e.target.value)} className="ui-input mt-1.5" />
                </div>
            </div>

            <div className="ui-card p-6">
                <h2 className="text-sm font-semibold">Pilih Tema</h2>
                <div className="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4">
                    {themes.map((t) => (
                        <button
                            key={t.id}
                            type="button"
                            onClick={() => setThemeId(t.id)}
                            className={`overflow-hidden rounded-xl border text-left transition ${
                                themeId === t.id
                                    ? 'border-crimson-700 ring-2 ring-crimson-700'
                                    : 'border-cream-300 dark:border-zinc-800'
                            }`}
                        >
                            <div className="aspect-[4/5] w-full overflow-hidden bg-cream-200 dark:bg-zinc-900">
                                {t.previewUrl && <img src={t.previewUrl} alt={t.name} className="h-full w-full object-cover" />}
                            </div>
                            <div className="p-2.5">
                                <div className="truncate text-xs font-semibold">{t.name}</div>
                                <div className="text-[10px] text-cocoa-500 dark:text-zinc-400">Tier {t.tierLevel}</div>
                            </div>
                        </button>
                    ))}
                </div>
            </div>

            <button type="submit" disabled={busy} className="ui-btn ui-btn-primary ui-btn-md">
                {busy ? 'Membuat...' : 'Buat & Mulai Edit'}
            </button>
        </form>
    );
}
