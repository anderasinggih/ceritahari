import { eq } from 'drizzle-orm';
import { db } from '@/db';
import { musicTracks } from '@/db/schema';
import { jsonError, jsonOk, requireApiAdmin } from '@/lib/http';
import { deleteUploadedFile, saveUploadedFile } from '@/lib/media';
import { recordActivity } from '@/lib/settings';

export async function POST(request: Request) {
    const auth = await requireApiAdmin();
    if ('response' in auth) {
        return auth.response;
    }

    const form = await request.formData();
    const title = String(form.get('title') || '').trim();
    const artist = String(form.get('artist') || '').trim();
    const file = form.get('audio_file');

    if (!title || !artist || !(file instanceof File) || file.size === 0) {
        return jsonError('Judul lagu, nama artis, dan file audio wajib diisi.', 422);
    }
    if (file.size > 12 * 1024 * 1024) {
        return jsonError('Ukuran file audio maksimal 12 MB.', 422);
    }

    const ext = file.name.split('.').pop() || 'mp3';
    const buf = Buffer.from(await file.arrayBuffer());
    const filePath = await saveUploadedFile(buf, 'music', ext);

    const [res] = await db.insert(musicTracks).values({
        title,
        artist,
        filePath,
        isActive: true,
        sortOrder: 0,
    });

    await recordActivity({
        actorUserId: auth.user.id,
        module: 'music',
        action: 'create',
        entityType: 'music_track',
        entityId: String(res.insertId),
        summary: `Mengunggah musik ${title} (${artist})`,
    });

    return jsonOk({ id: res.insertId }, 201);
}

export async function PATCH(request: Request) {
    const auth = await requireApiAdmin();
    if ('response' in auth) {
        return auth.response;
    }

    const body = await request.json().catch(() => null);
    const id = parseInt(String(body?.id || 0), 10);
    const rows = await db.select().from(musicTracks).where(eq(musicTracks.id, id)).limit(1);
    if (!rows[0]) {
        return jsonError('Musik tidak ditemukan.', 404);
    }

    await db.update(musicTracks).set({ isActive: !rows[0].isActive }).where(eq(musicTracks.id, id));
    return jsonOk({ ok: true, isActive: !rows[0].isActive });
}

export async function DELETE(request: Request) {
    const auth = await requireApiAdmin();
    if ('response' in auth) {
        return auth.response;
    }

    const id = parseInt(new URL(request.url).searchParams.get('id') || '0', 10);
    const rows = await db.select().from(musicTracks).where(eq(musicTracks.id, id)).limit(1);
    if (rows[0]) {
        await deleteUploadedFile(rows[0].filePath);
        await db.delete(musicTracks).where(eq(musicTracks.id, id));
    }
    return jsonOk({ ok: true });
}
