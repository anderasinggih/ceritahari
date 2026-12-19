'use client';

import { useEffect, useState } from 'react';
import { motion } from 'motion/react';

interface HeroSlide {
    label: string;
    title: string;
    sub: string;
    eventLabel: string;
    image: string;
    url: string;
}

export function HeroPhoneMockup({ slides }: { slides: HeroSlide[] }) {
    const [activeSlide, setActiveSlide] = useState(0);
    const [reelStep, setReelStep] = useState(0);
    const [paused, setPaused] = useState(false);
    const current = slides[activeSlide] ?? slides[0];

    useEffect(() => {
        if (paused) {
            return;
        }
        const id = window.setInterval(() => {
            setReelStep((prev) => (prev + 1) % 3);
        }, 4400);
        return () => window.clearInterval(id);
    }, [paused, activeSlide]);

    return (
        <div
            className="phone-ip18-stage relative mx-auto w-full max-w-[268px] sm:max-w-[292px] lg:col-span-5"
            onMouseEnter={() => setPaused(true)}
            onMouseLeave={() => setPaused(false)}
        >
            <div className="phone-ip18-3d">
                <span className="phone-3d-slice phone-3d-slice-1" aria-hidden="true" />
                <span className="phone-3d-slice phone-3d-slice-2" aria-hidden="true" />
                <span className="phone-3d-slice phone-3d-slice-3" aria-hidden="true" />
                <span className="phone-3d-slice phone-3d-slice-4" aria-hidden="true" />
                <span className="phone-3d-slice phone-3d-slice-5" aria-hidden="true" />
                <span className="phone-3d-slice phone-3d-slice-6" aria-hidden="true" />
                <span className="phone-3d-slice phone-3d-slice-7" aria-hidden="true" />
                <span className="phone-3d-slice phone-3d-slice-8" aria-hidden="true" />
                <span className="phone-3d-slice phone-3d-slice-9" aria-hidden="true" />
                <span className="phone-3d-back" aria-hidden="true" />

                <span className="phone-3d-edge-right" aria-hidden="true">
                    <span className="phone-3d-antenna-top" />
                    <span className="phone-3d-btn-power" />
                    <span className="phone-3d-btn-camera" />
                    <span className="phone-3d-antenna-bottom" />
                </span>

                <span className="phone-3d-edge-bottom" aria-hidden="true">
                    <span className="phone-3d-speaker-left" />
                    <span className="phone-3d-usbc" />
                    <span className="phone-3d-speaker-right" />
                </span>

                <span className="phone-ip18-btn-action" aria-hidden="true" />
                <span className="phone-ip18-btn-left-1" aria-hidden="true" />
                <span className="phone-ip18-btn-left-2" aria-hidden="true" />

                <div className="phone-ip18-bezel">
                    <div className="phone-ip18-screen">
                        <span className="phone-glass-sheen" />
                        <span className="phone-ip18-island" />

                        {current && (
                            <div key={current.label} className="absolute inset-0 overflow-hidden">
                                <div className={`phone-reel-slide ${reelStep === 0 ? 'z-10 opacity-100' : 'pointer-events-none z-0 opacity-0'}`}>
                                    <img src={current.image} alt={current.label} className="h-full w-full object-cover" />
                                    <div className="inv-cover-scrim absolute inset-0 flex flex-col justify-between px-5 pt-14 pb-7 text-center text-white">
                                        <div>
                                            <span className="rounded-full bg-black/35 px-3 py-1 text-[10px] font-medium">
                                                {current.eventLabel}
                                            </span>
                                        </div>
                                        <div>
                                            <div className="text-2xl font-semibold tracking-tight">{current.title}</div>
                                            <div className="mt-1 text-[11px] text-white/85">{current.sub}</div>
                                            <div className="mt-3 rounded-xl bg-white/95 px-3 py-2 text-cocoa-900 shadow-lg">
                                                <div className="text-[10px] text-cocoa-500">Kepada Yth.</div>
                                                <div className="text-xs font-semibold">Budi Santoso</div>
                                            </div>
                                            <a
                                                href={current.url}
                                                target="_blank"
                                                rel="noopener noreferrer"
                                                className="mt-2.5 block w-full rounded-lg bg-crimson-700 py-2 text-xs font-medium text-white shadow-lg"
                                            >
                                                Lihat Demo
                                            </a>
                                        </div>
                                    </div>
                                </div>

                                <div className={`phone-reel-slide flex flex-col justify-center bg-[#fdf5f6] px-5 pt-12 pb-7 text-center text-cocoa-900 ${reelStep === 1 ? 'z-10 opacity-100' : 'pointer-events-none z-0 opacity-0'}`}>
                                    <img src={current.image} alt="" aria-hidden="true" className="inv-slide-photo-bg" />
                                    <div className="inv-slide-photo-scrim-light" />
                                    <div className="relative z-10 rounded-2xl bg-white/95 p-4 shadow-md">
                                        <div className="text-[11px] font-semibold text-crimson-700">Mempelai</div>
                                        <div className="mt-2 text-lg font-semibold">Raka Pratama</div>
                                        <div className="text-[10px] text-cocoa-500">Putra Bapak Hendra &amp; Ibu Ratna</div>
                                        <div className="my-1.5 text-sm font-semibold text-crimson-700">&amp;</div>
                                        <div className="text-lg font-semibold">Naya Putri</div>
                                        <div className="text-[10px] text-cocoa-500">Putri Bapak Bambang &amp; Ibu Sri</div>
                                    </div>
                                </div>

                                <div className={`phone-reel-slide flex flex-col justify-center bg-white px-5 pt-12 pb-7 text-center text-cocoa-900 ${reelStep === 2 ? 'z-10 opacity-100' : 'pointer-events-none z-0 opacity-0'}`}>
                                    <div className="rounded-2xl bg-crimson-50 p-4 shadow-sm">
                                        <div className="text-[11px] font-semibold text-crimson-700">Jadwal &amp; Peta Merah</div>
                                        <div className="mt-1 text-base font-semibold">Akad &amp; Resepsi</div>
                                        <div className="mt-1 text-[11px] text-cocoa-600">Pendopo Ciumbuleuit, Bandung</div>
                                        <div className="mt-3 rounded-xl bg-crimson-700/12 px-3 py-5 text-[11px] font-medium text-crimson-800">
                                            Peta Merah Interaktif
                                        </div>
                                        <a
                                            href={current.url}
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            className="mt-3 block rounded-lg bg-crimson-700 py-2 text-xs font-medium text-white"
                                        >
                                            Coba Demo
                                        </a>
                                    </div>
                                </div>
                            </div>
                        )}

                        <span className="phone-ip18-home-bar" aria-hidden="true" />
                    </div>
                </div>
            </div>

            <span className="phone-3d-shadow" />

            <div className="mt-8 flex flex-wrap justify-center gap-1.5">
                {slides.map((slide, idx) => {
                    const isActive = activeSlide === idx;
                    return (
                        <button
                            key={slide.label}
                            type="button"
                            aria-pressed={isActive}
                            onClick={() => {
                                setActiveSlide(idx);
                                setReelStep(0);
                            }}
                            className={`relative cursor-pointer whitespace-nowrap rounded-full px-3 py-1 text-[11px] font-medium transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-crimson-700/50 ${
                                isActive ? 'text-white' : 'bg-crimson-50 text-cocoa-700 hover:bg-crimson-100'
                            }`}
                        >
                            {isActive && (
                                <motion.span
                                    layoutId="hero-theme-pill"
                                    transition={{ type: 'spring', stiffness: 420, damping: 32 }}
                                    className="absolute inset-0 rounded-full bg-crimson-700 shadow-sm"
                                />
                            )}
                            <span className="relative z-10">{slide.label}</span>
                        </button>
                    );
                })}
            </div>
        </div>
    );
}
