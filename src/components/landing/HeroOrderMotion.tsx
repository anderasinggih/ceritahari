'use client';

import { useEffect, useState } from 'react';
import { AnimatePresence, motion, useReducedMotion } from 'motion/react';
import {
    BatteryCharging,
    Check,
    CheckCheck,
    ChevronLeft,
    Phone,
    Search,
    Send,
    ShieldCheck,
    Signal,
    Video,
    Wifi,
} from 'lucide-react';

export interface OrderMotionSlide {
    label: string;
    image: string;
    url: string;
    priceLabel: string;
}

interface HeroOrderMotionProps {
    step: number;
    durationMs: number;
    slides: OrderMotionSlide[];
}

const STEP_META = [
    { key: 'tema', label: 'Pilih Tema' },
    { key: 'detail', label: 'Isi Detail' },
    { key: 'qris', label: 'Bayar QRIS' },
    { key: 'kirim', label: 'Kirim WA' },
];

const TYPE_TITLE = 'Raka & Naya';
const TYPE_SLUG = 'rakanaya';
const TYPE_DATE = 'Sabtu, 14 Nov 2026';

function useTypewriter(
    text: string,
    active: boolean,
    delayMs: number,
    speedMs: number,
    reduceMotion: boolean | null,
): string {
    const [count, setCount] = useState(reduceMotion ? text.length : 0);

    useEffect(() => {
        if (!active) {
            setCount(0);
            return;
        }
        if (reduceMotion) {
            setCount(text.length);
            return;
        }
        setCount(0);
        let intervalId = 0;
        const startId = window.setTimeout(() => {
            intervalId = window.setInterval(() => {
                setCount((prev) => {
                    if (prev >= text.length) {
                        window.clearInterval(intervalId);
                        return prev;
                    }
                    return prev + 1;
                });
            }, speedMs);
        }, delayMs);
        return () => {
            window.clearTimeout(startId);
            window.clearInterval(intervalId);
        };
    }, [active, delayMs, reduceMotion, speedMs, text]);

    return text.slice(0, count);
}

function IosStatusBar({ dark }: { dark?: boolean }) {
    return (
        <div className={`relative z-30 flex items-center justify-between px-4 pt-2 pb-1 text-[9px] font-semibold tracking-tight ${dark ? 'text-white' : 'text-zinc-900'}`}>
            <span className="tabular-nums">12.29</span>
            <span className="flex items-center gap-1">
                <Signal className="h-2.5 w-2.5" />
                <Wifi className="h-2.5 w-2.5" />
                <BatteryCharging className="h-3 w-3" />
            </span>
        </div>
    );
}

function QrisMatrixSvg() {
    return (
        <svg viewBox="0 0 120 120" className="h-[92px] w-[92px]" aria-hidden="true">
            <rect width="120" height="120" rx="6" fill="#ffffff" />
            <rect x="8" y="8" width="28" height="28" rx="3" fill="none" stroke="#18181b" strokeWidth="5" />
            <rect x="16" y="16" width="12" height="12" rx="1.5" fill="#851b2b" />
            <rect x="84" y="8" width="28" height="28" rx="3" fill="none" stroke="#18181b" strokeWidth="5" />
            <rect x="92" y="16" width="12" height="12" rx="1.5" fill="#18181b" />
            <rect x="8" y="84" width="28" height="28" rx="3" fill="none" stroke="#18181b" strokeWidth="5" />
            <rect x="16" y="92" width="12" height="12" rx="1.5" fill="#18181b" />
            <rect x="44" y="8" width="7" height="7" fill="#18181b" />
            <rect x="56" y="8" width="12" height="7" fill="#18181b" />
            <rect x="72" y="14" width="7" height="14" fill="#18181b" />
            <rect x="44" y="22" width="14" height="7" fill="#18181b" />
            <rect x="44" y="36" width="7" height="14" fill="#18181b" />
            <rect x="58" y="36" width="12" height="7" fill="#851b2b" />
            <rect x="74" y="42" width="7" height="14" fill="#18181b" />
            <rect x="8" y="46" width="14" height="7" fill="#18181b" />
            <rect x="28" y="46" width="8" height="8" fill="#18181b" />
            <rect x="8" y="60" width="7" height="14" fill="#18181b" />
            <rect x="22" y="60" width="16" height="7" fill="#18181b" />
            <rect x="46" y="52" width="22" height="22" rx="3" fill="#851b2b" />
            <rect x="53" y="59" width="8" height="8" rx="1.5" fill="#ffffff" />
            <rect x="76" y="62" width="12" height="7" fill="#18181b" />
            <rect x="96" y="46" width="16" height="7" fill="#18181b" />
            <rect x="90" y="60" width="7" height="16" fill="#18181b" />
            <rect x="103" y="64" width="9" height="22" fill="#18181b" />
            <rect x="44" y="84" width="14" height="7" fill="#18181b" />
            <rect x="64" y="84" width="7" height="14" fill="#18181b" />
            <rect x="78" y="84" width="14" height="7" fill="#18181b" />
            <rect x="44" y="98" width="7" height="14" fill="#18181b" />
            <rect x="58" y="103" width="18" height="9" fill="#18181b" />
            <rect x="82" y="98" width="12" height="14" fill="#18181b" />
            <rect x="100" y="98" width="12" height="14" fill="#18181b" />
        </svg>
    );
}

function TouchCursor({
    x,
    y,
    tapDelay,
    reduceMotion,
}: {
    x: number;
    y: number;
    tapDelay: number;
    reduceMotion: boolean | null;
}) {
    if (reduceMotion) {
        return null;
    }
    return (
        <motion.div
            initial={{ x: x + 42, y: y + 52, opacity: 0, scale: 1.15 }}
            animate={{
                x: [x + 42, x, x, x],
                y: [y + 52, y, y, y],
                opacity: [0, 1, 1, 0],
                scale: [1.1, 1, 0.8, 1],
            }}
            transition={{
                duration: tapDelay + 0.85,
                times: [0, 0.5, 0.72, 1],
                ease: [0.22, 1, 0.36, 1],
            }}
            className="pointer-events-none absolute top-0 left-0 z-40"
        >
            <span className="relative block h-6 w-6 -translate-x-1/2 -translate-y-1/2 rounded-full border-2 border-white bg-crimson-700/90 shadow-lg">
                <motion.span
                    initial={{ scale: 0.4, opacity: 0 }}
                    animate={{ scale: [0.4, 2.3], opacity: [0.85, 0] }}
                    transition={{ delay: (tapDelay + 0.85) * 0.62, duration: 0.5, ease: 'easeOut' }}
                    className="absolute inset-0 rounded-full border-2 border-crimson-700"
                />
            </span>
        </motion.div>
    );
}

export function HeroOrderMotion({ step, durationMs, slides }: HeroOrderMotionProps) {
    const reduceMotion = useReducedMotion();
    const safeStep = ((step % 4) + 4) % 4;

    const primarySlide = slides[0] ?? {
        label: 'Pita Merah',
        image: '/images/demo/couple-editorial-1.jpg',
        url: '#tema',
        priceLabel: 'Rp 99.000',
    };
    const gridSlides = [0, 1, 2, 3].map((i) => slides[i % Math.max(slides.length, 1)] ?? primarySlide);

    const [themePicked, setThemePicked] = useState(false);
    const [photoEnabled, setPhotoEnabled] = useState(false);
    const [paid, setPaid] = useState(false);
    const [notifOpen, setNotifOpen] = useState(false);
    const [sent, setSent] = useState(false);
    const [readBlue, setReadBlue] = useState(false);
    const [timerSec, setTimerSec] = useState(58);

    const typedTitle = useTypewriter(TYPE_TITLE, safeStep === 1, 240, 72, reduceMotion);
    const typedSlug = useTypewriter(TYPE_SLUG, safeStep === 1, 1020, 58, reduceMotion);
    const dateVisible = safeStep === 1 && (Boolean(reduceMotion) || typedTitle.length >= 6);

    useEffect(() => {
        setThemePicked(Boolean(reduceMotion));
        if (safeStep !== 0 || reduceMotion) return;
        const id = window.setTimeout(() => setThemePicked(true), 1200);
        return () => window.clearTimeout(id);
    }, [reduceMotion, safeStep]);

    useEffect(() => {
        setPhotoEnabled(Boolean(reduceMotion));
        if (safeStep !== 1 || reduceMotion) return;
        const id = window.setTimeout(() => setPhotoEnabled(true), 1950);
        return () => window.clearTimeout(id);
    }, [reduceMotion, safeStep]);

    useEffect(() => {
        setPaid(Boolean(reduceMotion));
        setNotifOpen(false);
        setTimerSec(58);
        if (safeStep !== 2 || reduceMotion) return;
        const tick = window.setInterval(() => setTimerSec((s) => Math.max(0, s - 1)), 1000);
        const t1 = window.setTimeout(() => setNotifOpen(true), 1350);
        const t2 = window.setTimeout(() => setPaid(true), 1650);
        return () => {
            window.clearInterval(tick);
            window.clearTimeout(t1);
            window.clearTimeout(t2);
        };
    }, [reduceMotion, safeStep]);

    useEffect(() => {
        setSent(Boolean(reduceMotion));
        setReadBlue(Boolean(reduceMotion));
        if (safeStep !== 3 || reduceMotion) return;
        const t1 = window.setTimeout(() => setSent(true), 860);
        const t2 = window.setTimeout(() => setReadBlue(true), 1860);
        return () => {
            window.clearTimeout(t1);
            window.clearTimeout(t2);
        };
    }, [reduceMotion, safeStep]);

    const enter = reduceMotion ? { opacity: 1, y: 0, scale: 1 } : { opacity: 0, y: 18, scale: 0.96 };
    const exit = reduceMotion ? { opacity: 0, y: 0, scale: 1 } : { opacity: 0, y: -14, scale: 1.02 };

    return (
        <div className={`relative flex h-full w-full flex-col overflow-hidden ${safeStep === 3 ? 'bg-[#075e54]' : 'bg-[#fdf5f6]'} text-[#18181b]`}>
            <IosStatusBar dark={safeStep === 3} />

            <div className="relative z-30 px-3.5 pb-1.5">
                <div className="grid grid-cols-4 gap-1">
                    {STEP_META.map((item, idx) => (
                        <div key={item.key} className={`h-[3px] overflow-hidden rounded-full ${safeStep === 3 ? 'bg-white/25' : 'bg-crimson-700/15'}`}>
                            {idx < safeStep ? (
                                <div className={`h-full w-full rounded-full ${safeStep === 3 ? 'bg-white' : 'bg-crimson-700'}`} />
                            ) : idx === safeStep ? (
                                <motion.div
                                    key={`ae-bar-${safeStep}-${durationMs}`}
                                    initial={{ scaleX: reduceMotion ? 1 : 0 }}
                                    animate={{ scaleX: 1 }}
                                    transition={{ duration: Math.max(durationMs / 1000, 0.8), ease: 'linear' }}
                                    className={`h-full w-full origin-left rounded-full ${safeStep === 3 ? 'bg-white' : 'bg-crimson-700'}`}
                                />
                            ) : (
                                <div className="h-full w-0" />
                            )}
                        </div>
                    ))}
                </div>
            </div>

            <div className="relative flex flex-1 flex-col overflow-hidden">
                <AnimatePresence mode="wait">
                    {safeStep === 0 && (
                        <motion.div
                            key="real-step-0"
                            initial={enter}
                            animate={{ opacity: 1, y: 0, scale: themePicked && !reduceMotion ? 1.02 : 1 }}
                            exit={exit}
                            transition={{ type: 'spring', stiffness: 320, damping: 28 }}
                            className="relative flex h-full flex-col bg-white px-3 pt-1.5 pb-6"
                        >
                            <div className="flex items-center justify-between">
                                <div className="text-[11px] font-bold tracking-tight text-crimson-700">Cerita Hari Ini</div>
                                <span className="rounded-full bg-crimson-50 px-2 py-0.5 text-[8px] font-semibold text-crimson-700">
                                    Katalog
                                </span>
                            </div>

                            <div className="mt-2 flex items-center gap-1.5 rounded-lg border border-cream-300 bg-cream-50 px-2 py-1 text-[9px] text-cocoa-400">
                                <Search className="h-2.5 w-2.5 shrink-0" />
                                <span>Cari tema pernikahan...</span>
                            </div>

                            <div className="mt-2 flex gap-1 overflow-hidden">
                                {['Semua', 'Pernikahan', 'Ulang Tahun'].map((chip, i) => (
                                    <span
                                        key={chip}
                                        className={`shrink-0 rounded-full px-2 py-0.5 text-[8px] font-semibold ${
                                            i === 1 ? 'bg-crimson-700 text-white' : 'bg-crimson-50 text-cocoa-600'
                                        }`}
                                    >
                                        {chip}
                                    </span>
                                ))}
                            </div>

                            <div className="mt-2.5 grid flex-1 grid-cols-2 gap-2">
                                {gridSlides.map((slide, idx) => {
                                    const active = idx === 0 && themePicked;
                                    return (
                                        <motion.div
                                            key={`${slide.label}-${idx}`}
                                            initial={reduceMotion ? { opacity: 1, y: 0 } : { opacity: 0, y: 10 }}
                                            animate={{
                                                opacity: idx === 0 || !themePicked ? 1 : 0.65,
                                                y: 0,
                                                scale: active ? 1.03 : 1,
                                            }}
                                            transition={{ delay: idx * 0.05, type: 'spring', stiffness: 360, damping: 26 }}
                                            className={`relative flex flex-col overflow-hidden rounded-xl bg-white shadow-sm ${
                                                active ? 'ring-2 ring-crimson-700 shadow-md' : 'border border-cream-300'
                                            }`}
                                        >
                                            <div className="relative flex-1 overflow-hidden">
                                                <img src={slide.image} alt={slide.label} className="h-full w-full object-cover" />
                                                {active && (
                                                    <motion.span
                                                        initial={reduceMotion ? { scale: 1 } : { scale: 0 }}
                                                        animate={{ scale: 1 }}
                                                        transition={{ type: 'spring', stiffness: 520, damping: 22 }}
                                                        className="absolute top-1.5 right-1.5 flex h-4.5 w-4.5 items-center justify-center rounded-full bg-crimson-700 text-white shadow"
                                                    >
                                                        <Check className="h-2.5 w-2.5" />
                                                    </motion.span>
                                                )}
                                            </div>
                                            <div className="px-1.5 py-1">
                                                <div className="truncate text-[8.5px] font-semibold text-cocoa-900">{slide.label}</div>
                                                <div className="text-[7.5px] font-bold tabular-nums text-crimson-700">{slide.priceLabel}</div>
                                            </div>
                                        </motion.div>
                                    );
                                })}
                            </div>

                            <motion.div
                                animate={themePicked && !reduceMotion ? { scale: [1, 0.96, 1] } : { scale: 1 }}
                                transition={{ delay: 0.2, duration: 0.3 }}
                                className="mt-2.5 rounded-xl bg-crimson-700 py-2 text-center text-[10px] font-semibold text-white shadow-md"
                            >
                                {themePicked ? `Pakai Tema ${primarySlide.label}` : 'Pilih Tema Favoritmu'}
                            </motion.div>

                            <TouchCursor x={66} y={142} tapDelay={0.95} reduceMotion={reduceMotion} />
                        </motion.div>
                    )}

                    {safeStep === 1 && (
                        <motion.div
                            key="real-step-1"
                            initial={enter}
                            animate={{ opacity: 1, y: 0, scale: 1 }}
                            exit={exit}
                            transition={{ type: 'spring', stiffness: 320, damping: 28 }}
                            className="relative flex h-full flex-col bg-[#fdf5f6] px-3 pt-1.5 pb-6"
                        >
                            <div className="flex items-center justify-between">
                                <span className="inline-flex items-center gap-0.5 text-[9px] font-semibold text-cocoa-600">
                                    <ChevronLeft className="h-3 w-3" />
                                    Buat Undangan
                                </span>
                                <span className="rounded-full bg-white px-2 py-0.5 text-[8px] font-semibold text-crimson-700 shadow-sm">
                                    Langkah 2/3
                                </span>
                            </div>

                            <div className="mt-2 flex items-center gap-2 rounded-xl border border-cream-300 bg-white p-2 shadow-sm">
                                <img src={primarySlide.image} alt="" className="h-9 w-8 shrink-0 rounded-lg object-cover" />
                                <div className="min-w-0 flex-1">
                                    <div className="truncate text-[9.5px] font-semibold text-cocoa-900">Tema {primarySlide.label}</div>
                                    <div className="text-[8px] font-bold tabular-nums text-crimson-700">{primarySlide.priceLabel}</div>
                                </div>
                                <span className="rounded-full bg-emerald-50 px-1.5 py-0.5 text-[7.5px] font-semibold text-emerald-700">
                                    Terpilih
                                </span>
                            </div>

                            <div className="mt-2.5 flex-1 space-y-2 rounded-2xl border border-cream-300 bg-white p-2.5 shadow-sm">
                                <div>
                                    <div className="mb-0.5 text-[8px] font-medium text-cocoa-500">Judul Acara</div>
                                    <div className="flex h-7 items-center rounded-lg border border-crimson-700/50 bg-white px-2 text-[10.5px] font-semibold text-cocoa-900">
                                        <span>{typedTitle}</span>
                                        <motion.span
                                            animate={{ opacity: [1, 0, 1] }}
                                            transition={{ duration: 0.7, repeat: Infinity }}
                                            className="ml-0.5 inline-block h-3.5 w-[1.5px] bg-crimson-700"
                                        />
                                    </div>
                                </div>

                                <div>
                                    <div className="mb-0.5 flex items-center justify-between text-[8px]">
                                        <span className="font-medium text-cocoa-500">Alamat Tautan</span>
                                        {typedSlug.length >= TYPE_SLUG.length && (
                                            <motion.span
                                                initial={reduceMotion ? { scale: 1 } : { scale: 0.6, opacity: 0 }}
                                                animate={{ scale: 1, opacity: 1 }}
                                                className="font-semibold text-emerald-700"
                                            >
                                                Tersedia ✓
                                            </motion.span>
                                        )}
                                    </div>
                                    <div className="flex h-7 items-center overflow-hidden rounded-lg border border-cream-300 bg-cream-50 px-2 text-[8.5px] text-cocoa-600">
                                        <span className="truncate">ceritahariini.my.id/</span>
                                        <span className="font-semibold text-crimson-700">{typedSlug}</span>
                                    </div>
                                </div>

                                <div>
                                    <div className="mb-0.5 text-[8px] font-medium text-cocoa-500">Tanggal Acara</div>
                                    <div className="flex h-7 items-center rounded-lg border border-cream-300 bg-cream-50 px-2 text-[9.5px] font-medium text-cocoa-900">
                                        {dateVisible ? (
                                            <motion.span
                                                initial={reduceMotion ? { opacity: 1 } : { opacity: 0, y: 4 }}
                                                animate={{ opacity: 1, y: 0 }}
                                            >
                                                {TYPE_DATE}
                                            </motion.span>
                                        ) : (
                                            <span className="text-cocoa-400">Pilih tanggal...</span>
                                        )}
                                    </div>
                                </div>

                                <div className="flex items-center justify-between rounded-lg bg-[#fdf5f6] px-2.5 py-1.5">
                                    <div>
                                        <div className="text-[8.5px] font-semibold text-cocoa-900">Dengan Galeri Foto</div>
                                        <div className="text-[7.5px] text-cocoa-500">Tampilkan momen prewedding</div>
                                    </div>
                                    <div className={`flex h-4.5 w-8 items-center rounded-full p-0.5 transition-colors ${photoEnabled ? 'bg-crimson-700' : 'bg-zinc-300'}`}>
                                        <motion.span
                                            layout
                                            transition={{ type: 'spring', stiffness: 520, damping: 28 }}
                                            className={`block h-3.5 w-3.5 rounded-full bg-white shadow ${photoEnabled ? 'ml-auto' : 'ml-0'}`}
                                        />
                                    </div>
                                </div>
                            </div>

                            <motion.div
                                animate={!reduceMotion && photoEnabled ? { scale: [1, 0.96, 1] } : { scale: 1 }}
                                transition={{ delay: 0.25, duration: 0.3 }}
                                className="mt-2.5 rounded-xl bg-crimson-700 py-2 text-center text-[10px] font-semibold text-white shadow-md"
                            >
                                Lanjut ke Pembayaran
                            </motion.div>

                            <TouchCursor x={125} y={295} tapDelay={2.2} reduceMotion={reduceMotion} />
                        </motion.div>
                    )}

                    {safeStep === 2 && (
                        <motion.div
                            key="real-step-2"
                            initial={enter}
                            animate={{ opacity: 1, y: 0, scale: 1 }}
                            exit={exit}
                            transition={{ type: 'spring', stiffness: 320, damping: 28 }}
                            className="relative flex h-full flex-col bg-[#fdf5f6] px-3 pt-1.5 pb-6"
                        >
                            <AnimatePresence>
                                {notifOpen && (
                                    <motion.div
                                        initial={reduceMotion ? { y: 0, opacity: 1 } : { y: -40, opacity: 0 }}
                                        animate={{ y: 0, opacity: 1 }}
                                        exit={{ y: -40, opacity: 0 }}
                                        transition={{ type: 'spring', stiffness: 420, damping: 28 }}
                                        className="absolute inset-x-2.5 top-1 z-30 flex items-center gap-2 rounded-2xl bg-zinc-900/95 px-2.5 py-2 text-white shadow-xl"
                                    >
                                        <span className="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-emerald-500 text-white">
                                            <Check className="h-3.5 w-3.5" />
                                        </span>
                                        <div className="min-w-0 flex-1 leading-tight">
                                            <div className="text-[8.5px] font-semibold">Pembayaran QRIS diterima</div>
                                            <div className="truncate text-[7.5px] text-white/75">{primarySlide.priceLabel} • Undangan aktif</div>
                                        </div>
                                    </motion.div>
                                )}
                            </AnimatePresence>

                            <div className="flex items-center justify-between">
                                <span className="text-[9.5px] font-bold text-cocoa-900">Pembayaran QRIS</span>
                                <span className="rounded-full bg-crimson-50 px-2 py-0.5 text-[8px] font-semibold tabular-nums text-crimson-700">
                                    14:{String(timerSec).padStart(2, '0')}
                                </span>
                            </div>

                            <div className="mt-2.5 flex flex-1 flex-col justify-between overflow-hidden rounded-2xl border border-cream-300 bg-white shadow-md">
                                <div className="flex items-center justify-between bg-crimson-700 px-3 py-2 text-white">
                                    <div>
                                        <div className="text-[10px] font-bold tracking-wide">QRIS Dinamis</div>
                                        <div className="text-[7.5px] text-white/80">Cerita Hari Ini • CH20261219</div>
                                    </div>
                                    <div className="text-right">
                                        <div className="text-[7.5px] text-white/80">Total Bayar</div>
                                        <div className="text-[11px] font-bold tabular-nums">{primarySlide.priceLabel}</div>
                                    </div>
                                </div>

                                <div className="flex flex-1 flex-col items-center justify-center px-3 py-3">
                                    <div className="relative overflow-hidden rounded-xl border border-cream-300 bg-white p-2 shadow-inner">
                                        <QrisMatrixSvg />
                                        {!paid && !reduceMotion && (
                                            <motion.div
                                                initial={{ y: 0 }}
                                                animate={{ y: [0, 98, 0] }}
                                                transition={{ duration: 1.4, repeat: Infinity, ease: 'easeInOut' }}
                                                className="absolute inset-x-1 top-1 h-0.5 rounded-full bg-crimson-700 shadow-[0_0_8px_rgba(133,27,43,0.9)]"
                                            />
                                        )}
                                        <AnimatePresence>
                                            {paid && (
                                                <motion.div
                                                    initial={reduceMotion ? { opacity: 1 } : { opacity: 0, scale: 0.7 }}
                                                    animate={{ opacity: 1, scale: 1 }}
                                                    transition={{ type: 'spring', stiffness: 380, damping: 22 }}
                                                    className="absolute inset-0 flex flex-col items-center justify-center rounded-xl bg-emerald-600/95 text-white"
                                                >
                                                    <svg viewBox="0 0 36 36" className="h-11 w-11" aria-hidden="true">
                                                        <motion.path
                                                            d="M8 18.5L15 25.5L28 11.5"
                                                            fill="none"
                                                            stroke="#ffffff"
                                                            strokeWidth="3.6"
                                                            strokeLinecap="round"
                                                            strokeLinejoin="round"
                                                            initial={{ pathLength: reduceMotion ? 1 : 0 }}
                                                            animate={{ pathLength: 1 }}
                                                            transition={{ duration: 0.42, ease: 'easeOut' }}
                                                        />
                                                    </svg>
                                                    <span className="mt-0.5 text-[10px] font-bold">Lunas!</span>
                                                </motion.div>
                                            )}
                                        </AnimatePresence>
                                    </div>

                                    <div className={`mt-2.5 inline-flex items-center gap-1 rounded-full px-2.5 py-1 text-[8px] font-semibold transition-colors ${
                                        paid ? 'bg-emerald-50 text-emerald-700' : 'bg-[#fdf5f6] text-crimson-700'
                                    }`}>
                                        <ShieldCheck className="h-3 w-3" />
                                        {paid ? 'Siap dibagikan ke tamu' : 'BCA • Mandiri • GoPay • OVO • DANA'}
                                    </div>
                                </div>

                                <div className="border-t border-cream-200 bg-cream-50 px-3 py-2 text-center text-[8px] text-cocoa-500">
                                    Nominal otomatis masuk tanpa ketik manual
                                </div>
                            </div>
                        </motion.div>
                    )}

                    {safeStep === 3 && (
                        <motion.div
                            key="real-step-3"
                            initial={enter}
                            animate={{ opacity: 1, y: 0, scale: 1 }}
                            exit={exit}
                            transition={{ type: 'spring', stiffness: 320, damping: 28 }}
                            className="relative flex h-full flex-col bg-[#efeae2]"
                        >
                            <div className="flex items-center gap-2 bg-[#075e54] px-2.5 py-2 text-white shadow">
                                <ChevronLeft className="h-4 w-4 shrink-0" />
                                <div className="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-white/20 text-[9px] font-bold">
                                    BS
                                </div>
                                <div className="min-w-0 flex-1 leading-tight">
                                    <div className="truncate text-[10px] font-semibold">Budi Santoso</div>
                                    <div className="text-[7.5px] text-white/80">online</div>
                                </div>
                                <Video className="h-3.5 w-3.5 opacity-90" />
                                <Phone className="h-3.5 w-3.5 opacity-90" />
                            </div>

                            <div className="flex flex-1 flex-col justify-end space-y-2 p-2.5 pb-6">
                                <div className="mx-auto rounded-lg bg-white/85 px-2.5 py-0.5 text-[7.5px] font-semibold text-cocoa-500 shadow-sm">
                                    HARI INI
                                </div>

                                <div className="mr-auto max-w-[78%] rounded-xl rounded-bl-sm bg-white px-2.5 py-1.5 text-[8.5px] text-cocoa-800 shadow-sm">
                                    Siap, nanti kabari kalau undangannya sudah jadi ya!
                                    <div className="mt-0.5 text-right text-[7px] text-cocoa-400">09.12</div>
                                </div>

                                <AnimatePresence>
                                    {sent && (
                                        <motion.div
                                            initial={reduceMotion ? { opacity: 1, y: 0, scale: 1 } : { opacity: 0, y: 18, scale: 0.9 }}
                                            animate={{ opacity: 1, y: 0, scale: 1 }}
                                            transition={{ type: 'spring', stiffness: 380, damping: 24 }}
                                            className="ml-auto max-w-[90%] overflow-hidden rounded-xl rounded-br-sm bg-[#d9fdd3] p-1.5 shadow-sm"
                                        >
                                            <div className="overflow-hidden rounded-lg bg-white">
                                                <div className="grid h-16 grid-cols-3 gap-0.5 bg-white">
                                                    {[0, 1, 2].map((i) => (
                                                        <img
                                                            key={i}
                                                            src={(slides[i % Math.max(slides.length, 1)] ?? primarySlide).image}
                                                            alt=""
                                                            className="h-full w-full object-cover"
                                                        />
                                                    ))}
                                                </div>
                                                <div className="px-2 py-1 leading-tight">
                                                    <div className="truncate text-[8.5px] font-semibold text-cocoa-900">Kepada Yth. Budi Santoso</div>
                                                    <div className="truncate text-[7.5px] text-cocoa-500">ceritahariini.my.id/rakanaya</div>
                                                </div>
                                            </div>
                                            <div className="mt-1 px-1 text-[8px] leading-snug text-cocoa-900">
                                                Dengan hormat, kami mengundang Anda hadir di hari bahagia kami.
                                            </div>
                                            <div className="mt-0.5 flex items-center justify-end gap-0.5 px-1 text-[7.5px] text-cocoa-500">
                                                <span>09.14</span>
                                                {readBlue ? (
                                                    <CheckCheck className="h-3 w-3 text-[#53bdeb]" />
                                                ) : (
                                                    <Check className="h-3 w-3 text-cocoa-500" />
                                                )}
                                            </div>
                                        </motion.div>
                                    )}
                                </AnimatePresence>

                                <div className="flex items-center gap-1.5 pt-1">
                                    <div className="flex h-7 flex-1 items-center rounded-full bg-white px-2.5 text-[8.5px] text-cocoa-500 shadow-sm">
                                        {sent ? 'Terkirim • 1 klik per tamu' : 'Pesan otomatis siap kirim...'}
                                    </div>
                                    <motion.div
                                        animate={sent && !reduceMotion ? { scale: [1, 0.82, 1] } : { scale: 1 }}
                                        transition={{ duration: 0.28 }}
                                        className="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#00a884] text-white shadow"
                                    >
                                        <Send className="h-3 w-3" />
                                    </motion.div>
                                </div>
                            </div>

                            <TouchCursor x={218} y={322} tapDelay={0.6} reduceMotion={reduceMotion} />
                        </motion.div>
                    )}
                </AnimatePresence>
            </div>
        </div>
    );
}
