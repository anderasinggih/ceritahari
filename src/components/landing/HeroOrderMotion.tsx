'use client';

import { AnimatePresence, motion, useReducedMotion } from 'motion/react';
import { Check, CheckCheck, FileEdit, QrCode, Send, Sparkles } from 'lucide-react';

interface HeroOrderMotionProps {
    step: number;
    sampleThemeName: string;
    samplePriceLabel: string;
    sampleDemoUrl: string;
}

const STEP_META = [
    { key: 'tema', label: 'Pilih Tema', icon: Sparkles },
    { key: 'detail', label: 'Isi Detail', icon: FileEdit },
    { key: 'qris', label: 'Bayar QRIS', icon: QrCode },
    { key: 'kirim', label: 'Kirim WA', icon: Send },
];

export function HeroOrderMotion({
    step,
    sampleThemeName,
    samplePriceLabel,
    sampleDemoUrl,
}: HeroOrderMotionProps) {
    const reduceMotion = useReducedMotion();
    const safeStep = ((step % 4) + 4) % 4;
    const current = STEP_META[safeStep] ?? STEP_META[0];
    const Icon = current.icon;

    const enter = reduceMotion ? { opacity: 1, y: 0, scale: 1 } : { opacity: 0, y: 18, scale: 0.96 };
    const exit = reduceMotion ? { opacity: 0, y: 0, scale: 1 } : { opacity: 0, y: -14, scale: 0.97 };

    return (
        <div className="flex h-full w-full flex-col justify-between bg-[#fdf5f6] px-4 pt-12 pb-6 text-[#18181b]">
            <div className="space-y-2.5">
                <div className="grid grid-cols-4 gap-1">
                    {STEP_META.map((item, idx) => (
                        <div key={item.key} className="h-1 overflow-hidden rounded-full bg-crimson-700/15">
                            <motion.div
                                initial={false}
                                animate={{ scaleX: idx <= safeStep ? 1 : 0 }}
                                transition={{ duration: 0.35, ease: 'easeOut' }}
                                className="h-full w-full origin-left rounded-full bg-crimson-700"
                            />
                        </div>
                    ))}
                </div>
                <div className="flex items-center justify-between">
                    <span className="inline-flex items-center gap-1 rounded-full bg-white px-2.5 py-1 text-[10px] font-semibold text-crimson-700 shadow-sm">
                        <Icon className="h-3 w-3" />
                        {current.label}
                    </span>
                    <span className="text-[10px] font-semibold tabular-nums text-cocoa-500">
                        {safeStep + 1}/4
                    </span>
                </div>
            </div>

            <div className="relative my-3 flex flex-1 items-center justify-center">
                <AnimatePresence mode="wait">
                    {safeStep === 0 && (
                        <motion.div
                            key="step-0"
                            initial={enter}
                            animate={{ opacity: 1, y: 0, scale: 1 }}
                            exit={exit}
                            transition={{ type: 'spring', stiffness: 360, damping: 28 }}
                            className="w-full space-y-2.5"
                        >
                            <div className="text-center">
                                <div className="text-xs font-semibold text-cocoa-900">Pilih tema favoritmu</div>
                                <div className="text-[10px] text-cocoa-500">Tinggal ketuk, langsung dipakai</div>
                            </div>
                            <div className="grid grid-cols-2 gap-2">
                                {['Pita Merah', 'Koran', 'Cinema', 'Playlist'].map((name, i) => {
                                    const active = i === 0;
                                    return (
                                        <motion.div
                                            key={name}
                                            animate={active && !reduceMotion ? { scale: [1, 1.04, 1] } : { scale: 1 }}
                                            transition={{ duration: 1.4, repeat: Infinity, repeatDelay: 0.5 }}
                                            className={`relative rounded-xl border p-2.5 text-center shadow-sm ${
                                                active
                                                    ? 'border-crimson-700 bg-white ring-2 ring-crimson-700/20'
                                                    : 'border-cream-300 bg-white/80'
                                            }`}
                                        >
                                            <div className={`mx-auto mb-1.5 h-10 rounded-lg ${active ? 'bg-crimson-700/15' : 'bg-zinc-200/80'}`} />
                                            <div className="truncate text-[10px] font-semibold">{active ? sampleThemeName : name}</div>
                                            {active && (
                                                <span className="absolute -top-1.5 -right-1.5 flex h-4 w-4 items-center justify-center rounded-full bg-crimson-700 text-white shadow">
                                                    <Check className="h-2.5 w-2.5" />
                                                </span>
                                            )}
                                        </motion.div>
                                    );
                                })}
                            </div>
                        </motion.div>
                    )}

                    {safeStep === 1 && (
                        <motion.div
                            key="step-1"
                            initial={enter}
                            animate={{ opacity: 1, y: 0, scale: 1 }}
                            exit={exit}
                            transition={{ type: 'spring', stiffness: 360, damping: 28 }}
                            className="w-full space-y-2.5"
                        >
                            <div className="text-center">
                                <div className="text-xs font-semibold text-cocoa-900">Isi detail acara</div>
                                <div className="text-[10px] text-cocoa-500">Link otomatis terisi rapi</div>
                            </div>
                            <div className="space-y-2 rounded-2xl border border-cream-300 bg-white p-3 shadow-sm">
                                {[
                                    { label: 'Judul Acara', value: 'Raka & Naya' },
                                    { label: 'Tanggal', value: 'Sabtu, 14 Nov 2026' },
                                    { label: 'Tautan', value: 'ceritahariini.my.id/rakanaya' },
                                ].map((row, idx) => (
                                    <motion.div
                                        key={row.label}
                                        initial={reduceMotion ? { opacity: 1, x: 0 } : { opacity: 0, x: -8 }}
                                        animate={{ opacity: 1, x: 0 }}
                                        transition={{ delay: 0.12 * idx, duration: 0.28 }}
                                        className="rounded-lg bg-[#fdf5f6] px-2.5 py-1.5"
                                    >
                                        <div className="text-[8px] font-medium text-cocoa-500">{row.label}</div>
                                        <div className="truncate text-[10px] font-semibold text-cocoa-900">{row.value}</div>
                                    </motion.div>
                                ))}
                            </div>
                        </motion.div>
                    )}

                    {safeStep === 2 && (
                        <motion.div
                            key="step-2"
                            initial={enter}
                            animate={{ opacity: 1, y: 0, scale: 1 }}
                            exit={exit}
                            transition={{ type: 'spring', stiffness: 360, damping: 28 }}
                            className="w-full space-y-2.5"
                        >
                            <div className="text-center">
                                <div className="text-xs font-semibold text-cocoa-900">Bayar lewat QRIS</div>
                                <div className="text-[10px] text-cocoa-500">Nominal otomatis terisi</div>
                            </div>
                            <div className="rounded-2xl border border-cream-300 bg-white p-3.5 text-center shadow-sm">
                                <div className="relative mx-auto flex h-24 w-24 items-center justify-center rounded-xl border border-crimson-700/20 bg-[#fdf5f6]">
                                    <QrCode className="h-14 w-14 text-cocoa-900" />
                                    <motion.span
                                        initial={reduceMotion ? { scale: 1, opacity: 1 } : { scale: 0, opacity: 0 }}
                                        animate={{ scale: 1, opacity: 1 }}
                                        transition={{ delay: 0.28, type: 'spring', stiffness: 420, damping: 20 }}
                                        className="absolute -right-2 -bottom-2 flex h-7 w-7 items-center justify-center rounded-full bg-emerald-600 text-white shadow-md"
                                    >
                                        <Check className="h-4 w-4" />
                                    </motion.span>
                                </div>
                                <div className="mt-2.5 text-xs font-bold tabular-nums text-crimson-700">{samplePriceLabel}</div>
                                <div className="mt-0.5 text-[10px] font-medium text-emerald-700">Siap terverifikasi admin</div>
                            </div>
                        </motion.div>
                    )}

                    {safeStep === 3 && (
                        <motion.div
                            key="step-3"
                            initial={enter}
                            animate={{ opacity: 1, y: 0, scale: 1 }}
                            exit={exit}
                            transition={{ type: 'spring', stiffness: 360, damping: 28 }}
                            className="w-full space-y-2.5"
                        >
                            <div className="text-center">
                                <div className="text-xs font-semibold text-cocoa-900">Kirim 1 klik ke WA</div>
                                <div className="text-[10px] text-cocoa-500">Nama tamu otomatis personal</div>
                            </div>
                            <div className="space-y-2 rounded-2xl border border-cream-300 bg-white p-3 shadow-sm">
                                <motion.div
                                    initial={reduceMotion ? { opacity: 1, y: 0 } : { opacity: 0, y: 8 }}
                                    animate={{ opacity: 1, y: 0 }}
                                    transition={{ delay: 0.1, duration: 0.28 }}
                                    className="rounded-xl rounded-br-sm bg-emerald-50 p-2.5 text-[10px] leading-snug text-cocoa-900"
                                >
                                    <div className="font-semibold">Kepada Yth. Budi Santoso</div>
                                    <div className="mt-0.5 text-cocoa-600">Mohon hadir di acara kami. Buka link undangan personal ini.</div>
                                    <div className="mt-1 flex items-center justify-end gap-0.5 text-[9px] font-medium text-sky-600">
                                        <span>Terkirim</span>
                                        <CheckCheck className="h-3 w-3" />
                                    </div>
                                </motion.div>
                                <motion.a
                                    href={sampleDemoUrl}
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    initial={reduceMotion ? { opacity: 1, scale: 1 } : { opacity: 0, scale: 0.96 }}
                                    animate={{ opacity: 1, scale: 1 }}
                                    transition={{ delay: 0.24, duration: 0.28 }}
                                    className="block w-full rounded-lg bg-crimson-700 py-2 text-center text-[11px] font-semibold text-white shadow-sm"
                                >
                                    Lihat Demo
                                </motion.a>
                            </div>
                        </motion.div>
                    )}
                </AnimatePresence>
            </div>

            <div className="text-center text-[9px] font-medium text-cocoa-500">
                Susun gratis dulu, bayar saat siap dikirim
            </div>
        </div>
    );
}
