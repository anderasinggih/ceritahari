'use client';

import Link from 'next/link';
import { useEffect, useRef, useState } from 'react';

interface AppleStoryStageProps {
    demoUrl: string;
    createUrl: string;
}

const BEATS = [
    {
        badge: 'Untuk Tamu Terdekat',
        heading: 'Satu tautan yang hangat untuk keluarga dan sahabat.',
        body: 'Begitu dibuka dari WhatsApp, tamu melihat nama mereka tertulis khusus, jadwal acara, hingga cerita singkat perjalanan kalian.',
        photo: '/images/demo/landing-hd-1.jpg',
        alt: 'Pasangan berjalan di taman',
    },
    {
        badge: 'Dari Amplop ke Galeri',
        heading: 'Buka amplop, susuri foto, lalu catat arah lokasi.',
        body: 'Foto prewedding tampil penuh, musik pilihan mengiringi pelan, dan peta lokasi terhubung langsung ke Google Maps.',
        photo: '/images/demo/landing-hd-2.jpg',
        alt: 'Potret tawa hangat pasangan',
    },
    {
        badge: 'Atur Sendiri dari HP',
        heading: 'Ubah tulisan dan foto sendiri, langsung siap dikirim.',
        body: 'Ketuk teks di layar untuk mengganti nama atau jam acara, sesuaikan potongan foto, lalu kirim ke daftar tamu.',
        photo: '/images/demo/landing-hd-3.jpg',
        alt: 'Momen bahagia bersama keluarga',
    },
];

export function AppleStoryStage({ demoUrl, createUrl }: AppleStoryStageProps) {
    const trackRef = useRef<HTMLElement | null>(null);
    const [step, setStep] = useState(0);

    useEffect(() => {
        let rafId: number | null = null;
        const update = () => {
            const el = trackRef.current;
            if (!el) {
                return;
            }
            const rect = el.getBoundingClientRect();
            const scrollable = Math.max(1, el.offsetHeight - window.innerHeight);
            const progress = Math.min(1, Math.max(0, -rect.top / scrollable));
            if (progress < 0.34) {
                setStep(0);
            } else if (progress < 0.68) {
                setStep(1);
            } else {
                setStep(2);
            }
        };
        const onScroll = () => {
            if (rafId !== null) {
                return;
            }
            rafId = window.requestAnimationFrame(() => {
                rafId = null;
                update();
            });
        };
        update();
        window.addEventListener('scroll', onScroll, { passive: true });
        return () => {
            window.removeEventListener('scroll', onScroll);
            if (rafId !== null) {
                window.cancelAnimationFrame(rafId);
            }
        };
    }, []);

    const copyClass = (idx: number) => {
        if (step === idx) {
            return 'apple-stage-copy-active';
        }
        return step > idx ? 'apple-stage-copy-above' : 'apple-stage-copy-below';
    };

    return (
        <section id="cerita" ref={trackRef} className="apple-band relative min-h-[calc(var(--app-vh,100vh)*2.6)] bg-cocoa-950 text-white">
            <div className="sticky top-0 flex h-[var(--app-vh,100vh)] items-center overflow-hidden">
                {BEATS.map((beat, idx) => (
                    <img
                        key={beat.photo}
                        src={beat.photo}
                        alt={beat.alt}
                        loading={idx === 0 ? 'eager' : 'lazy'}
                        className={`apple-stage-photo absolute inset-0 h-full w-full object-cover object-center ${
                            step === idx ? 'opacity-100 scale-100' : 'opacity-0 scale-105'
                        }`}
                    />
                ))}

                <div className="apple-story-scrim absolute inset-0" />
                <div className="absolute inset-x-0 bottom-0 z-10 h-40 bg-gradient-to-t from-black/45 to-transparent" />

                <div className="relative z-20 mx-auto w-full max-w-6xl px-4 py-20 sm:px-6">
                    <div className="max-w-xl">
                        <div className="mb-6 flex items-center gap-2">
                            {BEATS.map((beat, idx) => (
                                <span
                                    key={beat.badge}
                                    className={`h-1.5 rounded-full transition-all duration-700 ${
                                        step === idx ? 'w-8 bg-white' : 'w-2 bg-white/40'
                                    }`}
                                />
                            ))}
                        </div>

                        <div className="relative min-h-[215px] sm:min-h-[245px]">
                            {BEATS.map((beat, idx) => (
                                <div key={beat.badge} className={`apple-stage-copy space-y-4 ${copyClass(idx)}`}>
                                    <span className="inline-block rounded-full bg-white/15 px-3.5 py-1 text-xs font-medium text-white">
                                        {beat.badge}
                                    </span>
                                    <h2 className="text-3xl font-semibold leading-tight tracking-tight text-white sm:text-5xl sm:leading-[1.14]">
                                        {beat.heading}
                                    </h2>
                                    <p className="text-sm leading-relaxed text-white/90 sm:text-base">{beat.body}</p>
                                </div>
                            ))}
                        </div>

                        <div className="mt-7 flex flex-wrap gap-3">
                            <a href={demoUrl} target="_blank" rel="noopener noreferrer" className="ui-btn ui-btn-primary ui-btn-md">
                                Coba Demo
                            </a>
                            <Link
                                href={createUrl}
                                className="inline-flex items-center rounded-lg bg-white/15 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-white/25"
                            >
                                Buat Gratis
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    );
}
