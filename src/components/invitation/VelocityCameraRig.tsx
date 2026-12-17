'use client';

import { useEffect, type RefObject } from 'react';

interface VelocityCameraRigProps {
    containerRef: RefObject<HTMLDivElement | null>;
    enabled: boolean;
    mode: 'velocity_3d' | 'stage_3d';
}

const VELOCITY_PRESETS: Keyframe[][] = [
    [
        { transform: 'perspective(1050px) translate3d(-44px, 56px, -210px) rotateX(22deg) rotateY(-34deg) rotateZ(-7deg) scale(0.86)', opacity: 0.32, offset: 0 },
        { transform: 'perspective(1050px) translate3d(0px, 0px, 0px) rotateX(0deg) rotateY(0deg) rotateZ(0deg) scale(1)', opacity: 1, offset: 0.42 },
        { transform: 'perspective(1050px) translate3d(0px, 0px, 0px) rotateX(0deg) rotateY(0deg) rotateZ(0deg) scale(1)', opacity: 1, offset: 0.58 },
        { transform: 'perspective(1050px) translate3d(38px, -46px, 120px) rotateX(-18deg) rotateY(28deg) rotateZ(5deg) scale(1.06)', opacity: 0.25, offset: 1 },
    ],
    [
        { transform: 'perspective(1050px) translate3d(40px, 68px, -220px) rotateX(34deg) rotateY(20deg) rotateZ(5deg) scale(0.84)', opacity: 0.32, offset: 0 },
        { transform: 'perspective(1050px) translate3d(0px, 0px, 0px) rotateX(0deg) rotateY(0deg) rotateZ(0deg) scale(1)', opacity: 1, offset: 0.42 },
        { transform: 'perspective(1050px) translate3d(0px, 0px, 0px) rotateX(0deg) rotateY(0deg) rotateZ(0deg) scale(1)', opacity: 1, offset: 0.58 },
        { transform: 'perspective(1050px) translate3d(-42px, -44px, 110px) rotateX(-24deg) rotateY(-30deg) rotateZ(-5deg) scale(1.05)', opacity: 0.25, offset: 1 },
    ],
    [
        { transform: 'perspective(1050px) translate3d(52px, 44px, -190px) rotateX(-14deg) rotateY(36deg) rotateZ(6deg) scale(0.86)', opacity: 0.32, offset: 0 },
        { transform: 'perspective(1050px) translate3d(0px, 0px, 0px) rotateX(0deg) rotateY(0deg) rotateZ(0deg) scale(1)', opacity: 1, offset: 0.42 },
        { transform: 'perspective(1050px) translate3d(0px, 0px, 0px) rotateX(0deg) rotateY(0deg) rotateZ(0deg) scale(1)', opacity: 1, offset: 0.58 },
        { transform: 'perspective(1050px) translate3d(-34px, -48px, 130px) rotateX(20deg) rotateY(-24deg) rotateZ(-4deg) scale(1.06)', opacity: 0.25, offset: 1 },
    ],
    [
        { transform: 'perspective(1050px) translate3d(-32px, 74px, -200px) rotateX(-30deg) rotateY(-20deg) rotateZ(-4deg) scale(0.85)', opacity: 0.32, offset: 0 },
        { transform: 'perspective(1050px) translate3d(0px, 0px, 0px) rotateX(0deg) rotateY(0deg) rotateZ(0deg) scale(1)', opacity: 1, offset: 0.42 },
        { transform: 'perspective(1050px) translate3d(0px, 0px, 0px) rotateX(0deg) rotateY(0deg) rotateZ(0deg) scale(1)', opacity: 1, offset: 0.58 },
        { transform: 'perspective(1050px) translate3d(32px, -44px, 95px) rotateX(26deg) rotateY(22deg) rotateZ(4deg) scale(1.04)', opacity: 0.25, offset: 1 },
    ],
    [
        { transform: 'perspective(1050px) translate3d(0px, 48px, -260px) rotateX(18deg) rotateY(28deg) rotateZ(-6deg) scale(0.78)', opacity: 0.28, offset: 0 },
        { transform: 'perspective(1050px) translate3d(0px, 0px, 0px) rotateX(0deg) rotateY(0deg) rotateZ(0deg) scale(1)', opacity: 1, offset: 0.42 },
        { transform: 'perspective(1050px) translate3d(0px, 0px, 0px) rotateX(0deg) rotateY(0deg) rotateZ(0deg) scale(1)', opacity: 1, offset: 0.58 },
        { transform: 'perspective(1050px) translate3d(0px, -40px, 140px) rotateX(-16deg) rotateY(-28deg) rotateZ(6deg) scale(1.08)', opacity: 0.25, offset: 1 },
    ],
];

const STAGE_PRESETS: Keyframe[][] = [
    [
        { transform: 'perspective(1100px) translate3d(-18px, 34px, -110px) rotateX(12deg) rotateY(-18deg) scale(0.92)', opacity: 0.5, offset: 0 },
        { transform: 'perspective(1100px) translate3d(0px, 0px, 0px) rotateX(0deg) rotateY(0deg) scale(1)', opacity: 1, offset: 0.45 },
        { transform: 'perspective(1100px) translate3d(0px, 0px, 0px) rotateX(0deg) rotateY(0deg) scale(1)', opacity: 1, offset: 0.55 },
        { transform: 'perspective(1100px) translate3d(18px, -30px, -90px) rotateX(-10deg) rotateY(16deg) scale(0.94)', opacity: 0.5, offset: 1 },
    ],
    [
        { transform: 'perspective(1100px) translate3d(20px, 34px, -110px) rotateX(14deg) rotateY(18deg) scale(0.92)', opacity: 0.5, offset: 0 },
        { transform: 'perspective(1100px) translate3d(0px, 0px, 0px) rotateX(0deg) rotateY(0deg) scale(1)', opacity: 1, offset: 0.45 },
        { transform: 'perspective(1100px) translate3d(0px, 0px, 0px) rotateX(0deg) rotateY(0deg) scale(1)', opacity: 1, offset: 0.55 },
        { transform: 'perspective(1100px) translate3d(-20px, -30px, -90px) rotateX(-10deg) rotateY(-16deg) scale(0.94)', opacity: 0.5, offset: 1 },
    ],
];

const BG_PARALLAX_FRAMES: Keyframe[] = [
    { transform: 'translate3d(0px, -34px, -80px) scale(1.22)', offset: 0 },
    { transform: 'translate3d(0px, 0px, -60px) scale(1.14)', offset: 0.5 },
    { transform: 'translate3d(0px, 34px, -80px) scale(1.22)', offset: 1 },
];

export function VelocityCameraRig({ containerRef, enabled, mode }: VelocityCameraRigProps) {
    useEffect(() => {
        const root = containerRef.current;
        if (!enabled || !root) {
            return;
        }
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            return;
        }

        const presets = mode === 'velocity_3d' ? VELOCITY_PRESETS : STAGE_PRESETS;
        const scenes = Array.from(root.querySelectorAll<HTMLElement>('.vel3d-scene'));
        if (scenes.length === 0) {
            return;
        }

        const bound: Array<{
            slide: HTMLElement;
            sceneAnim: Animation;
            bgAnim: Animation | null;
        }> = [];

        scenes.forEach((scene, idx) => {
            const slide = scene.closest<HTMLElement>('.inv-slide') ?? scene;
            const camIdx = Number(scene.dataset.cam ?? idx) % presets.length;
            const sceneAnim = scene.animate(presets[camIdx], {
                duration: 1000,
                fill: 'both',
                easing: 'linear',
            });
            sceneAnim.pause();
            sceneAnim.currentTime = 500;

            const bg = slide.querySelector<HTMLElement>('.vel3d-depth-bg');
            let bgAnim: Animation | null = null;
            if (bg) {
                bgAnim = bg.animate(BG_PARALLAX_FRAMES, {
                    duration: 1000,
                    fill: 'both',
                    easing: 'linear',
                });
                bgAnim.pause();
                bgAnim.currentTime = 500;
            }
            bound.push({ slide, sceneAnim, bgAnim });
        });

        let rafId = 0;
        let lastScroll = root.scrollTop;
        let smoothVel = 0;

        const update = () => {
            rafId = 0;
            const rootRect = root.getBoundingClientRect();
            const vh = rootRect.height || window.innerHeight || 1;
            const currentScroll = root.scrollTop;
            const delta = currentScroll - lastScroll;
            lastScroll = currentScroll;
            smoothVel = smoothVel * 0.78 + delta * 0.22;
            const velKick = mode === 'velocity_3d' ? Math.max(-0.08, Math.min(0.08, smoothVel * 0.0018)) : 0;

            for (const item of bound) {
                const rect = item.slide.getBoundingClientRect();
                const centerOffset = (rect.top + rect.height / 2 - (rootRect.top + vh / 2)) / vh;
                const rawProgress = 0.5 - centerOffset * 0.5 + velKick;
                const clamped = Math.max(0, Math.min(1, rawProgress));
                item.sceneAnim.currentTime = clamped * 1000;
                if (item.bgAnim) {
                    item.bgAnim.currentTime = clamped * 1000;
                }
            }

            if (Math.abs(smoothVel) > 0.35) {
                rafId = window.requestAnimationFrame(update);
            }
        };

        const schedule = () => {
            if (!rafId) {
                rafId = window.requestAnimationFrame(update);
            }
        };

        update();
        root.addEventListener('scroll', schedule, { passive: true });
        window.addEventListener('resize', schedule, { passive: true });

        return () => {
            root.removeEventListener('scroll', schedule);
            window.removeEventListener('resize', schedule);
            if (rafId) {
                window.cancelAnimationFrame(rafId);
            }
            bound.forEach((item) => {
                item.sceneAnim.cancel();
                item.bgAnim?.cancel();
            });
        };
    }, [containerRef, enabled, mode]);

    return null;
}
