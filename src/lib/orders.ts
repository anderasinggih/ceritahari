import crypto from 'node:crypto';
import { eq, sql } from 'drizzle-orm';
import { db } from '@/db';
import { invitations, orders, packages, promos, themes } from '@/db/schema';
import { convertStaticToDynamicQris } from './qris';
import { optionalSetting, recordActivity, requireSetting } from './settings';
import { themeTierLabel } from './themes';

export interface ThemeOrderSelection {
    includePhoto: boolean;
    includeVideo: boolean;
}

export function calculatePackageOrderSubtotal(
    pkg: { price: number },
    theme: { photoPrice: number; videoPrice: number },
    selection: ThemeOrderSelection,
): number {
    let total = pkg.price;
    if (selection.includePhoto && theme.photoPrice > 0) total += theme.photoPrice;
    if (selection.includeVideo && theme.videoPrice > 0) total += theme.videoPrice;
    return Math.max(0, total);
}

export function isPackageCompatibleWithTheme(
    pkg: { allowedThemeTiersJson: string[] | null },
    themeTier: string,
): boolean {
    const allowed = pkg.allowedThemeTiersJson ?? [];
    return allowed.includes(themeTier);
}

export async function evaluatePromoCode(codeRaw: string, baseAmount: number): Promise<{
    promoId: number;
    code: string;
    name: string;
    discountAmount: number;
}> {
    const code = codeRaw.trim().toUpperCase();
    const rows = await db.select().from(promos).where(eq(promos.code, code)).limit(1);
    const promo = rows[0];
    if (!promo || !promo.isActive) {
        throw new Error('Kode promo tidak ditemukan atau sudah tidak aktif.');
    }
    const now = Date.now();
    if (promo.startsAt && promo.startsAt.getTime() > now) {
        throw new Error('Kode promo belum berlaku.');
    }
    if (promo.endsAt && promo.endsAt.getTime() < now) {
        throw new Error('Masa berlaku kode promo sudah habis.');
    }
    if (promo.usageLimit !== null && promo.usedCount >= promo.usageLimit) {
        throw new Error('Kuota pemakaian kode promo sudah habis.');
    }
    if (baseAmount < promo.minOrderAmount) {
        throw new Error(`Minimal belanja untuk promo ini adalah Rp ${promo.minOrderAmount.toLocaleString('id-ID')}.`);
    }

    let discount = promo.discountType === 'percent'
        ? Math.floor((baseAmount * promo.discountValue) / 100)
        : promo.discountValue;
    if (promo.maxDiscountAmount !== null) {
        discount = Math.min(discount, promo.maxDiscountAmount);
    }
    discount = Math.max(0, Math.min(discount, baseAmount));

    return { promoId: promo.id, code: promo.code, name: promo.name, discountAmount: discount };
}

function generateOrderCode(): string {
    const d = new Date();
    const ymd = `${d.getFullYear()}${String(d.getMonth() + 1).padStart(2, '0')}${String(d.getDate()).padStart(2, '0')}`;
    return `CH${ymd}${crypto.randomBytes(3).toString('hex').toUpperCase()}`;
}

async function nextUniqueCode(minCode: number, maxCode: number): Promise<number> {
    const start = Math.max(1, minCode);
    const end = Math.max(start, maxCode);
    const [row] = await db
        .select({ max: sql<number | null>`max(${orders.uniqueCode})` })
        .from(orders);
    const max = row?.max ?? null;
    const candidate = max === null || max < start ? start : max + 1;
    if (candidate > end) {
        return start;
    }
    return candidate;
}

export async function createOrderWithDynamicQris(input: {
    userId: number;
    invitationId: number;
    packageId: number;
    includePhoto: boolean;
    includeVideo: boolean;
    promoCode: string | null;
}): Promise<number> {
    const [invRows, pkgRows] = await Promise.all([
        db.select().from(invitations).where(eq(invitations.id, input.invitationId)).limit(1),
        db.select().from(packages).where(eq(packages.id, input.packageId)).limit(1),
    ]);

    const inv = invRows[0];
    if (!inv || inv.userId !== input.userId) {
        throw new Error('Undangan tidak ditemukan.');
    }
    const pkg = pkgRows[0];
    if (!pkg || !pkg.isActive) {
        throw new Error('Paket undangan tidak ditemukan atau tidak aktif.');
    }
    const themeRows = await db.select().from(themes).where(eq(themes.id, inv.themeId)).limit(1);
    const theme = themeRows[0];
    if (!theme || !theme.isActive) {
        throw new Error('Tema undangan tidak ditemukan.');
    }
    if (!isPackageCompatibleWithTheme(pkg, theme.tierLevel)) {
        throw new Error(`Tema ${theme.name} termasuk kategori ${themeTierLabel(theme.tierLevel)}. Pilih Paket ${themeTierLabel(theme.tierLevel)} atau yang setingkat di atasnya.`);
    }

    const baseAmount = calculatePackageOrderSubtotal(pkg, theme, {
        includePhoto: input.includePhoto,
        includeVideo: input.includeVideo,
    });
    let promoId: number | null = null;
    let discountAmount = 0;
    if (input.promoCode && input.promoCode.trim()) {
        const promo = await evaluatePromoCode(input.promoCode, baseAmount);
        promoId = promo.promoId;
        discountAmount = promo.discountAmount;
    }

    const qrisStatic = await requireSetting('qris_static_payload');
    const uniqueEnabled = (await optionalSetting('qris_unique_code_enabled')) !== '0';
    const minUnique = parseInt((await optionalSetting('qris_unique_code_min')) || '11', 10);
    const maxUnique = parseInt((await optionalSetting('qris_unique_code_max')) || '299', 10);
    const expiryHours = parseInt((await optionalSetting('order_expiry_hours')) || '24', 10) || 24;

    const uniqueCode = uniqueEnabled ? await nextUniqueCode(minUnique, maxUnique) : 0;
    const totalAmount = Math.max(1000, baseAmount - discountAmount + uniqueCode);
    const qrisDynamicPayload = convertStaticToDynamicQris(qrisStatic, totalAmount);

    const orderCode = generateOrderCode();
    const expiresAt = new Date(Date.now() + expiryHours * 60 * 60 * 1000);
    const selectedOptions: string[] = [];
    if (input.includePhoto && theme.photoPrice > 0) selectedOptions.push('foto');
    if (input.includeVideo && theme.videoPrice > 0) selectedOptions.push('video');

    const existing = await db.select().from(orders).where(eq(orders.invitationId, inv.id)).limit(1);
    let orderId: number;
    if (existing[0] && (existing[0].status === 'unpaid' || existing[0].status === 'rejected' || existing[0].status === 'expired')) {
        orderId = existing[0].id;
        await db.update(orders).set({
            packageId: pkg.id,
            promoId,
            baseAmount,
            discountAmount,
            uniqueCode,
            totalAmount,
            qrisDynamicPayload,
            status: 'unpaid',
            expiresAt,
            paidAt: null,
            verifiedBy: null,
            rejectionReason: null,
            selectedOptionsJson: selectedOptions,
        }).where(eq(orders.id, orderId));
        await db.update(invitations)
            .set({ status: 'pending_payment', packageId: pkg.id })
            .where(eq(invitations.id, inv.id));
    } else if (existing[0]) {
        throw new Error('Pesanan untuk undangan ini sudah ada. Lanjutkan dari halaman pesanan.');
    } else {
        const [res] = await db.insert(orders).values({
            orderCode,
            userId: input.userId,
            invitationId: inv.id,
            packageId: pkg.id,
            promoId,
            baseAmount,
            discountAmount,
            uniqueCode,
            totalAmount,
            qrisDynamicPayload,
            status: 'unpaid',
            expiresAt,
            selectedOptionsJson: selectedOptions,
        });
        orderId = res.insertId;
        await db.update(invitations)
            .set({ status: 'pending_payment', packageId: pkg.id })
            .where(eq(invitations.id, inv.id));
    }

    if (promoId) {
        await db.update(promos)
            .set({ usedCount: sql`${promos.usedCount} + 1` })
            .where(eq(promos.id, promoId));
    }

    await recordActivity({
        actorUserId: input.userId,
        module: 'orders',
        action: 'create',
        entityType: 'order',
        entityId: String(orderId),
        summary: `Membuat pesanan ${existing[0]?.orderCode || orderCode} (${pkg.name}) untuk undangan ${inv.title}`,
    });

    return orderId;
}

export async function approveOrderAtomically(orderId: number, adminUserId: number): Promise<void> {
    await db.transaction(async (tx) => {
        const lockedRows = await tx
            .select()
            .from(orders)
            .where(eq(orders.id, orderId))
            .for('update');

        const order = lockedRows[0];
        if (!order) {
            throw new Error('Pesanan tidak ditemukan.');
        }
        if (order.status !== 'pending_verification' && order.status !== 'unpaid') {
            throw new Error('Status pesanan tidak dapat disetujui lagi.');
        }

        const pkgRows = order.packageId
            ? await tx.select().from(packages).where(eq(packages.id, order.packageId)).limit(1)
            : [];
        const pkg = pkgRows[0] ?? null;

        const now = new Date();
        const expiresAt = pkg
            ? pkg.activeDays
                ? new Date(now.getTime() + pkg.activeDays * 24 * 60 * 60 * 1000)
                : null
            : new Date(now.getTime() + 180 * 24 * 60 * 60 * 1000);

        await tx
            .update(orders)
            .set({
                status: 'paid',
                paidAt: order.paidAt ?? now,
                verifiedBy: adminUserId,
                rejectionReason: null,
            })
            .where(eq(orders.id, order.id));

        await tx
            .update(invitations)
            .set({
                status: 'active',
                packageId: order.packageId,
                publishedAt: now,
                expiresAt,
            })
            .where(eq(invitations.id, order.invitationId));
    });

    await recordActivity({
        actorUserId: adminUserId,
        module: 'payments',
        action: 'approve_order',
        entityType: 'order',
        entityId: String(orderId),
        summary: `Menyetujui pembayaran pesanan #${orderId}`,
    });
}

export async function rejectOrderAtomically(orderId: number, adminUserId: number, reason: string): Promise<void> {
    await db.transaction(async (tx) => {
        const lockedRows = await tx
            .select()
            .from(orders)
            .where(eq(orders.id, orderId))
            .for('update');

        const order = lockedRows[0];
        if (!order) {
            throw new Error('Pesanan tidak ditemukan.');
        }
        if (order.status === 'paid') {
            throw new Error('Pesanan yang sudah lunas tidak dapat ditolak.');
        }

        await tx
            .update(orders)
            .set({
                status: 'rejected',
                verifiedBy: adminUserId,
                rejectionReason: reason.trim(),
            })
            .where(eq(orders.id, order.id));
    });

    await recordActivity({
        actorUserId: adminUserId,
        module: 'payments',
        action: 'reject_order',
        entityType: 'order',
        entityId: String(orderId),
        summary: `Menolak pembayaran pesanan #${orderId}: ${reason.trim()}`,
    });
}
