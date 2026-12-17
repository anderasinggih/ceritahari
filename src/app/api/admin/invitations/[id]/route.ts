import { eq } from 'drizzle-orm';
import { db } from '@/db';
import { invitations } from '@/db/schema';
import { jsonError, jsonOk, requireApiAdmin } from '@/lib/http';
import { recordActivity } from '@/lib/settings';

const ALLOWED_STATUSES = ['draft', 'pending_payment', 'active', 'expired', 'suspended'] as const;

export async function PATCH(
    request: Request,
    context: { params: Promise<{ id: string }> },
) {
    const auth = await requireApiAdmin();
    if ('response' in auth) {
        return auth.response;
    }

    const { id } = await context.params;
    const invId = parseInt(id, 10);
    const body = await request.json().catch(() => null);
    const status = String(body?.status || '') as (typeof ALLOWED_STATUSES)[number];
    if (!ALLOWED_STATUSES.includes(status)) {
        return jsonError('Status undangan tidak valid.', 422);
    }

    await db.update(invitations).set({ status }).where(eq(invitations.id, invId));
    await recordActivity({
        actorUserId: auth.user.id,
        module: 'invitations',
        action: 'update_status',
        entityType: 'invitation',
        entityId: String(invId),
        summary: `Mengubah status undangan #${invId} menjadi ${status}`,
    });

    return jsonOk({ ok: true, status });
}
