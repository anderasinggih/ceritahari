import crypto from 'node:crypto';
import { eq, sql } from 'drizzle-orm';
import { db } from '@/db';
import { invitations, orders, packages, promos } from '@/db/schema';
import { convertStaticToDynamicQris } from './qris';
import { optionalSetting, recordActivity, requireSetting } from './settings';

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
        throw new Error('Nominal pesanan belum memenuhi syarat minimal kode promo ini.');
    }

    let discountAmount = promo.discountType === 'percent'
        ? Math.floor((baseAmount * promo.discountValue) / 100)
        : promo.discountValue;

    if (promo.maxDiscountAmount !== null && discountAmount > promo.maxDiscountAmount) {
        discountAmount = promo.maxDiscountAmount;
    }
    if (discountAmount > baseAmount) {
        discountAmount = baseAmount;
    }

    return {
        promoId: promo.id,
        code: promo.code,
        name: promo.name,
        discountAmount,
    };
}

export async function createOrderWithDynamicQris(input: {
    userId: number;
    invitationId: number;
    packageId: number;
    promoCode?: string | null;
}): Promise<number> {
    const [invRows, pkgRows] = await Promise.all([
        db.select().from(invitations).where(eq(invitations.id, input.invitationId)).limit(1),
        db.select().from(packages).where(eq(packages.id, input.packageId)).limit(1),
    ]);

    const inv = invRows[0];
    const pkg = pkgRows[0];
    if (!inv || inv.userId !== input.userId) {
        throw new Error('Undangan tidak ditemukan.');
    }
    if (!pkg || !pkg.isActive) {
        throw new Error('Paket yang dipilih tidak tersedia.');
    }

    const staticQris = await optionalSetting('qris_static_payload');
    if (!staticQris) {
        throw new Error('Metode pembayaran QRIS sedang dalam pemeliharaan. Silakan hubungi admin lewat menu Chat.');
    }

    const baseAmount = pkg.price;
    let promoId: number | null = null;
    let discountAmount = 0;

    if (input.promoCode && input.promoCode.trim() !== '') {
        const promoEval = await evaluatePromoCode(input.promoCode, baseAmount);
        promoId = promoEval.promoId;
        discountAmount = promoEval.discountAmount;
    }

    const uniqueEnabled = (await requireSetting('qris_unique_code_enabled')) === '1';
    const minUnique = parseInt(await requireSetting('qris_unique_code_min'), 10);
    const maxUnique = parseInt(await requireSetting('qris_unique_code_max'), 10);
    const expiryHours = parseInt(await requireSetting('order_expiry_hours'), 10);

    const uniqueCode = uniqueEnabled
        ? Math.floor(Math.random() * Math.max(1, maxUnique - minUnique + 1)) + minUnique
        : 0;

    const totalAmount = Math.max(1000, baseAmount - discountAmount + uniqueCode);
    const qrisDynamicPayload = convertStaticToDynamicQris(staticQris, totalAmount);
    const orderCode = `CH-${new Date().toISOString().slice(2, 10).replace(/-/g, '')}-${crypto.randomBytes(3).toString('hex').toUpperCase()}`;
    const expiresAt = new Date(Date.now() + expiryHours * 60 * 60 * 1000);

    return db.transaction(async (tx) => {
        const [res] = await tx.insert(orders).values({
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
        });

        await tx
            .update(invitations)
            .set({ status: 'pending_payment', packageId: pkg.id })
            .where(eq(invitations.id, inv.id));

        return res.insertId;
    });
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

        const pkgRows = await tx.select().from(packages).where(eq(packages.id, order.packageId)).limit(1);
        const pkg = pkgRows[0];
        if (!pkg) {
            throw new Error('Paket pesanan tidak ditemukan.');
        }

        const now = new Date();
        const expiresAt = pkg.activeDays !== null
            ? new Date(now.getTime() + pkg.activeDays * 24 * 60 * 60 * 1000)
            : null;

        await tx
            .update(orders)
            .set({
                status: 'paid',
                paidAt: now,
                verifiedBy: adminUserId,
                rejectionReason: null,
            })
            .where(eq(orders.id, order.id));

        await tx
            .update(invitations)
            .set({
                packageId: pkg.id,
                status: 'active',
                publishedAt: now,
                expiresAt,
            })
            .where(eq(invitations.id, order.invitationId));

        if (order.promoId !== null) {
            await tx
                .update(promos)
                .set({ usedCount: sql`${promos.usedCount} + 1` })
                .where(eq(promos.id, order.promoId));
        }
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
