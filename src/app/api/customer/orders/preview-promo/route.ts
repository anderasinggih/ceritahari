import { eq } from 'drizzle-orm';
import { db } from '@/db';
import { invitations, packages, themes } from '@/db/schema';
import { jsonError, jsonOk, requireApiUser } from '@/lib/http';
import { calculatePackageOrderSubtotal, evaluatePromoCode, isPackageCompatibleWithTheme } from '@/lib/orders';
import { themeTierLabel } from '@/lib/themes';

export async function POST(request: Request) {
    const auth = await requireApiUser();
    if ('response' in auth) {
        return auth.response;
    }

    const body = await request.json().catch(() => null);
    const invitationId = parseInt(String(body?.invitationId || 0), 10);
    const packageId = parseInt(String(body?.packageId || 0), 10);
    const includePhoto = body?.includePhoto === true;
    const includeVideo = body?.includeVideo === true;
    const code = String(body?.code || '').trim();

    const invRows = await db.select().from(invitations).where(eq(invitations.id, invitationId)).limit(1);
    const inv = invRows[0];
    if (!inv || inv.userId !== auth.user.id) {
        return jsonError('Undangan tidak ditemukan.', 404);
    }

    const [pkgRows, themeRows] = await Promise.all([
        db.select().from(packages).where(eq(packages.id, packageId)).limit(1),
        db.select().from(themes).where(eq(themes.id, inv.themeId)).limit(1),
    ]);
    const pkg = pkgRows[0];
    const theme = themeRows[0];
    if (!pkg || !pkg.isActive) {
        return jsonError('Paket tidak ditemukan.', 404);
    }
    if (!theme || !theme.isActive) {
        return jsonError('Tema tidak ditemukan.', 404);
    }
    if (!isPackageCompatibleWithTheme(pkg, theme.tierLevel)) {
        return jsonError(`Tema kategori ${themeTierLabel(theme.tierLevel)} tidak kompatibel dengan Paket ${pkg.name}.`, 422);
    }

    const baseAmount = calculatePackageOrderSubtotal(pkg, theme, { includePhoto, includeVideo });
    try {
        const res = await evaluatePromoCode(code, baseAmount);
        return jsonOk({
            code: res.code,
            name: res.name,
            discountAmount: res.discountAmount,
            finalBaseAmount: Math.max(0, baseAmount - res.discountAmount),
        });
    } catch (err) {
        return jsonError(err instanceof Error ? err.message : 'Kode promo tidak berlaku.', 422);
    }
}
