'use client';

import Link from 'next/link';
import { useState } from 'react';
import { formatRupiah } from '@/lib/format';
import { conceptLabel } from '@/lib/themes';
import { ThemeCoverArt } from './ThemeCoverArt';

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

export function ThemeCatalogGrid({ themes, eventTypes, createUrl }: ThemeCatalogGridProps) {
    const [activeFilter, setActiveFilter] = useState<string>('all');
    const [viewMode, setViewMode] = useState<'grid' | 'list'>('grid');

    const filtered = activeFilter === 'all'
        ? themes
        : themes.filter((t) => String(t.eventTypeId) === activeFilter);

    return (
        <section id="tema" className="apple-band bg-white">
            <div className="mx-auto max-w-6xl px-4 py-16 sm:px-6 sm:py-22">
                <div className="lp-reveal space-y-5" data-lp-reveal="1">
                    <div className="max-w-2xl">
                        <h2 className="text-2xl font-semibold tracking-tight text-cocoa-900 sm:text-3xl">
                            Katalog tema sesuai acara
                        </h2>
                        <p className="mt-2 text-sm leading-relaxed text-cocoa-600">
                            Pilih tema sesuai gaya acara. Setiap cover menampilkan gaya dan tipografi khas temanya.
                        </p>
                    </div>

                    <div className="flex items-center justify-between gap-3">
                        <div className="no-scrollbar flex min-w-0 flex-1 gap-2 overflow-x-auto pb-1 sm:flex-wrap sm:overflow-visible">
                            <button
                                type="button"
                                onClick={() => setActiveFilter('all')}
                                className={`shrink-0 cursor-pointer rounded-full px-3.5 py-2 text-[11px] font-medium transition sm:px-4 sm:text-xs ${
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
                                    className={`shrink-0 cursor-pointer rounded-full px-3.5 py-2 text-[11px] font-medium transition sm:px-4 sm:text-xs ${
                                        activeFilter === String(et.id)
                                            ? 'bg-crimson-700 text-white shadow-md'
                                            : 'bg-crimson-50 text-cocoa-700'
                                    }`}
                                >
                                    {et.name}
                                </button>
                            ))}
                        </div>
                        <div className="hidden shrink-0 items-center gap-1 rounded-full bg-crimson-50 p-1 text-cocoa-700 sm:inline-flex">
                            <button type="button" onClick={() => setViewMode('grid')} className={`cursor-pointer rounded-full px-3 py-1.5 text-[11px] font-semibold transition ${viewMode === 'grid' ? 'bg-white text-crimson-700 shadow-sm' : ''}`}>Grid</button>
                            <button type="button" onClick={() => setViewMode('list')} className={`cursor-pointer rounded-full px-3 py-1.5 text-[11px] font-semibold transition ${viewMode === 'list' ? 'bg-white text-crimson-700 shadow-sm' : ''}`}>List</button>
                        </div>
                    </div>
                    <div className="mt-3 inline-flex items-center gap-1 rounded-full bg-crimson-50 p-1 text-cocoa-700 sm:hidden">
                        <button type="button" onClick={() => setViewMode('grid')} className={`cursor-pointer rounded-full px-3 py-1.5 text-[11px] font-semibold transition ${viewMode === 'grid' ? 'bg-white text-crimson-700 shadow-sm' : ''}`}>Grid</button>
                        <button type="button" onClick={() => setViewMode('list')} className={`cursor-pointer rounded-full px-3 py-1.5 text-[11px] font-semibold transition ${viewMode === 'list' ? 'bg-white text-crimson-700 shadow-sm' : ''}`}>List</button>
                    </div>
                </div>

                <div className={viewMode === 'list' ? 'mt-8 grid gap-3 sm:grid-cols-2' : 'mt-8 grid grid-cols-2 gap-3 sm:gap-6 lg:grid-cols-4'}>
                    {filtered.map((theme, idx) => {
                        const hasStrike = !!theme.strikePrice && theme.strikePrice > theme.basePrice;
                        return (
                            <article
                                key={theme.id}
                                data-lp-reveal="1"
                                className={`${theme.styleToken} lp-reveal lp-d${(idx % 4) + 1} ui-elevated ui-hover-lift overflow-hidden rounded-2xl bg-white ${viewMode === 'list' ? 'flex flex-row' : 'flex flex-col'}`}
                            >
                                <div className={`relative overflow-hidden ${viewMode === 'list' ? 'w-[42%] shrink-0 sm:w-[220px]' : 'aspect-[4/5] w-full'}`}>
                                    <ThemeCoverArt theme={theme} />
                                </div>

                                <div className={`flex flex-1 flex-col justify-between ${viewMode === 'list' ? 'p-3 sm:p-4' : 'p-2.5 sm:p-4'}`}>
                                    <div className="space-y-1.5">
                                        <div className="min-w-0">
                                            <h3 className="truncate text-[13px] font-semibold text-cocoa-900 sm:text-sm">{theme.name}</h3>
                                            <div className="truncate text-[10px] text-cocoa-500 sm:text-[11px]">
                                                {theme.eventTypeName} • {conceptLabel(theme.layoutStyle)}
                                            </div>
                                        </div>
                                        <div className="flex flex-wrap items-baseline gap-1.5">
                                            {hasStrike && (
                                                <span className="text-[10px] text-cocoa-400 line-through tabular-nums sm:text-xs">{formatRupiah(theme.strikePrice!)}</span>
                                            )}
                                            <span className="text-sm font-semibold text-crimson-700 tabular-nums sm:text-base">{formatRupiah(theme.basePrice)}</span>
                                            <span className="text-[10px] text-cocoa-500">dasar</span>
                                        </div>
                                        <div className="flex flex-wrap gap-x-2 gap-y-0.5 text-[9px] text-cocoa-500 sm:text-[11px]">
                                            <span>+Foto {formatRupiah(theme.photoPrice)}</span>
                                            <span>+Video {formatRupiah(theme.videoPrice)}</span>
                                        </div>
                                    </div>
                                    <div className="mt-3 grid grid-cols-2 gap-1.5 sm:gap-2">
                                        <a
                                            href={`/demo/${theme.slug}`}
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            className="ui-btn ui-btn-secondary ui-btn-sm w-full px-1.5 sm:px-2"
                                        >
                                            Demo
                                        </a>
                                        <Link
                                            href={
                                                createUrl === '/invitations/create'
                                                    ? `/invitations/create?theme=${encodeURIComponent(theme.slug)}`
                                                    : `${createUrl}?next=${encodeURIComponent(`/invitations/create?theme=${theme.slug}`)}`
                                            }
                                            className="ui-btn ui-btn-primary ui-btn-sm w-full px-1.5 sm:px-2"
                                        >
                                            Pakai
                                        </Link>
                                    </div>
                                </div>
                            </article>
                        );
                    })}
                </div>
            </div>
        </section>
    );
}
