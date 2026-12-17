import { notFound, redirect } from 'next/navigation';
import { eq } from 'drizzle-orm';
import { db } from '@/db';
import { chatConversations, invitations, orders, themes } from '@/db/schema';
import { requireUser } from '@/lib/auth';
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

    const [invRows, convRows] = await Promise.all([
        db.select().from(invitations).where(eq(invitations.id, order.invitationId)).limit(1),
        db.select().from(chatConversations).where(eq(chatConversations.userId, user.id)).limit(1),
    ]);

    const themeRows = invRows[0] ? await db.select().from(themes).where(eq(themes.id, invRows[0].themeId)).limit(1) : [];
    const selected = (order.selectedOptionsJson ?? []) as string[];

    const appUrl = (process.env.APP_URL || 'https://ceritahariini.my.id').replace(/[/]+$/, '');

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
                    qrisPayload: order.qrisDynamicPayload,
                    rejectionReason: order.rejectionReason,
                    invitationId: order.invitationId,
                    invitationTitle: invRows[0]?.title || 'Undangan',
                    invitationSlug: invRows[0]?.slug || '',
                    invitationExpiresAt: invRows[0]?.expiresAt ? invRows[0].expiresAt.toISOString() : null,
                    paidAt: order.paidAt ? order.paidAt.toISOString() : null,
                    packageName: `${themeRows[0]?.name || 'Tema'}${selected.length ? ` + ${selected.join(' + ')}` : ''}`,
                    appUrl,
                }}
            />
        </DashboardShell>
    );
}
