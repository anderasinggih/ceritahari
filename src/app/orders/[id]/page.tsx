import { notFound, redirect } from 'next/navigation';
import { eq } from 'drizzle-orm';
import { db } from '@/db';
import { chatConversations, invitations, orders, packages } from '@/db/schema';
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

    const [invRows, pkgRows, convRows] = await Promise.all([
        db.select().from(invitations).where(eq(invitations.id, order.invitationId)).limit(1),
        db.select().from(packages).where(eq(packages.id, order.packageId)).limit(1),
        db.select().from(chatConversations).where(eq(chatConversations.userId, user.id)).limit(1),
    ]);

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
                    invitationTitle: invRows[0]?.title || 'Undangan',
                    packageName: pkgRows[0]?.name || 'Paket',
                }}
            />
        </DashboardShell>
    );
}
