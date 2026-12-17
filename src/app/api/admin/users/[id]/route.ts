import { eq } from 'drizzle-orm';
import { db } from '@/db';
import { users } from '@/db/schema';
import { jsonError, jsonOk, requireApiAdmin } from '@/lib/http';
import { recordActivity } from '@/lib/settings';

export async function PATCH(
    _request: Request,
    context: { params: Promise<{ id: string }> },
) {
    const auth = await requireApiAdmin();
    if ('response' in auth) {
        return auth.response;
    }

    const { id } = await context.params;
    const targetId = parseInt(id, 10);
    if (targetId === auth.user.id) {
        return jsonError('Tidak dapat menonaktifkan akun admin sendiri.', 422);
    }

    const rows = await db.select().from(users).where(eq(users.id, targetId)).limit(1);
    if (!rows[0]) {
        return jsonError('Pengguna tidak ditemukan.', 404);
    }

    const nextActive = !rows[0].isActive;
    await db.update(users).set({ isActive: nextActive }).where(eq(users.id, targetId));
    await recordActivity({
        actorUserId: auth.user.id,
        module: 'users',
        action: 'toggle_active',
        entityType: 'user',
        entityId: String(targetId),
        summary: `${nextActive ? 'Mengaktifkan' : 'Menonaktifkan'} akun ${rows[0].email}`,
    });

    return jsonOk({ ok: true, isActive: nextActive });
}
