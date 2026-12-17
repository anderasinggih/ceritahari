import { eq } from 'drizzle-orm';
import { z } from 'zod';
import { db } from '@/db';
import { orders } from '@/db/schema';
import { jsonError, jsonOk, requireApiAdmin } from '@/lib/http';
import { approveOrderAtomically, rejectOrderAtomically } from '@/lib/orders';
import { recordActivity } from '@/lib/settings';

const patchSchema = z.object({
    action: z.enum(['approve', 'reject', 'update_status', 'soft_delete', 'hard_delete']),
    reason: z.string().trim().max(500).optional(),
    status: z.enum(['unpaid', 'pending_verification', 'paid', 'rejected', 'expired']).optional(),
    note: z.string().trim().max(500).optional(),
});

export async function POST(
    request: Request,
    context: { params: Promise<{ orderId: string }> },
) {
    const auth = await requireApiAdmin();
    if ('response' in auth) {
        return auth.response;
    }

    const { orderId } = await context.params;
    const id = parseInt(orderId, 10);
    const body = await request.json().catch(() => null);
    const parsed = patchSchema.safeParse(body);
    if (!parsed.success) {
        return jsonError(parsed.error.issues[0]?.message || 'Data tidak valid.', 422);
    }

    const action = parsed.data.action;

    try {
        if (action === 'approve') {
            await approveOrderAtomically(id, auth.user.id);
            return jsonOk({ ok: true, message: 'Pembayaran disetujui dan undangan aktif.' });
        }
        if (action === 'reject') {
            const reason = String(parsed.data.reason || '').trim();
            if (reason.length < 3) {
                return jsonError('Alasan penolakan minimal 3 karakter.', 422);
            }
            await rejectOrderAtomically(id, auth.user.id, reason);
            return jsonOk({ ok: true, message: 'Pembayaran ditolak.' });
        }

        const rows = await db.select().from(orders).where(eq(orders.id, id)).limit(1);
        const order = rows[0];
        if (!order) {
            return jsonError('Pesanan tidak ditemukan.', 404);
        }

        if (action === 'soft_delete') {
            await db.update(orders).set({ status: 'rejected', rejectionReason: parsed.data.reason || 'Dibatalkan oleh admin' }).where(eq(orders.id, id));
            await recordActivity({ actorUserId: auth.user.id, module: 'orders', action: 'soft_delete', entityType: 'order', entityId: String(id), summary: `Menandai pesanan ${order.orderCode} sebagai dibatalkan` });
            return jsonOk({ ok: true, message: 'Transaksi ditandai dibatalkan.' });
        }

        if (action === 'hard_delete') {
            await db.delete(orders).where(eq(orders.id, id));
            await recordActivity({ actorUserId: auth.user.id, module: 'orders', action: 'hard_delete', entityType: 'order', entityId: String(id), summary: `Menghapus permanen pesanan ${order.orderCode}` });
            return jsonOk({ ok: true, message: 'Transaksi dihapus permanen.' });
        }

        if (action === 'update_status') {
            const status = parsed.data.status;
            if (!status) {
                return jsonError('Status wajib dipilih.', 422);
            }
            await db.update(orders).set({
                status,
                rejectionReason: parsed.data.note ? parsed.data.note : status === 'rejected' ? order.rejectionReason : order.rejectionReason,
            }).where(eq(orders.id, id));
            await recordActivity({ actorUserId: auth.user.id, module: 'orders', action: 'update_status', entityType: 'order', entityId: String(id), summary: `Mengubah status pesanan ${order.orderCode} menjadi ${status}` });
            return jsonOk({ ok: true, message: 'Status transaksi diperbarui.' });
        }

        return jsonError('Aksi tidak dikenali.', 422);
    } catch (err) {
        return jsonError(err instanceof Error ? err.message : 'Gagal memproses transaksi.', 422);
    }
}
