import { jsonError, jsonOk, requireApiUser } from '@/lib/http';
import { createOrderWithDynamicQris } from '@/lib/orders';

export async function POST(request: Request) {
    const auth = await requireApiUser();
    if ('response' in auth) {
        return auth.response;
    }

    const body = await request.json().catch(() => null);
    const invitationId = parseInt(String(body?.invitationId || 0), 10);
    const packageId = parseInt(String(body?.packageId || 0), 10);
    const promoCode = body?.promoCode ? String(body.promoCode).trim() : null;

    if (!invitationId || !packageId) {
        return jsonError('Pilih undangan dan paket terlebih dahulu.', 422);
    }

    try {
        const orderId = await createOrderWithDynamicQris({
            userId: auth.user.id,
            invitationId,
            packageId,
            promoCode,
        });
        return jsonOk({ id: orderId }, 201);
    } catch (err) {
        return jsonError(err instanceof Error ? err.message : 'Gagal membuat pesanan.', 422);
    }
}
