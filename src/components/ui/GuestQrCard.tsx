'use client';

import { useEffect, useRef } from 'react';
import QRCode from 'qrcode';

interface GuestQrCardProps {
    token: string;
    guestName: string;
}

export function GuestQrCard({ token, guestName }: GuestQrCardProps) {
    const canvasRef = useRef<HTMLCanvasElement | null>(null);

    useEffect(() => {
        const canvas = canvasRef.current;
        if (!canvas) {
            return;
        }
        let cancelled = false;

        QRCode.toCanvas(canvas, token, {
            width: 440,
            margin: 2,
            errorCorrectionLevel: 'H',
            color: { dark: '#18181b', light: '#ffffff' },
        })
            .then(() => {
                if (cancelled) {
                    return;
                }
                canvas.removeAttribute('style');
                const ctx = canvas.getContext('2d');
                if (!ctx) {
                    return;
                }
                const box = canvas.width * 0.24;
                const x = (canvas.width - box) / 2;
                const y = (canvas.height - box) / 2;
                ctx.fillStyle = '#ffffff';
                ctx.beginPath();
                ctx.roundRect(x, y, box, box, box * 0.24);
                ctx.fill();

                const scale = (box * 0.8) / 36;
                ctx.save();
                ctx.translate(canvas.width / 2 - 18 * scale, canvas.height / 2 - 19 * scale);
                ctx.scale(scale, scale);
                ctx.fillStyle = '#851b2b';
                const paths = [
                    'M18 16.5C15 10.2 8.2 8.6 6.5 12.8C4.9 16.8 10.2 20.6 17 18.2C13.6 19.6 10.4 16.6 10.2 14.1C10.1 12 13.3 12.7 16.7 16.5Z',
                    'M18 16.5C21 10.2 27.8 8.6 29.5 12.8C31.1 16.8 25.8 20.6 19 18.2C22.4 19.6 25.6 16.6 25.8 14.1C25.9 12 22.7 12.7 19.3 16.5Z',
                    'M16.6 18.2L9.4 29.6L12.6 28.8L14.3 30.4L18.4 19.3Z',
                    'M19.4 18.2L26.6 29.6L23.4 28.8L21.7 30.4L17.6 19.3Z',
                ];
                paths.forEach((d) => ctx.fill(new Path2D(d)));
                ctx.beginPath();
                ctx.arc(18, 17.4, 2.5, 0, Math.PI * 2);
                ctx.fill();
                ctx.restore();
            })
            .catch(() => {});

        return () => {
            cancelled = true;
        };
    }, [token]);

    const handleDownload = () => {
        const canvas = canvasRef.current;
        if (!canvas) {
            return;
        }
        const link = document.createElement('a');
        link.download = `tiket-${guestName.toLowerCase().replace(/[^a-z0-9]+/g, '-')}.png`;
        link.href = canvas.toDataURL('image/png');
        link.click();
    };

    return (
        <div className="border-t inv-border pt-5 text-center">
            <div className="inv-accent-text text-xs font-semibold">Tiket Masuk Digital</div>
            <p className="inv-muted mt-1 text-xs leading-relaxed">
                Tunjukkan kode ini ke penerima tamu saat tiba di lokasi acara.
            </p>
            <div className="mx-auto mt-4 w-fit rounded-2xl bg-white p-3 shadow-lg ring-1 ring-black/5">
                <canvas ref={canvasRef} className="h-44 w-44" aria-label="Kode QR check-in" />
            </div>
            <div className="mt-2 text-sm font-semibold">{guestName}</div>
            <div className="inv-muted text-[11px] tabular-nums">Kode {token}</div>
            <button
                type="button"
                onClick={handleDownload}
                className="inv-accent-btn mt-3 rounded-full px-5 py-2 text-xs font-medium"
            >
                Simpan QR
            </button>
        </div>
    );
}
