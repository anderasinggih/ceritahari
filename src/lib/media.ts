import crypto from 'node:crypto';
import fs from 'node:fs/promises';
import path from 'node:path';
import sharp from 'sharp';

sharp.concurrency(1);
sharp.cache(false);

const UPLOADS_ROOT = path.resolve(process.cwd(), 'public', 'uploads');

function escapeXml(input: string): string {
    return input
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&apos;');
}

export async function saveOptimizedImage(
    buffer: Buffer,
    folder: string,
    maxDimension = 1400,
    quality = 82,
): Promise<string> {
    const dir = path.join(UPLOADS_ROOT, folder);
    await fs.mkdir(dir, { recursive: true });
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
    await fs.mkdir(dir, { recursive: true });
    const cleanExt = originalExt.replace(/[^a-z0-9]/gi, '').toLowerCase() || 'bin';
    const fileName = `${Date.now()}-${crypto.randomBytes(6).toString('hex')}.${cleanExt}`;
    await fs.writeFile(path.join(dir, fileName), buffer);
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
        await fs.unlink(target);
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
    const width = 1200;
    const height = 630;
    const imgPath = resolvePublicImagePath(input.imagePath);

    let baseBuffer: Buffer;
    try {
        baseBuffer = await sharp(imgPath)
            .resize(width, height, { fit: 'cover', position: 'centre' })
            .toBuffer();
    } catch {
        baseBuffer = await sharp({
            create: { width, height, channels: 3, background: { r: 133, g: 27, b: 43 } },
        })
            .jpeg()
            .toBuffer();
    }

    const title = escapeXml(input.title.slice(0, 42));
    const subtitle = escapeXml(input.subtitle.slice(0, 64));
    const eventLabel = escapeXml(input.eventLabel.slice(0, 32));
    const siteName = escapeXml(input.siteName.slice(0, 32));
    const guest = input.guestName ? escapeXml(input.guestName.slice(0, 38)) : null;

    const guestCard = guest
        ? `<g transform="translate(76 410)">
                <rect x="0" y="0" width="540" height="122" rx="22" fill="#FFFFFF" fill-opacity="0.95"/>
                <rect x="0" y="0" width="10" height="122" rx="5" fill="#851B2B"/>
                <text x="34" y="46" font-family="sans-serif" font-size="22" font-weight="500" fill="#6E6E78">Kepada Yth.</text>
                <text x="34" y="92" font-family="sans-serif" font-size="36" font-weight="700" fill="#18181B">${guest}</text>
           </g>`
        : '';

    const overlaySvg = Buffer.from(`<svg xmlns="http://www.w3.org/2000/svg" width="${width}" height="${height}" viewBox="0 0 ${width} ${height}">
        <defs>
            <linearGradient id="scrim" x1="0" y1="0" x2="1" y2="0">
                <stop offset="0%" stop-color="#14070A" stop-opacity="0.90"/>
                <stop offset="56%" stop-color="#14070A" stop-opacity="0.62"/>
                <stop offset="100%" stop-color="#14070A" stop-opacity="0.18"/>
            </linearGradient>
        </defs>
        <rect width="${width}" height="${height}" fill="url(#scrim)"/>
        <rect x="0" y="0" width="${width}" height="10" fill="#851B2B"/>
        <g transform="translate(76 66)">
            <rect x="0" y="0" width="230" height="44" rx="22" fill="#851B2B"/>
            <text x="115" y="29" text-anchor="middle" font-family="sans-serif" font-size="20" font-weight="600" fill="#FFFFFF">${eventLabel}</text>
        </g>
        <text x="76" y="236" font-family="sans-serif" font-size="68" font-weight="700" fill="#FFFFFF">${title}</text>
        <text x="76" y="298" font-family="sans-serif" font-size="28" font-weight="500" fill="#FCE7EB">${subtitle}</text>
        ${guestCard}
        <g transform="translate(76 554)">
            <rect x="0" y="0" width="34" height="34" rx="10" fill="#851B2B"/>
            <g transform="translate(5 5) scale(0.047)">
                <path fill="#FFFFFF" d="M240 244 C178 148 76 124 62 204 C50 274 134 316 240 276 L240 244 Z"/>
                <path fill="#FFFFFF" d="M272 244 C334 148 436 124 450 204 C462 274 378 316 272 276 L272 244 Z"/>
                <path fill="#FFFFFF" d="M226 274 L126 420 L182 400 L210 444 L252 292 Z"/>
                <path fill="#FFFFFF" d="M286 274 L386 420 L330 400 L302 444 L260 292 Z"/>
                <circle cx="256" cy="258" r="36" fill="#FFFFFF"/>
            </g>
            <text x="46" y="25" font-family="sans-serif" font-size="22" font-weight="600" fill="#FFFFFF" fill-opacity="0.92">${siteName}</text>
        </g>
    </svg>`);

    return sharp(baseBuffer)
        .composite([{ input: overlaySvg, top: 0, left: 0 }])
        .jpeg({ quality: 88, progressive: true })
        .toBuffer();
}
