'use client';

import { useLayoutEffect } from 'react';

function syncViewport() {
    const root = document.documentElement;
    const visual = window.visualViewport;
    const height = visual?.height ?? window.innerHeight;
    const top = visual?.offsetTop ?? 0;

    root.style.setProperty('--app-vh', `${Math.round(height)}px`);
    root.style.setProperty('--app-vv-top', `${Math.round(top)}px`);
    root.classList.add('viewport-synced');

    const background = window.getComputedStyle(root).backgroundColor;
    if (background && background !== 'rgba(0, 0, 0, 0)') {
        document.querySelectorAll('meta[name="theme-color"]').forEach((meta) => {
            meta.setAttribute('content', background);
        });
    }
}

export function ViewportFrame() {
    useLayoutEffect(() => {
        let frame = 0;
        const schedule = () => {
            window.cancelAnimationFrame(frame);
            frame = window.requestAnimationFrame(syncViewport);
        };

        syncViewport();
        const visual = window.visualViewport;
        visual?.addEventListener('resize', schedule);
        visual?.addEventListener('scroll', schedule);
        window.addEventListener('resize', schedule);
        window.addEventListener('orientationchange', schedule);

        const observer = new MutationObserver(schedule);
        observer.observe(document.documentElement, { attributes: true, attributeFilter: ['class'] });

        return () => {
            window.cancelAnimationFrame(frame);
            visual?.removeEventListener('resize', schedule);
            visual?.removeEventListener('scroll', schedule);
            window.removeEventListener('resize', schedule);
            window.removeEventListener('orientationchange', schedule);
            observer.disconnect();
        };
    }, []);

    return <div className="viewport-backdrop" aria-hidden="true" />;
}
