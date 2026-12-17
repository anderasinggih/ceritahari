'use client';

import Link from 'next/link';
import { useCallback, useEffect, useRef, useState } from 'react';
import type { InvitationWishView, PublicInvitationViewModel } from '@/lib/demo-content';
import { formatDateId } from '@/lib/format';
import {
    ALLOWED_EMOJIS,
    FRESH_LAYOUTS,
    SPECIAL_COVER_LAYOUTS,
    elevationClass,
    isDarkStyle,
    mapToneClass,
} from '@/lib/themes';
import { BrandLogo } from '@/components/ui/BrandLogo';
import { GuestQrCard } from '@/components/ui/GuestQrCard';
import { ThemeMap } from '@/components/ui/ThemeMap';
import { CoverStage } from './CoverStage';
import { ThemeDecor } from './ThemeDecor';

interface InvitationExperienceProps {
    data: PublicInvitationViewModel;
}

export function InvitationExperience({ data }: InvitationExperienceProps) {
    const [opened, setOpened] = useState(false);
    const [envStage, setEnvStage] = useState(0);
    const [playing, setPlaying] = useState(false);
    const [autoScrolling, setAutoScrolling] = useState(false);
    const [lightboxUrl, setLightboxUrl] = useState('');
    const [copiedKey, setCopiedKey] = useState('');

    const [rsvpStatus, setRsvpStatus] = useState<'attending' | 'declined'>('attending');
    const [rsvpName, setRsvpName] = useState(data.guestName || '');
    const [rsvpCount, setRsvpCount] = useState(1);
    const [rsvpSession, setRsvpSession] = useState('');
    const [rsvpNote, setRsvpNote] = useState('');
    const [rsvpFeedback, setRsvpFeedback] = useState('');
    const [rsvpToken, setRsvpToken] = useState(data.guest?.checkinToken || (data.isDemo ? 'DEMO0TIKET01' : ''));

    const [wishName, setWishName] = useState(data.guestName || '');
    const [wishMessage, setWishMessage] = useState('');
    const [wishFeedback, setWishFeedback] = useState('');
    const [wishes, setWishes] = useState<InvitationWishView[]>(data.wishes);

    const [countdown, setCountdown] = useState({ d: '00', h: '00', m: '00', s: '00' });

    const snapRootRef = useRef<HTMLDivElement | null>(null);
    const firstSlideRef = useRef<HTMLElement | null>(null);
    const audioRef = useRef<HTMLAudioElement | null>(null);
    const autoScrollRef = useRef<number | null>(null);
    const busyRef = useRef(false);
    const armedRef = useRef(false);
    const touchStartYRef = useRef(0);

    const isDark = isDarkStyle(data.theme.styleToken);
    const elevClass = elevationClass(data.theme.cardElevation);
    const mapTone = mapToneClass(data.theme.mapStyleVariant);
    const layoutStyle = data.theme.layoutStyle;
    const isFresh = (FRESH_LAYOUTS as readonly string[]).includes(layoutStyle);
    const isSpecialCover = (SPECIAL_COVER_LAYOUTS as readonly string[]).includes(layoutStyle);
    const isSwipeOnly = layoutStyle === 'boarding_pass';
    const hasAudio = Boolean(data.audioUrl || data.youtubeVideoId);

    const coverSection = data.sections.find((s) => s.sectionKey === 'cover');
    const coverHeading = coverSection?.contentJson?.heading || data.title;
    const coverSubheading = coverSection?.contentJson?.subheading || formatDateId(data.eventDate);
    const coverBody = coverSection?.contentJson?.body || '';
    const eventYear = data.eventDate ? data.eventDate.slice(0, 4) : String(new Date().getFullYear());

    useEffect(() => {
        const timer = window.setTimeout(() => {
            armedRef.current = true;
        }, 420);
        return () => window.clearTimeout(timer);
    }, []);

    useEffect(() => {
        if (!data.eventDate) {
            return;
        }
        const target = new Date(`${data.eventDate}T09:00:00`).getTime();
        const tick = () => {
            const diff = target - Date.now();
            if (Number.isNaN(target) || diff <= 0) {
                setCountdown({ d: '00', h: '00', m: '00', s: '00' });
                return;
            }
            const total = Math.floor(diff / 1000);
            setCountdown({
                d: String(Math.floor(total / 86400)).padStart(2, '0'),
                h: String(Math.floor((total % 86400) / 3600)).padStart(2, '0'),
                m: String(Math.floor((total % 3600) / 60)).padStart(2, '0'),
                s: String(total % 60).padStart(2, '0'),
            });
        };
        tick();
        const id = window.setInterval(tick, 1000);
        return () => window.clearInterval(id);
    }, [data.eventDate]);

    const stopAutoScroll = useCallback(() => {
        setAutoScrolling(false);
        if (autoScrollRef.current !== null) {
            window.clearInterval(autoScrollRef.current);
            autoScrollRef.current = null;
        }
    }, []);

    const startAutoScroll = useCallback(() => {
        const container = snapRootRef.current;
        if (!container) {
            return;
        }
        stopAutoScroll();
        setAutoScrolling(true);
        autoScrollRef.current = window.setInterval(() => {
            const slides = Array.from(container.querySelectorAll('.inv-slide')) as HTMLElement[];
            const nextSlide = slides.find((el) => el.offsetTop > container.scrollTop + 40);
            if (!nextSlide) {
                stopAutoScroll();
                return;
            }
            nextSlide.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }, 5200);
    }, [stopAutoScroll]);

    useEffect(() => {
        return () => stopAutoScroll();
    }, [stopAutoScroll]);

    const openInvitation = useCallback(() => {
        if (opened || busyRef.current) {
            return;
        }
        busyRef.current = true;
        if (data.audioUrl && audioRef.current) {
            audioRef.current.play().then(() => setPlaying(true)).catch(() => {});
        } else if (data.youtubeVideoId) {
            setPlaying(true);
        }
        setEnvStage(1);
        window.setTimeout(() => setEnvStage(2), 240);
        window.setTimeout(() => {
            setOpened(true);
            busyRef.current = false;
            window.setTimeout(() => {
                firstSlideRef.current?.scrollIntoView({ behavior: 'smooth', block: 'start' });
                startAutoScroll();
            }, 80);
        }, isSpecialCover ? 480 : 820);
    }, [data.audioUrl, data.youtubeVideoId, isSpecialCover, opened, startAutoScroll]);

    const toggleAudio = () => {
        if (data.youtubeVideoId) {
            setPlaying((p) => !p);
            return;
        }
        const el = audioRef.current;
        if (!el) return;
        if (playing) {
            el.pause();
            setPlaying(false);
        } else {
            el.play().then(() => setPlaying(true)).catch(() => {});
        }
    };

    const copyText = async (text: string, key: string) => {
        try {
            await navigator.clipboard.writeText(text);
            setCopiedKey(key);
            window.setTimeout(() => setCopiedKey((c) => (c === key ? '' : c)), 2000);
        } catch {
            return;
        }
    };

    const submitRsvp = async (e: React.FormEvent) => {
        e.preventDefault();
        setRsvpFeedback('');
        const res = await fetch(`/api/public/${data.slug}/rsvp`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                guestToken: data.guest?.slugToken ?? null,
                name: rsvpName,
                rsvpStatus,
                attendingCount: rsvpCount,
                rsvpSession: rsvpSession || null,
                rsvpNote: rsvpNote || null,
            }),
        });
        const json = await res.json();
        if (!res.ok) {
            setRsvpFeedback(json.error || 'Gagal menyimpan konfirmasi.');
            return;
        }
        setRsvpFeedback(json.message);
        if (json.checkinToken) {
            setRsvpToken(json.checkinToken);
        }
    };

    const submitWish = async (e: React.FormEvent) => {
        e.preventDefault();
        setWishFeedback('');
        const res = await fetch(`/api/public/${data.slug}/wishes`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                guestToken: data.guest?.slugToken ?? null,
                senderName: wishName,
                message: wishMessage,
            }),
        });
        const json = await res.json();
        if (!res.ok) {
            setWishFeedback(json.error || 'Gagal mengirim ucapan.');
            return;
        }
        setWishFeedback(json.message);
        setWishMessage('');
        if (json.wish) {
            setWishes((prev) => [json.wish, ...prev]);
        }
    };

    const toggleReaction = async (wishId: number, emoji: string) => {
        if (data.isPreview) {
            setWishes((prev) =>
                prev.map((w) => {
                    if (w.id !== wishId) return w;
                    const active = w.activeEmojis.includes(emoji)
                        ? w.activeEmojis.filter((k) => k !== emoji)
                        : [...w.activeEmojis, emoji];
                    const delta = w.activeEmojis.includes(emoji) ? -1 : 1;
                    return {
                        ...w,
                        activeEmojis: active,
                        reactionCounts: { ...w.reactionCounts, [emoji]: Math.max(0, (w.reactionCounts[emoji] || 0) + delta) },
                    };
                }),
            );
            return;
        }

        const res = await fetch(`/api/public/${data.slug}/wishes/${wishId}/react`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ emoji }),
        });
        if (!res.ok) return;
        const json = await res.json();
        setWishes((prev) =>
            prev.map((w) => (w.id === wishId ? { ...w, reactionCounts: json.counts, activeEmojis: json.active } : w)),
        );
    };

    const pickPhotos = (idx: number): [string | null, string | null] => {
        const pool = data.slidePhotoPool;
        if (pool.length === 0 || data.theme.slideBgMode === 'editorial_clean') {
            return [null, null];
        }
        const a = pool[idx % pool.length];
        const b = pool.length > 1 ? pool[(idx + 1) % pool.length] : null;
        if (data.theme.slideBgMode === 'photo_alternate' && idx % 2 === 1) {
            return [a, null];
        }
        return [a, b];
    };

    const contentSections = data.sections.filter((s) => s.sectionKey !== 'cover');
    let firstAttached = false;

    return (
        <div className={`${data.theme.styleToken} inv-lay-${layoutStyle} inv-stage min-h-screen font-sans antialiased`}>
            {data.isPreview && (
                <div className="fixed top-0 right-0 left-0 z-50 bg-cocoa-950/95 px-3 py-2 text-[11px] text-white shadow-md">
                    <div className="mx-auto flex max-w-[440px] items-center justify-between gap-2">
                        {data.isDemo ? (
                            <>
                                <span className="truncate">
                                    Demo Tema <strong>{data.theme.name}</strong>
                                </span>
                                <div className="flex shrink-0 items-center gap-2">
                                    <Link href="/register" className="rounded-md bg-crimson-700 px-2.5 py-1 font-medium text-white">
                                        Pakai
                                    </Link>
                                    <Link href="/" className="underline">
                                        Tutup
                                    </Link>
                                </div>
                            </>
                        ) : (
                            <>
                                <span className="truncate">
                                    Mode Pratinjau | <strong>{data.status}</strong>
                                </span>
                                <Link href={`/invitations/${data.id}/edit`} className="shrink-0 underline">
                                    Editor
                                </Link>
                            </>
                        )}
                    </div>
                </div>
            )}

            <div
                onWheel={(e) => {
                    if (opened && autoScrolling) {
                        stopAutoScroll();
                        return;
                    }
                    if (!isSwipeOnly && armedRef.current && !opened && e.deltaY > 24) {
                        openInvitation();
                    }
                }}
                onTouchStart={(e) => {
                    if (opened && autoScrolling) stopAutoScroll();
                    touchStartYRef.current = e.touches[0]?.clientY || 0;
                }}
                onTouchMove={(e) => {
                    const y = e.touches[0]?.clientY || 0;
                    if (!isSwipeOnly && armedRef.current && !opened && touchStartYRef.current - y > 36) {
                        openInvitation();
                    }
                }}
                className="inv-sheet relative mx-auto max-w-[440px]"
            >
                <ThemeDecor
                    layoutStyle={layoutStyle}
                    overlayVariant={data.theme.overlayVariant}
                    openingVariant={data.theme.openingVariant}
                    opened={opened}
                    envStage={envStage}
                    isSpecialCover={isSpecialCover}
                />

                {data.youtubeVideoId && playing && (
                    <div className="sr-only-player" aria-hidden="true">
                        <iframe
                            src={`https://www.youtube.com/embed/${data.youtubeVideoId}?autoplay=1&loop=1&playlist=${data.youtubeVideoId}&start=${data.youtubeStartSeconds}`}
                            title="Musik undangan"
                            allow="autoplay"
                        />
                    </div>
                )}

                {data.audioUrl && !data.youtubeVideoId && (
                    <audio ref={audioRef} loop preload="none">
                        <source src={data.audioUrl} />
                    </audio>
                )}

                {opened && (
                    <div className="fixed right-4 bottom-5 z-40 flex flex-col gap-2">
                        <button
                            type="button"
                            onClick={() => (autoScrolling ? stopAutoScroll() : startAutoScroll())}
                            aria-label={autoScrolling ? 'Hentikan gulir otomatis' : 'Mulai gulir otomatis'}
                            className="inv-surface inv-border inline-flex h-10 w-10 items-center justify-center rounded-full shadow-lg ring-1"
                        >
                            {autoScrolling ? (
                                <svg className="inv-accent-text h-4 w-4" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M6 5h4v14H6zm8 0h4v14h-4z" />
                                </svg>
                            ) : (
                                <svg className="inv-accent-text h-4 w-4" fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24">
                                    <path strokeLinecap="round" strokeLinejoin="round" d="M19 9l-7 7-7-7" />
                                </svg>
                            )}
                        </button>

                        {hasAudio && (
                            <button
                                type="button"
                                onClick={toggleAudio}
                                aria-label="Putar atau jeda musik"
                                className="inv-accent-btn inline-flex h-10 w-10 items-center justify-center rounded-full shadow-lg"
                            >
                                {playing ? (
                                    <svg className="anim-vinyl-spin h-4 w-4" fill="none" stroke="currentColor" strokeWidth="2" viewBox="0 0 24 24">
                                        <circle cx="12" cy="12" r="9" />
                                        <circle cx="12" cy="12" r="2.5" />
                                    </svg>
                                ) : (
                                    <svg className="h-4 w-4" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M8 5v14l11-7z" />
                                    </svg>
                                )}
                            </button>
                        )}
                    </div>
                )}

                <div ref={snapRootRef} className={opened ? 'inv-snap-root no-scrollbar' : 'h-dvh overflow-hidden'}>
                    <section className={`inv-slide relative flex flex-col justify-between overflow-hidden ${data.isPreview ? 'pt-10' : ''}`}>
                        <CoverStage
                            data={data}
                            coverHeading={coverHeading}
                            coverSubheading={coverSubheading}
                            coverBody={coverBody}
                            eventYear={eventYear}
                            opened={opened}
                            envStage={envStage}
                            onOpen={openInvitation}
                        />
                    </section>

                    {opened && (
                        <div>
                            {contentSections.map((section, idx) => {
                                const c = section.contentJson || {};
                                const [bgA, bgB] = pickPhotos(idx);
                                const attachFirst = !firstAttached;
                                const scrimClass = isDark ? 'inv-slide-photo-scrim-dark' : 'inv-slide-photo-scrim-light';

                                if (section.sectionKey === 'quote') {
                                    firstAttached = true;
                                    return (
                                        <section key={section.sectionKey} ref={attachFirst ? firstSlideRef : undefined} className="inv-slide relative flex flex-col justify-center overflow-hidden px-6 py-14">
                                            {bgA && (
                                                <>
                                                    <img src={bgA} alt="" aria-hidden="true" className={bgB ? 'inv-fade-photo-a' : 'inv-slide-photo-bg'} />
                                                    {bgB && <img src={bgB} alt="" aria-hidden="true" className="inv-fade-photo-b" />}
                                                    <div className={scrimClass} />
                                                    <div className="inv-slide-feather-top" />
                                                    <div className="inv-slide-feather-bottom" />
                                                </>
                                            )}
                                            <div className="relative z-10 space-y-6">
                                                {(c.body || c.heading) && (
                                                    <div className={`${elevClass} inv-surface rounded-2xl px-6 py-7 text-center`}>
                                                        <div className="inv-accent-text text-xs font-semibold">
                                                            {layoutStyle === 'netflix' ? 'Sinopsis Cerita' : layoutStyle === 'spotify' ? 'Lirik Pembuka' : section.title}
                                                        </div>
                                                        {c.heading && <h2 className="mt-2 text-xl font-semibold tracking-tight">{c.heading}</h2>}
                                                        {c.body && <p className={`inv-muted mt-3 whitespace-pre-line text-sm leading-relaxed ${layoutStyle === 'newspaper' ? 'news-dropcap text-left' : ''}`}>{c.body}</p>}
                                                        {c.subheading && <p className="inv-accent-text mt-3 text-xs font-semibold">{c.subheading}</p>}
                                                    </div>
                                                )}
                                                {data.eventDate && (
                                                    <div className={`${elevClass} inv-surface rounded-2xl p-6 text-center`}>
                                                        <div className="inv-muted text-xs font-medium">Menuju Hari Acara</div>
                                                        <div className="mt-4 grid grid-cols-4 gap-2 tabular-nums">
                                                            {[
                                                                { v: countdown.d, l: 'Hari' },
                                                                { v: countdown.h, l: 'Jam' },
                                                                { v: countdown.m, l: 'Menit' },
                                                                { v: countdown.s, l: 'Detik' },
                                                            ].map((item) => (
                                                                <div key={item.l} className="inv-tint rounded-xl py-3">
                                                                    <div className="text-xl font-semibold">{item.v}</div>
                                                                    <div className="inv-muted text-[11px]">{item.l}</div>
                                                                </div>
                                                            ))}
                                                        </div>
                                                    </div>
                                                )}
                                            </div>
                                        </section>
                                    );
                                }

                                if (section.sectionKey === 'hosts') {
                                    firstAttached = true;
                                    const people = [
                                        c.primary_name ? { name: c.primary_name, detail: c.primary_detail || '', photo: data.coverUrl } : null,
                                        data.isCoupleEvent && c.secondary_name ? { name: c.secondary_name, detail: c.secondary_detail || '', photo: bgB || bgA || data.coverUrl } : null,
                                    ].filter((p): p is { name: string; detail: string; photo: string | null } => p !== null);

                                    const interludeA = data.galleries[1];
                                    const interludeB = data.galleries[0];

                                    return (
                                        <div key={section.sectionKey}>
                                            <section ref={attachFirst ? firstSlideRef : undefined} className="inv-slide relative flex flex-col justify-center overflow-hidden px-6 py-14">
                                                {bgA && (
                                                    <>
                                                        <img src={bgA} alt="" aria-hidden="true" className={bgB ? 'inv-fade-photo-a' : 'inv-slide-photo-bg'} />
                                                        {bgB && <img src={bgB} alt="" aria-hidden="true" className="inv-fade-photo-b" />}
                                                        <div className={scrimClass} />
                                                        <div className="inv-slide-feather-top" />
                                                        <div className="inv-slide-feather-bottom" />
                                                    </>
                                                )}
                                                {isFresh ? (
                                                    <div className={`host-${layoutStyle} relative z-10 space-y-5 text-center`}>
                                                        <div className={`inv-surface ${elevClass} px-5 py-5`}>
                                                            <div className="inv-accent-text text-xs font-semibold">{section.title}</div>
                                                            {c.body && <p className="inv-muted mt-2 text-xs leading-relaxed">{c.body}</p>}
                                                        </div>
                                                        <div className={`grid gap-4 ${people.length > 1 ? 'grid-cols-2' : 'mx-auto w-3/5'}`}>
                                                            {people.map((person) => (
                                                                <div key={person.name} className="space-y-2.5">
                                                                    {person.photo && (
                                                                        <div className="host-photo">
                                                                            <img src={person.photo} alt={person.name} loading="lazy" />
                                                                        </div>
                                                                    )}
                                                                    <div className={`inv-surface ${elevClass} px-3 py-3`}>
                                                                        <div className="text-base font-semibold leading-snug">{person.name}</div>
                                                                        {person.detail && <div className="inv-muted mt-1 text-[11px] leading-relaxed">{person.detail}</div>}
                                                                    </div>
                                                                </div>
                                                            ))}
                                                        </div>
                                                    </div>
                                                ) : (
                                                    <div className={`${elevClass} inv-surface relative z-10 rounded-2xl px-6 py-8 text-center`}>
                                                        {data.coverUrl && (
                                                            <div className="mx-auto mb-4 h-24 w-20 overflow-hidden rounded-t-full shadow-md ring-2 ring-crimson-700/20">
                                                                <img src={data.coverUrl} alt={data.title} className="h-full w-full object-cover" />
                                                            </div>
                                                        )}
                                                        <div className="inv-accent-text text-xs font-semibold">{section.title}</div>
                                                        {c.body && <p className="inv-muted mt-2.5 text-xs leading-relaxed">{c.body}</p>}
                                                        <div className="mt-6 space-y-5">
                                                            {c.primary_name && (
                                                                <div>
                                                                    <div className="text-2xl font-semibold tracking-tight">{c.primary_name}</div>
                                                                    {c.primary_detail && <div className="inv-muted mt-1 text-xs">{c.primary_detail}</div>}
                                                                </div>
                                                            )}
                                                            {data.isCoupleEvent && c.primary_name && c.secondary_name && (
                                                                <div className="flex items-center justify-center gap-3">
                                                                    <span className="h-px w-10 bg-current opacity-20" />
                                                                    <span className="inv-accent-text text-lg font-semibold">&amp;</span>
                                                                    <span className="h-px w-10 bg-current opacity-20" />
                                                                </div>
                                                            )}
                                                            {data.isCoupleEvent && c.secondary_name && (
                                                                <div>
                                                                    <div className="text-2xl font-semibold tracking-tight">{c.secondary_name}</div>
                                                                    {c.secondary_detail && <div className="inv-muted mt-1 text-xs">{c.secondary_detail}</div>}
                                                                </div>
                                                            )}
                                                        </div>
                                                    </div>
                                                )}
                                            </section>

                                            {interludeA && interludeB && (
                                                <section className="inv-slide relative flex flex-col justify-end overflow-hidden">
                                                    <img src={interludeA.imagePath} alt={interludeA.caption || data.title} loading="lazy" className="anim-cover-zoom absolute inset-0 h-full w-full object-cover" />
                                                    <div className="inv-cover-scrim absolute inset-0" />
                                                    <div className="inv-slide-feather-top" />
                                                    <div className="inv-slide-feather-bottom" />
                                                    <div className="relative z-10 flex items-end justify-between gap-4 px-6 pb-16 text-white">
                                                        <div>
                                                            <div className="text-xs font-medium text-white/80">{interludeA.caption || data.eventTypeName}</div>
                                                            <div className="mt-1 text-2xl font-semibold tracking-tight">{coverHeading}</div>
                                                        </div>
                                                        <div className="polaroid-card polaroid-tilt-r w-24 shrink-0">
                                                            <img src={interludeB.imagePath} alt="" className="h-24 w-full rounded-xs object-cover" />
                                                        </div>
                                                    </div>
                                                </section>
                                            )}
                                        </div>
                                    );
                                }

                                if (section.sectionKey === 'events' && data.events.length > 0) {
                                    firstAttached = true;
                                    return (
                                        <section key={section.sectionKey} ref={attachFirst ? firstSlideRef : undefined} className="inv-slide relative flex flex-col justify-center overflow-hidden px-6 py-14">
                                            {bgA && (
                                                <>
                                                    <img src={bgA} alt="" aria-hidden="true" className="inv-slide-photo-bg" />
                                                    <div className={scrimClass} />
                                                    <div className="inv-slide-feather-top" />
                                                    <div className="inv-slide-feather-bottom" />
                                                </>
                                            )}
                                            <div className="relative z-10 space-y-4">
                                                <div className="inv-surface rounded-2xl px-5 py-4 text-center shadow-sm">
                                                    <div className="inv-accent-text text-xs font-semibold">{section.title}</div>
                                                    {c.heading && <h2 className="mt-1 text-xl font-semibold tracking-tight">{c.heading}</h2>}
                                                </div>
                                                {data.events.map((ev) => (
                                                    <div key={ev.id} className={`${elevClass} inv-surface space-y-3 rounded-2xl p-5`}>
                                                        <div className="flex items-start justify-between gap-2">
                                                            <div>
                                                                <h3 className="text-base font-semibold">{ev.name}</h3>
                                                                <div className="inv-muted mt-0.5 text-xs">{formatDateId(ev.eventDate)}</div>
                                                            </div>
                                                            <span className="inv-tint rounded-full px-3 py-1 text-[11px] font-medium tabular-nums">
                                                                {ev.startTime.slice(0, 5)}{ev.endTime ? ` - ${ev.endTime.slice(0, 5)}` : ''}
                                                            </span>
                                                        </div>
                                                        <div className="text-xs leading-relaxed">
                                                            <div className="font-semibold">{ev.venueName}</div>
                                                            <div className="inv-muted mt-0.5">{ev.venueAddress}</div>
                                                        </div>
                                                        {ev.latitude !== null && ev.longitude !== null && (
                                                            <ThemeMap
                                                                lat={ev.latitude}
                                                                lng={ev.longitude}
                                                                venueName={ev.venueName}
                                                                mapUrl={ev.mapUrl}
                                                                toneClass={mapTone}
                                                            />
                                                        )}
                                                        {ev.mapUrl && (
                                                            <a
                                                                href={ev.mapUrl}
                                                                target="_blank"
                                                                rel="noopener noreferrer"
                                                                className="inv-accent-btn block w-full rounded-xl py-2.5 text-center text-xs font-medium"
                                                            >
                                                                Buka Google Maps
                                                            </a>
                                                        )}
                                                    </div>
                                                ))}
                                            </div>
                                        </section>
                                    );
                                }

                                if (section.sectionKey === 'story' && (c.heading || c.body)) {
                                    firstAttached = true;
                                    return (
                                        <section key={section.sectionKey} ref={attachFirst ? firstSlideRef : undefined} className="inv-slide relative flex flex-col justify-center overflow-hidden px-6 py-14">
                                            {bgA && (
                                                <>
                                                    <img src={bgA} alt="" aria-hidden="true" className={bgB ? 'inv-fade-photo-a' : 'inv-slide-photo-bg'} />
                                                    {bgB && <img src={bgB} alt="" aria-hidden="true" className="inv-fade-photo-b" />}
                                                    <div className={scrimClass} />
                                                    <div className="inv-slide-feather-top" />
                                                    <div className="inv-slide-feather-bottom" />
                                                </>
                                            )}
                                            <div className={`${elevClass} inv-surface relative z-10 rounded-2xl p-6`}>
                                                <div className="inv-accent-text text-xs font-semibold">{section.title}</div>
                                                {c.heading && <h2 className="mt-1.5 text-xl font-semibold tracking-tight">{c.heading}</h2>}
                                                {c.subheading && <div className="inv-muted mt-0.5 text-xs">{c.subheading}</div>}
                                                {c.body && <p className="inv-muted mt-3 whitespace-pre-line text-sm leading-relaxed">{c.body}</p>}
                                            </div>
                                        </section>
                                    );
                                }

                                if (section.sectionKey === 'gallery' && data.galleries.length > 0) {
                                    firstAttached = true;
                                    return (
                                        <section key={section.sectionKey} ref={attachFirst ? firstSlideRef : undefined} className="inv-slide relative flex flex-col justify-center overflow-hidden px-6 py-14">
                                            {bgA && (
                                                <>
                                                    <img src={bgA} alt="" aria-hidden="true" className="inv-slide-photo-bg" />
                                                    <div className={scrimClass} />
                                                    <div className="inv-slide-feather-top" />
                                                    <div className="inv-slide-feather-bottom" />
                                                </>
                                            )}
                                            <div className="relative z-10 space-y-5">
                                                <div className="inv-surface rounded-2xl px-5 py-3.5 text-center shadow-sm">
                                                    <div className="inv-accent-text text-xs font-semibold">{section.title}</div>
                                                    {c.heading && <h2 className="mt-0.5 text-lg font-semibold">{c.heading}</h2>}
                                                </div>
                                                <div className="grid grid-cols-2 gap-3">
                                                    {data.galleries.map((photo, pIdx) => (
                                                        <button
                                                            key={photo.id}
                                                            type="button"
                                                            onClick={() => setLightboxUrl(photo.imagePath)}
                                                            className={`overflow-hidden text-left ${
                                                                layoutStyle === 'boarding_pass'
                                                                    ? `polaroid-card ${pIdx % 2 === 0 ? 'polaroid-tilt-l' : 'polaroid-tilt-r'}`
                                                                    : 'rounded-2xl shadow-md'
                                                            }`}
                                                        >
                                                            <img src={photo.imagePath} alt={photo.caption || 'Foto galeri'} loading="lazy" className="aspect-[4/5] w-full object-cover" />
                                                            {photo.caption && layoutStyle === 'boarding_pass' && (
                                                                <div className="mt-1.5 truncate text-center text-[10px] font-medium">{photo.caption}</div>
                                                            )}
                                                        </button>
                                                    ))}
                                                </div>
                                            </div>
                                        </section>
                                    );
                                }

                                if (section.sectionKey === 'gifts' && data.allowDigitalGift && data.gifts.length > 0) {
                                    firstAttached = true;
                                    return (
                                        <section key={section.sectionKey} ref={attachFirst ? firstSlideRef : undefined} className="inv-slide relative flex flex-col justify-center overflow-hidden px-6 py-14">
                                            {bgA && (
                                                <>
                                                    <img src={bgA} alt="" aria-hidden="true" className="inv-slide-photo-bg" />
                                                    <div className={scrimClass} />
                                                    <div className="inv-slide-feather-top" />
                                                    <div className="inv-slide-feather-bottom" />
                                                </>
                                            )}
                                            <div className={`${elevClass} inv-surface relative z-10 space-y-4 rounded-2xl p-6 text-center`}>
                                                <div className="inv-accent-text text-xs font-semibold">{section.title}</div>
                                                {c.body && <p className="inv-muted text-xs leading-relaxed">{c.body}</p>}
                                                <div className="space-y-3 pt-2 text-left">
                                                    {data.gifts.map((gift) => (
                                                        <div key={gift.id} className="inv-tint rounded-xl p-4">
                                                            <div className="flex items-center justify-between gap-2">
                                                                <div>
                                                                    <div className="text-xs font-semibold">{gift.providerName}</div>
                                                                    <div className="mt-0.5 text-sm font-semibold tabular-nums">{gift.accountNumber}</div>
                                                                    <div className="inv-muted text-[11px]">a.n. {gift.accountHolder}</div>
                                                                </div>
                                                                <button
                                                                    type="button"
                                                                    onClick={() => copyText(gift.accountNumber, `gift-${gift.id}`)}
                                                                    className="inv-accent-btn shrink-0 rounded-lg px-3 py-1.5 text-xs font-medium"
                                                                >
                                                                    {copiedKey === `gift-${gift.id}` ? 'Tersalin' : 'Salin'}
                                                                </button>
                                                            </div>
                                                            {gift.qrisImagePath && (
                                                                <img src={gift.qrisImagePath} alt={`QRIS ${gift.providerName}`} className="mx-auto mt-3 h-40 w-40 rounded-lg bg-white p-1.5 object-contain" />
                                                            )}
                                                        </div>
                                                    ))}
                                                </div>
                                            </div>
                                        </section>
                                    );
                                }

                                if (section.sectionKey === 'rsvp' && data.allowRsvp) {
                                    firstAttached = true;
                                    return (
                                        <section key={section.sectionKey} ref={attachFirst ? firstSlideRef : undefined} className="inv-slide relative flex flex-col justify-center overflow-hidden px-6 py-14">
                                            {bgA && (
                                                <>
                                                    <img src={bgA} alt="" aria-hidden="true" className="inv-slide-photo-bg" />
                                                    <div className={scrimClass} />
                                                    <div className="inv-slide-feather-top" />
                                                    <div className="inv-slide-feather-bottom" />
                                                </>
                                            )}
                                            <div className={`${elevClass} inv-surface relative z-10 space-y-6 rounded-2xl p-6`}>
                                                <div className="text-center">
                                                    <div className="inv-accent-text text-xs font-semibold">{section.title}</div>
                                                    {c.heading && <h2 className="mt-1 text-xl font-semibold tracking-tight">{c.heading}</h2>}
                                                </div>

                                                {!data.isPreview && (
                                                    <>
                                                        <form onSubmit={submitRsvp} className="space-y-3 border-b inv-border pb-5">
                                                            <input value={rsvpName} onChange={(e) => setRsvpName(e.target.value)} required placeholder="Nama Lengkap" className="inv-border w-full rounded-xl border bg-transparent px-3.5 py-2.5 text-sm" />
                                                            <div className="grid grid-cols-2 gap-2.5">
                                                                <select value={rsvpStatus} onChange={(e) => setRsvpStatus(e.target.value as 'attending' | 'declined')} className="ui-select inv-border rounded-xl border bg-transparent px-3 py-2.5 text-sm">
                                                                    <option value="attending">Hadir</option>
                                                                    <option value="declined">Berhalangan</option>
                                                                </select>
                                                                <input type="number" min={0} max={data.guest?.quota ?? 10} value={rsvpCount} onChange={(e) => setRsvpCount(Number(e.target.value))} required className="inv-border rounded-xl border bg-transparent px-3 py-2.5 text-sm tabular-nums" />
                                                            </div>
                                                            {data.events.length > 0 && (
                                                                <select value={rsvpSession} onChange={(e) => setRsvpSession(e.target.value)} className="ui-select inv-border w-full rounded-xl border bg-transparent px-3 py-2.5 text-sm">
                                                                    <option value="">Pilih sesi (opsional)</option>
                                                                    {data.events.map((ev) => (
                                                                        <option key={ev.id} value={ev.name}>{ev.name}</option>
                                                                    ))}
                                                                </select>
                                                            )}
                                                            <input value={rsvpNote} onChange={(e) => setRsvpNote(e.target.value)} placeholder="Catatan singkat (opsional)" className="inv-border w-full rounded-xl border bg-transparent px-3.5 py-2.5 text-sm" />
                                                            {rsvpFeedback && <div className="inv-accent-text text-xs font-medium">{rsvpFeedback}</div>}
                                                            <button type="submit" className="inv-accent-btn w-full rounded-xl py-2.5 text-sm font-medium">
                                                                Kirim RSVP
                                                            </button>
                                                        </form>

                                                        <form onSubmit={submitWish} className="space-y-3">
                                                            <input value={wishName} onChange={(e) => setWishName(e.target.value)} required placeholder="Nama Anda" className="inv-border w-full rounded-xl border bg-transparent px-3.5 py-2.5 text-sm" />
                                                            <textarea value={wishMessage} onChange={(e) => setWishMessage(e.target.value)} rows={2} required placeholder="Tulis ucapan atau doa..." className="inv-border w-full rounded-xl border bg-transparent px-3.5 py-2.5 text-sm" />
                                                            {wishFeedback && <div className="inv-accent-text text-xs font-medium">{wishFeedback}</div>}
                                                            <button type="submit" className="inv-accent-btn w-full rounded-xl py-2.5 text-sm font-medium">
                                                                Kirim Ucapan
                                                            </button>
                                                        </form>
                                                    </>
                                                )}

                                                {(data.isDemo || (rsvpToken && data.allowQrCheckin)) && (
                                                    <GuestQrCard token={rsvpToken || 'DEMO0TIKET01'} guestName={rsvpName || data.guestName || 'Tamu Undangan'} />
                                                )}

                                                {wishes.length > 0 && (
                                                    <div className="max-h-72 space-y-3 overflow-y-auto border-t inv-border pt-5 pr-1">
                                                        {wishes.map((wish) => (
                                                            <div key={wish.id} className="inv-tint rounded-xl p-3.5 text-sm">
                                                                <div className="flex items-center justify-between gap-2">
                                                                    <span className="font-semibold">{wish.senderName}</span>
                                                                    <span className="inv-muted text-[11px]">{wish.createdAt}</span>
                                                                </div>
                                                                <p className="inv-muted mt-1 text-xs leading-relaxed">{wish.message}</p>
                                                                <div className="mt-2.5 flex flex-wrap gap-1.5">
                                                                    {Object.entries(ALLOWED_EMOJIS).map(([k, ch]) => (
                                                                        <button
                                                                            key={k}
                                                                            type="button"
                                                                            onClick={() => toggleReaction(wish.id, k)}
                                                                            className={`inline-flex items-center gap-1 rounded-full px-2.5 py-1 text-xs transition active:scale-95 ${
                                                                                wish.activeEmojis.includes(k) ? 'inv-accent-btn' : 'inv-surface shadow-sm'
                                                                            }`}
                                                                        >
                                                                            <span>{ch}</span>
                                                                            {(wish.reactionCounts[k] || 0) > 0 && (
                                                                                <span className="text-[11px] tabular-nums">{wish.reactionCounts[k]}</span>
                                                                            )}
                                                                        </button>
                                                                    ))}
                                                                </div>
                                                            </div>
                                                        ))}
                                                    </div>
                                                )}
                                            </div>
                                        </section>
                                    );
                                }

                                if (section.sectionKey === 'closing' && (c.heading || c.body)) {
                                    firstAttached = true;
                                    return (
                                        <section key={section.sectionKey} ref={attachFirst ? firstSlideRef : undefined} className="inv-slide relative flex flex-col justify-center overflow-hidden px-6 py-14">
                                            {bgA && (
                                                <>
                                                    <img src={bgA} alt="" aria-hidden="true" className={bgB ? 'inv-fade-photo-a' : 'inv-slide-photo-bg'} />
                                                    {bgB && <img src={bgB} alt="" aria-hidden="true" className="inv-fade-photo-b" />}
                                                    <div className={scrimClass} />
                                                    <div className="inv-slide-feather-top" />
                                                </>
                                            )}
                                            <div className={`${elevClass} inv-surface relative z-10 rounded-2xl px-6 py-10 text-center`}>
                                                <div className="inv-accent-text text-xs font-semibold">{section.title}</div>
                                                {c.heading && <h2 className="mt-2 text-2xl font-semibold tracking-tight">{c.heading}</h2>}
                                                {c.body && <p className="inv-muted mt-3 whitespace-pre-line text-sm leading-relaxed">{c.body}</p>}
                                                <div className="mt-6 text-lg font-semibold">{coverHeading}</div>
                                                {data.showBranding && (
                                                    <div className="inv-muted mt-8 flex flex-col items-center gap-2 border-t inv-border pt-6 text-xs">
                                                        <span>Dibuat dengan</span>
                                                        <Link href="/" className="opacity-95 hover:opacity-100">
                                                            <BrandLogo variant={isDark ? 'light' : 'crimson'} size="sm" />
                                                        </Link>
                                                    </div>
                                                )}
                                            </div>
                                        </section>
                                    );
                                }

                                return null;
                            })}
                        </div>
                    )}
                </div>

                {lightboxUrl && (
                    <div onClick={() => setLightboxUrl('')} className="fixed inset-0 z-50 flex items-center justify-center bg-black/85 p-4">
                        <img src={lightboxUrl} alt="Foto diperbesar" className="max-h-[85vh] max-w-full rounded-xl object-contain" />
                    </div>
                )}
            </div>
        </div>
    );
}
