import { eq } from 'drizzle-orm';
import { db } from '@/db';
import { packages } from '@/db/schema';
import { jsonError, jsonOk, requireApiUser } from '@/lib/http';
import { evaluatePromoCode } from '@/lib/orders';

export async function POST(request: Request) {
    const auth = await requireApiUser();
    if ('response' in auth) {
        return auth.response;
    }

    const body = await request.json().catch(() => null);
    const packageId = parseInt(String(body?.packageId || 0), 10);
    const code = String(body?.code || '').trim();

    const pkgRows = await db.select().from(packages).where(eq(packages.id, packageId)).limit(1);
    const pkg = pkgRows[0];
    if (!pkg || !pkg.isActive) {
        return jsonError('Paket tidak ditemukan.', 404);
    }

    try {
        const res = await evaluatePromoCode(code, pkg.price);
        return jsonOk({
            code: res.code,
            name: res.name,
            discountAmount: res.discountAmount,
            finalBaseAmount: Math.max(0, pkg.price - res.discountAmount),
        });
    } catch (err) {
        return jsonError(err instanceof Error ? err.message : 'Kode promo tidak berlaku.', 422);
    }
}
