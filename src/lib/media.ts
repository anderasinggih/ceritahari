import crypto from 'node:crypto';
import fs from 'node:fs';
import fsp from 'node:fs/promises';
import path from 'node:path';
import React from 'react';
import { ImageResponse } from 'next/og';
import sharp from 'sharp';
import { OG_IMAGE_HEIGHT, OG_IMAGE_WIDTH, OG_SAFE_HEIGHT, OG_SAFE_TOP } from '@/lib/og-image';

sharp.concurrency(1);
sharp.cache(false);

const UPLOADS_ROOT = path.resolve(process.cwd(), 'public', 'uploads');
const FONT_DIR = path.resolve(process.cwd(), 'src', 'assets', 'fonts');

let cachedRegularFont: Buffer | null = null;
let cachedBoldFont: Buffer | null = null;

function getOgFonts(): Array<{ name: string; data: Buffer; weight: 400 | 700; style: 'normal' }> {
    if (!cachedRegularFont) {
        cachedRegularFont = fs.readFileSync(path.join(FONT_DIR, 'Poppins-Regular.ttf'));
    }
    if (!cachedBoldFont) {
        cachedBoldFont = fs.readFileSync(path.join(FONT_DIR, 'Poppins-Bold.ttf'));
    }
    return [
        { name: 'Poppins', data: cachedRegularFont, weight: 400, style: 'normal' },
        { name: 'Poppins', data: cachedBoldFont, weight: 700, style: 'normal' },
    ];
}

export async function saveOptimizedImage(
    buffer: Buffer,
    folder: string,
    maxDimension = 1400,
    quality = 82,
): Promise<string> {
    const dir = path.join(UPLOADS_ROOT, folder);
    await fsp.mkdir(dir, { recursive: true });
    const fileName = `${Date.now()}-${crypto.randomBytes(6).toString('hex')}.jpg`;
    const fullPath = path.join(dir, fileName);

    await sharp(buffer)
        .rotate()
        .resize({ width: maxDimension, height: maxDimension, fit: 'inside', withoutEnlargement: true })
        .jpeg({ quality, progressive: true, mozjpeg: true })
        .toFile(fullPath);

    return `${folder}/${fileName}`;
}

export async function saveUploadedFile(
    buffer: Buffer,
    folder: string,
    originalExt: string,
): Promise<string> {
    const dir = path.join(UPLOADS_ROOT, folder);
    await fsp.mkdir(dir, { recursive: true });
    const cleanExt = originalExt.replace(/[^a-z0-9]/gi, '').toLowerCase() || 'bin';
    const fileName = `${Date.now()}-${crypto.randomBytes(6).toString('hex')}.${cleanExt}`;
    await fsp.writeFile(path.join(dir, fileName), buffer);
    return `${folder}/${fileName}`;
}

export async function deleteUploadedFile(relPath: string | null | undefined): Promise<void> {
    if (!relPath || relPath.startsWith('images/')) {
        return;
    }
    const clean = relPath.replace(/^[/]?uploads[/]/, '');
    const target = path.resolve(UPLOADS_ROOT, clean);
    if (!target.startsWith(UPLOADS_ROOT)) {
        return;
    }
    try {
        await fsp.unlink(target);
    } catch {
        return;
    }
}

function resolvePublicImagePath(imagePath: string | null | undefined): string {
    const fallback = path.resolve(process.cwd(), 'public', 'images', 'demo', 'landing-hd-1.jpg');
    if (!imagePath) {
        return fallback;
    }
    const clean = imagePath.replace(/^[/]/, '');
    const candidate = clean.startsWith('images/') || clean.startsWith('uploads/')
        ? path.resolve(process.cwd(), 'public', clean)
        : path.resolve(UPLOADS_ROOT, clean);
    const publicRoot = path.resolve(process.cwd(), 'public');
    if (!candidate.startsWith(publicRoot)) {
        return fallback;
    }
    return candidate;
}

export async function renderOgCoverJpeg(input: {
    title: string;
    subtitle: string;
    eventLabel: string;
    guestName: string | null;
    siteName: string;
    imagePath: string | null;
}): Promise<Buffer> {
    const width = OG_IMAGE_WIDTH;
    const height = OG_IMAGE_HEIGHT;
    const safeHeight = OG_SAFE_HEIGHT;
    const safeTop = OG_SAFE_TOP;
    const imgPath = resolvePublicImagePath(input.imagePath);

    let baseBuffer: Buffer;
    try {
        const backdrop = await sharp(imgPath)
            .resize(width, height, { fit: 'cover', position: 'centre' })
            .blur(26)
            .modulate({ brightness: 0.66 })
            .jpeg()
            .toBuffer();
        const photo = await sharp(imgPath)
            .resize(width, safeHeight, { fit: 'inside', withoutEnlargement: false })
            .jpeg()
            .toBuffer({ resolveWithObject: true });
        baseBuffer = await sharp({
            create: { width, height, channels: 3, background: { r: 20, g: 7, b: 10 } },
        })
            .composite([
                { input: backdrop, top: 0, left: 0 },
                { input: photo.data, top: safeTop, left: Math.round((width - photo.info.width) / 2) },
            ])
            .jpeg()
            .toBuffer();
    } catch {
        baseBuffer = await sharp({
            create: { width, height, channels: 3, background: { r: 133, g: 27, b: 43 } },
        })
            .jpeg()
            .toBuffer();
    }

    const title = input.title.slice(0, 42);
    const subtitle = input.subtitle.slice(0, 64);
    const eventLabel = input.eventLabel.slice(0, 32);
    const siteName = input.siteName.slice(0, 32);
    const guest = input.guestName ? input.guestName.slice(0, 38) : null;

    const scrimSvg = Buffer.from(
        `<svg xmlns="http://www.w3.org/2000/svg" width="${width}" height="${height}" viewBox="0 0 ${width} ${height}">
            <defs>
                <linearGradient id="scrim" x1="0" y1="0" x2="1" y2="0">
                    <stop offset="0%" stop-color="#14070A" stop-opacity="0.90"/>
                    <stop offset="56%" stop-color="#14070A" stop-opacity="0.62"/>
                    <stop offset="100%" stop-color="#14070A" stop-opacity="0.18"/>
                </linearGradient>
                <linearGradient id="edge" x1="0" y1="0" x2="0" y2="1">
                    <stop offset="0%" stop-color="#14070A" stop-opacity="0.52"/>
                    <stop offset="18%" stop-color="#14070A" stop-opacity="0.12"/>
                    <stop offset="50%" stop-color="#14070A" stop-opacity="0"/>
                    <stop offset="82%" stop-color="#14070A" stop-opacity="0.12"/>
                    <stop offset="100%" stop-color="#14070A" stop-opacity="0.52"/>
                </linearGradient>
            </defs>
            <rect width="${width}" height="${height}" fill="url(#scrim)"/>
            <rect width="${width}" height="${height}" fill="url(#edge)"/>
            <rect x="0" y="0" width="${width}" height="10" fill="#851B2B"/>
        </svg>`,
    );

    const h = React.createElement;
    const overlayElement = h(
        'div',
        { tw: 'flex h-full w-full flex-col justify-between bg-transparent px-16 py-14 font-sans' },
        h(
            'div',
            { tw: 'flex flex-col items-start' },
            h(
                'div',
                { tw: 'flex items-center rounded-full bg-[#851B2B] px-6 py-2 text-[20px] font-bold text-white' },
                eventLabel,
            ),
            h(
                'div',
                { tw: 'mt-8 text-[64px] font-bold leading-tight text-white' },
                title,
            ),
            h(
                'div',
                { tw: 'mt-3 text-[28px] font-normal text-[#FCE7EB]' },
                subtitle,
            ),
        ),
        h(
            'div',
            { tw: 'flex flex-col items-start' },
            guest
                ? h(
                      'div',
                      { tw: 'mb-7 flex min-w-[480px] flex-col rounded-2xl border-l-8 border-[#851B2B] bg-white/95 px-7 py-5' },
                      h('div', { tw: 'text-[20px] font-normal text-[#6E6E78]' }, 'Kepada Yth.'),
                      h('div', { tw: 'mt-1 text-[34px] font-bold text-[#18181B]' }, guest),
                  )
                : null,
            h(
                'div',
                { tw: 'flex items-center' },
                h(
                    'div',
                    { tw: 'mr-3 flex h-9 w-9 items-center justify-center rounded-xl bg-[#851B2B]' },
                    h(
                        'svg',
                        { width: 22, height: 22, viewBox: '0 0 512 512', fill: 'none' },
                        h('path', { fill: '#FFFFFF', d: 'M240 244 C178 148 76 124 62 204 C50 274 134 316 240 276 L240 244 Z' }),
                        h('path', { fill: '#FFFFFF', d: 'M272 244 C334 148 436 124 450 204 C462 274 378 316 272 276 L272 244 Z' }),
                        h('path', { fill: '#FFFFFF', d: 'M226 274 L126 420 L182 400 L210 444 L252 292 Z' }),
                        h('path', { fill: '#FFFFFF', d: 'M286 274 L386 420 L330 400 L302 444 L260 292 Z' }),
                        h('circle', { cx: 256, cy: 258, r: 36, fill: '#FFFFFF' }),
                    ),
                ),
                h('div', { tw: 'text-[22px] font-bold text-white' }, siteName),
            ),
        ),
    );

    const textLayerResponse = new ImageResponse(overlayElement, {
        width,
        height: safeHeight,
        fonts: getOgFonts(),
    });
    const textLayerBuffer = Buffer.from(await textLayerResponse.arrayBuffer());

    return sharp(baseBuffer)
        .composite([
            { input: scrimSvg, top: 0, left: 0 },
            { input: textLayerBuffer, top: safeTop, left: 0 },
        ])
        .jpeg({ quality: 88, progressive: true })
        .toBuffer();
}
