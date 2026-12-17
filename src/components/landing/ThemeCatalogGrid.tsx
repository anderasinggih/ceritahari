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
                            Pilih jenis acara untuk melihat tema dan contoh isi yang sesuai.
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
                    {filtered.map((theme) => {
                        const tone = photoToneClass(theme.layoutStyle);
                        return (
                            <article
                                key={theme.id}
                                className={`${theme.styleToken} ui-elevated ui-hover-lift flex flex-col overflow-hidden rounded-2xl bg-white`}
                            >
                                <div className="inv-canvas relative aspect-[4/5] w-full overflow-hidden">
                                    {theme.previewUrl ? (
                                        <>
                                            <img
                                                src={theme.previewUrl}
                                                alt={`Tema ${theme.name}`}
                                                loading="lazy"
                                                className={`${tone} h-full w-full object-cover transition duration-500 hover:scale-105`}
                                            />
                                            <div className="inv-cover-scrim absolute inset-0 flex flex-col justify-between p-4 text-white">
                                                <div className="flex items-start justify-between gap-2">
                                                    <span className="rounded-full bg-white/90 px-2.5 py-0.5 text-[10px] font-medium text-cocoa-900">
                                                        {theme.eventTypeName}
                                                    </span>
                                                    <span className="inv-accent-btn rounded-full px-2.5 py-0.5 text-[10px] font-medium">
                                                        {conceptLabel(theme.layoutStyle)}
                                                    </span>
                                                </div>
                                                <div className="pb-1 text-center">
                                                    <div className="text-[11px] text-white/85">{theme.previewSubtitle}</div>
                                                    <div className="mt-0.5 text-xl font-semibold tracking-tight">{theme.previewTitle}</div>
                                                </div>
                                            </div>
                                        </>
                                    ) : (
                                        <div className="flex h-full flex-col items-center justify-center p-6 text-center">
                                            <div className="inv-accent-text text-xs font-medium">{theme.previewBadge}</div>
                                            <div className="mt-2 text-2xl font-semibold">{theme.previewTitle}</div>
                                        </div>
                                    )}
                                </div>

                                <div className="flex flex-1 flex-col justify-between p-4">
                                    <div className="flex items-center justify-between gap-2">
                                        <div>
                                            <h3 className="text-sm font-semibold text-cocoa-900">{theme.name}</h3>
                                            <div className="text-[11px] text-cocoa-500">
                                                Tier {theme.tierLevel.charAt(0).toUpperCase() + theme.tierLevel.slice(1)}
                                            </div>
                                        </div>
                                        <span className="inv-accent-btn h-3.5 w-3.5 rounded-full shadow-sm" />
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
                        );
                    })}
                </div>
            </div>
        </section>
    );
}
