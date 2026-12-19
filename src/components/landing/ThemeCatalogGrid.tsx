'use client';

import Link from 'next/link';
import { useState } from 'react';
import { LayoutGrid, List } from 'lucide-react';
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

const INITIAL_CATALOG_LIMIT = 12;

export function ThemeCatalogGrid({ themes, eventTypes, createUrl }: ThemeCatalogGridProps) {
    const [activeFilter, setActiveFilter] = useState<string>('all');
    const [viewMode, setViewMode] = useState<'grid' | 'list'>('grid');
    const [showAll, setShowAll] = useState(false);

    const filtered = activeFilter === 'all'
        ? themes
        : themes.filter((t) => String(t.eventTypeId) === activeFilter);

    const visibleThemes = showAll ? filtered : filtered.slice(0, INITIAL_CATALOG_LIMIT);
    const remainingCount = Math.max(0, filtered.length - INITIAL_CATALOG_LIMIT);

    const selectFilter = (next: string) => {
        setActiveFilter(next);
        setShowAll(false);
    };

    return (
        <section id="tema" className="apple-band bg-white">
            <div className="mx-auto max-w-6xl px-4 py-16 sm:px-6 sm:py-20">
                <div className="lp-reveal space-y-5" data-lp-reveal="1">
                    <div className="max-w-2xl">
                        <h2 className="text-2xl font-semibold tracking-tight text-cocoa-900 sm:text-3xl">
                            Katalog tema sesuai acara
                        </h2>
                        <p className="mt-2 text-sm leading-relaxed text-cocoa-600">
                            Pilih tema sesuai gaya acara. Setiap cover menampilkan gaya dan tipografi khas temanya.
                        </p>
                    </div>

                    <div className="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                        <div className="no-scrollbar flex min-w-0 flex-1 gap-2 overflow-x-auto pb-1 sm:flex-wrap sm:overflow-visible sm:pb-0">
                            <button
                                type="button"
                                onClick={() => selectFilter('all')}
                                className={`shrink-0 cursor-pointer rounded-full px-4 py-2 text-xs font-medium transition ${
                                    activeFilter === 'all'
                                        ? 'bg-crimson-700 text-white'
                                        : 'bg-crimson-50 text-cocoa-700 hover:bg-crimson-100'
                                }`}
                            >
                                Semua ({themes.length})
                            </button>
                            {eventTypes.map((et) => (
                                <button
                                    key={et.id}
                                    type="button"
                                    onClick={() => selectFilter(String(et.id))}
                                    className={`shrink-0 cursor-pointer rounded-full px-4 py-2 text-xs font-medium transition ${
                                        activeFilter === String(et.id)
                                            ? 'bg-crimson-700 text-white'
                                            : 'bg-crimson-50 text-cocoa-700 hover:bg-crimson-100'
                                    }`}
                                >
                                    {et.name}
                                </button>
                            ))}
                        </div>

                        <div className="inline-flex w-fit shrink-0 items-center gap-1 rounded-full bg-crimson-50 p-1 text-cocoa-700">
                            <button
                                type="button"
                                onClick={() => setViewMode('grid')}
                                aria-label="Tampilan grid"
                                className={`inline-flex cursor-pointer items-center gap-1.5 rounded-full px-3 py-1.5 text-xs font-medium transition ${
                                    viewMode === 'grid' ? 'bg-white text-crimson-700 shadow-sm' : 'hover:text-cocoa-900'
                                }`}
                            >
                                <LayoutGrid className="h-3.5 w-3.5" aria-hidden="true" />
                                <span>Grid</span>
                            </button>
                            <button
                                type="button"
                                onClick={() => setViewMode('list')}
                                aria-label="Tampilan list"
                                className={`inline-flex cursor-pointer items-center gap-1.5 rounded-full px-3 py-1.5 text-xs font-medium transition ${
                                    viewMode === 'list' ? 'bg-white text-crimson-700 shadow-sm' : 'hover:text-cocoa-900'
                                }`}
                            >
                                <List className="h-3.5 w-3.5" aria-hidden="true" />
                                <span>List</span>
                            </button>
                        </div>
                    </div>
                </div>

                <div
                    className={
                        viewMode === 'list'
                            ? 'mt-8 grid gap-4 sm:grid-cols-2'
                            : 'mt-8 grid grid-cols-2 gap-3 sm:gap-5 lg:grid-cols-4'
                    }
                >
                    {visibleThemes.map((theme, idx) => {
                        const hasStrike = !!theme.strikePrice && theme.strikePrice > theme.basePrice;
                        const useHref =
                            createUrl === '/invitations/create'
                                ? `/invitations/create?theme=${encodeURIComponent(theme.slug)}`
                                : `${createUrl}?next=${encodeURIComponent(`/invitations/create?theme=${theme.slug}`)}`;

                        return (
                            <article
                                key={theme.id}
                                data-lp-reveal="1"
                                className={`${theme.styleToken} lp-reveal lp-d${(idx % 4) + 1} ui-hover-lift overflow-hidden rounded-2xl border border-cream-300/80 bg-white ${
                                    viewMode === 'list' ? 'flex flex-row' : 'flex flex-col'
                                }`}
                            >
                                <div
                                    className={`relative overflow-hidden ${
                                        viewMode === 'list'
                                            ? 'w-[40%] shrink-0 sm:w-[200px]'
                                            : 'aspect-[4/5] w-full'
                                    }`}
                                >
                                    <ThemeCoverArt theme={theme} />
                                </div>

                                <div className="flex flex-1 flex-col justify-between p-3 sm:p-4">
                                    <div className="space-y-1.5">
                                        <div className="min-w-0">
                                            <h3 className="truncate text-sm font-semibold text-cocoa-900">{theme.name}</h3>
                                            <div className="truncate text-[11px] text-cocoa-500">
                                                {theme.eventTypeName} • {conceptLabel(theme.layoutStyle)}
                                            </div>
                                        </div>
                                        <div className="flex flex-wrap items-baseline gap-1.5">
                                            {hasStrike && (
                                                <span className="text-[11px] text-cocoa-400 line-through tabular-nums">
                                                    {formatRupiah(theme.strikePrice!)}
                                                </span>
                                            )}
                                            <span className="text-sm font-semibold text-crimson-700 tabular-nums sm:text-base">
                                                {formatRupiah(theme.basePrice)}
                                            </span>
                                            <span className="text-[10px] text-cocoa-500">dasar</span>
                                        </div>
                                        <div className="flex flex-wrap gap-x-2 gap-y-0.5 text-[10px] text-cocoa-500 sm:text-[11px]">
                                            <span>+Foto {formatRupiah(theme.photoPrice)}</span>
                                            <span>+Video {formatRupiah(theme.videoPrice)}</span>
                                        </div>
                                    </div>

                                    <div className="mt-3 grid grid-cols-2 gap-2">
                                        <a
                                            href={`/demo/${theme.slug}`}
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            className="ui-btn ui-btn-secondary ui-btn-sm w-full px-2"
                                        >
                                            Demo
                                        </a>
                                        <Link href={useHref} className="ui-btn ui-btn-primary ui-btn-sm w-full px-2">
                                            Pakai
                                        </Link>
                                    </div>
                                </div>
                            </article>
                        );
                    })}
                </div>

                {remainingCount > 0 && (
                    <div className="mt-8 flex justify-center">
                        <button
                            type="button"
                            onClick={() => setShowAll((prev) => !prev)}
                            className="ui-btn ui-btn-secondary ui-btn-md cursor-pointer rounded-full px-6"
                        >
                            {showAll ? 'Tampilkan lebih sedikit' : `Lihat lebih banyak (${remainingCount} tema)`}
                        </button>
                    </div>
                )}
            </div>
        </section>
    );
}
