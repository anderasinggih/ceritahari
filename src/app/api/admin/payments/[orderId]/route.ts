import { jsonError, jsonOk, requireApiAdmin } from '@/lib/http';
import { approveOrderAtomically, rejectOrderAtomically } from '@/lib/orders';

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
    const action = String(body?.action || '');

    try {
        if (action === 'approve') {
            await approveOrderAtomically(id, auth.user.id);
            return jsonOk({ ok: true, message: 'Pembayaran disetujui dan undangan sudah aktif.' });
        }
        if (action === 'reject') {
            const reason = String(body?.reason || '').trim();
            if (reason.length < 3) {
                return jsonError('Alasan penolakan minimal 3 karakter.', 422);
            }
            await rejectOrderAtomically(id, auth.user.id, reason);
            return jsonOk({ ok: true, message: 'Pembayaran ditolak.' });
        }
        return jsonError('Aksi tidak dikenali.', 422);
    } catch (err) {
        return jsonError(err instanceof Error ? err.message : 'Gagal memproses validasi pembayaran.', 422);
    }
}
