import { notFound, redirect } from 'next/navigation';
import { desc, eq } from 'drizzle-orm';
import { db } from '@/db';
import { chatConversations, invitations, orders, packages, paymentConfirmations, promos, themes } from '@/db/schema';
import { requireUser } from '@/lib/auth';
import { formatDateTimeId } from '@/lib/format';
import { DashboardShell } from '@/components/layouts/DashboardShell';
import { OrderDetailClient } from '@/components/customer/OrderDetailClient';

export const dynamic = 'force-dynamic';

export default async function OrderDetailPage({
    params,
}: {
    params: Promise<{ id: string }>;
}) {
    const user = await requireUser();
    const { id } = await params;
    const orderId = parseInt(id, 10);

    const rows = await db.select().from(orders).where(eq(orders.id, orderId)).limit(1);
    const order = rows[0];
    if (!order) notFound();
    if (user.role !== 'admin' && order.userId !== user.id) redirect('/orders');

    const [invRows, pkgRows, confRows, promoRows, convRows] = await Promise.all([
        db.select().from(invitations).where(eq(invitations.id, order.invitationId)).limit(1),
        order.packageId ? db.select().from(packages).where(eq(packages.id, order.packageId)).limit(1) : Promise.resolve([]),
        db.select().from(paymentConfirmations).where(eq(paymentConfirmations.orderId, order.id)).orderBy(desc(paymentConfirmations.id)).limit(1),
        order.promoId ? db.select().from(promos).where(eq(promos.id, order.promoId)).limit(1) : Promise.resolve([]),
        db.select().from(chatConversations).where(eq(chatConversations.userId, user.id)).limit(1),
    ]);

    const themeRows = invRows[0] ? await db.select().from(themes).where(eq(themes.id, invRows[0].themeId)).limit(1) : [];
    const selected = (order.selectedOptionsJson ?? []) as string[];
    const pkg = pkgRows[0] ?? null;
    const conf = confRows[0] ?? null;

    const appUrl = (process.env.APP_URL || 'https://ceritahariini.my.id').replace(/[/]+$/, '');
    const pkgBase = pkg ? `Paket ${pkg.name}` : themeRows[0]?.name || 'Tema';
    const packageLabel = selected.length ? `${pkgBase} (+${selected.join(', ')})` : pkgBase;

    return (
        <DashboardShell title={`Pembayaran ${order.orderCode}`} area="customer" user={user} unreadChatCount={convRows[0]?.customerUnreadCount ?? 0}>
            <OrderDetailClient
                order={{
                    id: order.id,
                    orderCode: order.orderCode,
                    status: order.status,
                    totalAmount: order.totalAmount,
                    baseAmount: order.baseAmount,
                    discountAmount: order.discountAmount,
                    uniqueCode: order.uniqueCode,
                    promoCode: promoRows[0]?.code ?? null,
                    qrisPayload: order.qrisDynamicPayload,
                    rejectionReason: order.rejectionReason,
                    invitationId: order.invitationId,
                    invitationTitle: invRows[0]?.title || 'Undangan',
                    invitationSlug: invRows[0]?.slug || '',
                    themeName: themeRows[0]?.name || 'Tema',
                    invitationExpiresAt: invRows[0]?.expiresAt ? invRows[0].expiresAt.toISOString() : null,
                    createdAtFormatted: formatDateTimeId(order.createdAt),
                    expiresAtFormatted: formatDateTimeId(order.expiresAt),
                    paidAtFormatted: order.paidAt ? formatDateTimeId(order.paidAt) : null,
                    proofSubmittedFormatted: conf ? formatDateTimeId(conf.submittedAt) : null,
                    payerName: conf?.payerName ?? null,
                    paidAt: order.paidAt ? order.paidAt.toISOString() : null,
                    packageName: packageLabel,
                    appUrl,
                }}
            />
        </DashboardShell>
    );
}
