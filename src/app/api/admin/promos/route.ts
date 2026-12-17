import { eq } from 'drizzle-orm';
import { db } from '@/db';
import { promos } from '@/db/schema';
import { jsonError, jsonOk, requireApiAdmin } from '@/lib/http';
import { recordActivity } from '@/lib/settings';

function parsePromo(body: Record<string, unknown>) {
    const code = String(body.code || '').trim().toUpperCase().replace(/[^A-Z0-9_-]/g, '');
    const name = String(body.name || '').trim();
    const discountType = body.discountType === 'fixed' ? 'fixed' as const : 'percent' as const;
    const discountValue = parseInt(String(body.discountValue ?? 0), 10);
    if (!code || !name || !Number.isFinite(discountValue) || discountValue <= 0) {
        throw new Error('Kode, nama, dan nilai diskon wajib valid.');
    }
    if (discountType === 'percent' && discountValue > 100) {
        throw new Error('Diskon persen maksimal 100%.');
    }

    return {
        code,
        name,
        description: body.description ? String(body.description).trim() : null,
        discountType,
        discountValue,
        minOrderAmount: Math.max(0, parseInt(String(body.minOrderAmount ?? 0), 10) || 0),
        maxDiscountAmount: body.maxDiscountAmount !== '' && body.maxDiscountAmount !== null && body.maxDiscountAmount !== undefined ? parseInt(String(body.maxDiscountAmount), 10) : null,
        strikePrice: body.strike_price !== '' && body.strike_price !== null && body.strike_price !== undefined ? Math.max(0, parseInt(String(body.strike_price), 10) || 0) : null,
        usageLimit: body.usageLimit !== '' && body.usageLimit !== null && body.usageLimit !== undefined ? parseInt(String(body.usageLimit), 10) : null,
        startsAt: body.startsAt ? new Date(String(body.startsAt)) : null,
        endsAt: body.endsAt ? new Date(String(body.endsAt)) : null,
        isActive: body.isActive === undefined ? true : Boolean(body.isActive),
    };
}

export async function POST(request: Request) {
    const auth = await requireApiAdmin();
    if ('response' in auth) {
        return auth.response;
    }

    const body = await request.json().catch(() => null);
    if (!body) {
        return jsonError('Data promo tidak valid.', 422);
    }
    try {
        const data = parsePromo(body);
        const [res] = await db.insert(promos).values(data);
        await recordActivity({
            actorUserId: auth.user.id,
            module: 'promos',
            action: 'create',
            entityType: 'promo',
            entityId: String(res.insertId),
            summary: `Menambahkan promo ${data.code}`,
        });
        return jsonOk({ id: res.insertId }, 201);
    } catch (err) {
        return jsonError(err instanceof Error ? err.message : 'Gagal membuat promo.', 422);
    }
}

export async function PUT(request: Request) {
    const auth = await requireApiAdmin();
    if ('response' in auth) {
        return auth.response;
    }

    const body = await request.json().catch(() => null);
    const id = parseInt(String(body?.id || 0), 10);
    if (!id || !body) {
        return jsonError('ID promo tidak valid.', 422);
    }
    try {
        const data = parsePromo(body);
        await db.update(promos).set(data).where(eq(promos.id, id));
        await recordActivity({
            actorUserId: auth.user.id,
            module: 'promos',
            action: 'update',
            entityType: 'promo',
            entityId: String(id),
            summary: `Memperbarui promo ${data.code}`,
        });
        return jsonOk({ ok: true });
    } catch (err) {
        return jsonError(err instanceof Error ? err.message : 'Gagal memperbarui promo.', 422);
    }
}

export async function DELETE(request: Request) {
    const auth = await requireApiAdmin();
    if ('response' in auth) {
        return auth.response;
    }

    const id = parseInt(new URL(request.url).searchParams.get('id') || '0', 10);
    if (!id) {
        return jsonError('ID promo wajib diisi.', 422);
    }
    await db.delete(promos).where(eq(promos.id, id));
    await recordActivity({
        actorUserId: auth.user.id,
        module: 'promos',
        action: 'delete',
        entityType: 'promo',
        entityId: String(id),
        summary: `Menghapus promo #${id}`,
    });
    return jsonOk({ ok: true });
}
