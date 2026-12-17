'use client';

import Link from 'next/link';
import { useState } from 'react';
import { conceptLabel, photoToneClass } from '@/lib/themes';

export interface ThemeCardItem {
    id: number;
    name: string;
    slug: string;
    eventTypeId: number | null;
    eventTypeName: string;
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
}

interface ThemeCatalogGridProps {
    themes: ThemeCardItem[];
    eventTypes: Array<{ id: number; name: string }>;
    createUrl: string;
}

function ThemeMiniPreview({ theme }: { theme: ThemeCardItem }) {
    const tone = photoToneClass(theme.layoutStyle);
    const img = theme.previewUrl || '/images/demo/couple-editorial-1.jpg';
    const altImg = '/images/demo/landing-hd-1.jpg';

    if (theme.layoutStyle === 'newspaper') {
        return (
            <div className="inv-canvas relative h-full w-full overflow-hidden p-3 text-[#111111]">
                <div className="mini-reel-slide mini-reel-a flex flex-col justify-between bg-[#f3f3f0] p-3">
                    <div className="border-y border-black py-0.5 text-center text-[7px] font-bold uppercase tracking-widest">
                        Harian Kabar Bahagia • B&amp;W
                    </div>
                    <div className="my-1 text-center text-base font-bold leading-none uppercase">{theme.previewTitle}</div>
                    <div className="border border-black bg-white p-1">
                        <img src={img} alt={`Tema ${theme.name}`} loading="lazy" className="photo-tone-mono h-28 w-full object-cover" />
                    </div>
                    <div className="mt-1.5 grid grid-cols-2 gap-1.5 border-t border-black pt-1.5 text-[7px] leading-tight">
                        <p>Keluarga besar resmi menyampaikan kabar bahagia hari ini.</p>
                        <p className="border-l border-black pl-1.5">Rangkaian acara &amp; doa restu di halaman dua.</p>
                    </div>
                    <div className="mt-2 bg-black py-1 text-center text-[7px] font-bold uppercase tracking-wider text-white">
                        Baca Edisi Lengkap →
                    </div>
                </div>
                <div className="mini-reel-slide mini-reel-b flex flex-col justify-between bg-[#f3f3f0] p-3">
                    <div className="flex justify-between border-y border-black py-0.5 text-[7px] font-bold uppercase">
                        <span>Koran Cerita</span>
                        <span>Hal. 04</span>
                    </div>
                    <div className="border border-black bg-white p-2">
                        <div className="text-[8px] font-bold uppercase">Laporan Khusus</div>
                        <div className="mt-1 border border-black p-0.5">
                            <img src={altImg} alt="" loading="lazy" className="photo-tone-mono h-24 w-full object-cover" />
                        </div>
                        <div className="mt-1.5 grid grid-cols-2 gap-1.5 text-[7px] leading-tight">
                            <p>Pertemuan pertama yang tumbuh menjadi langkah baru.</p>
                            <p className="border-l border-black pl-1.5">Peta monokrom &amp; kupon RSVP tersedia.</p>
                        </div>
                    </div>
                    <div className="border border-dashed border-black bg-white py-1 text-center text-[7px] font-bold uppercase">
                        Kupon Konfirmasi Hadir
                    </div>
                </div>
            </div>
        );
    }

    if (theme.layoutStyle === 'photobooth') {
        return (
            <div className="inv-canvas relative h-full w-full overflow-hidden bg-[#f4f2ee] p-3 text-[#18181b]">
                <div className="mini-reel-slide mini-reel-a flex flex-col justify-between p-3">
                    <div className="flex items-center justify-between rounded border border-black bg-white px-2 py-1 text-[7px] font-bold">
                        <span className="inline-flex items-center gap-1">
                            <span className="pb-rec-dot" />
                            <span>PHOTOBOOTH</span>
                        </span>
                        <span>4 POSE</span>
                    </div>
                    <div className="relative my-2 overflow-hidden rounded-lg border-2 border-black bg-black">
                        <img src={img} alt={`Tema ${theme.name}`} loading="lazy" className="photo-tone-photobooth h-36 w-full object-cover" />
                        <span className="mini-pb-flash" aria-hidden="true" />
                        <div className="bg-[#18181b] py-1.5 text-center text-xs font-bold text-white">{theme.previewTitle}</div>
                    </div>
                    <div className="rounded-md border border-black bg-[#851b2b] py-1.5 text-center text-[8px] font-semibold text-white shadow-[0_3px_0_#18181b]">
                        Ambil Foto &amp; Buka
                    </div>
                </div>
                <div className="mini-reel-slide mini-reel-b flex items-center justify-center p-3">
                    <div className="w-36 border-2 border-black bg-white p-1.5 shadow-[4px_4px_0_#18181b]">
                        <div className="space-y-1">
                            <img src={img} alt="" loading="lazy" className="photo-tone-mono h-14 w-full object-cover" />
                            <img src={altImg} alt="" loading="lazy" className="photo-tone-mono h-14 w-full object-cover" />
                            <img src="/images/demo/couple-editorial-1.jpg" alt="" loading="lazy" className="photo-tone-mono h-14 w-full object-cover" />
                        </div>
                        <div className="mt-1 flex justify-between text-[7px] font-bold uppercase">
                            <span>{theme.previewTitle}</span>
                            <span>01-04</span>
                        </div>
                    </div>
                </div>
            </div>
        );
    }

    if (theme.layoutStyle === 'boarding_pass') {
        return (
            <div className="inv-canvas relative h-full w-full overflow-hidden bg-[#eef2f6] p-3 text-[#142238]">
                <div className="flex h-full flex-col justify-between overflow-hidden rounded-xl bg-white shadow-md">
                    <div className="bg-crimson-700 px-3 py-1.5 text-[8px] font-semibold text-white">
                        Boarding Pass • {theme.eventTypeName}
                    </div>
                    <div className="space-y-2 p-3">
                        <div className="flex items-center justify-between text-xs font-bold">
                            <span>CINTA</span>
                            <div className="relative mx-2 h-4 flex-1">
                                <div className="absolute inset-x-0 top-1/2 border-t border-dashed border-[#94a3b8]" />
                                <span className="mini-plane-glide text-crimson-700">✈</span>
                            </div>
                            <span>SAH</span>
                        </div>
                        <img src={img} alt={`Tema ${theme.name}`} loading="lazy" className="h-24 w-full rounded-lg object-cover" />
                        <div className="text-center">
                            <div className="text-sm font-bold">{theme.previewTitle}</div>
                            <div className="text-[9px] text-[#566882]">{theme.previewSubtitle}</div>
                        </div>
                    </div>
                    <div className="border-t border-dashed border-[#cbd5e1] px-3 py-2">
                        <div className="ticket-barcode" />
                    </div>
                </div>
            </div>
        );
    }

    if (theme.layoutStyle === 'netflix') {
        return (
            <div className="inv-canvas relative h-full w-full overflow-hidden bg-[#0e0e10] text-white">
                <img src={img} alt={`Tema ${theme.name}`} loading="lazy" className="mini-reel-slide mini-reel-a h-full w-full object-cover" />
                <img src={altImg} alt="" loading="lazy" className="mini-reel-slide mini-reel-b h-full w-full object-cover" />
                <div className="inv-cover-scrim absolute inset-0 flex flex-col justify-between p-3.5">
                    <div className="flex items-center justify-between">
                        <span className="text-xs font-bold tracking-tight text-[#e50914]">NIKAHFLIX</span>
                        <span className="rounded bg-white/15 px-1.5 py-0.5 text-[8px] font-semibold">HD</span>
                    </div>
                    <div>
                        <div className="text-[9px] font-semibold text-[#46d369]">99% Cocok</div>
                        <div className="mt-0.5 text-lg font-bold leading-tight">{theme.previewTitle}</div>
                        <div className="mt-2 rounded bg-[#e50914] py-1 text-center text-[9px] font-semibold">
                            Putar Cerita
                        </div>
                    </div>
                </div>
            </div>
        );
    }

    if (theme.layoutStyle === 'spotify') {
        return (
            <div className="inv-canvas relative flex h-full w-full flex-col justify-between overflow-hidden bg-[#121212] p-4 text-center text-white">
                <div className="text-[8px] text-white/60">Memutar Playlist</div>
                <div className="mx-auto aspect-square w-32 overflow-hidden rounded-xl shadow-xl">
                    <img src={img} alt={`Tema ${theme.name}`} loading="lazy" className="h-full w-full object-cover" />
                </div>
                <div>
                    <div className="text-sm font-bold">{theme.previewTitle}</div>
                    <div className="mt-2 flex items-center justify-center gap-1">
                        <span className="eq-bar h-2.5" />
                        <span className="eq-bar h-4" />
                        <span className="eq-bar h-3" />
                        <span className="eq-bar h-5" />
                        <span className="eq-bar h-2.5" />
                    </div>
                </div>
            </div>
        );
    }

    if (theme.layoutStyle === 'retro') {
        return (
            <div className="inv-canvas relative flex h-full w-full flex-col justify-center overflow-hidden bg-[#f4e8cf] p-3.5 text-[#2b2d42]">
                <div className="rounded-xl border-2 border-[#2b2d42] bg-[#fff6e0] p-2.5 shadow-[4px_4px_0_#2b2d42]">
                    <div className="retro-stripes"><span /><span /><span /></div>
                    <div className="mt-1 overflow-hidden rounded border-2 border-[#2b2d42]">
                        <img src={img} alt={`Tema ${theme.name}`} loading="lazy" className="photo-tone-retro h-28 w-full object-cover" />
                    </div>
                    <div className="mt-2 text-center text-sm font-bold">{theme.previewTitle}</div>
                    <div className="mt-2 flex items-center justify-between px-1">
                        <span className="retro-reel h-5 w-5" />
                        <span className="mx-2 h-1.5 flex-1 rounded-full border border-[#2b2d42]" />
                        <span className="retro-reel h-5 w-5" />
                    </div>
                </div>
            </div>
        );
    }

    if (theme.layoutStyle === 'stage_3d') {
        return (
            <div className="mini-3d-stage relative flex h-full w-full items-center justify-center overflow-hidden bg-[#101015] p-4 text-white">
                <div className="mini-3d-grid" aria-hidden="true" />
                <div className="mini-stage3d-rig">
                    <div className="mini-stage3d-back">
                        <img src={altImg} alt="" loading="lazy" className="h-full w-full object-cover opacity-75" />
                    </div>
                    <div className="mini-stage3d-slab">
                        <img src={img} alt={`Tema ${theme.name}`} loading="lazy" className="h-full w-full object-cover" />
                        <div className="inv-cover-scrim absolute inset-0" />
                    </div>
                    <div className="mini-stage3d-plaque">
                        <div className="text-[7px] font-semibold uppercase tracking-widest text-[#fca5a5]">3D Stage</div>
                        <div className="text-sm font-bold leading-tight">{theme.previewTitle}</div>
                    </div>
                </div>
            </div>
        );
    }

    if (theme.layoutStyle === 'velocity_3d') {
        return (
            <div className="mini-vel-stage relative flex h-full w-full items-center justify-center overflow-hidden bg-[#0c0a0e] p-4 text-white">
                <div className="mini-vel-lines" aria-hidden="true" />
                <div className="mini-vel-cam">
                    <div className="mini-vel-back">
                        <img src={altImg} alt="" loading="lazy" className="h-full w-full object-cover opacity-65" />
                    </div>
                    <div className="mini-vel-card">
                        <img src={img} alt={`Tema ${theme.name}`} loading="lazy" className="h-full w-full object-cover" />
                        <div className="inv-cover-scrim absolute inset-0" />
                    </div>
                    <div className="mini-vel-title">
                        <span className="inline-block rounded bg-crimson-700 px-1.5 py-0.5 text-[7px] font-bold uppercase tracking-wider">
                            3D Velocity
                        </span>
                        <div className="mt-1 text-base font-bold leading-none tracking-tight">{theme.previewTitle}</div>
                    </div>
                </div>
            </div>
        );
    }

    return (
        <div className="inv-canvas relative h-full w-full overflow-hidden">
            <div className="mini-reel-slide mini-reel-a">
                <img
                    src={img}
                    alt={`Tema ${theme.name}`}
                    loading="lazy"
                    className={`${tone} mini-kenburns h-full w-full object-cover`}
                />
                <div className="inv-cover-scrim absolute inset-0 flex flex-col justify-end p-4 text-center text-white">
                    <div className="text-[10px] text-white/85">{theme.previewSubtitle}</div>
                    <div className="mt-0.5 text-lg font-semibold tracking-tight">{theme.previewTitle}</div>
                </div>
            </div>
            <div className="mini-reel-slide mini-reel-b inv-canvas flex flex-col justify-center p-4 text-center">
                <img src={img} alt="" aria-hidden="true" className="inv-slide-photo-bg" />
                <div className="inv-surface relative z-10 rounded-xl p-3.5 shadow-lg">
                    <div className="inv-accent-text text-[9px] font-semibold">{theme.previewBadge}</div>
                    <div className="mt-1 text-sm font-semibold">{theme.previewTitle}</div>
                    <div className="inv-muted mt-0.5 text-[9px]">{theme.previewSubtitle}</div>
                    <div className="inv-accent-btn mt-2.5 rounded-lg py-1 text-[9px] font-medium">
                        Buka Undangan
                    </div>
                </div>
            </div>
        </div>
    );
}

export function ThemeCatalogGrid({ themes, eventTypes, createUrl }: ThemeCatalogGridProps) {
    const [activeFilter, setActiveFilter] = useState<string>('all');

    const filtered = activeFilter === 'all'
        ? themes
        : themes.filter((t) => String(t.eventTypeId) === activeFilter);

    return (
        <section id="tema" className="apple-band bg-white">
            <div className="mx-auto max-w-6xl px-4 py-16 sm:px-6 sm:py-22">
                <div className="space-y-5">
                    <div className="max-w-2xl">
                        <h2 className="text-2xl font-semibold tracking-tight text-cocoa-900 sm:text-3xl">
                            Koleksi tema sesuai acara
                        </h2>
                        <p className="mt-2 text-sm leading-relaxed text-cocoa-600">
                            Setiap kartu langsung memutar pratinjau konsep temanya. Pilih jenis acara untuk menyaring pilihan.
                        </p>
                    </div>

                    <div className="no-scrollbar flex gap-2 overflow-x-auto pb-1 sm:flex-wrap sm:overflow-visible">
                        <button
                            type="button"
                            onClick={() => setActiveFilter('all')}
                            className={`shrink-0 rounded-full px-4 py-2 text-xs font-medium transition ${
                                activeFilter === 'all'
                                    ? 'bg-crimson-700 text-white shadow-md'
                                    : 'bg-crimson-50 text-cocoa-700'
                            }`}
                        >
                            Semua ({themes.length})
                        </button>
                        {eventTypes.map((et) => (
                            <button
                                key={et.id}
                                type="button"
                                onClick={() => setActiveFilter(String(et.id))}
                                className={`shrink-0 rounded-full px-4 py-2 text-xs font-medium transition ${
                                    activeFilter === String(et.id)
                                        ? 'bg-crimson-700 text-white shadow-md'
                                        : 'bg-crimson-50 text-cocoa-700'
                                }`}
                            >
                                {et.name}
                            </button>
                        ))}
                    </div>
                </div>

                <div className="mt-9 grid gap-7 sm:grid-cols-2 lg:grid-cols-4">
                    {filtered.map((theme) => (
                        <article
                            key={theme.id}
                            className={`${theme.styleToken} ui-elevated ui-hover-lift flex flex-col overflow-hidden rounded-2xl bg-white`}
                        >
                            <div className="relative aspect-[4/5] w-full overflow-hidden">
                                <ThemeMiniPreview theme={theme} />
                            </div>

                            <div className="flex flex-1 flex-col justify-between p-4">
                                <div className="space-y-2">
                                    <div className="flex items-center justify-between gap-2">
                                        <div className="min-w-0">
                                            <h3 className="truncate text-sm font-semibold text-cocoa-900">{theme.name}</h3>
                                            <div className="text-[11px] text-cocoa-500">
                                                {theme.eventTypeName}{theme.basePrice > 0 ? ` • Mulai Rp ${theme.basePrice.toLocaleString('id-ID')}` : ''}
                                            </div>
                                        </div>
                                        <span className="inv-accent-btn h-3.5 w-3.5 shrink-0 rounded-full shadow-sm" />
                                    </div>
                                    <div className="flex flex-wrap gap-1.5">
                                        <span className="rounded-full bg-crimson-50 px-2.5 py-0.5 text-[10px] font-medium text-cocoa-700">
                                            {conceptLabel(theme.layoutStyle)}
                                        </span>
                                    </div>
                                </div>
                                <div className="mt-4 grid grid-cols-2 gap-2">
                                    <a
                                        href={`/demo/${theme.slug}`}
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        className="ui-btn ui-btn-secondary ui-btn-sm w-full"
                                    >
                                        Demo
                                    </a>
                                    <Link href={createUrl} className="ui-btn ui-btn-primary ui-btn-sm w-full">
                                        Pakai
                                    </Link>
                                </div>
                            </div>
                        </article>
                    ))}
                </div>
            </div>
        </section>
    );
}
