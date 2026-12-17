'use client';

import Link from 'next/link';
import { useState } from 'react';
import { conceptLabel, photoToneClass, themeTierLabel } from '@/lib/themes';

export interface ThemeCardItem {
    id: number;
    name: string;
    slug: string;
    eventTypeId: number | null;
    eventTypeName: string;
    styleToken: string;
    layoutStyle: string;
    tierLevel: string;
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
                    <div className="flex justify-between border-y border-black py-0.5 text-[7px] font-bold uppercase">
                        <span>Hal. 02 • Tajuk</span>
                        <span>{theme.previewTitle}</span>
                    </div>
                    <div className="border border-black bg-white/95 p-2">
                        <div className="bg-black px-1.5 py-0.5 text-[7px] font-bold uppercase text-white inline-block">Tajuk Rencana</div>
                        <div className="mt-1 text-[10px] font-bold uppercase leading-tight">Menyambut Babak Baru Bersama</div>
                        <div className="mt-1.5 grid grid-cols-2 gap-1.5 border-t border-black pt-1.5 text-[7px] leading-tight">
                            <p>Doa terbaik menyertai langkah kami menuju hari bahagia.</p>
                            <p className="border-l border-black pl-1.5">Hitung mundur: 14 Hari • 08 Jam • 25 Menit</p>
                        </div>
                    </div>
                    <div className="border border-black bg-white p-1.5 text-center text-[7px] font-bold uppercase">
                        Peta &amp; Agenda Resmi • Hal. 05 →
                    </div>
                </div>
                <div className="mini-reel-slide mini-reel-b flex flex-col justify-between bg-[#f3f3f0] p-3">
                    <div className="flex justify-between border-y border-black py-0.5 text-[7px] font-bold uppercase">
                        <span>Hal. 04 • Liputan</span>
                        <span>Galeri Foto</span>
                    </div>
                    <div className="border border-black bg-white p-2">
                        <div className="border border-black p-0.5">
                            <img src={altImg} alt="" loading="lazy" className="photo-tone-mono h-24 w-full object-cover" />
                        </div>
                        <div className="mt-1.5 grid grid-cols-2 gap-1.5 text-[7px] leading-tight">
                            <p>Akad &amp; Resepsi • Gedung Sate Bandung.</p>
                            <p className="border-l border-black pl-1.5">Kupon RSVP &amp; tanda kasih keluarga.</p>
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
                    <div className="flex items-center justify-between rounded border border-black bg-white/85 px-2 py-1 text-[7px] font-bold backdrop-blur-sm">
                        <span>STRIP MEMPELAI</span>
                        <span>HALAMAN 02</span>
                    </div>
                    <div className="grid grid-cols-2 gap-2">
                        <div className="border border-black bg-white p-1 pb-2.5 shadow-[3px_3px_0_#18181b] -rotate-2">
                            <img src={img} alt={`Tema ${theme.name}`} loading="lazy" className="photo-tone-photobooth h-24 w-full object-cover" />
                            <div className="mt-1 text-center text-[7px] font-bold">Mempelai 01</div>
                        </div>
                        <div className="border border-black bg-white p-1 pb-2.5 shadow-[3px_3px_0_#18181b] rotate-2">
                            <img src={altImg} alt="" loading="lazy" className="photo-tone-photobooth h-24 w-full object-cover" />
                            <div className="mt-1 text-center text-[7px] font-bold">Mempelai 02</div>
                        </div>
                    </div>
                    <div className="rounded-md border border-black bg-[#851b2b] py-1.5 text-center text-[8px] font-semibold text-white shadow-[0_3px_0_#18181b]">
                        Rangkaian Acara &amp; Lokasi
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
            <div className="inv-canvas relative h-full w-full overflow-hidden p-3 text-[#142238]">
                <img src={img} alt="" aria-hidden="true" className="inv-slide-photo-bg" />
                <div className="mini-reel-slide mini-reel-a flex flex-col justify-between p-3">
                    <div className="rounded-xl border border-white/50 bg-white/75 p-2.5 shadow-md backdrop-blur-md">
                        <div className="text-[7px] font-semibold uppercase tracking-wider text-crimson-700">Jadwal Penerbangan • Bagian 2</div>
                        <div className="mt-1 flex items-center justify-between text-[11px] font-bold">
                            <span>AKAD</span>
                            <div className="relative mx-2 h-4 flex-1">
                                <div className="absolute inset-x-0 top-1/2 border-t border-dashed border-[#94a3b8]" />
                                <span className="mini-plane-glide text-crimson-700">✈</span>
                            </div>
                            <span>RESEPSI</span>
                        </div>
                        <div className="mt-1.5 text-[8px] text-[#475569]">{theme.previewSubtitle} • Pukul 09.00 WIB</div>
                    </div>
                    <div className="overflow-hidden rounded-xl border border-white/50 bg-white/78 p-2 text-center shadow-md backdrop-blur-md">
                        <img src={altImg} alt={`Tema ${theme.name}`} loading="lazy" className="h-20 w-full rounded-lg object-cover" />
                        <div className="mt-1.5 text-xs font-bold">{theme.previewTitle}</div>
                        <div className="mt-1 rounded bg-crimson-700 py-1 text-[8px] font-semibold text-white">Buka Rute &amp; Kursi Tamu</div>
                    </div>
                </div>
                <div className="mini-reel-slide mini-reel-b flex flex-col justify-between p-3">
                    <div className="rounded-xl border border-white/50 bg-white/80 p-3 shadow-md backdrop-blur-md">
                        <div className="text-[7px] font-semibold text-crimson-700">Peta &amp; Boarding Pass</div>
                        <div className="mt-1 text-xs font-bold">Gedung Sate Bandung</div>
                        <div className="mt-2 h-16 rounded-lg border border-dashed border-[#94a3b8] bg-[#eef2f6]/80 flex items-center justify-center text-[8px] font-semibold text-crimson-700">
                            Peta Lokasi Interaktif →
                        </div>
                    </div>
                    <div className="rounded-xl border border-white/50 bg-white/82 px-3 py-2 backdrop-blur-md">
                        <div className="text-[8px] font-semibold">Konfirmasi Kursi Tamu</div>
                        <div className="ticket-barcode mt-1.5" />
                    </div>
                </div>
            </div>
        );
    }

    if (theme.layoutStyle === 'netflix') {
        return (
            <div className="inv-canvas relative h-full w-full overflow-hidden bg-[#0e0e10] text-white">
                <img src={altImg} alt="" aria-hidden="true" className="inv-slide-photo-bg" />
                <div className="mini-reel-slide mini-reel-a flex flex-col justify-between p-3.5">
                    <div className="flex items-center justify-between">
                        <span className="text-[10px] font-bold tracking-tight text-[#e50914]">EPISODE • MEMPELAI</span>
                        <span className="rounded bg-white/15 px-1.5 py-0.5 text-[7px] font-semibold backdrop-blur-sm">BAGIAN 2</span>
                    </div>
                    <div className="space-y-2 rounded-xl border border-white/15 bg-black/55 p-3 backdrop-blur-md">
                        <div className="text-[8px] font-semibold text-[#46d369]">Sinopsis Cerita • 99% Cocok</div>
                        <div className="text-sm font-bold leading-tight">{theme.previewTitle}</div>
                        <div className="flex gap-1.5">
                            <img src={img} alt={`Tema ${theme.name}`} loading="lazy" className="h-16 w-1/2 rounded-md object-cover" />
                            <img src={altImg} alt="" loading="lazy" className="h-16 w-1/2 rounded-md object-cover" />
                        </div>
                    </div>
                    <div className="rounded bg-[#e50914] py-1 text-center text-[8px] font-semibold">Daftar Episode &amp; Jadwal</div>
                </div>
                <div className="mini-reel-slide mini-reel-b flex flex-col justify-between p-3.5">
                    <div className="text-[9px] font-bold text-[#e50914]">RIWAYAT &amp; JADWAL</div>
                    <div className="space-y-1.5">
                        <div className="rounded-lg border border-white/15 bg-black/60 p-2 backdrop-blur-md">
                            <div className="text-[9px] font-bold">Ep. 1 — Akad Nikah</div>
                            <div className="text-[8px] text-white/75">{theme.previewSubtitle}</div>
                        </div>
                        <div className="rounded-lg border border-white/15 bg-black/60 p-2 backdrop-blur-md">
                            <div className="text-[9px] font-bold">Ep. 2 — Resepsi &amp; Ucapan</div>
                            <div className="text-[8px] text-white/75">Pukul 11.00 WIB • Buka Peta</div>
                        </div>
                    </div>
                    <div className="rounded border border-white/25 bg-white/15 py-1 text-center text-[8px] font-semibold backdrop-blur-md">
                        Konfirmasi Hadir &amp; Doa
                    </div>
                </div>
            </div>
        );
    }

    if (theme.layoutStyle === 'spotify') {
        return (
            <div className="inv-canvas relative flex h-full w-full flex-col justify-between overflow-hidden bg-[#121212] p-3 text-white">
                <img src={img} alt="" aria-hidden="true" className="inv-slide-photo-bg" />
                <div className="mini-reel-slide mini-reel-a flex flex-col justify-between p-3.5">
                    <div className="flex items-center justify-between text-[8px] text-white/80">
                        <span className="font-semibold text-[#1db954]">TRACK 02 • KISAH</span>
                        <div className="flex items-end gap-0.5 h-3">
                            <span className="eq-bar h-2" />
                            <span className="eq-bar h-3" />
                            <span className="eq-bar h-2.5" />
                        </div>
                    </div>
                    <div className="space-y-2 rounded-xl border border-white/15 bg-black/60 p-3 backdrop-blur-md">
                        <div className="flex items-center gap-2.5">
                            <img src={altImg} alt={`Tema ${theme.name}`} loading="lazy" className="h-12 w-12 rounded-lg object-cover" />
                            <div className="min-w-0">
                                <div className="truncate text-xs font-bold">{theme.previewTitle}</div>
                                <div className="text-[8px] text-white/70">Lirik &amp; Hitung Mundur</div>
                            </div>
                        </div>
                        <div className="h-1 w-full overflow-hidden rounded-full bg-white/20">
                            <div className="h-full w-2/3 rounded-full bg-[#1db954]" />
                        </div>
                    </div>
                    <div className="rounded-xl border border-white/15 bg-black/55 p-2.5 text-[8px] backdrop-blur-md">
                        <div className="font-semibold text-[#1db954]">Track 03 — Jadwal Acara</div>
                        <div className="mt-0.5 text-white/80">{theme.previewSubtitle}</div>
                    </div>
                </div>
                <div className="mini-reel-slide mini-reel-b flex flex-col justify-center gap-2 p-3.5">
                    <div className="rounded-xl border border-white/15 bg-black/65 p-3 backdrop-blur-md">
                        <div className="text-[8px] font-semibold text-[#1db954]">Antrean Momen</div>
                        <div className="mt-1.5 space-y-1.5 text-[8px]">
                            <div className="flex justify-between"><span>01. Sambutan &amp; Doa</span><span className="text-white/60">09:00</span></div>
                            <div className="flex justify-between"><span>02. Acara Utama</span><span className="text-white/60">11:00</span></div>
                            <div className="flex justify-between"><span>03. Foto &amp; Ucapan</span><span className="text-white/60">13:00</span></div>
                        </div>
                    </div>
                </div>
            </div>
        );
    }

    if (theme.layoutStyle === 'retro') {
        return (
            <div className="inv-canvas relative flex h-full w-full flex-col justify-center overflow-hidden bg-[#f4e8cf] p-3.5 text-[#2b2d42]">
                <img src={img} alt="" aria-hidden="true" className="inv-slide-photo-bg photo-tone-retro" />
                <div className="mini-reel-slide mini-reel-a flex flex-col justify-center p-3.5">
                    <div className="rounded-xl border-2 border-[#2b2d42] bg-[#fff6e0]/85 p-2.5 shadow-[4px_4px_0_#2b2d42] backdrop-blur-md">
                        <div className="retro-stripes"><span /><span /><span /></div>
                        <div className="text-[8px] font-bold uppercase text-[#e4572e]">Side B • Mempelai &amp; Hitung Mundur</div>
                        <div className="mt-1.5 grid grid-cols-2 gap-1.5">
                            <img src={img} alt={`Tema ${theme.name}`} loading="lazy" className="photo-tone-retro h-20 w-full rounded border-2 border-[#2b2d42] object-cover" />
                            <img src={altImg} alt="" loading="lazy" className="photo-tone-retro h-20 w-full rounded border-2 border-[#2b2d42] object-cover" />
                        </div>
                        <div className="mt-2 flex items-center justify-between text-[9px] font-bold">
                            <span>{theme.previewTitle}</span>
                            <span>14 Hari Lagi</span>
                        </div>
                    </div>
                </div>
                <div className="mini-reel-slide mini-reel-b flex flex-col justify-center p-3.5">
                    <div className="rounded-xl border-2 border-[#2b2d42] bg-[#fff6e0]/85 p-3 shadow-[4px_4px_0_#2b2d42] backdrop-blur-md">
                        <div className="text-[8px] font-bold uppercase text-[#e4572e]">Jadwal Kaset • Track Acara</div>
                        <div className="mt-1 text-xs font-bold">{theme.previewSubtitle}</div>
                        <div className="mt-2 rounded border border-[#2b2d42] bg-[#e4572e] py-1 text-center text-[8px] font-bold text-white">
                            Buka Lokasi &amp; Ucapan
                        </div>
                    </div>
                </div>
            </div>
        );
    }

    if (theme.layoutStyle === 'stage_3d') {
        return (
            <div className="mini-3d-stage relative flex h-full w-full items-center justify-center overflow-hidden bg-[#101015] p-4 text-white">
                <img src={img} alt="" aria-hidden="true" className="inv-slide-photo-bg opacity-45" />
                <div className="mini-3d-grid" aria-hidden="true" />
                <div className="mini-stage3d-rig">
                    <div className="mini-stage3d-back">
                        <img src={altImg} alt="" loading="lazy" className="h-full w-full object-cover opacity-80" />
                    </div>
                    <div className="mini-stage3d-slab">
                        <img src={img} alt={`Tema ${theme.name}`} loading="lazy" className="h-full w-full object-cover" />
                        <div className="inv-cover-scrim absolute inset-0" />
                    </div>
                    <div className="mini-stage3d-plaque backdrop-blur-md">
                        <div className="text-[7px] font-semibold uppercase tracking-widest text-[#fca5a5]">Ruang 2 • Mempelai &amp; Galeri</div>
                        <div className="text-xs font-bold leading-tight">{theme.previewTitle}</div>
                    </div>
                </div>
            </div>
        );
    }

    if (theme.layoutStyle === 'velocity_3d') {
        return (
            <div className="mini-vel-stage relative flex h-full w-full items-center justify-center overflow-hidden bg-[#0c0a0e] p-4 text-white">
                <img src={altImg} alt="" aria-hidden="true" className="inv-slide-photo-bg opacity-45" />
                <div className="mini-vel-lines" aria-hidden="true" />
                <div className="mini-vel-cam">
                    <div className="mini-vel-back">
                        <img src={altImg} alt="" loading="lazy" className="h-full w-full object-cover opacity-75" />
                    </div>
                    <div className="mini-vel-card">
                        <img src={img} alt={`Tema ${theme.name}`} loading="lazy" className="h-full w-full object-cover" />
                        <div className="inv-cover-scrim absolute inset-0" />
                    </div>
                    <div className="mini-vel-title">
                        <span className="inline-block rounded bg-crimson-700 px-1.5 py-0.5 text-[7px] font-bold uppercase tracking-wider">
                            Kamera 3D • Bagian 2
                        </span>
                        <div className="mt-1 text-sm font-bold leading-none tracking-tight">{theme.previewTitle}</div>
                    </div>
                </div>
            </div>
        );
    }

    return (
        <div className="inv-canvas relative h-full w-full overflow-hidden">
            <img src={img} alt="" aria-hidden="true" className={`${tone} inv-slide-photo-bg`} />
            <div className="mini-reel-slide mini-reel-a flex flex-col justify-between p-4 text-center">
                <div className="inv-surface rounded-xl p-3 shadow-lg backdrop-blur-md">
                    <div className="inv-accent-text text-[8px] font-semibold">Bagian 2 • Pembuka &amp; Mempelai</div>
                    <div className="mt-1 text-sm font-semibold">{theme.previewTitle}</div>
                    <div className="inv-muted mt-0.5 text-[9px]">{theme.previewSubtitle}</div>
                    <div className="mt-2 grid grid-cols-4 gap-1 text-[8px] tabular-nums">
                        {['14H', '08J', '25M', '12D'].map((t) => (
                            <span key={t} className="inv-tint rounded py-1 font-semibold">{t}</span>
                        ))}
                    </div>
                </div>
                <div className="inv-surface rounded-xl p-2.5 shadow-md backdrop-blur-md">
                    <div className="text-[9px] font-medium">Latar foto berganti halus di balik kartu transparan</div>
                </div>
            </div>
            <div className="mini-reel-slide mini-reel-b flex flex-col justify-between p-4 text-center">
                <img src={altImg} alt={`Tema ${theme.name}`} loading="lazy" className={`${tone} mini-kenburns inv-slide-photo-bg`} />
                <div className="inv-surface relative z-10 rounded-xl p-3 shadow-lg backdrop-blur-md">
                    <div className="inv-accent-text text-[8px] font-semibold">Bagian 3 • Jadwal &amp; Peta Lokasi</div>
                    <div className="mt-1 text-xs font-semibold">Akad &amp; Resepsi</div>
                    <div className="inv-muted mt-0.5 text-[9px]">{theme.previewSubtitle}</div>
                    <div className="inv-accent-btn mt-2 rounded-lg py-1 text-[8px] font-medium">
                        Buka Google Maps
                    </div>
                </div>
                <div className="inv-surface relative z-10 rounded-xl p-2 text-[9px] font-medium shadow-md backdrop-blur-md">
                    RSVP Tamu • Buku Ucapan &amp; QR Check-in
                </div>
            </div>
        </div>
    );
}

export function ThemeCatalogGrid({ themes, eventTypes, createUrl }: ThemeCatalogGridProps) {
    const [activeFilter, setActiveFilter] = useState<string>('all');
    const [tierFilter, setTierFilter] = useState<string>('all');

    const filtered = themes.filter((t) => {
        if (activeFilter !== 'all' && String(t.eventTypeId) !== activeFilter) return false;
        if (tierFilter !== 'all' && t.tierLevel !== tierFilter) return false;
        return true;
    });

    return (
        <section id="tema" className="apple-band bg-white">
            <div className="mx-auto max-w-6xl px-4 py-16 sm:px-6 sm:py-22">
                <div className="lp-reveal space-y-5" data-lp-reveal="1">
                    <div className="max-w-2xl">
                        <h2 className="text-2xl font-semibold tracking-tight text-cocoa-900 sm:text-3xl">
                            Koleksi tema sesuai acara
                        </h2>
                        <p className="mt-2 text-sm leading-relaxed text-cocoa-600">
                            Setiap kartu langsung menampilkan bagian isi undangan dari halaman kedua dan seterusnya. Ketuk Demo untuk membuka isi lengkapnya.
                        </p>
                    </div>

                    <div className="flex flex-wrap items-center justify-between gap-3">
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

                        <div className="flex items-center gap-1.5 text-xs">
                            {[
                                { value: 'all', label: 'Semua Paket' },
                                { value: 'basic', label: 'Dasar' },
                                { value: 'plus', label: 'Lengkap' },
                                { value: 'exclusive', label: 'Prioritas' },
                            ].map((tier) => (
                                <button
                                    key={tier.value}
                                    type="button"
                                    onClick={() => setTierFilter(tier.value)}
                                    className={`rounded-full px-3 py-1.5 text-[11px] font-medium transition ${
                                        tierFilter === tier.value
                                            ? 'bg-cocoa-900 text-white'
                                            : 'bg-cream-200 text-cocoa-700 hover:bg-cream-300'
                                    }`}
                                >
                                    {tier.label}
                                </button>
                            ))}
                        </div>
                    </div>
                </div>

                <div className="mt-9 grid gap-7 sm:grid-cols-2 lg:grid-cols-4">
                    {filtered.map((theme, idx) => (
                        <article
                            key={theme.id}
                            data-lp-reveal="1"
                            className={`${theme.styleToken} lp-reveal lp-d${(idx % 4) + 1} ui-elevated ui-hover-lift flex flex-col overflow-hidden rounded-2xl bg-white`}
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
                                                {theme.eventTypeName} • Paket {themeTierLabel(theme.tierLevel)}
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
                                        Demo Isi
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
