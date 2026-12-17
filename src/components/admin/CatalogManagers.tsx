'use client';

import { useRouter } from 'next/navigation';
import { useState } from 'react';
import { formatRupiah } from '@/lib/format';
import {
    ANIMATION_VARIANTS,
    CARD_ELEVATIONS,
    COVER_LAYOUTS,
    LAYOUT_STYLES,
    MAP_STYLE_VARIANTS,
    OPENING_VARIANTS,
    OVERLAY_VARIANTS,
    RIBBON_VARIANTS,
    SLIDE_BG_MODES,
    THEME_STYLE_TOKENS,
    THEME_TIERS,
    themeTierLabel,
} from '@/lib/themes';
import { ImageCropperInput } from '@/components/ui/ImageCropperModal';

export function PackagesManager({
    items,
}: {
    items: Array<{ id: number; code: string; name: string; tagline: string; price: number; activeDays: number | null; maxGuests: number | null; maxGalleryPhotos: number; allowQrCheckin: boolean; allowedThemeTiersJson: string[]; isFeatured: boolean }>;
}) {
    const router = useRouter();
    const [form, setForm] = useState({ name: '', tagline: '', price: 99000, activeDays: '180', maxGuests: '300', maxGalleryPhotos: 12, allowQrCheckin: false, isFeatured: false, allowedThemeTiersJson: ['basic'] as string[] });
    const [err, setErr] = useState('');

    const toggleTier = (tier: string) => {
        setForm((prev) => ({
            ...prev,
            allowedThemeTiersJson: prev.allowedThemeTiersJson.includes(tier)
                ? prev.allowedThemeTiersJson.filter((t) => t !== tier)
                : [...prev.allowedThemeTiersJson, tier],
        }));
    };

    const create = async (e: React.FormEvent) => {
        e.preventDefault();
        setErr('');
        const res = await fetch('/api/admin/packages', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                ...form,
                allowYoutubeMusic: true,
                allowRsvp: true,
                allowDigitalGift: true,
            }),
        });
        const data = await res.json();
        if (!res.ok) {
            setErr(data.error || 'Gagal menambah paket.');
            return;
        }
        setForm({ name: '', tagline: '', price: 99000, activeDays: '180', maxGuests: '300', maxGalleryPhotos: 12, allowQrCheckin: false, isFeatured: false, allowedThemeTiersJson: ['basic'] });
        router.refresh();
    };

    const remove = async (id: number) => {
        const res = await fetch(`/api/admin/packages?id=${id}`, { method: 'DELETE' });
        if (!res.ok) {
            const data = await res.json();
            setErr(data.error || 'Gagal menghapus paket.');
            return;
        }
        router.refresh();
    };

    return (
        <div className="grid gap-6 lg:grid-cols-12">
            <form onSubmit={create} className="ui-card space-y-3 p-5 lg:col-span-4">
                <h2 className="text-sm font-semibold">Tambah Paket</h2>
                {err && <div className="rounded-lg bg-red-50 px-3 py-2 text-xs text-red-700">{err}</div>}
                <input value={form.name} onChange={(e) => setForm({ ...form, name: e.target.value })} required placeholder="Nama paket" className="ui-input" />
                <input value={form.tagline} onChange={(e) => setForm({ ...form, tagline: e.target.value })} required placeholder="Deskripsi singkat" className="ui-input" />
                <input type="number" value={form.price} onChange={(e) => setForm({ ...form, price: Number(e.target.value) })} required placeholder="Harga (IDR)" className="ui-input" />
                <div className="grid grid-cols-2 gap-2.5">
                    <input value={form.activeDays} onChange={(e) => setForm({ ...form, activeDays: e.target.value })} placeholder="Aktif (hari / kosong=selamanya)" className="ui-input" />
                    <input value={form.maxGuests} onChange={(e) => setForm({ ...form, maxGuests: e.target.value })} placeholder="Maks tamu" className="ui-input" />
                </div>
                <input type="number" value={form.maxGalleryPhotos} onChange={(e) => setForm({ ...form, maxGalleryPhotos: Number(e.target.value) })} placeholder="Maks foto galeri" className="ui-input" />
                <div className="space-y-1.5">
                    <div className="text-xs font-medium text-cocoa-700 dark:text-zinc-300">Kategori Tema yang Didukung</div>
                    <div className="flex flex-wrap gap-3 text-xs">
                        {Object.entries(THEME_TIERS).map(([k, label]) => (
                            <label key={k} className="flex items-center gap-1.5">
                                <input type="checkbox" checked={form.allowedThemeTiersJson.includes(k)} onChange={() => toggleTier(k)} />
                                <span>{label}</span>
                            </label>
                        ))}
                    </div>
                </div>
                <label className="flex items-center gap-2 text-xs">
                    <input type="checkbox" checked={form.allowQrCheckin} onChange={(e) => setForm({ ...form, allowQrCheckin: e.target.checked })} />
                    <span>Aktifkan QR Check-in</span>
                </label>
                <label className="flex items-center gap-2 text-xs">
                    <input type="checkbox" checked={form.isFeatured} onChange={(e) => setForm({ ...form, isFeatured: e.target.checked })} />
                    <span>Tandai Populer</span>
                </label>
                <button type="submit" className="ui-btn ui-btn-primary ui-btn-sm w-full">Simpan Paket</button>
            </form>

            <div className="ui-card divide-y divide-cream-300 lg:col-span-8 dark:divide-zinc-800">
                {items.map((p) => (
                    <div key={p.id} className="flex items-center justify-between gap-4 p-5 text-sm">
                        <div>
                            <div className="font-semibold">{p.name} ({formatRupiah(p.price)})</div>
                            <div className="text-xs text-cocoa-500 dark:text-zinc-400">{p.tagline}</div>
                            <div className="mt-1 text-[11px] text-cocoa-400">
                                Aktif: {p.activeDays ? `${p.activeDays} hari` : 'Selamanya'} | Tamu: {p.maxGuests ?? 'Tanpa batas'} | Galeri: {p.maxGalleryPhotos} foto | Tema: {(p.allowedThemeTiersJson ?? []).map(themeTierLabel).join(', ')}
                            </div>
                        </div>
                        <button type="button" onClick={() => remove(p.id)} className="text-xs text-red-600 underline">Hapus</button>
                    </div>
                ))}
            </div>
        </div>
    );
}

export function PromosManager({
    items,
}: {
    items: Array<{ id: number; code: string; name: string; discountType: string; discountValue: number; strikePrice: number | null; usedCount: number; usageLimit: number | null; isActive: boolean }>;
}) {
    const router = useRouter();
    const [form, setForm] = useState({ code: '', name: '', discountType: 'percent', discountValue: 15, strike_price: '', usageLimit: '100' });
    const [err, setErr] = useState('');

    const create = async (e: React.FormEvent) => {
        e.preventDefault();
        setErr('');
        const res = await fetch('/api/admin/promos', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(form),
        });
        const data = await res.json();
        if (!res.ok) {
            setErr(data.error || 'Gagal menambah promo.');
            return;
        }
        setForm({ code: '', name: '', discountType: 'percent', discountValue: 15, strike_price: '', usageLimit: '100' });
        router.refresh();
    };

    const remove = async (id: number) => {
        await fetch(`/api/admin/promos?id=${id}`, { method: 'DELETE' });
        router.refresh();
    };

    return (
        <div className="grid gap-6 lg:grid-cols-12">
            <form onSubmit={create} className="ui-card space-y-3 p-5 lg:col-span-4">
                <h2 className="text-sm font-semibold">Tambah Kode Promo</h2>
                {err && <div className="rounded-lg bg-red-50 px-3 py-2 text-xs text-red-700">{err}</div>}
                <input value={form.code} onChange={(e) => setForm({ ...form, code: e.target.value.toUpperCase() })} required placeholder="Kode (mis. HEMAT25)" className="ui-input uppercase" />
                <input value={form.name} onChange={(e) => setForm({ ...form, name: e.target.value })} required placeholder="Nama promo" className="ui-input" />
                <div className="grid grid-cols-2 gap-2.5">
                    <select value={form.discountType} onChange={(e) => setForm({ ...form, discountType: e.target.value })} className="ui-input ui-select">
                        <option value="percent">Persen (%)</option>
                        <option value="fixed">Potongan (Rp)</option>
                    </select>
                    <input type="number" value={form.discountValue} onChange={(e) => setForm({ ...form, discountValue: Number(e.target.value) })} required className="ui-input" />
                </div>
                <input value={form.strike_price} onChange={(e) => setForm({ ...form, strike_price: e.target.value })} placeholder="Harga coret (opsional)" className="ui-input" />
                <input value={form.usageLimit} onChange={(e) => setForm({ ...form, usageLimit: e.target.value })} placeholder="Batas pemakaian" className="ui-input" />
                <button type="submit" className="ui-btn ui-btn-primary ui-btn-sm w-full">Simpan Promo</button>
            </form>

            <div className="ui-card divide-y divide-cream-300 lg:col-span-8 dark:divide-zinc-800">
                {items.map((p) => (
                    <div key={p.id} className="flex items-center justify-between gap-4 p-5 text-sm">
                        <div>
                            <div className="font-semibold">{p.code} | {p.name}</div>
                            <div className="text-xs text-cocoa-500">
                                Diskon {p.discountType === 'percent' ? `${p.discountValue}%` : formatRupiah(p.discountValue)}{p.strikePrice ? ` • Coret ${formatRupiah(p.strikePrice)}` : ''} | Dipakai {p.usedCount}/{p.usageLimit ?? '∞'}
                            </div>
                        </div>
                        <button type="button" onClick={() => remove(p.id)} className="text-xs text-red-600 underline">Hapus</button>
                    </div>
                ))}
            </div>
        </div>
    );
}

export function EventTypesManager({
    items,
}: {
    items: Array<{ id: number; code: string; name: string; description: string | null }>;
}) {
    const router = useRouter();
    const [name, setName] = useState('');
    const [description, setDescription] = useState('');
    const [err, setErr] = useState('');

    const create = async (e: React.FormEvent) => {
        e.preventDefault();
        setErr('');
        const res = await fetch('/api/admin/event-types', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ name, description }),
        });
        const data = await res.json();
        if (!res.ok) {
            setErr(data.error || 'Gagal menambah jenis acara.');
            return;
        }
        setName('');
        setDescription('');
        router.refresh();
    };

    const remove = async (id: number) => {
        const res = await fetch(`/api/admin/event-types?id=${id}`, { method: 'DELETE' });
        if (!res.ok) {
            const data = await res.json();
            setErr(data.error || 'Tidak dapat dihapus.');
            return;
        }
        router.refresh();
    };

    return (
        <div className="grid gap-6 lg:grid-cols-12">
            <form onSubmit={create} className="ui-card space-y-3 p-5 lg:col-span-4">
                <h2 className="text-sm font-semibold">Tambah Jenis Acara</h2>
                {err && <div className="rounded-lg bg-red-50 px-3 py-2 text-xs text-red-700">{err}</div>}
                <input value={name} onChange={(e) => setName(e.target.value)} required placeholder="Misal: Wisuda / Tunangan" className="ui-input" />
                <textarea value={description} onChange={(e) => setDescription(e.target.value)} rows={2} placeholder="Deskripsi singkat" className="ui-input" />
                <button type="submit" className="ui-btn ui-btn-primary ui-btn-sm w-full">Simpan</button>
            </form>
            <div className="ui-card divide-y divide-cream-300 lg:col-span-8 dark:divide-zinc-800">
                {items.map((et) => (
                    <div key={et.id} className="flex items-center justify-between gap-4 p-5 text-sm">
                        <div>
                            <div className="font-semibold">{et.name}</div>
                            <div className="text-xs text-cocoa-500">{et.description || et.code}</div>
                        </div>
                        <button type="button" onClick={() => remove(et.id)} className="text-xs text-red-600 underline">Hapus</button>
                    </div>
                ))}
            </div>
        </div>
    );
}

export function ThemesManager({
    items,
    eventTypes,
}: {
    items: Array<{ id: number; name: string; slug: string; layoutStyle: string; tierLevel: string; basePrice: number; strikePrice: number | null; photoPrice: number; videoPrice: number; previewUrl: string | null }>;
    eventTypes: Array<{ id: number; name: string }>;
}) {
    const router = useRouter();
    const [form, setForm] = useState({
        name: '',
        event_type_id: String(eventTypes[0]?.id ?? ''),
        tier_level: 'basic',
        style_token: 'theme-crimson-ribbon',
        layout_style: 'editorial',
        opening_variant: 'envelope',
        overlay_variant: 'satin_ribbon',
        slide_bg_mode: 'photo_alternate',
        ribbon_variant: 'bow_top',
        cover_layout: 'full_bleed',
        card_elevation: 'deep',
        animation_variant: 'fade_up',
        map_style_variant: 'crimson',
        base_price: '0',
        strike_price: '',
        photo_price: '0',
        video_price: '0',
    });
    const [previewFile, setPreviewFile] = useState<File | null>(null);
    const [err, setErr] = useState('');

    const create = async (e: React.FormEvent) => {
        e.preventDefault();
        setErr('');
        const fd = new FormData();
        Object.entries(form).forEach(([k, v]) => fd.append(k, v));
        if (previewFile) fd.append('preview_image', previewFile);

        const res = await fetch('/api/admin/themes', { method: 'POST', body: fd });
        const data = await res.json();
        if (!res.ok) {
            setErr(data.error || 'Gagal menyimpan tema.');
            return;
        }
        setForm({ ...form, name: '' });
        setPreviewFile(null);
        router.refresh();
    };

    const remove = async (id: number) => {
        const res = await fetch(`/api/admin/themes?id=${id}`, { method: 'DELETE' });
        if (!res.ok) {
            const data = await res.json();
            setErr(data.error || 'Gagal menghapus tema.');
            return;
        }
        router.refresh();
    };

    return (
        <div className="grid gap-6 lg:grid-cols-12">
            <form onSubmit={create} className="ui-card space-y-3 p-5 lg:col-span-5">
                <h2 className="text-sm font-semibold">Template Builder (Buat Tema Baru)</h2>
                {err && <div className="rounded-lg bg-red-50 px-3 py-2 text-xs text-red-700">{err}</div>}
                <input value={form.name} onChange={(e) => setForm({ ...form, name: e.target.value })} required placeholder="Nama tema baru" className="ui-input" />
                <div className="grid grid-cols-2 gap-2.5">
                    <select value={form.event_type_id} onChange={(e) => setForm({ ...form, event_type_id: e.target.value })} className="ui-input ui-select">
                        {eventTypes.map((et) => <option key={et.id} value={et.id}>{et.name}</option>)}
                    </select>
                    <select value={form.tier_level} onChange={(e) => setForm({ ...form, tier_level: e.target.value })} className="ui-input ui-select">
                        {Object.entries(THEME_TIERS).map(([k, v]) => <option key={k} value={k}>Kategori {v}</option>)}
                    </select>
                </div>
                <div className="grid grid-cols-2 gap-2.5">
                    <input type="number" min={0} value={form.photo_price} onChange={(e) => setForm({ ...form, photo_price: e.target.value })} placeholder="Add-on foto (opsional, 0)" className="ui-input" />
                    <input type="number" min={0} value={form.video_price} onChange={(e) => setForm({ ...form, video_price: e.target.value })} placeholder="Add-on video (opsional, 0)" className="ui-input" />
                </div>
                <select value={form.style_token} onChange={(e) => setForm({ ...form, style_token: e.target.value })} className="ui-input ui-select">
                    {Object.entries(THEME_STYLE_TOKENS).map(([k, v]) => <option key={k} value={k}>{v}</option>)}
                </select>
                <div className="grid grid-cols-2 gap-2.5">
                    <select value={form.layout_style} onChange={(e) => setForm({ ...form, layout_style: e.target.value })} className="ui-input ui-select">
                        {Object.entries(LAYOUT_STYLES).map(([k, v]) => <option key={k} value={k}>{v}</option>)}
                    </select>
                    <select value={form.opening_variant} onChange={(e) => setForm({ ...form, opening_variant: e.target.value })} className="ui-input ui-select">
                        {Object.entries(OPENING_VARIANTS).map(([k, v]) => <option key={k} value={k}>{v}</option>)}
                    </select>
                    <select value={form.overlay_variant} onChange={(e) => setForm({ ...form, overlay_variant: e.target.value })} className="ui-input ui-select">
                        {Object.entries(OVERLAY_VARIANTS).map(([k, v]) => <option key={k} value={k}>{v}</option>)}
                    </select>
                    <select value={form.ribbon_variant} onChange={(e) => setForm({ ...form, ribbon_variant: e.target.value })} className="ui-input ui-select">
                        {Object.entries(RIBBON_VARIANTS).map(([k, v]) => <option key={k} value={k}>{v}</option>)}
                    </select>
                    <select value={form.slide_bg_mode} onChange={(e) => setForm({ ...form, slide_bg_mode: e.target.value })} className="ui-input ui-select">
                        {Object.entries(SLIDE_BG_MODES).map(([k, v]) => <option key={k} value={k}>{v}</option>)}
                    </select>
                    <select value={form.cover_layout} onChange={(e) => setForm({ ...form, cover_layout: e.target.value })} className="ui-input ui-select">
                        {Object.entries(COVER_LAYOUTS).map(([k, v]) => <option key={k} value={k}>{v}</option>)}
                    </select>
                    <select value={form.card_elevation} onChange={(e) => setForm({ ...form, card_elevation: e.target.value })} className="ui-input ui-select">
                        {Object.entries(CARD_ELEVATIONS).map(([k, v]) => <option key={k} value={k}>{v}</option>)}
                    </select>
                    <select value={form.animation_variant} onChange={(e) => setForm({ ...form, animation_variant: e.target.value })} className="ui-input ui-select">
                        {Object.entries(ANIMATION_VARIANTS).map(([k, v]) => <option key={k} value={k}>{v}</option>)}
                    </select>
                </div>
                <select value={form.map_style_variant} onChange={(e) => setForm({ ...form, map_style_variant: e.target.value })} className="ui-input ui-select">
                    {Object.entries(MAP_STYLE_VARIANTS).map(([k, v]) => <option key={k} value={k}>{v}</option>)}
                </select>

                <ImageCropperInput label="Foto Pratinjau Tema" defaultAspect="4:5" onCropped={(f) => setPreviewFile(f)} buttonLabel="Crop Foto Pratinjau" />
                <button type="submit" className="ui-btn ui-btn-primary ui-btn-sm w-full">Simpan Tema</button>
            </form>

            <div className="grid gap-4 sm:grid-cols-2 lg:col-span-7">
                {items.map((t) => (
                    <div key={t.id} className="ui-card flex items-center gap-3.5 p-3.5">
                        <div className="h-16 w-14 shrink-0 overflow-hidden rounded-lg bg-cream-200">
                            {t.previewUrl && <img src={t.previewUrl} alt={t.name} className="h-full w-full object-cover" />}
                        </div>
                        <div className="min-w-0 flex-1">
                            <div className="truncate text-sm font-semibold">{t.name}</div>
                            <div className="text-[11px] text-cocoa-500">{t.layoutStyle} • Kategori {themeTierLabel(t.tierLevel)}</div>
                            {(t.photoPrice > 0 || t.videoPrice > 0) && (
                                <div className="text-[11px] text-cocoa-400">Foto +{formatRupiah(t.photoPrice)} • Video +{formatRupiah(t.videoPrice)}</div>
                            )}
                            <div className="mt-1.5 flex gap-3 text-xs">
                                <a href={`/demo/${t.slug}`} target="_blank" rel="noopener noreferrer" className="text-crimson-700 underline">Demo</a>
                                <button type="button" onClick={() => remove(t.id)} className="text-red-600 underline">Hapus</button>
                            </div>
                        </div>
                    </div>
                ))}
            </div>
        </div>
    );
}

export function MusicTracksManager({
    items,
}: {
    items: Array<{
        id: number;
        title: string;
        artist: string;
        filePath: string | null;
        youtubeUrl: string | null;
        startSeconds: number;
        isActive: boolean;
    }>;
}) {
    const router = useRouter();
    const [mode, setMode] = useState<'embed' | 'file'>('embed');
    const [title, setTitle] = useState('');
    const [artist, setArtist] = useState('');
    const [youtubeUrl, setYoutubeUrl] = useState('');
    const [startSeconds, setStartSeconds] = useState('0');
    const [file, setFile] = useState<File | null>(null);
    const [saving, setSaving] = useState(false);
    const [err, setErr] = useState('');

    const submit = async (e: React.FormEvent) => {
        e.preventDefault();
        setErr('');
        if (mode === 'embed' && !youtubeUrl.trim()) {
            setErr('Masukkan tautan YouTube.');
            return;
        }
        if (mode === 'file' && !file) {
            setErr('Pilih file audio terlebih dahulu.');
            return;
        }

        setSaving(true);
        try {
            let res: Response;
            if (mode === 'embed') {
                res = await fetch('/api/admin/music-tracks', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        title,
                        artist,
                        youtubeUrl,
                        startSeconds: parseInt(startSeconds, 10) || 0,
                    }),
                });
            } else {
                const fd = new FormData();
                fd.append('title', title);
                fd.append('artist', artist);
                if (file) fd.append('audio_file', file);
                res = await fetch('/api/admin/music-tracks', { method: 'POST', body: fd });
            }
            const data = await res.json();
            if (!res.ok) {
                setErr(data.error || 'Gagal menyimpan musik.');
                return;
            }
            setTitle('');
            setArtist('');
            setYoutubeUrl('');
            setStartSeconds('0');
            setFile(null);
            router.refresh();
        } finally {
            setSaving(false);
        }
    };

    const toggle = async (id: number) => {
        await fetch('/api/admin/music-tracks', {
            method: 'PATCH',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id }),
        });
        router.refresh();
    };

    const remove = async (id: number) => {
        await fetch(`/api/admin/music-tracks?id=${id}`, { method: 'DELETE' });
        router.refresh();
    };

    return (
        <div className="grid gap-6 lg:grid-cols-12">
            <form onSubmit={submit} className="ui-card space-y-3.5 p-5 lg:col-span-4">
                <h2 className="text-sm font-semibold">Tambah Musik Latar</h2>
                <div className="grid grid-cols-2 gap-1.5 rounded-xl bg-crimson-50 p-1 dark:bg-zinc-900">
                    <button
                        type="button"
                        onClick={() => setMode('embed')}
                        className={`rounded-lg py-1.5 text-xs font-medium transition ${
                            mode === 'embed' ? 'bg-crimson-700 text-white shadow-sm' : 'text-cocoa-600 dark:text-zinc-300'
                        }`}
                    >
                        Embed URL
                    </button>
                    <button
                        type="button"
                        onClick={() => setMode('file')}
                        className={`rounded-lg py-1.5 text-xs font-medium transition ${
                            mode === 'file' ? 'bg-crimson-700 text-white shadow-sm' : 'text-cocoa-600 dark:text-zinc-300'
                        }`}
                    >
                        Unggah MP3
                    </button>
                </div>
                {err && <div className="rounded-lg bg-red-50 px-3 py-2 text-xs text-red-700">{err}</div>}
                <div>
                    <label className="ui-label">Judul Lagu</label>
                    <input value={title} onChange={(e) => setTitle(e.target.value)} required placeholder="Misal: Akad" className="ui-input mt-1" />
                </div>
                <div>
                    <label className="ui-label">Artis / Musisi</label>
                    <input value={artist} onChange={(e) => setArtist(e.target.value)} required placeholder="Misal: Payung Teduh" className="ui-input mt-1" />
                </div>
                {mode === 'embed' ? (
                    <>
                        <div>
                            <label className="ui-label">Link Embed / YouTube</label>
                            <input
                                value={youtubeUrl}
                                onChange={(e) => setYoutubeUrl(e.target.value)}
                                required
                                placeholder="https://youtu.be/..."
                                className="ui-input mt-1"
                            />
                        </div>
                        <div>
                            <label className="ui-label">Mulai di Detik ke</label>
                            <input
                                type="number"
                                min={0}
                                value={startSeconds}
                                onChange={(e) => setStartSeconds(e.target.value)}
                                className="ui-input mt-1"
                            />
                        </div>
                    </>
                ) : (
                    <div>
                        <label className="ui-label">File Audio (Maks 12 MB)</label>
                        <input type="file" accept="audio/*" required onChange={(e) => setFile(e.target.files?.[0] ?? null)} className="ui-file mt-1" />
                    </div>
                )}
                <button type="submit" disabled={saving} className="ui-btn ui-btn-primary ui-btn-sm w-full">
                    {saving ? 'Menyimpan...' : 'Simpan Musik'}
                </button>
            </form>

            <div className="ui-card divide-y divide-cream-300 lg:col-span-8 dark:divide-zinc-800">
                {items.length === 0 ? (
                    <div className="p-8 text-center text-xs text-cocoa-500">Belum ada musik tersimpan.</div>
                ) : (
                    items.map((m) => (
                        <div key={m.id} className="flex flex-wrap items-center justify-between gap-4 p-5 text-sm">
                            <div className="min-w-0 flex-1">
                                <div className="flex flex-wrap items-center gap-2">
                                    <span className="font-semibold">{m.title}</span>
                                    <span className="rounded-full bg-crimson-50 px-2 py-0.5 text-[10px] font-medium text-crimson-700 dark:bg-zinc-800 dark:text-crimson-300">
                                        {m.youtubeUrl ? `Embed (${m.startSeconds}s)` : 'Audio File'}
                                    </span>
                                    {!m.isActive && (
                                        <span className="rounded-full bg-zinc-200 px-2 py-0.5 text-[10px] font-medium text-zinc-700 dark:bg-zinc-800 dark:text-zinc-400">
                                            Nonaktif
                                        </span>
                                    )}
                                </div>
                                <div className="mt-0.5 text-xs text-cocoa-500 dark:text-zinc-400">{m.artist}</div>
                                {m.youtubeUrl && (
                                    <div className="mt-0.5 truncate text-[11px] text-cocoa-400">{m.youtubeUrl}</div>
                                )}
                            </div>
                            <div className="flex shrink-0 gap-3 text-xs">
                                <button type="button" onClick={() => toggle(m.id)} className="underline">{m.isActive ? 'Nonaktifkan' : 'Aktifkan'}</button>
                                <button type="button" onClick={() => remove(m.id)} className="text-red-600 underline">Hapus</button>
                            </div>
                        </div>
                    ))
                )}
            </div>
        </div>
    );
}

export function UsersManager({
    items,
}: {
    items: Array<{ id: number; name: string; email: string; phone: string | null; role: string; isActive: boolean }>;
}) {
    const router = useRouter();
    const [search, setSearch] = useState('');
    const [open, setOpen] = useState(false);
    const [busyId, setBusyId] = useState<number | null>(null);
    const [err, setErr] = useState('');
    const [msg, setMsg] = useState('');
    const [form, setForm] = useState({ name: '', email: '', phone: '', password: '', role: 'customer' as 'admin' | 'customer' });
    const [editId, setEditId] = useState<number | null>(null);
    const [passwordDraft, setPasswordDraft] = useState('');

    const run = async (id: number | null, action: () => Promise<void>) => {
        setBusyId(id);
        setErr('');
        setMsg('');
        try {
            await action();
        } finally {
            setBusyId(null);
        }
    };

    const createUser = async (e: React.FormEvent) => {
        e.preventDefault();
        await run(-1, async () => {
            const res = await fetch('/api/admin/users', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(form),
            });
            const data = await res.json();
            if (!res.ok) {
                setErr(data.error || 'Gagal menambah pengguna.');
                return;
            }
            setForm({ name: '', email: '', phone: '', password: '', role: 'customer' });
            setOpen(false);
            setMsg('Akun berhasil ditambahkan.');
            router.refresh();
        });
    };

    const patchUser = async (id: number, payload: Record<string, unknown>, okMessage: string) => {
        await run(id, async () => {
            const res = await fetch(`/api/admin/users/${id}`, {
                method: 'PATCH',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload),
            });
            const data = await res.json();
            if (!res.ok) {
                setErr(data.error || 'Gagal memperbarui pengguna.');
                return;
            }
            setMsg(okMessage);
            setEditId(null);
            setPasswordDraft('');
            router.refresh();
        });
    };

    const q = search.trim().toLowerCase();
    const filtered = items.filter(
        (u) => !q || u.name.toLowerCase().includes(q) || u.email.toLowerCase().includes(q) || (u.phone || '').toLowerCase().includes(q),
    );

    return (
        <div className="space-y-4">
            <div className="flex flex-wrap items-center justify-between gap-3">
                <p className="text-xs text-cocoa-500 dark:text-zinc-400">Kelola akun admin dan pelanggan.</p>
                <button type="button" onClick={() => { setOpen((v) => !v); setErr(''); setMsg(''); }} className="ui-btn ui-btn-primary ui-btn-sm">
                    {open ? 'Tutup Form' : 'Tambah Akun'}
                </button>
            </div>

            {open && (
                <form onSubmit={createUser} className="ui-card space-y-3 p-5">
                    <div>
                        <h2 className="text-sm font-semibold">Akun Baru</h2>
                        <p className="mt-1 text-xs text-cocoa-500 dark:text-zinc-400">Buat akun admin atau pelanggan. Kata sandi bisa diatur ulang kapan saja.</p>
                    </div>
                    <div className="grid gap-3 sm:grid-cols-2">
                        <input value={form.name} onChange={(e) => setForm({ ...form, name: e.target.value })} required placeholder="Nama lengkap" className="ui-input" />
                        <input type="email" value={form.email} onChange={(e) => setForm({ ...form, email: e.target.value })} required placeholder="Email" className="ui-input" />
                        <input value={form.phone} onChange={(e) => setForm({ ...form, phone: e.target.value })} placeholder="WhatsApp 08... (opsional)" className="ui-input" />
                        <select value={form.role} onChange={(e) => setForm({ ...form, role: e.target.value as 'admin' | 'customer' })} className="ui-input">
                            <option value="customer">Pelanggan</option>
                            <option value="admin">Admin</option>
                        </select>
                        <input type="password" value={form.password} onChange={(e) => setForm({ ...form, password: e.target.value })} required minLength={8} placeholder="Kata sandi awal (min. 8 karakter)" className="ui-input sm:col-span-2" />
                    </div>
                    {err && <p className="text-xs text-red-600">{err}</p>}
                    <div className="flex items-center gap-2">
                        <button type="submit" disabled={busyId === -1} className="ui-btn ui-btn-primary ui-btn-sm disabled:opacity-60">
                            {busyId === -1 ? 'Menyimpan...' : 'Simpan Akun'}
                        </button>
                        <button type="button" onClick={() => setOpen(false)} className="ui-btn ui-btn-secondary ui-btn-sm">Batal</button>
                    </div>
                </form>
            )}

            {msg && <div className="rounded-xl bg-emerald-50 px-4 py-2.5 text-xs font-medium text-emerald-800 dark:bg-emerald-950/40 dark:text-emerald-200">{msg}</div>}
            {err && !open && <div className="rounded-xl bg-red-50 px-4 py-2.5 text-xs font-medium text-red-700 dark:bg-red-950/40 dark:text-red-200">{err}</div>}

            <div className="ui-card overflow-hidden">
                <div className="flex flex-wrap items-center justify-between gap-3 border-b border-cream-300 px-5 py-4 dark:border-zinc-800">
                    <h2 className="text-sm font-semibold">Akun Pengguna ({filtered.length})</h2>
                    <input
                        value={search}
                        onChange={(e) => setSearch(e.target.value)}
                        placeholder="Cari nama, email, atau nomor..."
                        className="ui-input w-full sm:max-w-xs"
                    />
                </div>
                <div className="divide-y divide-cream-300 dark:divide-zinc-800">
                    {filtered.length === 0 ? (
                        <div className="px-5 py-8 text-center text-sm text-cocoa-500">Tidak ada pengguna yang cocok.</div>
                    ) : (
                        filtered.map((u) => (
                            <div key={u.id} className="px-5 py-4 text-sm">
                                <div className="flex flex-wrap items-start justify-between gap-3">
                                    <div>
                                        <div className="font-medium text-cocoa-900 dark:text-zinc-100">{u.name}</div>
                                        <div className="text-xs text-cocoa-500 dark:text-zinc-400">
                                            {u.email}
                                            {u.phone ? ` · ${u.phone}` : ''}
                                        </div>
                                    </div>
                                    <div className="flex flex-wrap items-center gap-2 text-xs">
                                        <span
                                            className={`rounded-full px-2.5 py-1 font-medium ${
                                                u.role === 'admin'
                                                    ? 'bg-crimson-100 text-crimson-700 dark:bg-zinc-800 dark:text-crimson-300'
                                                    : 'bg-cream-200 text-cocoa-700 dark:bg-zinc-800 dark:text-zinc-300'
                                            }`}
                                        >
                                            {u.role === 'admin' ? 'Admin' : 'Pelanggan'}
                                        </span>
                                        <span className={`rounded-full px-2.5 py-1 font-medium ${u.isActive ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-300' : 'bg-red-50 text-red-700 dark:bg-red-950/40 dark:text-red-300'}`}>
                                            {u.isActive ? 'Aktif' : 'Nonaktif'}
                                        </span>
                                    </div>
                                </div>

                                <div className="mt-3 flex flex-wrap items-center gap-2">
                                    <button
                                        type="button"
                                        disabled={busyId === u.id}
                                        onClick={() => patchUser(u.id, { action: 'toggle_active' }, u.isActive ? 'Akun dinonaktifkan.' : 'Akun diaktifkan.')}
                                        className="ui-btn ui-btn-secondary ui-btn-sm disabled:opacity-60"
                                    >
                                        {busyId === u.id ? 'Memproses...' : u.isActive ? 'Nonaktifkan' : 'Aktifkan'}
                                    </button>
                                    <button
                                        type="button"
                                        disabled={busyId === u.id}
                                        onClick={() => patchUser(u.id, { action: 'set_role', role: u.role === 'admin' ? 'customer' : 'admin' }, 'Peran pengguna diperbarui.')}
                                        className="ui-btn ui-btn-secondary ui-btn-sm disabled:opacity-60"
                                    >
                                        {u.role === 'admin' ? 'Jadikan Pelanggan' : 'Jadikan Admin'}
                                    </button>
                                    <button
                                        type="button"
                                        onClick={() => { setEditId(editId === u.id ? null : u.id); setPasswordDraft(''); setErr(''); setMsg(''); }}
                                        className="ui-btn ui-btn-secondary ui-btn-sm"
                                    >
                                        {editId === u.id ? 'Tutup' : 'Atur Ulang Sandi'}
                                    </button>
                                </div>

                                {editId === u.id && (
                                    <div className="mt-3 flex flex-col gap-2 rounded-xl border border-cream-300 bg-cream-100/60 p-3 sm:flex-row dark:border-zinc-800 dark:bg-zinc-900/50">
                                        <input
                                            type="password"
                                            value={passwordDraft}
                                            onChange={(e) => setPasswordDraft(e.target.value)}
                                            placeholder="Kata sandi baru (min. 8 karakter)"
                                            className="ui-input sm:max-w-xs"
                                        />
                                        <button
                                            type="button"
                                            disabled={busyId === u.id}
                                            onClick={() => patchUser(u.id, { action: 'reset_password', password: passwordDraft }, 'Kata sandi berhasil diperbarui.')}
                                            className="ui-btn ui-btn-primary ui-btn-sm disabled:opacity-60"
                                        >
                                            Simpan Sandi
                                        </button>
                                    </div>
                                )}
                            </div>
                        ))
                    )}
                </div>
            </div>
        </div>
    );
}

export function InvitationsManager({
    items,
}: {
    items: Array<{ id: number; title: string; slug: string; ownerName: string; status: string }>;
}) {
    const router = useRouter();
    const [search, setSearch] = useState('');
    const [statusFilter, setStatusFilter] = useState('all');
    const updateStatus = async (id: number, status: string) => {
        await fetch(`/api/admin/invitations/${id}`, {
            method: 'PATCH',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ status }),
        });
        router.refresh();
    };

    const q = search.trim().toLowerCase();
    const filtered = items.filter((inv) => {
        const matchStatus = statusFilter === 'all' || inv.status === statusFilter;
        const matchQuery = !q || inv.title.toLowerCase().includes(q) || inv.slug.toLowerCase().includes(q) || inv.ownerName.toLowerCase().includes(q);
        return matchStatus && matchQuery;
    });

    return (
        <div className="ui-card overflow-hidden">
            <div className="space-y-3 border-b border-cream-300 px-5 py-4 dark:border-zinc-800">
                <h2 className="text-sm font-semibold">Semua Undangan ({filtered.length})</h2>
                <div className="flex flex-wrap items-center justify-between gap-3">
                    <input
                        value={search}
                        onChange={(e) => setSearch(e.target.value)}
                        placeholder="Cari judul, tautan, atau pemilik..."
                        className="ui-input w-full sm:max-w-xs"
                    />
                    <div className="no-scrollbar flex gap-1.5 overflow-x-auto">
                        {[
                            { k: 'all', l: 'Semua' },
                            { k: 'active', l: 'Aktif' },
                            { k: 'draft', l: 'Draft' },
                            { k: 'pending_payment', l: 'Menunggu Bayar' },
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
            <div className="divide-y divide-cream-300 dark:divide-zinc-800">
                {filtered.length === 0 ? (
                    <div className="p-8 text-center text-xs text-cocoa-500">Belum ada undangan yang sesuai.</div>
                ) : (
                    filtered.map((inv) => (
                        <div key={inv.id} className="flex flex-wrap items-center justify-between gap-3 px-5 py-4 text-sm">
                            <div>
                                <div className="font-semibold">{inv.title}</div>
                                <div className="text-xs text-cocoa-500">/{inv.slug} | {inv.ownerName}</div>
                            </div>
                            <div className="flex items-center gap-2">
                                <a href={`/preview/${inv.id}`} target="_blank" rel="noopener noreferrer" className="text-xs text-crimson-700 underline">Pratinjau</a>
                                <select
                                    value={inv.status}
                                    onChange={(e) => updateStatus(inv.id, e.target.value)}
                                    className="ui-input ui-select w-auto py-1.5 text-xs"
                                >
                                    <option value="draft">Draft</option>
                                    <option value="pending_payment">Menunggu Bayar</option>
                                    <option value="active">Aktif</option>
                                    <option value="expired">Kedaluwarsa</option>
                                    <option value="suspended">Ditangguhkan</option>
                                </select>
                            </div>
                        </div>
                    ))
                )}
            </div>
        </div>
    );
}
