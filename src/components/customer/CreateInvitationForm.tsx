'use client';

import { useRouter } from 'next/navigation';
import { useState } from 'react';
import { formatRupiah, slugify } from '@/lib/format';
import { ThemeCoverArt } from '@/components/landing/ThemeCoverArt';

interface CreateInvitationFormProps {
    initialThemeSlug?: string | null;
    eventTypes: Array<{ id: number; name: string }>;
    themes: Array<{
        id: number;
        name: string;
        slug: string;
        eventTypeId: number | null;
        styleToken: string;
        layoutStyle: string;
        basePrice: number;
        strikePrice: number | null;
        photoPrice: number;
        videoPrice: number;
        previewUrl: string | null;
        previewTitle: string;
        previewSubtitle: string;
        previewBadge: string;
    }>;
}

export function CreateInvitationForm({ initialThemeSlug, eventTypes, themes }: CreateInvitationFormProps) {
    const router = useRouter();
    const presetTheme = initialThemeSlug
        ? themes.find((t) => t.slug === initialThemeSlug) ?? null
        : null;
    const initialEventTypeId =
        presetTheme?.eventTypeId && eventTypes.some((e) => e.id === presetTheme.eventTypeId)
            ? presetTheme.eventTypeId
            : eventTypes[0]?.id ?? 0;

    const [title, setTitle] = useState('');
    const [slug, setSlug] = useState('');
    const [eventTypeId, setEventTypeId] = useState<number>(initialEventTypeId);
    const [showAllThemes, setShowAllThemes] = useState(false);
    const [themeId, setThemeId] = useState<number>(presetTheme?.id ?? themes[0]?.id ?? 0);
    const [eventDate, setEventDate] = useState('');
    const [error, setError] = useState('');
    const [busy, setBusy] = useState(false);

    const matchingThemes = themes.filter((t) => t.eventTypeId === eventTypeId || t.eventTypeId === null);
    const visibleThemes = showAllThemes || matchingThemes.length === 0 ? themes : matchingThemes;
    const selectedTheme = themes.find((t) => t.id === themeId) ?? visibleThemes[0];

    const handleEventTypeChange = (nextId: number) => {
        setEventTypeId(nextId);
        const firstForType = themes.find((t) => t.eventTypeId === nextId);
        if (firstForType) {
            setThemeId(firstForType.id);
        }
    };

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
        <form onSubmit={handleSubmit} className="max-w-4xl space-y-6 pb-28">
            {error && <div className="rounded-xl bg-red-50 px-4 py-3 text-xs font-medium text-red-800">{error}</div>}

            <div className="ui-card grid gap-4 p-5 sm:grid-cols-2 sm:p-6">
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
                    <select value={eventTypeId} onChange={(e) => handleEventTypeChange(Number(e.target.value))} className="ui-input ui-select mt-1.5">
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

            <div className="ui-card p-5 sm:p-6">
                <div className="flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <h2 className="text-sm font-semibold">Pilih Tema</h2>
                        <p className="text-[11px] text-cocoa-500 dark:text-zinc-400">
                            Terpilih: <strong className="text-cocoa-900 dark:text-zinc-100">{selectedTheme?.name || '-'}</strong>
                        </p>
                        <p className="mt-1 text-[11px] text-cocoa-500 dark:text-zinc-400">
                            Harga yang tampil adalah harga dasar tema. Pilihan pakai foto atau video bisa dipilih nanti saat pembayaran.
                        </p>
                    </div>
                    <button
                        type="button"
                        onClick={() => setShowAllThemes((v) => !v)}
                        className="rounded-full bg-crimson-50 px-3 py-1.5 text-[11px] font-medium text-crimson-800 dark:bg-zinc-800 dark:text-zinc-200"
                    >
                        {showAllThemes ? 'Sesuai Acara Saja' : `Lihat Semua (${themes.length})`}
                    </button>
                </div>

                <div className="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4">
                    {visibleThemes.map((t) => (
                        <button
                            key={t.id}
                            type="button"
                            onClick={() => setThemeId(t.id)}
                            className={`${t.styleToken} overflow-hidden rounded-xl border text-left transition ${
                                themeId === t.id
                                    ? 'border-crimson-700 ring-2 ring-crimson-700'
                                    : 'border-cream-300 dark:border-zinc-800'
                            }`}
                        >
                            <div className="relative aspect-[4/5] w-full overflow-hidden bg-cream-200 dark:bg-zinc-900">
                                <ThemeCoverArt theme={t} />
                            </div>
                            <div className="p-2.5">
                                <div className="truncate text-xs font-semibold">{t.name}</div>
                                <div className="mt-0.5 flex flex-wrap items-center gap-1 text-[10px]">
                                    {t.strikePrice && t.strikePrice > t.basePrice && (
                                        <span className="text-cocoa-400 line-through tabular-nums">{formatRupiah(t.strikePrice)}</span>
                                    )}
                                    <span className="font-semibold text-crimson-700 tabular-nums dark:text-crimson-300">{formatRupiah(t.basePrice)}</span>
                                </div>
                            </div>
                        </button>
                    ))}
                </div>
            </div>

            <div className="ui-card flex flex-wrap items-center justify-between gap-3 p-4 sm:p-5">
                <div className="min-w-0">
                    <div className="truncate text-xs font-semibold text-cocoa-900 dark:text-zinc-100">
                        {title.trim() || 'Isi judul acara dulu'}
                    </div>
                    <div className="truncate text-[11px] text-cocoa-500 dark:text-zinc-400">
                        Tema: {selectedTheme?.name || '-'}
                    </div>
                </div>
                <button type="submit" disabled={busy} className="ui-btn ui-btn-primary ui-btn-md shrink-0">
                    {busy ? 'Membuat...' : 'Lanjut Edit →'}
                </button>
            </div>
        </form>
    );
}
