'use client';

import { useEffect, useState } from 'react';
import { AnimatePresence, motion, useReducedMotion } from 'motion/react';
import { Check, CheckCheck, FileEdit, QrCode, Send, ShieldCheck, Sparkles } from 'lucide-react';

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
    { key: 'tema', label: 'Pilih Tema', icon: Sparkles },
    { key: 'detail', label: 'Isi Detail', icon: FileEdit },
    { key: 'qris', label: 'Bayar QRIS', icon: QrCode },
    { key: 'kirim', label: 'Kirim WA', icon: Send },
];

const TYPE_TITLE = 'Raka & Naya';
const TYPE_SLUG = 'rakanaya';
const TYPE_DATE = 'Sabtu, 14 Nov 2026';

function useTypewriter(text: string, active: boolean, delayMs: number, speedMs: number, reduceMotion: boolean | null): string {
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

function QrisMatrixSvg() {
    return (
        <svg viewBox="0 0 120 120" className="h-[88px] w-[88px]" aria-hidden="true">
            <rect width="120" height="120" rx="8" fill="#ffffff" />
            <rect x="10" y="10" width="28" height="28" rx="3" fill="none" stroke="#18181b" strokeWidth="5" />
            <rect x="18" y="18" width="12" height="12" rx="1.5" fill="#851b2b" />
            <rect x="82" y="10" width="28" height="28" rx="3" fill="none" stroke="#18181b" strokeWidth="5" />
            <rect x="90" y="18" width="12" height="12" rx="1.5" fill="#18181b" />
            <rect x="10" y="82" width="28" height="28" rx="3" fill="none" stroke="#18181b" strokeWidth="5" />
            <rect x="18" y="90" width="12" height="12" rx="1.5" fill="#18181b" />
            <rect x="46" y="10" width="7" height="7" fill="#18181b" />
            <rect x="57" y="10" width="7" height="7" fill="#18181b" />
            <rect x="68" y="18" width="7" height="7" fill="#18181b" />
            <rect x="46" y="24" width="14" height="7" fill="#18181b" />
            <rect x="46" y="38" width="7" height="14" fill="#18181b" />
            <rect x="58" y="38" width="12" height="7" fill="#851b2b" />
            <rect x="75" y="42" width="7" height="14" fill="#18181b" />
            <rect x="10" y="48" width="14" height="7" fill="#18181b" />
            <rect x="30" y="48" width="8" height="8" fill="#18181b" />
            <rect x="10" y="62" width="7" height="12" fill="#18181b" />
            <rect x="24" y="62" width="16" height="7" fill="#18181b" />
            <rect x="48" y="54" width="20" height="20" rx="3" fill="#851b2b" />
            <rect x="54" y="60" width="8" height="8" rx="1.5" fill="#ffffff" />
            <rect x="76" y="62" width="12" height="7" fill="#18181b" />
            <rect x="96" y="48" width="14" height="7" fill="#18181b" />
            <rect x="90" y="62" width="7" height="14" fill="#18181b" />
            <rect x="103" y="66" width="7" height="20" fill="#18181b" />
            <rect x="46" y="82" width="12" height="7" fill="#18181b" />
            <rect x="64" y="82" width="7" height="14" fill="#18181b" />
            <rect x="78" y="82" width="14" height="7" fill="#18181b" />
            <rect x="46" y="96" width="7" height="14" fill="#18181b" />
            <rect x="58" y="102" width="18" height="8" fill="#18181b" />
            <rect x="82" y="96" width="12" height="14" fill="#18181b" />
            <rect x="100" y="96" width="10" height="14" fill="#18181b" />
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
            initial={{ x: x + 46, y: y + 58, opacity: 0, scale: 1.15 }}
            animate={{
                x: [x + 46, x, x, x],
                y: [y + 58, y, y, y],
                opacity: [0, 1, 1, 0],
                scale: [1.1, 1, 0.82, 1],
            }}
            transition={{
                duration: tapDelay + 0.9,
                times: [0, 0.5, 0.72, 1],
                ease: [0.22, 1, 0.36, 1],
            }}
            className="pointer-events-none absolute top-0 left-0 z-30"
        >
            <span className="relative block h-7 w-7 -translate-x-1/2 -translate-y-1/2 rounded-full border-2 border-white bg-crimson-700/85 shadow-lg">
                <motion.span
                    initial={{ scale: 0.4, opacity: 0 }}
                    animate={{ scale: [0.4, 2.2], opacity: [0.85, 0] }}
                    transition={{ delay: (tapDelay + 0.9) * 0.62, duration: 0.55, ease: 'easeOut' }}
                    className="absolute inset-0 rounded-full border-2 border-crimson-700"
                />
            </span>
        </motion.div>
    );
}

export function HeroOrderMotion({ step, durationMs, slides }: HeroOrderMotionProps) {
    const reduceMotion = useReducedMotion();
    const safeStep = ((step % 4) + 4) % 4;
    const current = STEP_META[safeStep] ?? STEP_META[0];
    const Icon = current.icon;

    const primarySlide = slides[0] ?? {
        label: 'Pita Merah',
        image: '/images/demo/couple-editorial-1.jpg',
        url: '#tema',
        priceLabel: 'Mulai Hemat',
    };
    const gridSlides = [0, 1, 2, 3].map((i) => slides[i % Math.max(slides.length, 1)] ?? primarySlide);

    const [themePicked, setThemePicked] = useState(false);
    const [paid, setPaid] = useState(false);
    const [sent, setSent] = useState(false);
    const [readBlue, setReadBlue] = useState(false);

    const typedTitle = useTypewriter(TYPE_TITLE, safeStep === 1, 260, 75, reduceMotion);
    const typedSlug = useTypewriter(TYPE_SLUG, safeStep === 1, 1080, 62, reduceMotion);
    const dateVisible = safeStep === 1 && (Boolean(reduceMotion) || typedTitle.length >= 6);

    useEffect(() => {
        setThemePicked(Boolean(reduceMotion));
        if (safeStep !== 0 || reduceMotion) {
            return;
        }
        const id = window.setTimeout(() => setThemePicked(true), 1280);
        return () => window.clearTimeout(id);
    }, [reduceMotion, safeStep]);

    useEffect(() => {
        setPaid(Boolean(reduceMotion));
        if (safeStep !== 2 || reduceMotion) {
            return;
        }
        const id = window.setTimeout(() => setPaid(true), 1700);
        return () => window.clearTimeout(id);
    }, [reduceMotion, safeStep]);

    useEffect(() => {
        setSent(Boolean(reduceMotion));
        setReadBlue(Boolean(reduceMotion));
        if (safeStep !== 3 || reduceMotion) {
            return;
        }
        const t1 = window.setTimeout(() => setSent(true), 880);
        const t2 = window.setTimeout(() => setReadBlue(true), 1820);
        return () => {
            window.clearTimeout(t1);
            window.clearTimeout(t2);
        };
    }, [reduceMotion, safeStep]);

    const enter = reduceMotion ? { opacity: 1, y: 0, scale: 1 } : { opacity: 0, y: 20, scale: 0.94 };
    const exit = reduceMotion ? { opacity: 0, y: 0, scale: 1 } : { opacity: 0, y: -16, scale: 1.03 };

    return (
        <div className="relative flex h-full w-full flex-col justify-between overflow-hidden bg-[#fdf5f6] text-[#18181b]">
            <div className="relative z-20 px-4 pt-11 pb-2">
                <div className="grid grid-cols-4 gap-1">
                    {STEP_META.map((item, idx) => (
                        <div key={item.key} className="h-1 overflow-hidden rounded-full bg-crimson-700/15">
                            {idx < safeStep ? (
                                <div className="h-full w-full rounded-full bg-crimson-700" />
                            ) : idx === safeStep ? (
                                <motion.div
                                    key={`bar-${safeStep}-${durationMs}`}
                                    initial={{ scaleX: reduceMotion ? 1 : 0 }}
                                    animate={{ scaleX: 1 }}
                                    transition={{ duration: Math.max(durationMs / 1000, 0.8), ease: 'linear' }}
                                    className="h-full w-full origin-left rounded-full bg-crimson-700"
                                />
                            ) : (
                                <div className="h-full w-0 rounded-full bg-crimson-700" />
                            )}
                        </div>
                    ))}
                </div>
                <div className="mt-2 flex items-center justify-between">
                    <span className="inline-flex items-center gap-1 rounded-full bg-white px-2.5 py-0.5 text-[10px] font-semibold text-crimson-700 shadow-sm">
                        <Icon className="h-3 w-3" />
                        {current.label}
                    </span>
                    <span className="text-[10px] font-semibold tabular-nums text-cocoa-500">
                        {safeStep + 1} / 4
                    </span>
                </div>
            </div>

            <div className="relative flex flex-1 items-center justify-center px-3.5 pb-6">
                <AnimatePresence mode="wait">
                    {safeStep === 0 && (
                        <motion.div
                            key="ae-step-0"
                            initial={enter}
                            animate={{ opacity: 1, y: 0, scale: themePicked && !reduceMotion ? 1.03 : 1 }}
                            exit={exit}
                            transition={{ type: 'spring', stiffness: 320, damping: 26 }}
                            className="relative w-full space-y-2.5"
                        >
                            <div className="text-center">
                                <div className="text-[11px] font-semibold tracking-tight text-cocoa-900">
                                    Katalog Cerita Hari Ini
                                </div>
                                <div className="text-[9px] text-cocoa-500">Ketuk 1 tema favoritmu</div>
                            </div>
                            <div className="grid grid-cols-2 gap-2">
                                {gridSlides.map((slide, idx) => {
                                    const active = idx === 0 && themePicked;
                                    return (
                                        <motion.div
                                            key={`${slide.label}-${idx}`}
                                            initial={reduceMotion ? { opacity: 1, scale: 1 } : { opacity: 0, y: 12, scale: 0.94 }}
                                            animate={{
                                                opacity: idx === 0 || !themePicked ? 1 : 0.62,
                                                y: 0,
                                                scale: active ? 1.04 : 1,
                                            }}
                                            transition={{ delay: idx * 0.06, type: 'spring', stiffness: 360, damping: 26 }}
                                            className={`relative overflow-hidden rounded-xl bg-white shadow-sm ${
                                                active ? 'ring-2 ring-crimson-700 shadow-md' : 'border border-cream-300'
                                            }`}
                                        >
                                            <div className="relative aspect-[4/5] w-full overflow-hidden">
                                                <img src={slide.image} alt={slide.label} className="h-full w-full object-cover" />
                                                <div className="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/75 via-black/25 to-transparent px-1.5 pt-4 pb-1.5 text-left text-white">
                                                    <div className="truncate text-[9px] font-semibold">{slide.label}</div>
                                                    <div className="text-[8px] text-white/80">{slide.priceLabel}</div>
                                                </div>
                                                {active && (
                                                    <motion.span
                                                        initial={reduceMotion ? { scale: 1 } : { scale: 0 }}
                                                        animate={{ scale: 1 }}
                                                        transition={{ type: 'spring', stiffness: 520, damping: 22 }}
                                                        className="absolute top-1.5 right-1.5 flex h-5 w-5 items-center justify-center rounded-full bg-crimson-700 text-white shadow"
                                                    >
                                                        <Check className="h-3 w-3" />
                                                    </motion.span>
                                                )}
                                            </div>
                                        </motion.div>
                                    );
                                })}
                            </div>
                            <TouchCursor x={58} y={108} tapDelay={1.05} reduceMotion={reduceMotion} />
                        </motion.div>
                    )}

                    {safeStep === 1 && (
                        <motion.div
                            key="ae-step-1"
                            initial={enter}
                            animate={{ opacity: 1, y: 0, scale: 1 }}
                            exit={exit}
                            transition={{ type: 'spring', stiffness: 320, damping: 26 }}
                            className="relative w-full space-y-2.5"
                        >
                            <div className="overflow-hidden rounded-2xl border border-cream-300 bg-white shadow-md">
                                <div className="flex items-center gap-2 border-b border-cream-200 bg-[#fdf5f6] px-3 py-2">
                                    <img src={primarySlide.image} alt="" className="h-7 w-7 rounded-lg object-cover" />
                                    <div className="min-w-0 flex-1">
                                        <div className="truncate text-[10px] font-semibold text-cocoa-900">Buat Undangan Baru</div>
                                        <div className="truncate text-[8px] text-crimson-700">Tema: {primarySlide.label}</div>
                                    </div>
                                </div>

                                <div className="space-y-2 p-3">
                                    <div>
                                        <div className="mb-0.5 text-[8px] font-medium text-cocoa-500">Judul Acara</div>
                                        <div className="flex h-7 items-center rounded-lg border border-crimson-700/45 bg-white px-2 text-[11px] font-semibold text-cocoa-900">
                                            <span>{typedTitle}</span>
                                            <motion.span
                                                animate={{ opacity: [1, 0, 1] }}
                                                transition={{ duration: 0.75, repeat: Infinity }}
                                                className="ml-0.5 inline-block h-3.5 w-[1.5px] bg-crimson-700"
                                            />
                                        </div>
                                    </div>

                                    <div>
                                        <div className="mb-0.5 flex items-center justify-between text-[8px]">
                                            <span className="font-medium text-cocoa-500">Alamat Tautan Otomatis</span>
                                            {typedSlug.length >= TYPE_SLUG.length && (
                                                <motion.span
                                                    initial={reduceMotion ? { scale: 1 } : { scale: 0.6, opacity: 0 }}
                                                    animate={{ scale: 1, opacity: 1 }}
                                                    className="font-semibold text-emerald-700"
                                                >
                                                    Tersedia
                                                </motion.span>
                                            )}
                                        </div>
                                        <div className="flex h-7 items-center overflow-hidden rounded-lg border border-cream-300 bg-cream-50 px-2 text-[9px] text-cocoa-600">
                                            <span className="truncate">ceritahariini.my.id/</span>
                                            <span className="font-semibold text-crimson-700">{typedSlug}</span>
                                        </div>
                                    </div>

                                    <div>
                                        <div className="mb-0.5 text-[8px] font-medium text-cocoa-500">Tanggal Acara</div>
                                        <div className="flex h-7 items-center rounded-lg border border-cream-300 bg-cream-50 px-2 text-[10px] font-medium text-cocoa-900">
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

                                    <motion.div
                                        animate={!reduceMotion && typedSlug.length >= TYPE_SLUG.length ? { scale: [1, 0.96, 1] } : { scale: 1 }}
                                        transition={{ delay: 0.25, duration: 0.35 }}
                                        className="rounded-lg bg-crimson-700 py-2 text-center text-[10px] font-semibold text-white shadow-sm"
                                    >
                                        Lanjut ke Pembayaran
                                    </motion.div>
                                </div>
                            </div>
                            <TouchCursor x={122} y={208} tapDelay={2.05} reduceMotion={reduceMotion} />
                        </motion.div>
                    )}

                    {safeStep === 2 && (
                        <motion.div
                            key="ae-step-2"
                            initial={enter}
                            animate={{ opacity: 1, y: 0, scale: 1 }}
                            exit={exit}
                            transition={{ type: 'spring', stiffness: 320, damping: 26 }}
                            className="relative w-full"
                        >
                            <div className="overflow-hidden rounded-2xl border border-cream-300 bg-white shadow-md">
                                <div className="flex items-center justify-between bg-crimson-700 px-3 py-2 text-white">
                                    <div>
                                        <div className="text-[10px] font-bold tracking-wide">QRIS Dinamis</div>
                                        <div className="text-[8px] text-white/80">Cerita Hari Ini</div>
                                    </div>
                                    <div className="text-right">
                                        <div className="text-[8px] text-white/80">Total</div>
                                        <div className="text-[11px] font-bold tabular-nums">{primarySlide.priceLabel}</div>
                                    </div>
                                </div>

                                <div className="relative flex flex-col items-center p-4">
                                    <div className="relative overflow-hidden rounded-xl border border-cream-300 bg-white p-2 shadow-inner">
                                        <QrisMatrixSvg />
                                        {!paid && !reduceMotion && (
                                            <motion.div
                                                initial={{ y: -4 }}
                                                animate={{ y: [0, 96, 0] }}
                                                transition={{ duration: 1.5, repeat: Infinity, ease: 'easeInOut' }}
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
                                                    <span className="mt-1 text-[10px] font-bold">Lunas!</span>
                                                </motion.div>
                                            )}
                                        </AnimatePresence>
                                    </div>

                                    <div className={`mt-3 inline-flex items-center gap-1 rounded-full px-3 py-1 text-[9px] font-semibold transition-colors ${
                                        paid ? 'bg-emerald-50 text-emerald-700' : 'bg-[#fdf5f6] text-crimson-700'
                                    }`}>
                                        <ShieldCheck className="h-3 w-3" />
                                        {paid ? 'Undangan langsung aktif' : 'Scan dari semua e-wallet & m-banking'}
                                    </div>
                                </div>
                            </div>
                        </motion.div>
                    )}

                    {safeStep === 3 && (
                        <motion.div
                            key="ae-step-3"
                            initial={enter}
                            animate={{ opacity: 1, y: 0, scale: 1 }}
                            exit={exit}
                            transition={{ type: 'spring', stiffness: 320, damping: 26 }}
                            className="relative w-full"
                        >
                            <div className="overflow-hidden rounded-2xl border border-black/10 bg-[#efeae2] shadow-md">
                                <div className="flex items-center gap-2 bg-[#075e54] px-3 py-2 text-white">
                                    <div className="flex h-6 w-6 items-center justify-center rounded-full bg-white/20 text-[9px] font-bold">
                                        BS
                                    </div>
                                    <div className="min-w-0 flex-1">
                                        <div className="truncate text-[10px] font-semibold">Budi Santoso</div>
                                        <div className="text-[8px] text-white/75">online</div>
                                    </div>
                                </div>

                                <div className="flex min-h-[212px] flex-col justify-end space-y-2 p-2.5">
                                    <AnimatePresence>
                                        {sent && (
                                            <motion.div
                                                initial={reduceMotion ? { opacity: 1, y: 0, scale: 1 } : { opacity: 0, y: 18, scale: 0.9 }}
                                                animate={{ opacity: 1, y: 0, scale: 1 }}
                                                transition={{ type: 'spring', stiffness: 380, damping: 24 }}
                                                className="ml-auto max-w-[92%] overflow-hidden rounded-xl rounded-br-sm bg-[#d9fdd3] p-1.5 shadow-sm"
                                            >
                                                <div className="overflow-hidden rounded-lg bg-white">
                                                    <div className="relative h-20 w-full overflow-hidden">
                                                        <img src={primarySlide.image} alt="" className="h-full w-full object-cover" />
                                                        <div className="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/80 to-transparent px-2 pt-3 pb-1 text-white">
                                                            <div className="text-[8px] font-semibold">Kepada Yth. Budi Santoso</div>
                                                        </div>
                                                    </div>
                                                    <div className="px-2 py-1">
                                                        <div className="truncate text-[9px] font-semibold text-cocoa-900">Raka &amp; Naya</div>
                                                        <div className="truncate text-[7.5px] text-cocoa-500">ceritahariini.my.id/rakanaya</div>
                                                    </div>
                                                </div>
                                                <div className="mt-1 px-1 text-[8.5px] leading-snug text-cocoa-900">
                                                    Dengan penuh rasa syukur kami mengundang Anda hadir.
                                                </div>
                                                <div className="mt-0.5 flex items-center justify-end gap-0.5 px-1 text-[8px] text-cocoa-500">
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
                                            {sent ? 'Terkirim ke 1 klik WhatsApp' : 'Template pesan siap dikirim...'}
                                        </div>
                                        <motion.div
                                            animate={sent && !reduceMotion ? { scale: [1, 0.85, 1] } : { scale: 1 }}
                                            transition={{ duration: 0.3 }}
                                            className="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#00a884] text-white shadow"
                                        >
                                            <Send className="h-3 w-3" />
                                        </motion.div>
                                    </div>
                                </div>
                            </div>
                            <TouchCursor x={208} y={222} tapDelay={0.62} reduceMotion={reduceMotion} />
                        </motion.div>
                    )}
                </AnimatePresence>
            </div>

            <div className="pb-5 text-center text-[9px] font-medium text-cocoa-500">
                Putar otomatis • Susun gratis dulu
            </div>
        </div>
    );
}
