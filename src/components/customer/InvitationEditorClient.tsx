'use client';

import Link from 'next/link';
import { useRouter } from 'next/navigation';
import { useRef, useState } from 'react';
import {
    CalendarPlus,
    Camera,
    Check,
    Eye,
    EyeOff,
    Gift,
    ImagePlus,
    Layers,
    MapPin,
    Music,
    Palette,
    Plus,
    Save,
    Trash2,
    Users,
    X,
} from 'lucide-react';
import { ImageCropperInput } from '@/components/ui/ImageCropperModal';
import { SlidePhotoBackdrop, type SlideTransitionMode } from '@/components/invitation/SlidePhotoBackdrop';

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
    events: Array<{
        id: number;
        name: string;
        eventDate: string;
        startTime: string;
        endTime: string | null;
        venueName: string;
        venueAddress: string;
        mapUrl: string | null;
    }>;
    galleries: Array<{ id: number; imageUrl: string; caption: string | null }>;
    gifts: Array<{
        id: number;
        type: string;
        providerName: string;
        accountNumber: string;
        accountHolder: string;
    }>;
    themes: Array<{ id: number; name: string; styleToken: string }>;
    musicTracks: Array<{ id: number; title: string; artist: string }>;
}

type ModalSheet = null | 'themeInfo' | 'music' | 'addEvent' | 'addGift' | 'hostPhoto1' | 'hostPhoto2';

const TRANSITION_LABELS: Record<string, string> = {
    auto: 'Otomatis',
    zoom: 'Zoom Halus',
    fade: 'Fade Halus',
    pan_left: 'Geser Kiri',
    pan_right: 'Geser Kanan',
};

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

    const [activeSlideKey, setActiveSlideKey] = useState(initialSections[0]?.sectionKey || 'cover');
    const [photoSheetKey, setPhotoSheetKey] = useState<string | null>(null);
    const [openSheet, setOpenSheet] = useState<ModalSheet>(null);

    const [evForm, setEvForm] = useState({
        name: '',
        eventDate: invitation.eventDate || '',
        startTime: '09:00',
        endTime: '12:00',
        venueName: '',
        venueAddress: '',
        mapUrl: '',
    });
    const [giftForm, setGiftForm] = useState({
        type: 'bank',
        providerName: '',
        accountNumber: '',
        accountHolder: '',
    });
    const [galleryCaption, setGalleryCaption] = useState('');
    const [statusMsg, setStatusMsg] = useState('');
    const [errorMsg, setErrorMsg] = useState('');
    const [saving, setSaving] = useState(false);
    const [uploadingBatch, setUploadingBatch] = useState(false);

    const slideRefs = useRef<Record<string, HTMLDivElement | null>>({});

    const currentTheme = themes.find((t) => t.id === themeId) ?? themes[0];
    const allPhotoOptions = [
        ...(coverUrl ? [{ url: coverUrl, label: 'Foto Sampul' }] : []),
        ...galleries.map((g, idx) => ({ url: g.imageUrl, label: g.caption || `Galeri #${idx + 1}` })),
    ];

    const jumpToSlide = (key: string) => {
        setActiveSlideKey(key);
        const el = slideRefs.current[key];
        if (el) {
            el.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    };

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
        if (sectionKey === 'cover') return;
        setSections((prev) =>
            prev.map((s) => (s.sectionKey === sectionKey ? { ...s, isEnabled: !s.isEnabled } : s)),
        );
    };

    const toggleSlidePhoto = (sectionKey: string, url: string) => {
        setSections((prev) =>
            prev.map((s) => {
                if (s.sectionKey !== sectionKey) return s;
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
            setStatusMsg('Semua perubahan tersimpan.');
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
        setStatusMsg('Foto sampul diperbarui.');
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
        setStatusMsg('Foto ditambahkan ke galeri.');
    };

    const uploadGalleryBatch = async (e: React.ChangeEvent<HTMLInputElement>) => {
        const files = Array.from(e.target.files ?? []).filter((f) => f.type.startsWith('image/'));
        e.target.value = '';
        if (files.length === 0) return;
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
            setStatusMsg(`${added.length} foto ditambahkan dan dikompresi otomatis.`);
        } finally {
            setUploadingBatch(false);
        }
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
        setOpenSheet(null);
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
            setErrorMsg(data.error || 'Gagal menambah tanda kasih.');
            return;
        }
        setGifts((prev) => [...prev, { id: data.id, ...giftForm }]);
        setGiftForm({ type: 'bank', providerName: '', accountNumber: '', accountHolder: '' });
        setOpenSheet(null);
        setStatusMsg('Rekening/hadiah ditambahkan.');
    };

    const removeItem = async (kind: 'event' | 'gallery' | 'gift', itemId: number) => {
        await fetch(`/api/customer/invitations/${invitation.id}/items?kind=${kind}&itemId=${itemId}`, { method: 'DELETE' });
        if (kind === 'event') setEvents((p) => p.filter((x) => x.id !== itemId));
        if (kind === 'gallery') setGalleries((p) => p.filter((x) => x.id !== itemId));
        if (kind === 'gift') setGifts((p) => p.filter((x) => x.id !== itemId));
    };

    const resolveEditorBackdrop = (sec: EditorSection, sIdx: number): { photos: string[]; transition: SlideTransitionMode } => {
        const mode = sec.contentJson?.bg_mode || 'auto';
        const transitions: SlideTransitionMode[] = ['zoom', 'pan_left', 'fade', 'pan_right'];
        const chosen = sec.contentJson?.bg_transition;
        const transition: SlideTransitionMode =
            chosen === 'fade' || chosen === 'zoom' || chosen === 'pan_left' || chosen === 'pan_right'
                ? chosen
                : transitions[sIdx % transitions.length];

        if (mode === 'none') return { photos: [], transition };
        if (mode === 'custom' && sec.contentJson?.bg_photos) {
            const custom = sec.contentJson.bg_photos.split(',').map((u) => u.trim()).filter(Boolean);
            if (custom.length > 0) return { photos: custom, transition };
        }
        const pool = allPhotoOptions.map((p) => p.url);
        if (pool.length === 0) return { photos: [], transition };
        const base = pool.length > 2 ? pool.slice(1) : pool;
        const start = sIdx % base.length;
        const picked: string[] = [];
        for (let i = 0; i < Math.min(3, base.length); i++) {
            picked.push(base[(start + i) % base.length]);
        }
        return { photos: picked, transition };
    };

    const activePhotoSec = photoSheetKey ? sections.find((s) => s.sectionKey === photoSheetKey) ?? null : null;
    const hostsSec = sections.find((s) => s.sectionKey === 'hosts');

    return (
        <div className="space-y-4 pb-24">
            <div className="sticky top-14 z-20 -mx-4 border-b border-cream-300 bg-white px-4 py-2.5 lg:top-16 lg:-mx-8 lg:px-8 dark:border-zinc-800 dark:bg-[#141418]">
                <div className="flex items-center justify-between gap-2 pb-2">
                    <div className="no-scrollbar flex flex-1 items-center gap-1.5 overflow-x-auto">
                        <button
                            type="button"
                            onClick={() => setOpenSheet('themeInfo')}
                            className="inline-flex shrink-0 items-center gap-1.5 rounded-full bg-crimson-50 px-3 py-1.5 text-xs font-medium text-crimson-700 dark:bg-zinc-800 dark:text-crimson-300"
                        >
                            <Palette className="h-3.5 w-3.5" />
                            <span>{currentTheme?.name || 'Tema'}</span>
                        </button>
                        <button
                            type="button"
                            onClick={() => setOpenSheet('music')}
                            className="inline-flex shrink-0 items-center gap-1.5 rounded-full bg-cream-200 px-3 py-1.5 text-xs font-medium text-cocoa-800 dark:bg-zinc-800 dark:text-zinc-200"
                        >
                            <Music className="h-3.5 w-3.5" />
                            <span>Musik</span>
                        </button>
                        <Link
                            href={`/invitations/${invitation.id}/guests`}
                            className="inline-flex shrink-0 items-center gap-1.5 rounded-full bg-cream-200 px-3 py-1.5 text-xs font-medium text-cocoa-800 dark:bg-zinc-800 dark:text-zinc-200"
                        >
                            <Users className="h-3.5 w-3.5" />
                            <span>Tamu &amp; QR</span>
                        </Link>
                    </div>
                </div>

                <div className="no-scrollbar flex items-center gap-1.5 overflow-x-auto">
                    {sections.map((sec, idx) => (
                        <button
                            key={sec.sectionKey}
                            type="button"
                            onClick={() => jumpToSlide(sec.sectionKey)}
                            className={`shrink-0 rounded-lg px-2.5 py-1 text-[11px] font-medium transition ${
                                activeSlideKey === sec.sectionKey
                                    ? 'bg-crimson-700 text-white'
                                    : sec.isEnabled
                                      ? 'bg-cream-200/70 text-cocoa-700 dark:bg-zinc-900 dark:text-zinc-300'
                                      : 'bg-cream-200/40 text-cocoa-400 line-through dark:bg-zinc-900/50 dark:text-zinc-600'
                            }`}
                        >
                            {idx + 1}. {sec.title}
                        </button>
                    ))}
                </div>
            </div>

            {(statusMsg || errorMsg) && (
                <div
                    className={`mx-auto max-w-[430px] rounded-xl px-4 py-2.5 text-xs font-medium ${
                        errorMsg
                            ? 'bg-red-50 text-red-800 dark:bg-red-950/60 dark:text-red-200'
                            : 'bg-emerald-50 text-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-200'
                    }`}
                >
                    {errorMsg || statusMsg}
                </div>
            )}

            <div className="mx-auto max-w-[430px]">
                <p className="mb-3 text-center text-[11px] text-cocoa-500 dark:text-zinc-400">
                    Ketuk langsung teks di dalam kartu untuk mengubah, atau ketuk Foto untuk atur slideshow tiap halaman.
                </p>

                <div className={`${currentTheme?.styleToken || 'theme-crimson-ribbon'} space-y-5`}>
                    {sections.map((sec, sIdx) => {
                        const c = sec.contentJson || {};
                        const media = resolveEditorBackdrop(sec, sIdx);
                        const customCount = (c.bg_photos || '').split(',').map((u) => u.trim()).filter(Boolean).length;
                        const bgBadge =
                            c.bg_mode === 'none'
                                ? 'Polos'
                                : c.bg_mode === 'custom' && customCount > 0
                                  ? `${customCount} Foto`
                                  : `Auto (${media.photos.length})`;

                        return (
                            <div
                                key={sec.sectionKey}
                                ref={(el) => {
                                    slideRefs.current[sec.sectionKey] = el;
                                }}
                                onClick={() => setActiveSlideKey(sec.sectionKey)}
                                className={`overflow-hidden rounded-3xl shadow-xl ring-1 transition ${
                                    activeSlideKey === sec.sectionKey
                                        ? 'ring-2 ring-crimson-700'
                                        : 'ring-black/10 dark:ring-white/10'
                                } ${!sec.isEnabled ? 'opacity-55' : ''}`}
                            >
                                <div className="flex items-center justify-between gap-2 bg-[#141418] px-3.5 py-2 text-[11px] text-white">
                                    <span className="truncate font-semibold">
                                        {sIdx + 1}. {sec.title}
                                    </span>
                                    <div className="flex shrink-0 items-center gap-1.5">
                                        {sec.sectionKey !== 'cover' && (
                                            <button
                                                type="button"
                                                onClick={(e) => {
                                                    e.stopPropagation();
                                                    setPhotoSheetKey(sec.sectionKey);
                                                }}
                                                className="inline-flex items-center gap-1 rounded-full bg-white/15 px-2.5 py-1 text-[10px] font-medium text-white hover:bg-white/25"
                                            >
                                                <Layers className="h-3 w-3" />
                                                <span>{bgBadge}</span>
                                            </button>
                                        )}
                                        {sec.sectionKey !== 'cover' && (
                                            <button
                                                type="button"
                                                onClick={(e) => {
                                                    e.stopPropagation();
                                                    toggleSection(sec.sectionKey);
                                                }}
                                                className={`inline-flex items-center gap-1 rounded-full px-2.5 py-1 text-[10px] font-medium ${
                                                    sec.isEnabled ? 'bg-emerald-600/90 text-white' : 'bg-zinc-700 text-zinc-300'
                                                }`}
                                            >
                                                {sec.isEnabled ? <Eye className="h-3 w-3" /> : <EyeOff className="h-3 w-3" />}
                                                <span>{sec.isEnabled ? 'Tampil' : 'Sembunyi'}</span>
                                            </button>
                                        )}
                                    </div>
                                </div>

                                {sec.sectionKey === 'cover' ? (
                                    <div className="relative min-h-[460px] flex flex-col justify-between overflow-hidden bg-zinc-900 px-5 py-7 text-center text-white">
                                        {coverUrl && (
                                            <img src={coverUrl} alt="Sampul" className="absolute inset-0 h-full w-full object-cover" />
                                        )}
                                        <div className="inv-cover-scrim absolute inset-0" />
                                        <div className="relative z-10 flex justify-center">
                                            <div className="rounded-full bg-black/55 px-3 py-1.5 text-xs font-medium text-white">
                                                <ImageCropperInput
                                                    label=""
                                                    defaultAspect="9:16"
                                                    onCropped={uploadCover}
                                                    buttonLabel="Ganti Foto Sampul"
                                                />
                                            </div>
                                        </div>

                                        <div className="relative z-10 space-y-2.5">
                                            <input
                                                value={c.heading ?? title}
                                                onChange={(e) => {
                                                    setTitle(e.target.value);
                                                    updateSectionField('cover', 'heading', e.target.value);
                                                }}
                                                placeholder="Judul Sampul"
                                                className="w-full rounded-xl border border-dashed border-white/35 bg-black/25 px-3 py-2 text-center text-3xl font-bold text-white outline-none focus:border-white"
                                            />
                                            <input
                                                value={c.subheading ?? ''}
                                                onChange={(e) => updateSectionField('cover', 'subheading', e.target.value)}
                                                placeholder="Tanggal atau subjudul acara"
                                                className="w-full rounded-lg border border-dashed border-white/25 bg-black/20 px-3 py-1.5 text-center text-xs text-white/95 outline-none focus:border-white"
                                            />
                                            <div className="mx-auto max-w-[240px] rounded-xl bg-white/95 px-4 py-2 text-zinc-900 shadow-lg">
                                                <div className="text-[10px] text-zinc-500">Contoh Tamu</div>
                                                <div className="text-xs font-semibold">Budi Santoso</div>
                                            </div>
                                            <textarea
                                                value={c.body ?? ''}
                                                onChange={(e) => updateSectionField('cover', 'body', e.target.value)}
                                                rows={2}
                                                placeholder="Kalimat pembuka undangan..."
                                                className="w-full resize-none rounded-lg border border-dashed border-white/25 bg-black/20 px-3 py-1.5 text-center text-xs text-white/90 outline-none focus:border-white"
                                            />
                                        </div>
                                    </div>
                                ) : (
                                    <div className="inv-canvas relative min-h-[260px] overflow-hidden px-5 py-8">
                                        <SlidePhotoBackdrop
                                            photos={media.photos}
                                            scrimClass="inv-slide-photo-scrim-light"
                                            transitionStyle={media.transition}
                                            featherTop={false}
                                            featherBottom={false}
                                        />

                                        {sec.sectionKey === 'quote' && (
                                            <div className="inv-surface relative z-10 space-y-2.5 rounded-2xl p-5 text-center shadow-lg">
                                                <input
                                                    value={c.heading ?? ''}
                                                    onChange={(e) => updateSectionField('quote', 'heading', e.target.value)}
                                                    placeholder="Judul kutipan (opsional)"
                                                    className="inv-accent-text w-full rounded-lg border border-dashed border-transparent px-2 py-1 text-center text-xs font-semibold uppercase outline-none focus:border-crimson-500"
                                                />
                                                <textarea
                                                    value={c.body ?? ''}
                                                    onChange={(e) => updateSectionField('quote', 'body', e.target.value)}
                                                    rows={3}
                                                    placeholder="Ketuk di sini untuk tulis ayat, kutipan, atau kalimat pembuka..."
                                                    className="w-full resize-none rounded-lg border border-dashed border-black/15 bg-transparent px-2.5 py-2 text-center text-xs leading-relaxed outline-none focus:border-crimson-600"
                                                />
                                                <input
                                                    value={c.subheading ?? ''}
                                                    onChange={(e) => updateSectionField('quote', 'subheading', e.target.value)}
                                                    placeholder="Sumber (mis. QS. Ar-Rum: 21)"
                                                    className="inv-accent-text w-full rounded-lg border border-dashed border-black/15 bg-transparent px-2 py-1 text-center text-xs font-semibold outline-none focus:border-crimson-600"
                                                />
                                            </div>
                                        )}

                                        {sec.sectionKey === 'hosts' && (
                                            <div className="inv-surface relative z-10 space-y-4 rounded-2xl p-5 text-center shadow-lg">
                                                <textarea
                                                    value={c.body ?? ''}
                                                    onChange={(e) => updateSectionField('hosts', 'body', e.target.value)}
                                                    rows={2}
                                                    placeholder="Kalimat pengantar profil..."
                                                    className="inv-muted w-full resize-none rounded-lg border border-dashed border-black/15 bg-transparent px-2 py-1 text-center text-xs outline-none focus:border-crimson-600"
                                                />
                                                <div className="grid grid-cols-2 gap-3">
                                                    <div className="space-y-1.5">
                                                        <button
                                                            type="button"
                                                            onClick={() => setOpenSheet('hostPhoto1')}
                                                            className="relative mx-auto block aspect-[3/4] w-24 overflow-hidden rounded-2xl bg-black/10 ring-1 ring-black/15"
                                                        >
                                                            {c.primary_photo || allPhotoOptions[0]?.url ? (
                                                                <img src={c.primary_photo || allPhotoOptions[0]?.url} alt="Foto 1" className="h-full w-full object-cover" />
                                                            ) : (
                                                                <span className="flex h-full items-center justify-center text-[10px]">Pilih Foto</span>
                                                            )}
                                                            <span className="absolute right-1 bottom-1 left-1 rounded-full bg-black/70 py-0.5 text-[9px] font-medium text-white">
                                                                Ubah Foto
                                                            </span>
                                                        </button>
                                                        <input
                                                            value={c.primary_name ?? ''}
                                                            onChange={(e) => updateSectionField('hosts', 'primary_name', e.target.value)}
                                                            placeholder="Nama Pertama"
                                                            className="w-full rounded-lg border border-dashed border-black/15 bg-transparent px-1.5 py-1 text-center text-sm font-semibold outline-none focus:border-crimson-600"
                                                        />
                                                        <textarea
                                                            value={c.primary_detail ?? ''}
                                                            onChange={(e) => updateSectionField('hosts', 'primary_detail', e.target.value)}
                                                            rows={2}
                                                            placeholder="Putra/Putri dari..."
                                                            className="inv-muted w-full resize-none rounded-lg border border-dashed border-black/15 bg-transparent px-1.5 py-1 text-center text-[11px] outline-none focus:border-crimson-600"
                                                        />
                                                    </div>

                                                    <div className="space-y-1.5">
                                                        <button
                                                            type="button"
                                                            onClick={() => setOpenSheet('hostPhoto2')}
                                                            className="relative mx-auto block aspect-[3/4] w-24 overflow-hidden rounded-2xl bg-black/10 ring-1 ring-black/15"
                                                        >
                                                            {c.secondary_photo || allPhotoOptions[1]?.url || allPhotoOptions[0]?.url ? (
                                                                <img src={c.secondary_photo || allPhotoOptions[1]?.url || allPhotoOptions[0]?.url} alt="Foto 2" className="h-full w-full object-cover" />
                                                            ) : (
                                                                <span className="flex h-full items-center justify-center text-[10px]">Pilih Foto</span>
                                                            )}
                                                            <span className="absolute right-1 bottom-1 left-1 rounded-full bg-black/70 py-0.5 text-[9px] font-medium text-white">
                                                                Ubah Foto
                                                            </span>
                                                        </button>
                                                        <input
                                                            value={c.secondary_name ?? ''}
                                                            onChange={(e) => updateSectionField('hosts', 'secondary_name', e.target.value)}
                                                            placeholder="Nama Kedua"
                                                            className="w-full rounded-lg border border-dashed border-black/15 bg-transparent px-1.5 py-1 text-center text-sm font-semibold outline-none focus:border-crimson-600"
                                                        />
                                                        <textarea
                                                            value={c.secondary_detail ?? ''}
                                                            onChange={(e) => updateSectionField('hosts', 'secondary_detail', e.target.value)}
                                                            rows={2}
                                                            placeholder="Putri/Putra dari..."
                                                            className="inv-muted w-full resize-none rounded-lg border border-dashed border-black/15 bg-transparent px-1.5 py-1 text-center text-[11px] outline-none focus:border-crimson-600"
                                                        />
                                                    </div>
                                                </div>
                                            </div>
                                        )}

                                        {sec.sectionKey === 'events' && (
                                            <div className="inv-surface relative z-10 space-y-3 rounded-2xl p-5 shadow-lg">
                                                <input
                                                    value={c.heading ?? ''}
                                                    onChange={(e) => updateSectionField('events', 'heading', e.target.value)}
                                                    placeholder="Judul Rangkaian Acara"
                                                    className="w-full rounded-lg border border-dashed border-black/15 bg-transparent px-2 py-1 text-center text-lg font-semibold outline-none focus:border-crimson-600"
                                                />
                                                {events.length === 0 ? (
                                                    <div className="inv-tint rounded-xl p-4 text-center text-xs">
                                                        Belum ada jadwal sesi. Tambahkan akad, resepsi, atau acara utama di bawah.
                                                    </div>
                                                ) : (
                                                    <div className="space-y-2.5">
                                                        {events.map((ev) => (
                                                            <div key={ev.id} className="inv-tint flex items-start justify-between gap-2 rounded-xl p-3 text-xs">
                                                                <div className="min-w-0">
                                                                    <div className="font-semibold">{ev.name}</div>
                                                                    <div className="inv-muted mt-0.5 tabular-nums">
                                                                        {ev.eventDate} | {ev.startTime}{ev.endTime ? ` - ${ev.endTime}` : ''}
                                                                    </div>
                                                                    <div className="mt-1 flex items-center gap-1 font-medium">
                                                                        <MapPin className="h-3 w-3 shrink-0" />
                                                                        <span className="truncate">{ev.venueName}</span>
                                                                    </div>
                                                                </div>
                                                                <button
                                                                    type="button"
                                                                    onClick={() => removeItem('event', ev.id)}
                                                                    aria-label="Hapus jadwal"
                                                                    className="shrink-0 rounded-lg p-1.5 text-red-600 hover:bg-red-50"
                                                                >
                                                                    <Trash2 className="h-3.5 w-3.5" />
                                                                </button>
                                                            </div>
                                                        ))}
                                                    </div>
                                                )}
                                                <button
                                                    type="button"
                                                    onClick={() => setOpenSheet('addEvent')}
                                                    className="inv-accent-btn inline-flex w-full items-center justify-center gap-1.5 rounded-xl py-2.5 text-xs font-semibold"
                                                >
                                                    <CalendarPlus className="h-4 w-4" />
                                                    <span>Tambah Jadwal &amp; Lokasi</span>
                                                </button>
                                            </div>
                                        )}

                                        {sec.sectionKey === 'story' && (
                                            <div className="inv-surface relative z-10 space-y-2.5 rounded-2xl p-5 shadow-lg">
                                                <input
                                                    value={c.subheading ?? ''}
                                                    onChange={(e) => updateSectionField('story', 'subheading', e.target.value)}
                                                    placeholder="Tahun / Subjudul singkat"
                                                    className="inv-accent-text w-full rounded-lg border border-dashed border-black/15 bg-transparent px-2 py-1 text-xs font-semibold outline-none focus:border-crimson-600"
                                                />
                                                <input
                                                    value={c.heading ?? ''}
                                                    onChange={(e) => updateSectionField('story', 'heading', e.target.value)}
                                                    placeholder="Judul Cerita"
                                                    className="w-full rounded-lg border border-dashed border-black/15 bg-transparent px-2 py-1 text-lg font-semibold outline-none focus:border-crimson-600"
                                                />
                                                <textarea
                                                    value={c.body ?? ''}
                                                    onChange={(e) => updateSectionField('story', 'body', e.target.value)}
                                                    rows={4}
                                                    placeholder="Tulis cerita perjalanan singkat..."
                                                    className="inv-muted w-full resize-none rounded-lg border border-dashed border-black/15 bg-transparent px-2.5 py-2 text-xs leading-relaxed outline-none focus:border-crimson-600"
                                                />
                                            </div>
                                        )}

                                        {sec.sectionKey === 'gallery' && (
                                            <div className="inv-surface relative z-10 space-y-3 rounded-2xl p-5 shadow-lg">
                                                <div className="flex items-center justify-between gap-2">
                                                    <input
                                                        value={c.heading ?? ''}
                                                        onChange={(e) => updateSectionField('gallery', 'heading', e.target.value)}
                                                        placeholder="Judul Galeri"
                                                        className="w-full rounded-lg border border-dashed border-black/15 bg-transparent px-2 py-1 text-base font-semibold outline-none focus:border-crimson-600"
                                                    />
                                                    <span className="shrink-0 rounded-full bg-crimson-50 px-2.5 py-1 text-[10px] font-semibold text-crimson-700 tabular-nums">
                                                        {galleries.length}{invitation.maxGalleryPhotos ? `/${invitation.maxGalleryPhotos}` : ''}
                                                    </span>
                                                </div>

                                                {galleries.length > 0 && (
                                                    <div className="grid grid-cols-3 gap-2">
                                                        {galleries.map((g, gIdx) => (
                                                            <div key={g.id} className="relative overflow-hidden rounded-xl">
                                                                <img src={g.imageUrl} alt={g.caption || `Foto ${gIdx + 1}`} className="aspect-[4/5] w-full object-cover" />
                                                                <button
                                                                    type="button"
                                                                    onClick={() => removeItem('gallery', g.id)}
                                                                    aria-label="Hapus foto"
                                                                    className="absolute top-1 right-1 rounded-full bg-black/75 p-1 text-white"
                                                                >
                                                                    <X className="h-3 w-3" />
                                                                </button>
                                                            </div>
                                                        ))}
                                                    </div>
                                                )}

                                                <div className="grid grid-cols-2 gap-2">
                                                    <label className="inv-accent-btn inline-flex cursor-pointer items-center justify-center gap-1.5 rounded-xl py-2.5 text-xs font-semibold">
                                                        <ImagePlus className="h-3.5 w-3.5" />
                                                        <span>{uploadingBatch ? 'Mengunggah...' : 'Banyak Foto'}</span>
                                                        <input type="file" accept="image/*" multiple onChange={uploadGalleryBatch} disabled={uploadingBatch} className="hidden" />
                                                    </label>
                                                    <div className="flex items-center justify-center">
                                                        <ImageCropperInput label="" defaultAspect="4:5" onCropped={uploadGallery} buttonLabel="Crop 1 Foto" />
                                                    </div>
                                                </div>
                                            </div>
                                        )}

                                        {sec.sectionKey === 'gifts' && (
                                            <div className="inv-surface relative z-10 space-y-3 rounded-2xl p-5 shadow-lg">
                                                <textarea
                                                    value={c.body ?? ''}
                                                    onChange={(e) => updateSectionField('gifts', 'body', e.target.value)}
                                                    rows={2}
                                                    placeholder="Kalimat pengantar tanda kasih..."
                                                    className="inv-muted w-full resize-none rounded-lg border border-dashed border-black/15 bg-transparent px-2 py-1 text-center text-xs outline-none focus:border-crimson-600"
                                                />
                                                {gifts.map((g) => (
                                                    <div key={g.id} className="inv-tint flex items-center justify-between gap-2 rounded-xl p-3 text-xs">
                                                        <div className="min-w-0">
                                                            <div className="font-semibold">{g.providerName}</div>
                                                            <div className="tabular-nums">{g.accountNumber}</div>
                                                            <div className="inv-muted">a.n. {g.accountHolder}</div>
                                                        </div>
                                                        <button
                                                            type="button"
                                                            onClick={() => removeItem('gift', g.id)}
                                                            aria-label="Hapus tanda kasih"
                                                            className="shrink-0 rounded-lg p-1.5 text-red-600 hover:bg-red-50"
                                                        >
                                                            <Trash2 className="h-3.5 w-3.5" />
                                                        </button>
                                                    </div>
                                                ))}
                                                <button
                                                    type="button"
                                                    onClick={() => setOpenSheet('addGift')}
                                                    className="inv-accent-btn inline-flex w-full items-center justify-center gap-1.5 rounded-xl py-2.5 text-xs font-semibold"
                                                >
                                                    <Gift className="h-4 w-4" />
                                                    <span>Tambah Rekening / Hadiah</span>
                                                </button>
                                            </div>
                                        )}

                                        {sec.sectionKey === 'rsvp' && (
                                            <div className="inv-surface relative z-10 space-y-3 rounded-2xl p-5 text-center shadow-lg">
                                                <input
                                                    value={c.heading ?? ''}
                                                    onChange={(e) => updateSectionField('rsvp', 'heading', e.target.value)}
                                                    placeholder="Judul Konfirmasi Kehadiran"
                                                    className="w-full rounded-lg border border-dashed border-black/15 bg-transparent px-2 py-1 text-center text-base font-semibold outline-none focus:border-crimson-600"
                                                />
                                                <div className="inv-tint rounded-xl p-3 text-xs opacity-80">
                                                    Tamu mengisi status hadir, jumlah tamu hadir, dan mendapat QR Check-in (sesuai paket).
                                                </div>
                                            </div>
                                        )}

                                        {sec.sectionKey === 'wishes' && (
                                            <div className="inv-surface relative z-10 space-y-3 rounded-2xl p-5 text-center shadow-lg">
                                                <input
                                                    value={c.heading ?? ''}
                                                    onChange={(e) => updateSectionField('wishes', 'heading', e.target.value)}
                                                    placeholder="Judul Ucapan & Doa"
                                                    className="w-full rounded-lg border border-dashed border-black/15 bg-transparent px-2 py-1 text-center text-base font-semibold outline-none focus:border-crimson-600"
                                                />
                                                <div className="inv-tint rounded-xl p-3 text-xs opacity-80">
                                                    Bagian terpisah khusus ucapan dan doa tamu (1 penerima hanya bisa mengirim 1 ucapan).
                                                </div>
                                            </div>
                                        )}

                                        {sec.sectionKey === 'closing' && (
                                            <div className="inv-surface relative z-10 space-y-2.5 rounded-2xl p-5 text-center shadow-lg">
                                                <input
                                                    value={c.heading ?? ''}
                                                    onChange={(e) => updateSectionField('closing', 'heading', e.target.value)}
                                                    placeholder="Terima Kasih"
                                                    className="w-full rounded-lg border border-dashed border-black/15 bg-transparent px-2 py-1 text-center text-xl font-semibold outline-none focus:border-crimson-600"
                                                />
                                                <textarea
                                                    value={c.body ?? ''}
                                                    onChange={(e) => updateSectionField('closing', 'body', e.target.value)}
                                                    rows={3}
                                                    placeholder="Kalimat penutup..."
                                                    className="inv-muted w-full resize-none rounded-lg border border-dashed border-black/15 bg-transparent px-2.5 py-2 text-center text-xs outline-none focus:border-crimson-600"
                                                />
                                            </div>
                                        )}
                                    </div>
                                )}
                            </div>
                        );
                    })}
                </div>
            </div>

            {activePhotoSec && (
                <div className="fixed inset-0 z-50 flex items-end justify-center bg-black/60 p-3 sm:items-center" onClick={() => setPhotoSheetKey(null)}>
                    <div
                        className="w-full max-w-md max-h-[85lvh] overflow-y-auto rounded-3xl bg-white p-5 shadow-2xl dark:bg-[#1a1a20]"
                        onClick={(e) => e.stopPropagation()}
                    >
                        <div className="mb-4 flex items-center justify-between border-b border-cream-300 pb-3 dark:border-zinc-800">
                            <div>
                                <div className="text-[11px] font-semibold text-crimson-700 dark:text-crimson-400">Foto &amp; Slideshow</div>
                                <h3 className="text-sm font-semibold">{activePhotoSec.title}</h3>
                            </div>
                            <button type="button" onClick={() => setPhotoSheetKey(null)} className="rounded-full bg-cream-200 p-1.5 dark:bg-zinc-800">
                                <X className="h-4 w-4" />
                            </button>
                        </div>

                        {(() => {
                            const mode = activePhotoSec.contentJson?.bg_mode || 'auto';
                            const transition = activePhotoSec.contentJson?.bg_transition || 'auto';
                            const selectedList = (activePhotoSec.contentJson?.bg_photos || '')
                                .split(',')
                                .map((u) => u.trim())
                                .filter(Boolean);

                            return (
                                <div className="space-y-4">
                                    <div className="grid grid-cols-3 gap-1.5">
                                        {[
                                            { id: 'auto', label: 'Otomatis' },
                                            { id: 'custom', label: `Pilih (${selectedList.length})` },
                                            { id: 'none', label: 'Polos' },
                                        ].map((opt) => (
                                            <button
                                                key={opt.id}
                                                type="button"
                                                onClick={() => updateSectionField(activePhotoSec.sectionKey, 'bg_mode', opt.id)}
                                                className={`rounded-xl py-2 text-xs font-medium transition ${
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
                                            <label className="ui-label">Animasi Pergantian Foto</label>
                                            <select
                                                value={transition}
                                                onChange={(e) => updateSectionField(activePhotoSec.sectionKey, 'bg_transition', e.target.value)}
                                                className="ui-input ui-select mt-1.5"
                                            >
                                                {Object.entries(TRANSITION_LABELS).map(([k, label]) => (
                                                    <option key={k} value={k}>{label}</option>
                                                ))}
                                            </select>
                                        </div>
                                    )}

                                    {mode !== 'none' && (
                                        <div className="space-y-2">
                                            <div className="text-xs text-cocoa-500 dark:text-zinc-400">
                                                Ketuk lebih dari 1 foto untuk slideshow bergantian di halaman ini:
                                            </div>
                                            {allPhotoOptions.length === 0 ? (
                                                <div className="rounded-xl bg-crimson-50 p-3 text-xs text-cocoa-600 dark:bg-zinc-900 dark:text-zinc-400">
                                                    Belum ada foto. Unggah foto dulu di bawah.
                                                </div>
                                            ) : (
                                                <div className="grid grid-cols-3 gap-2">
                                                    {allPhotoOptions.map((photo) => {
                                                        const pickedIdx = selectedList.indexOf(photo.url);
                                                        const isPicked = mode === 'custom' && pickedIdx >= 0;
                                                        return (
                                                            <button
                                                                key={photo.url}
                                                                type="button"
                                                                onClick={() => toggleSlidePhoto(activePhotoSec.sectionKey, photo.url)}
                                                                className={`relative aspect-[4/5] overflow-hidden rounded-xl border-2 transition ${
                                                                    isPicked ? 'border-crimson-700 ring-2 ring-crimson-500/40' : 'border-transparent opacity-85'
                                                                }`}
                                                            >
                                                                <img src={photo.url} alt={photo.label} className="h-full w-full object-cover" />
                                                                {isPicked && (
                                                                    <span className="absolute top-1.5 right-1.5 flex h-5 w-5 items-center justify-center rounded-full bg-crimson-700 text-[10px] font-bold text-white">
                                                                        {pickedIdx + 1}
                                                                    </span>
                                                                )}
                                                            </button>
                                                        );
                                                    })}
                                                </div>
                                            )}

                                            <label className="ui-btn ui-btn-secondary ui-btn-sm mt-2 flex w-full cursor-pointer items-center justify-center gap-1.5">
                                                <Camera className="h-4 w-4" />
                                                <span>{uploadingBatch ? 'Mengunggah...' : 'Unggah Foto Baru ke Galeri'}</span>
                                                <input type="file" accept="image/*" multiple onChange={uploadGalleryBatch} disabled={uploadingBatch} className="hidden" />
                                            </label>
                                        </div>
                                    )}

                                    <button type="button" onClick={() => setPhotoSheetKey(null)} className="ui-btn ui-btn-primary ui-btn-sm w-full">
                                        <Check className="h-4 w-4" />
                                        <span>Selesai</span>
                                    </button>
                                </div>
                            );
                        })()}
                    </div>
                </div>
            )}

            {(openSheet === 'hostPhoto1' || openSheet === 'hostPhoto2') && hostsSec && (
                <div className="fixed inset-0 z-50 flex items-end justify-center bg-black/60 p-3 sm:items-center" onClick={() => setOpenSheet(null)}>
                    <div className="w-full max-w-md rounded-3xl bg-white p-5 shadow-2xl dark:bg-[#1a1a20]" onClick={(e) => e.stopPropagation()}>
                        <div className="mb-3 flex items-center justify-between">
                            <h3 className="text-sm font-semibold">Pilih {openSheet === 'hostPhoto1' ? 'Foto Pertama' : 'Foto Kedua'}</h3>
                            <button type="button" onClick={() => setOpenSheet(null)} className="rounded-full bg-cream-200 p-1.5 dark:bg-zinc-800">
                                <X className="h-4 w-4" />
                            </button>
                        </div>
                        <div className="grid grid-cols-3 gap-2">
                            {allPhotoOptions.map((photo) => {
                                const field = openSheet === 'hostPhoto1' ? 'primary_photo' : 'secondary_photo';
                                const selected = hostsSec.contentJson?.[field] === photo.url;
                                return (
                                    <button
                                        key={photo.url}
                                        type="button"
                                        onClick={() => {
                                            updateSectionField('hosts', field, photo.url);
                                            setOpenSheet(null);
                                        }}
                                        className={`relative aspect-[3/4] overflow-hidden rounded-xl border-2 ${
                                            selected ? 'border-crimson-700' : 'border-transparent'
                                        }`}
                                    >
                                        <img src={photo.url} alt={photo.label} className="h-full w-full object-cover" />
                                    </button>
                                );
                            })}
                        </div>
                    </div>
                </div>
            )}

            {openSheet === 'themeInfo' && (
                <div className="fixed inset-0 z-50 flex items-end justify-center bg-black/60 p-3 sm:items-center" onClick={() => setOpenSheet(null)}>
                    <div className="w-full max-w-md max-h-[85lvh] overflow-y-auto rounded-3xl bg-white p-5 shadow-2xl dark:bg-[#1a1a20]" onClick={(e) => e.stopPropagation()}>
                        <div className="mb-4 flex items-center justify-between border-b border-cream-300 pb-3 dark:border-zinc-800">
                            <h3 className="text-sm font-semibold">Tema &amp; Info Utama</h3>
                            <button type="button" onClick={() => setOpenSheet(null)} className="rounded-full bg-cream-200 p-1.5 dark:bg-zinc-800">
                                <X className="h-4 w-4" />
                            </button>
                        </div>
                        <div className="space-y-3.5">
                            <div>
                                <label className="ui-label">Pilih Tema Desain</label>
                                <div className="mt-1.5 flex flex-wrap gap-1.5">
                                    {themes.map((t) => (
                                        <button
                                            key={t.id}
                                            type="button"
                                            onClick={() => setThemeId(t.id)}
                                            className={`rounded-full px-3 py-1.5 text-xs font-medium transition ${
                                                themeId === t.id
                                                    ? 'bg-crimson-700 text-white'
                                                    : 'bg-crimson-50 text-cocoa-700 dark:bg-zinc-800 dark:text-zinc-300'
                                            }`}
                                        >
                                            {t.name}
                                        </button>
                                    ))}
                                </div>
                            </div>
                            <div>
                                <label className="ui-label">Judul Undangan</label>
                                <input value={title} onChange={(e) => setTitle(e.target.value)} className="ui-input mt-1" />
                            </div>
                            <div>
                                <label className="ui-label">Alamat Tautan (Slug)</label>
                                <input value={slug} onChange={(e) => setSlug(e.target.value)} className="ui-input mt-1" />
                            </div>
                            <div>
                                <label className="ui-label">Tanggal Acara</label>
                                <input type="date" value={eventDate} onChange={(e) => setEventDate(e.target.value)} className="ui-input mt-1" />
                            </div>
                            <button type="button" onClick={() => setOpenSheet(null)} className="ui-btn ui-btn-primary ui-btn-sm w-full">
                                Terapkan ke Kanvas
                            </button>
                        </div>
                    </div>
                </div>
            )}

            {openSheet === 'music' && (
                <div className="fixed inset-0 z-50 flex items-end justify-center bg-black/60 p-3 sm:items-center" onClick={() => setOpenSheet(null)}>
                    <div className="w-full max-w-md rounded-3xl bg-white p-5 shadow-2xl dark:bg-[#1a1a20]" onClick={(e) => e.stopPropagation()}>
                        <div className="mb-4 flex items-center justify-between border-b border-cream-300 pb-3 dark:border-zinc-800">
                            <h3 className="text-sm font-semibold">Musik Latar Undangan</h3>
                            <button type="button" onClick={() => setOpenSheet(null)} className="rounded-full bg-cream-200 p-1.5 dark:bg-zinc-800">
                                <X className="h-4 w-4" />
                            </button>
                        </div>
                        <div className="space-y-3.5">
                            <div>
                                <label className="ui-label">Pilih Koleksi Musik Admin</label>
                                <select value={musicTrackId} onChange={(e) => setMusicTrackId(e.target.value)} className="ui-input ui-select mt-1">
                                    <option value="">Tanpa musik koleksi</option>
                                    {musicTracks.map((tr) => (
                                        <option key={tr.id} value={tr.id}>{tr.title} ({tr.artist})</option>
                                    ))}
                                </select>
                            </div>
                            <div>
                                <label className="ui-label">Atau Tautan YouTube Sendiri (Audio Saja)</label>
                                <input value={youtubeUrl} onChange={(e) => setYoutubeUrl(e.target.value)} placeholder="https://youtu.be/..." className="ui-input mt-1" />
                            </div>
                            <div>
                                <label className="ui-label">Mulai di Detik ke</label>
                                <input type="number" min={0} value={ytSeconds} onChange={(e) => setYtSeconds(e.target.value)} className="ui-input mt-1" />
                            </div>
                            <button type="button" onClick={() => setOpenSheet(null)} className="ui-btn ui-btn-primary ui-btn-sm w-full">
                                Selesai
                            </button>
                        </div>
                    </div>
                </div>
            )}

            {openSheet === 'addEvent' && (
                <div className="fixed inset-0 z-50 flex items-end justify-center bg-black/60 p-3 sm:items-center" onClick={() => setOpenSheet(null)}>
                    <form onSubmit={addEvent} className="w-full max-w-md space-y-3 rounded-3xl bg-white p-5 shadow-2xl dark:bg-[#1a1a20]" onClick={(e) => e.stopPropagation()}>
                        <div className="flex items-center justify-between border-b border-cream-300 pb-3 dark:border-zinc-800">
                            <h3 className="text-sm font-semibold">Tambah Jadwal Acara</h3>
                            <button type="button" onClick={() => setOpenSheet(null)} className="rounded-full bg-cream-200 p-1.5 dark:bg-zinc-800">
                                <X className="h-4 w-4" />
                            </button>
                        </div>
                        <input value={evForm.name} onChange={(e) => setEvForm({ ...evForm, name: e.target.value })} required placeholder="Nama Sesi (mis. Akad Nikah)" className="ui-input" />
                        <input type="date" value={evForm.eventDate} onChange={(e) => setEvForm({ ...evForm, eventDate: e.target.value })} required className="ui-input" />
                        <div className="grid grid-cols-2 gap-2.5">
                            <input type="time" value={evForm.startTime} onChange={(e) => setEvForm({ ...evForm, startTime: e.target.value })} required className="ui-input" />
                            <input type="time" value={evForm.endTime} onChange={(e) => setEvForm({ ...evForm, endTime: e.target.value })} className="ui-input" />
                        </div>
                        <input value={evForm.venueName} onChange={(e) => setEvForm({ ...evForm, venueName: e.target.value })} required placeholder="Nama Tempat / Gedung" className="ui-input" />
                        <textarea value={evForm.venueAddress} onChange={(e) => setEvForm({ ...evForm, venueAddress: e.target.value })} required rows={2} placeholder="Alamat Lengkap" className="ui-input" />
                        <input value={evForm.mapUrl} onChange={(e) => setEvForm({ ...evForm, mapUrl: e.target.value })} placeholder="Link Google Maps (@lat,lng)" className="ui-input" />
                        <button type="submit" className="ui-btn ui-btn-primary ui-btn-sm w-full">
                            <Plus className="h-4 w-4" />
                            <span>Tambahkan Jadwal</span>
                        </button>
                    </form>
                </div>
            )}

            {openSheet === 'addGift' && (
                <div className="fixed inset-0 z-50 flex items-end justify-center bg-black/60 p-3 sm:items-center" onClick={() => setOpenSheet(null)}>
                    <form onSubmit={addGift} className="w-full max-w-md space-y-3 rounded-3xl bg-white p-5 shadow-2xl dark:bg-[#1a1a20]" onClick={(e) => e.stopPropagation()}>
                        <div className="flex items-center justify-between border-b border-cream-300 pb-3 dark:border-zinc-800">
                            <h3 className="text-sm font-semibold">Tambah Tanda Kasih</h3>
                            <button type="button" onClick={() => setOpenSheet(null)} className="rounded-full bg-cream-200 p-1.5 dark:bg-zinc-800">
                                <X className="h-4 w-4" />
                            </button>
                        </div>
                        <select value={giftForm.type} onChange={(e) => setGiftForm({ ...giftForm, type: e.target.value })} className="ui-input ui-select">
                            <option value="bank">Transfer Bank</option>
                            <option value="ewallet">E-Wallet</option>
                            <option value="qris">QRIS</option>
                            <option value="address">Alamat Kirim Kado</option>
                        </select>
                        <input value={giftForm.providerName} onChange={(e) => setGiftForm({ ...giftForm, providerName: e.target.value })} required placeholder="Bank BCA / GoPay / Rumah" className="ui-input" />
                        <input value={giftForm.accountNumber} onChange={(e) => setGiftForm({ ...giftForm, accountNumber: e.target.value })} required placeholder="Nomor Rekening atau Alamat" className="ui-input" />
                        <input value={giftForm.accountHolder} onChange={(e) => setGiftForm({ ...giftForm, accountHolder: e.target.value })} required placeholder="Atas Nama" className="ui-input" />
                        <button type="submit" className="ui-btn ui-btn-primary ui-btn-sm w-full">
                            <Plus className="h-4 w-4" />
                            <span>Simpan Tanda Kasih</span>
                        </button>
                    </form>
                </div>
            )}

            <div className="safe-bottom-dock fixed inset-x-3 z-40 mx-auto flex max-w-md items-center justify-between gap-2 rounded-full border border-cream-300 bg-white p-1.5 shadow-[0_14px_38px_-10px_rgba(24,24,27,0.24)] lg:left-[248px] lg:max-w-xl dark:border-zinc-700/80 dark:bg-[#1a1a20]">
                <button type="button" onClick={saveAll} disabled={saving} className="ui-btn ui-btn-primary ui-btn-sm flex-1 rounded-full">
                    <Save className="h-3.5 w-3.5" />
                    <span>{saving ? 'Menyimpan...' : 'Simpan'}</span>
                </button>
                <a href={`/preview/${invitation.id}`} target="_blank" rel="noopener noreferrer" className="ui-btn ui-btn-secondary ui-btn-sm rounded-full px-4">
                    <Eye className="h-3.5 w-3.5" />
                    <span>Pratinjau</span>
                </a>
                {invitation.status !== 'active' ? (
                    <Link href={`/orders/create/${invitation.id}`} className="ui-btn ui-btn-secondary ui-btn-sm rounded-full px-4">
                        <span>Aktifkan</span>
                    </Link>
                ) : (
                    <Link href={`/invitations/${invitation.id}/guests`} className="ui-btn ui-btn-secondary ui-btn-sm rounded-full px-4">
                        <span>Tamu</span>
                    </Link>
                )}
            </div>
        </div>
    );
}
