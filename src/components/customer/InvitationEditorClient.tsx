'use client';

import Link from 'next/link';
import { useRouter } from 'next/navigation';
import { useState } from 'react';
import { ImageCropperInput } from '@/components/ui/ImageCropperModal';

interface EditorSection {
    sectionKey: string;
    title: string;
    isEnabled: boolean;
    sortOrder: number;
    contentJson: Record<string, string>;
}

interface EditorProps {
    invitation: {
        id: number;
        title: string;
        slug: string;
        themeId: number;
        eventDate: string | null;
        coverUrl: string | null;
        musicTrackId: number | null;
        youtubeMusicUrl: string | null;
        youtubeMusicStartSeconds: number;
        status: string;
        maxGalleryPhotos: number | null;
    };
    sections: EditorSection[];
    events: Array<{ id: number; name: string; eventDate: string; startTime: string; endTime: string | null; venueName: string; venueAddress: string; mapUrl: string | null }>;
    galleries: Array<{ id: number; imageUrl: string; caption: string | null }>;
    gifts: Array<{ id: number; type: string; providerName: string; accountNumber: string; accountHolder: string }>;
    themes: Array<{ id: number; name: string; styleToken: string }>;
    musicTracks: Array<{ id: number; title: string; artist: string }>;
}

export function InvitationEditorClient({
    invitation,
    sections: initialSections,
    events: initialEvents,
    galleries: initialGalleries,
    gifts: initialGifts,
    themes,
    musicTracks,
}: EditorProps) {
    const router = useRouter();
    const [tab, setTab] = useState<'canvas' | 'media' | 'events' | 'gifts' | 'settings'>('canvas');
    const [title, setTitle] = useState(invitation.title);
    const [slug, setSlug] = useState(invitation.slug);
    const [themeId, setThemeId] = useState(invitation.themeId);
    const [eventDate, setEventDate] = useState(invitation.eventDate || '');
    const [coverUrl, setCoverUrl] = useState(invitation.coverUrl || '');
    const [musicTrackId, setMusicTrackId] = useState(invitation.musicTrackId ? String(invitation.musicTrackId) : '');
    const [youtubeUrl, setYoutubeUrl] = useState(invitation.youtubeMusicUrl || '');
    const [ytSeconds, setYtSeconds] = useState(String(invitation.youtubeMusicStartSeconds || 0));
    const [sections, setSections] = useState<EditorSection[]>(initialSections);
    const [events, setEvents] = useState(initialEvents);
    const [galleries, setGalleries] = useState(initialGalleries);
    const [gifts, setGifts] = useState(initialGifts);

    const [evForm, setEvForm] = useState({ name: '', eventDate: invitation.eventDate || '', startTime: '09:00', endTime: '12:00', venueName: '', venueAddress: '', mapUrl: '' });
    const [giftForm, setGiftForm] = useState({ type: 'bank', providerName: '', accountNumber: '', accountHolder: '' });
    const [galleryCaption, setGalleryCaption] = useState('');
    const [statusMsg, setStatusMsg] = useState('');
    const [errorMsg, setErrorMsg] = useState('');
    const [saving, setSaving] = useState(false);
    const [uploadingBatch, setUploadingBatch] = useState(false);

    const currentTheme = themes.find((t) => t.id === themeId) ?? themes[0];

    const updateSectionField = (sectionKey: string, field: string, value: string) => {
        setSections((prev) =>
            prev.map((s) =>
                s.sectionKey === sectionKey
                    ? { ...s, contentJson: { ...s.contentJson, [field]: value } }
                    : s,
            ),
        );
    };

    const toggleSection = (sectionKey: string) => {
        setSections((prev) =>
            prev.map((s) => (s.sectionKey === sectionKey ? { ...s, isEnabled: !s.isEnabled } : s)),
        );
    };

    const saveAll = async () => {
        setSaving(true);
        setStatusMsg('');
        setErrorMsg('');
        try {
            const res = await fetch(`/api/customer/invitations/${invitation.id}`, {
                method: 'PUT',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    title,
                    slug,
                    themeId,
                    eventDate: eventDate || null,
                    musicTrackId: musicTrackId ? Number(musicTrackId) : null,
                    youtubeMusicUrl: youtubeUrl.trim() || null,
                    youtubeMusicStartSeconds: parseInt(ytSeconds, 10) || 0,
                    sections,
                }),
            });
            const data = await res.json();
            if (!res.ok) {
                setErrorMsg(data.error || 'Gagal menyimpan perubahan.');
                return;
            }
            setStatusMsg('Perubahan tersimpan.');
            router.refresh();
        } finally {
            setSaving(false);
        }
    };

    const uploadCover = async (file: File) => {
        setErrorMsg('');
        const fd = new FormData();
        fd.append('cover_image', file);
        const res = await fetch(`/api/customer/invitations/${invitation.id}`, { method: 'PUT', body: fd });
        const data = await res.json();
        if (!res.ok) {
            setErrorMsg(data.error || 'Gagal mengunggah sampul.');
            return;
        }
        if (data.coverImagePath) {
            setCoverUrl(`/uploads/${data.coverImagePath}`);
        }
        setStatusMsg('Foto sampul diperbarui dan dikompresi otomatis.');
    };

    const uploadGallery = async (file: File) => {
        setErrorMsg('');
        const fd = new FormData();
        fd.append('kind', 'gallery');
        fd.append('photo', file);
        fd.append('caption', galleryCaption);
        const res = await fetch(`/api/customer/invitations/${invitation.id}/items`, { method: 'POST', body: fd });
        const data = await res.json();
        if (!res.ok) {
            setErrorMsg(data.error || 'Gagal menambah foto galeri.');
            return;
        }
        setGalleries((prev) => [...prev, { id: data.id, imageUrl: data.imagePath, caption: data.caption }]);
        setGalleryCaption('');
        setStatusMsg('Foto galeri ditambahkan.');
    };

    const uploadGalleryBatch = async (e: React.ChangeEvent<HTMLInputElement>) => {
        const files = Array.from(e.target.files ?? []).filter((f) => f.type.startsWith('image/'));
        e.target.value = '';
        if (files.length === 0) {
            return;
        }
        setErrorMsg('');
        setStatusMsg('');
        setUploadingBatch(true);
        try {
            const fd = new FormData();
            fd.append('kind', 'gallery');
            fd.append('caption', galleryCaption);
            for (const file of files) {
                fd.append('photos', file);
            }
            const res = await fetch(`/api/customer/invitations/${invitation.id}/items`, { method: 'POST', body: fd });
            const data = await res.json();
            if (!res.ok) {
                setErrorMsg(data.error || 'Gagal mengunggah foto.');
                return;
            }
            const added = Array.isArray(data.items)
                ? data.items.map((it: { id: number; imagePath: string; caption: string | null }) => ({
                      id: it.id,
                      imageUrl: it.imagePath,
                      caption: it.caption,
                  }))
                : [{ id: data.id, imageUrl: data.imagePath, caption: data.caption }];
            setGalleries((prev) => [...prev, ...added]);
            setGalleryCaption('');
            setStatusMsg(`${added.length} foto berhasil diunggah dan dikompresi otomatis.`);
        } finally {
            setUploadingBatch(false);
        }
    };

    const toggleSlidePhoto = (sectionKey: string, url: string) => {
        setSections((prev) =>
            prev.map((s) => {
                if (s.sectionKey !== sectionKey) {
                    return s;
                }
                const currentList = (s.contentJson?.bg_photos || '')
                    .split(',')
                    .map((x) => x.trim())
                    .filter(Boolean);
                const exists = currentList.includes(url);
                const nextList = exists ? currentList.filter((x) => x !== url) : [...currentList, url];
                return {
                    ...s,
                    contentJson: {
                        ...s.contentJson,
                        bg_mode: nextList.length > 0 ? 'custom' : 'auto',
                        bg_photos: nextList.join(','),
                    },
                };
            }),
        );
    };

    const addEvent = async (e: React.FormEvent) => {
        e.preventDefault();
        setErrorMsg('');
        const res = await fetch(`/api/customer/invitations/${invitation.id}/items`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ kind: 'event', ...evForm }),
        });
        const data = await res.json();
        if (!res.ok) {
            setErrorMsg(data.error || 'Gagal menambah jadwal.');
            return;
        }
        setEvents((prev) => [...prev, { id: data.id, ...evForm, endTime: evForm.endTime || null, mapUrl: evForm.mapUrl || null }]);
        setEvForm({ name: '', eventDate: invitation.eventDate || '', startTime: '09:00', endTime: '12:00', venueName: '', venueAddress: '', mapUrl: '' });
        setStatusMsg('Jadwal acara ditambahkan.');
    };

    const addGift = async (e: React.FormEvent) => {
        e.preventDefault();
        setErrorMsg('');
        const fd = new FormData();
        fd.append('kind', 'gift');
        fd.append('type', giftForm.type);
        fd.append('providerName', giftForm.providerName);
        fd.append('accountNumber', giftForm.accountNumber);
        fd.append('accountHolder', giftForm.accountHolder);
        const res = await fetch(`/api/customer/invitations/${invitation.id}/items`, { method: 'POST', body: fd });
        const data = await res.json();
        if (!res.ok) {
            setErrorMsg(data.error || 'Gagal menambah amplop digital.');
            return;
        }
        setGifts((prev) => [...prev, { id: data.id, ...giftForm }]);
        setGiftForm({ type: 'bank', providerName: '', accountNumber: '', accountHolder: '' });
        setStatusMsg('Rekening/hadiah ditambahkan.');
    };

    const removeItem = async (kind: 'event' | 'gallery' | 'gift', itemId: number) => {
        await fetch(`/api/customer/invitations/${invitation.id}/items?kind=${kind}&itemId=${itemId}`, { method: 'DELETE' });
        if (kind === 'event') setEvents((p) => p.filter((x) => x.id !== itemId));
        if (kind === 'gallery') setGalleries((p) => p.filter((x) => x.id !== itemId));
        if (kind === 'gift') setGifts((p) => p.filter((x) => x.id !== itemId));
    };

    const coverSec = sections.find((s) => s.sectionKey === 'cover');
    const hostsSec = sections.find((s) => s.sectionKey === 'hosts');
    const quoteSec = sections.find((s) => s.sectionKey === 'quote');
    const storySec = sections.find((s) => s.sectionKey === 'story');
    const wishesSec = sections.find((s) => s.sectionKey === 'wishes');
    const closingSec = sections.find((s) => s.sectionKey === 'closing');

    const tabOrder: Array<{ id: 'canvas' | 'media' | 'events' | 'gifts' | 'settings'; label: string }> = [
        { id: 'canvas', label: 'Kanvas' },
        { id: 'media', label: 'Foto & Musik' },
        { id: 'events', label: 'Jadwal' },
        { id: 'gifts', label: 'Hadiah' },
        { id: 'settings', label: 'Tema & Blok' },
    ];
    const currentTabIdx = tabOrder.findIndex((t) => t.id === tab);
    const nextTab = currentTabIdx >= 0 && currentTabIdx < tabOrder.length - 1 ? tabOrder[currentTabIdx + 1] : null;

    const handleNextStep = async () => {
        if (tab === 'canvas' || tab === 'media' || tab === 'settings') {
            await saveAll();
        }
        if (nextTab) {
            setTab(nextTab.id);
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    };

    return (
        <div className="space-y-5 pb-28">
            <div className="ui-card flex flex-wrap items-center justify-between gap-3 p-4">
                <div className="no-scrollbar flex w-full gap-1.5 overflow-x-auto pb-0.5 sm:w-auto sm:flex-wrap sm:overflow-visible">
                    {tabOrder.map((t, idx) => (
                        <button
                            key={t.id}
                            type="button"
                            onClick={() => setTab(t.id)}
                            className={`shrink-0 rounded-lg px-3 py-1.5 text-xs font-medium transition ${
                                tab === t.id
                                    ? 'bg-crimson-700 text-white'
                                    : 'bg-crimson-50 text-cocoa-700 dark:bg-zinc-800 dark:text-zinc-300'
                            }`}
                        >
                            {idx + 1}. {t.label}
                        </button>
                    ))}
                </div>

                <div className="flex items-center gap-2">
                    <Link href={`/invitations/${invitation.id}/guests`} className="ui-btn ui-btn-secondary ui-btn-sm">
                        Tamu &amp; QR
                    </Link>
                </div>
            </div>

            {statusMsg && <div className="rounded-xl bg-emerald-50 px-4 py-3 text-xs font-medium text-emerald-800">{statusMsg}</div>}
            {errorMsg && <div className="rounded-xl bg-red-50 px-4 py-3 text-xs font-medium text-red-800">{errorMsg}</div>}

            {tab === 'canvas' && (
                <div className="grid gap-6 lg:grid-cols-12">
                    <div className="lg:col-span-5">
                        <div className="mb-3 text-xs text-cocoa-500 dark:text-zinc-400">
                            1. Ketuk teks langsung di layar HP untuk ubah. 2. Klik Simpan di atas.
                        </div>
                        <div className={`${currentTheme?.styleToken || 'theme-crimson-ribbon'} mx-auto max-w-[380px] overflow-hidden rounded-[2rem] border-4 border-cocoa-900 shadow-2xl`}>
                            <div className="inv-canvas max-h-[75vh] space-y-5 overflow-y-auto p-5">
                                <div className="inv-surface overflow-hidden rounded-2xl text-center shadow-md">
                                    {coverUrl && <img src={coverUrl} alt="Sampul" className="h-44 w-full object-cover" />}
                                    <div className="space-y-2 p-4">
                                        <input
                                            value={coverSec?.contentJson?.heading ?? title}
                                            onChange={(e) => {
                                                setTitle(e.target.value);
                                                updateSectionField('cover', 'heading', e.target.value);
                                            }}
                                            className="w-full bg-transparent text-center text-2xl font-semibold outline-none focus:ring-2 focus:ring-crimson-500/40 rounded-lg"
                                        />
                                        <input
                                            value={coverSec?.contentJson?.subheading ?? ''}
                                            onChange={(e) => updateSectionField('cover', 'subheading', e.target.value)}
                                            placeholder="Tanggal atau subjudul"
                                            className="inv-muted w-full bg-transparent text-center text-xs outline-none focus:ring-2 focus:ring-crimson-500/40 rounded-lg"
                                        />
                                        <textarea
                                            value={coverSec?.contentJson?.body ?? ''}
                                            onChange={(e) => updateSectionField('cover', 'body', e.target.value)}
                                            rows={2}
                                            placeholder="Kalimat pembuka sampul"
                                            className="inv-muted w-full resize-none bg-transparent text-center text-xs outline-none focus:ring-2 focus:ring-crimson-500/40 rounded-lg"
                                        />
                                    </div>
                                </div>

                                {quoteSec && (
                                    <div className="inv-surface space-y-2 rounded-2xl p-4 text-center shadow-sm">
                                        <div className="inv-accent-text text-[11px] font-semibold">Kutipan</div>
                                        <textarea
                                            value={quoteSec.contentJson?.body ?? ''}
                                            onChange={(e) => updateSectionField('quote', 'body', e.target.value)}
                                            rows={3}
                                            placeholder="Tulis kutipan atau doa..."
                                            className="inv-muted w-full resize-none bg-transparent text-center text-xs outline-none focus:ring-2 focus:ring-crimson-500/40 rounded-lg"
                                        />
                                        <input
                                            value={quoteSec.contentJson?.subheading ?? ''}
                                            onChange={(e) => updateSectionField('quote', 'subheading', e.target.value)}
                                            placeholder="Sumber kutipan"
                                            className="inv-accent-text w-full bg-transparent text-center text-xs font-medium outline-none"
                                        />
                                    </div>
                                )}

                                {hostsSec && (
                                    <div className="inv-surface space-y-2.5 rounded-2xl p-4 text-center shadow-sm">
                                        <div className="inv-accent-text text-[11px] font-semibold">{hostsSec.title}</div>
                                        <input
                                            value={hostsSec.contentJson?.primary_name ?? ''}
                                            onChange={(e) => updateSectionField('hosts', 'primary_name', e.target.value)}
                                            placeholder="Nama Pertama"
                                            className="w-full bg-transparent text-center text-lg font-semibold outline-none"
                                        />
                                        <input
                                            value={hostsSec.contentJson?.primary_detail ?? ''}
                                            onChange={(e) => updateSectionField('hosts', 'primary_detail', e.target.value)}
                                            placeholder="Putra/Putri dari..."
                                            className="inv-muted w-full bg-transparent text-center text-xs outline-none"
                                        />
                                        <div className="inv-accent-text text-sm font-semibold">&amp;</div>
                                        <input
                                            value={hostsSec.contentJson?.secondary_name ?? ''}
                                            onChange={(e) => updateSectionField('hosts', 'secondary_name', e.target.value)}
                                            placeholder="Nama Kedua (kosongkan jika 1 orang)"
                                            className="w-full bg-transparent text-center text-lg font-semibold outline-none"
                                        />
                                        <input
                                            value={hostsSec.contentJson?.secondary_detail ?? ''}
                                            onChange={(e) => updateSectionField('hosts', 'secondary_detail', e.target.value)}
                                            placeholder="Putri/Putra dari..."
                                            className="inv-muted w-full bg-transparent text-center text-xs outline-none"
                                        />
                                    </div>
                                )}

                                {storySec && (
                                    <div className="inv-surface space-y-2 rounded-2xl p-4 shadow-sm">
                                        <div className="inv-accent-text text-[11px] font-semibold">Cerita</div>
                                        <input
                                            value={storySec.contentJson?.heading ?? ''}
                                            onChange={(e) => updateSectionField('story', 'heading', e.target.value)}
                                            placeholder="Judul cerita"
                                            className="w-full bg-transparent text-base font-semibold outline-none"
                                        />
                                        <textarea
                                            value={storySec.contentJson?.body ?? ''}
                                            onChange={(e) => updateSectionField('story', 'body', e.target.value)}
                                            rows={3}
                                            placeholder="Tulis cerita singkat..."
                                            className="inv-muted w-full resize-none bg-transparent text-xs outline-none"
                                        />
                                    </div>
                                )}

                                {wishesSec && (
                                    <div className="inv-surface space-y-2 rounded-2xl p-4 text-center shadow-sm">
                                        <div className="inv-accent-text text-[11px] font-semibold">Bagian Ucapan</div>
                                        <input
                                            value={wishesSec.contentJson?.heading ?? ''}
                                            onChange={(e) => updateSectionField('wishes', 'heading', e.target.value)}
                                            placeholder="Judul bagian ucapan & doa"
                                            className="w-full bg-transparent text-center text-base font-semibold outline-none"
                                        />
                                    </div>
                                )}

                                {closingSec && (
                                    <div className="inv-surface space-y-2 rounded-2xl p-4 text-center shadow-sm">
                                        <input
                                            value={closingSec.contentJson?.heading ?? ''}
                                            onChange={(e) => updateSectionField('closing', 'heading', e.target.value)}
                                            placeholder="Terima Kasih"
                                            className="w-full bg-transparent text-center text-lg font-semibold outline-none"
                                        />
                                        <textarea
                                            value={closingSec.contentJson?.body ?? ''}
                                            onChange={(e) => updateSectionField('closing', 'body', e.target.value)}
                                            rows={2}
                                            placeholder="Kalimat penutup..."
                                            className="inv-muted w-full resize-none bg-transparent text-center text-xs outline-none"
                                        />
                                    </div>
                                )}
                            </div>
                        </div>
                    </div>

                    <div className="space-y-4 lg:col-span-7">
                        <div className="ui-card space-y-4 p-5">
                            <h2 className="text-sm font-semibold">Info Utama</h2>
                            <div className="grid gap-4 sm:grid-cols-2">
                                <div>
                                    <label className="ui-label">Judul Undangan</label>
                                    <input value={title} onChange={(e) => setTitle(e.target.value)} className="ui-input mt-1.5" />
                                </div>
                                <div>
                                    <label className="ui-label">Tautan (Slug)</label>
                                    <input value={slug} onChange={(e) => setSlug(e.target.value)} className="ui-input mt-1.5" />
                                </div>
                                <div>
                                    <label className="ui-label">Tanggal Acara</label>
                                    <input type="date" value={eventDate} onChange={(e) => setEventDate(e.target.value)} className="ui-input mt-1.5" />
                                </div>
                                <div>
                                    <label className="ui-label">Tema Aktif</label>
                                    <select value={themeId} onChange={(e) => setThemeId(Number(e.target.value))} className="ui-input ui-select mt-1.5">
                                        {themes.map((t) => (
                                            <option key={t.id} value={t.id}>{t.name}</option>
                                        ))}
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            )}

            {tab === 'media' && (() => {
                const allPhotoOptions = [
                    ...(coverUrl ? [{ url: coverUrl, label: 'Sampul' }] : []),
                    ...galleries.map((g, gIdx) => ({ url: g.imageUrl, label: g.caption || `Foto ${gIdx + 1}` })),
                ];
                const editableSlides = sections.filter((s) => s.sectionKey !== 'cover');
                return (
                    <div className="space-y-6">
                        <div className="grid gap-6 lg:grid-cols-2">
                            <div className="ui-card space-y-4 p-5">
                                <div className="flex items-center justify-between gap-2">
                                    <h2 className="text-sm font-semibold">Foto Sampul &amp; Galeri (Auto-Kompresi)</h2>
                                    <span className="rounded-full bg-crimson-50 px-2.5 py-1 text-[11px] font-semibold text-crimson-700 tabular-nums dark:bg-zinc-800 dark:text-crimson-300">
                                        {galleries.length}{invitation.maxGalleryPhotos ? ` / ${invitation.maxGalleryPhotos}` : ''} foto
                                    </span>
                                </div>
                                <ImageCropperInput label="Ganti Foto Sampul" defaultAspect="9:16" onCropped={uploadCover} buttonLabel="Crop & Unggah Sampul" />

                                <div className="space-y-3 border-t border-cream-300 pt-4 dark:border-zinc-800">
                                    <div>
                                        <label className="ui-label">Keterangan Foto Galeri (opsional)</label>
                                        <input value={galleryCaption} onChange={(e) => setGalleryCaption(e.target.value)} placeholder="Misal: Foto Prewedding" className="ui-input mt-1.5" />
                                    </div>
                                    <div className="flex flex-wrap items-center gap-2.5">
                                        <ImageCropperInput label="Tambah 1 Foto (Dengan Crop)" defaultAspect="4:5" onCropped={uploadGallery} buttonLabel="Crop & Tambah 1 Foto" />
                                    </div>
                                    <div className="rounded-xl border border-dashed border-cream-300 bg-[#fdf7f8] p-3.5 dark:border-zinc-700 dark:bg-[#1a1a20]">
                                        <div className="text-xs font-semibold text-cocoa-900 dark:text-zinc-100">Unggah Banyak Foto Sekaligus</div>
                                        <p className="mt-0.5 text-[11px] text-cocoa-500 dark:text-zinc-400">
                                            Pilih 2–10 foto langsung dari HP, otomatis dikompresi biar ringan dan dipakai buat slideshow halaman.
                                        </p>
                                        <label className="ui-btn ui-btn-primary ui-btn-sm mt-2.5 inline-flex cursor-pointer">
                                            <span>{uploadingBatch ? 'Mengunggah & Mengompresi...' : 'Pilih Banyak Foto'}</span>
                                            <input type="file" accept="image/*" multiple onChange={uploadGalleryBatch} disabled={uploadingBatch} className="hidden" />
                                        </label>
                                    </div>
                                </div>

                                <div className="grid grid-cols-3 gap-2.5 pt-2 sm:grid-cols-4">
                                    {galleries.map((g, gIdx) => (
                                        <div key={g.id} className="relative overflow-hidden rounded-xl">
                                            <img src={g.imageUrl} alt={g.caption || `Galeri ${gIdx + 1}`} className="aspect-[4/5] w-full object-cover" />
                                            <span className="absolute bottom-1.5 left-1.5 rounded bg-black/65 px-1.5 py-0.5 text-[10px] font-semibold text-white">
                                                #{gIdx + 1}
                                            </span>
                                            <button
                                                type="button"
                                                onClick={() => removeItem('gallery', g.id)}
                                                className="absolute top-1.5 right-1.5 rounded-full bg-black/70 px-2 py-0.5 text-[10px] text-white"
                                            >
                                                Hapus
                                            </button>
                                        </div>
                                    ))}
                                </div>
                            </div>

                            <div className="ui-card space-y-4 p-5">
                                <h2 className="text-sm font-semibold">Musik Latar (YouTube Audio Saja / Koleksi)</h2>
                                <div>
                                    <label className="ui-label">Tautan YouTube (Hanya Audio)</label>
                                    <input value={youtubeUrl} onChange={(e) => setYoutubeUrl(e.target.value)} placeholder="https://youtu.be/..." className="ui-input mt-1.5" />
                                </div>
                                <div>
                                    <label className="ui-label">Mulai di Detik ke</label>
                                    <input type="number" min={0} value={ytSeconds} onChange={(e) => setYtSeconds(e.target.value)} className="ui-input mt-1.5" />
                                </div>
                                <div>
                                    <label className="ui-label">Atau Pilih Koleksi Musik Admin</label>
                                    <select value={musicTrackId} onChange={(e) => setMusicTrackId(e.target.value)} className="ui-input ui-select mt-1.5">
                                        <option value="">Tanpa musik koleksi</option>
                                        {musicTracks.map((tr) => (
                                            <option key={tr.id} value={tr.id}>{tr.title} ({tr.artist})</option>
                                        ))}
                                    </select>
                                </div>
                                <button type="button" onClick={saveAll} disabled={saving} className="ui-btn ui-btn-primary ui-btn-sm">
                                    Simpan Musik &amp; Foto Halaman
                                </button>
                            </div>
                        </div>

                        <div className="ui-card space-y-4 p-5">
                            <div className="flex flex-wrap items-center justify-between gap-2">
                                <div>
                                    <h2 className="text-sm font-semibold">Atur Foto &amp; Slideshow Tiap Halaman (Slide 2, 3, 4...)</h2>
                                    <p className="mt-0.5 text-xs text-cocoa-500 dark:text-zinc-400">
                                        Pilih 1 foto atau beberapa foto sekaligus di tiap halaman supaya berganti otomatis dengan animasi halus.
                                    </p>
                                </div>
                                <button type="button" onClick={saveAll} disabled={saving} className="ui-btn ui-btn-primary ui-btn-sm">
                                    {saving ? 'Menyimpan...' : 'Simpan Pengaturan Foto'}
                                </button>
                            </div>

                            {allPhotoOptions.length === 0 ? (
                                <div className="rounded-xl bg-crimson-50/70 px-4 py-3 text-xs text-cocoa-600 dark:bg-zinc-900 dark:text-zinc-400">
                                    Unggah foto sampul atau galeri di atas terlebih dahulu untuk memilih foto per halaman.
                                </div>
                            ) : (
                                <div className="grid gap-4 md:grid-cols-2">
                                    {editableSlides.map((sec, sIdx) => {
                                        const mode = sec.contentJson?.bg_mode || 'auto';
                                        const transition = sec.contentJson?.bg_transition || 'auto';
                                        const selectedList = (sec.contentJson?.bg_photos || '')
                                            .split(',')
                                            .map((x) => x.trim())
                                            .filter(Boolean);
                                        return (
                                            <div key={sec.sectionKey} className="space-y-3 rounded-2xl border border-cream-300 p-4 dark:border-zinc-800">
                                                <div className="flex items-center justify-between gap-2">
                                                    <div>
                                                        <div className="text-[10px] font-semibold uppercase tracking-wider text-crimson-700 dark:text-crimson-400">
                                                            Halaman {sIdx + 2}
                                                        </div>
                                                        <div className="text-sm font-semibold">{sec.title}</div>
                                                    </div>
                                                    <select
                                                        value={transition}
                                                        onChange={(e) => updateSectionField(sec.sectionKey, 'bg_transition', e.target.value)}
                                                        aria-label={`Animasi halaman ${sec.title}`}
                                                        className="ui-input ui-select w-auto py-1.5 text-xs"
                                                    >
                                                        <option value="auto">Transisi Otomatis</option>
                                                        <option value="zoom">Zoom Sinema</option>
                                                        <option value="fade">Fade Halus</option>
                                                        <option value="pan_left">Geser Kiri</option>
                                                        <option value="pan_right">Geser Kanan</option>
                                                    </select>
                                                </div>

                                                <div className="flex flex-wrap gap-1.5">
                                                    {[
                                                        { id: 'auto', label: 'Slideshow Otomatis' },
                                                        { id: 'custom', label: `Pilih Sendiri (${selectedList.length})` },
                                                        { id: 'none', label: 'Tanpa Foto' },
                                                    ].map((opt) => (
                                                        <button
                                                            key={opt.id}
                                                            type="button"
                                                            onClick={() => updateSectionField(sec.sectionKey, 'bg_mode', opt.id)}
                                                            className={`rounded-full px-2.5 py-1 text-[11px] font-medium transition ${
                                                                mode === opt.id
                                                                    ? 'bg-crimson-700 text-white'
                                                                    : 'bg-crimson-50 text-cocoa-700 dark:bg-zinc-800 dark:text-zinc-300'
                                                            }`}
                                                        >
                                                            {opt.label}
                                                        </button>
                                                    ))}
                                                </div>

                                                {mode !== 'none' && (
                                                    <div>
                                                        <div className="mb-1.5 text-[11px] text-cocoa-500 dark:text-zinc-400">
                                                            Ketuk foto untuk memakai di halaman ini (bisa pilih lebih dari 1 untuk slideshow):
                                                        </div>
                                                        <div className="flex gap-2 overflow-x-auto pb-1">
                                                            {allPhotoOptions.map((photo) => {
                                                                const pickedIdx = selectedList.indexOf(photo.url);
                                                                const isPicked = mode === 'custom' && pickedIdx >= 0;
                                                                return (
                                                                    <button
                                                                        key={photo.url}
                                                                        type="button"
                                                                        onClick={() => toggleSlidePhoto(sec.sectionKey, photo.url)}
                                                                        className={`relative h-16 w-14 shrink-0 overflow-hidden rounded-lg border-2 transition ${
                                                                            isPicked
                                                                                ? 'border-crimson-700 ring-2 ring-crimson-500/40'
                                                                                : 'border-transparent opacity-80 hover:opacity-100'
                                                                        }`}
                                                                    >
                                                                        <img src={photo.url} alt={photo.label} className="h-full w-full object-cover" />
                                                                        {isPicked && (
                                                                            <span className="absolute top-0.5 right-0.5 flex h-4 w-4 items-center justify-center rounded-full bg-crimson-700 text-[9px] font-bold text-white">
                                                                                {pickedIdx + 1}
                                                                            </span>
                                                                        )}
                                                                    </button>
                                                                );
                                                            })}
                                                        </div>
                                                    </div>
                                                )}

                                                {sec.sectionKey === 'hosts' && (
                                                    <div className="grid grid-cols-2 gap-2.5 border-t border-cream-300 pt-3 dark:border-zinc-800">
                                                        <div>
                                                            <label className="text-[11px] font-medium text-cocoa-600 dark:text-zinc-400">Foto Mempelai 1</label>
                                                            <select
                                                                value={sec.contentJson?.primary_photo || ''}
                                                                onChange={(e) => updateSectionField('hosts', 'primary_photo', e.target.value)}
                                                                className="ui-input ui-select mt-1 py-1.5 text-xs"
                                                            >
                                                                <option value="">Otomatis</option>
                                                                {allPhotoOptions.map((p) => (
                                                                    <option key={`p1-${p.url}`} value={p.url}>{p.label}</option>
                                                                ))}
                                                            </select>
                                                        </div>
                                                        <div>
                                                            <label className="text-[11px] font-medium text-cocoa-600 dark:text-zinc-400">Foto Mempelai 2</label>
                                                            <select
                                                                value={sec.contentJson?.secondary_photo || ''}
                                                                onChange={(e) => updateSectionField('hosts', 'secondary_photo', e.target.value)}
                                                                className="ui-input ui-select mt-1 py-1.5 text-xs"
                                                            >
                                                                <option value="">Otomatis</option>
                                                                {allPhotoOptions.map((p) => (
                                                                    <option key={`p2-${p.url}`} value={p.url}>{p.label}</option>
                                                                ))}
                                                            </select>
                                                        </div>
                                                    </div>
                                                )}
                                            </div>
                                        );
                                    })}
                                </div>
                            )}
                        </div>
                    </div>
                );
            })()}

            {tab === 'events' && (
                <div className="grid gap-6 lg:grid-cols-12">
                    <form onSubmit={addEvent} className="ui-card space-y-3 p-5 lg:col-span-5">
                        <h2 className="text-sm font-semibold">Tambah Jadwal Acara</h2>
                        <input value={evForm.name} onChange={(e) => setEvForm({ ...evForm, name: e.target.value })} required placeholder="Nama Sesi (mis. Akad Nikah)" className="ui-input" />
                        <input type="date" value={evForm.eventDate} onChange={(e) => setEvForm({ ...evForm, eventDate: e.target.value })} required className="ui-input" />
                        <div className="grid grid-cols-2 gap-2.5">
                            <input type="time" value={evForm.startTime} onChange={(e) => setEvForm({ ...evForm, startTime: e.target.value })} required className="ui-input" />
                            <input type="time" value={evForm.endTime} onChange={(e) => setEvForm({ ...evForm, endTime: e.target.value })} className="ui-input" />
                        </div>
                        <input value={evForm.venueName} onChange={(e) => setEvForm({ ...evForm, venueName: e.target.value })} required placeholder="Nama Tempat / Gedung" className="ui-input" />
                        <textarea value={evForm.venueAddress} onChange={(e) => setEvForm({ ...evForm, venueAddress: e.target.value })} required rows={2} placeholder="Alamat Lengkap" className="ui-input" />
                        <input value={evForm.mapUrl} onChange={(e) => setEvForm({ ...evForm, mapUrl: e.target.value })} placeholder="Link Google Maps (dengan koordinat @lat,lng)" className="ui-input" />
                        <button type="submit" className="ui-btn ui-btn-primary ui-btn-sm w-full">Tambah Jadwal</button>
                    </form>

                    <div className="ui-card space-y-3 p-5 lg:col-span-7">
                        <h2 className="text-sm font-semibold">Daftar Jadwal ({events.length})</h2>
                        {events.length === 0 ? (
                            <p className="text-xs text-cocoa-500">Belum ada jadwal acara.</p>
                        ) : (
                            events.map((ev) => (
                                <div key={ev.id} className="flex items-start justify-between gap-3 rounded-xl border border-cream-300 p-4 text-xs dark:border-zinc-800">
                                    <div>
                                        <div className="font-semibold">{ev.name}</div>
                                        <div className="text-cocoa-500 dark:text-zinc-400">{ev.eventDate} | {ev.startTime}{ev.endTime ? ` - ${ev.endTime}` : ''}</div>
                                        <div className="mt-1">{ev.venueName}</div>
                                    </div>
                                    <button type="button" onClick={() => removeItem('event', ev.id)} className="text-red-600 underline">Hapus</button>
                                </div>
                            ))
                        )}
                    </div>
                </div>
            )}

            {tab === 'gifts' && (
                <div className="grid gap-6 lg:grid-cols-12">
                    <form onSubmit={addGift} className="ui-card space-y-3 p-5 lg:col-span-5">
                        <h2 className="text-sm font-semibold">Tambah Rekening / Hadiah</h2>
                        <select value={giftForm.type} onChange={(e) => setGiftForm({ ...giftForm, type: e.target.value })} className="ui-input ui-select">
                            <option value="bank">Transfer Bank</option>
                            <option value="ewallet">E-Wallet</option>
                            <option value="qris">QRIS</option>
                            <option value="address">Alamat Kirim Kado</option>
                        </select>
                        <input value={giftForm.providerName} onChange={(e) => setGiftForm({ ...giftForm, providerName: e.target.value })} required placeholder="Bank BCA / GoPay / Rumah" className="ui-input" />
                        <input value={giftForm.accountNumber} onChange={(e) => setGiftForm({ ...giftForm, accountNumber: e.target.value })} required placeholder="Nomor Rekening atau Alamat" className="ui-input" />
                        <input value={giftForm.accountHolder} onChange={(e) => setGiftForm({ ...giftForm, accountHolder: e.target.value })} required placeholder="Atas Nama" className="ui-input" />
                        <button type="submit" className="ui-btn ui-btn-primary ui-btn-sm w-full">Tambah</button>
                    </form>

                    <div className="ui-card space-y-3 p-5 lg:col-span-7">
                        <h2 className="text-sm font-semibold">Daftar Tanda Kasih ({gifts.length})</h2>
                        {gifts.map((g) => (
                            <div key={g.id} className="flex items-center justify-between gap-3 rounded-xl border border-cream-300 p-4 text-xs dark:border-zinc-800">
                                <div>
                                    <div className="font-semibold">{g.providerName} ({g.type})</div>
                                    <div className="tabular-nums">{g.accountNumber}</div>
                                    <div className="text-cocoa-500">a.n. {g.accountHolder}</div>
                                </div>
                                <button type="button" onClick={() => removeItem('gift', g.id)} className="text-red-600 underline">Hapus</button>
                            </div>
                        ))}
                    </div>
                </div>
            )}

            {tab === 'settings' && (
                <div className="ui-card max-w-xl space-y-3 p-5">
                    <h2 className="text-sm font-semibold">Aktifkan / Sembunyikan Bagian Undangan</h2>
                    {sections.map((s) => (
                        <label key={s.sectionKey} className="flex items-center justify-between rounded-xl border border-cream-300 px-4 py-3 text-sm dark:border-zinc-800">
                            <span>{s.title}</span>
                            <input type="checkbox" checked={s.isEnabled} onChange={() => toggleSection(s.sectionKey)} />
                        </label>
                    ))}
                    <button type="button" onClick={saveAll} disabled={saving} className="ui-btn ui-btn-primary ui-btn-sm">
                        Simpan Susunan
                    </button>
                </div>
            )}

            <div className="safe-pb fixed inset-x-0 bottom-0 z-40 border-t border-cream-300 bg-white px-4 py-3 shadow-2xl lg:left-[232px] lg:px-8 dark:border-zinc-800 dark:bg-[#141418]">
                <div className="flex items-center justify-between gap-2.5">
                    <button type="button" onClick={saveAll} disabled={saving} className="ui-btn ui-btn-secondary ui-btn-sm">
                        {saving ? 'Menyimpan...' : 'Simpan'}
                    </button>
                    <div className="flex items-center gap-2">
                        <a href={`/preview/${invitation.id}`} target="_blank" rel="noopener noreferrer" className="ui-btn ui-btn-secondary ui-btn-sm">
                            Pratinjau
                        </a>
                        {nextTab ? (
                            <button type="button" onClick={handleNextStep} disabled={saving} className="ui-btn ui-btn-primary ui-btn-sm">
                                Lanjut: {nextTab.label} →
                            </button>
                        ) : invitation.status !== 'active' ? (
                            <Link href={`/orders/create/${invitation.id}`} className="ui-btn ui-btn-primary ui-btn-sm">
                                Aktifkan Undangan →
                            </Link>
                        ) : (
                            <Link href={`/invitations/${invitation.id}/guests`} className="ui-btn ui-btn-primary ui-btn-sm">
                                Kelola Tamu →
                            </Link>
                        )}
                    </div>
                </div>
            </div>
        </div>
    );
}
