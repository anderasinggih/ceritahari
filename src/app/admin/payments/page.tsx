import { desc } from 'drizzle-orm';
import { db } from '@/db';
import { invitations, orders, packages, paymentConfirmations, users } from '@/db/schema';
import { getAdminShellBadges } from '@/lib/admin-shell';
import { requireAdmin } from '@/lib/auth';
import { mediaUrl } from '@/lib/format';
import { DashboardShell } from '@/components/layouts/DashboardShell';
import { PaymentsClient } from '@/components/admin/PaymentsClient';

export const dynamic = 'force-dynamic';

export default async function AdminPaymentsPage() {
    const admin = await requireAdmin();
    const [badges, orderRows, confRows, userRows, invRows, pkgRows] = await Promise.all([
        getAdminShellBadges(),
        db.select().from(orders).orderBy(desc(orders.id)),
        db.select().from(paymentConfirmations).orderBy(desc(paymentConfirmations.id)),
        db.select({ id: users.id, name: users.name }).from(users),
        db.select({ id: invitations.id, title: invitations.title }).from(invitations),
        db.select({ id: packages.id, name: packages.name }).from(packages),
    ]);

    const userMap = new Map(userRows.map((u) => [u.id, u.name]));
    const invMap = new Map(invRows.map((i) => [i.id, i.title]));
    const pkgMap = new Map(pkgRows.map((p) => [p.id, p.name]));
    const confByOrder = new Map<number, (typeof confRows)[number]>();
    for (const c of confRows) {
        if (!confByOrder.has(c.orderId)) confByOrder.set(c.orderId, c);
    }

    return (
        <DashboardShell title="Pembayaran" area="admin" user={admin} unreadChatCount={badges.unreadChatCount} pendingPaymentsCount={badges.pendingPaymentsCount}>
            <PaymentsClient
                orders={orderRows.map((o) => {
                    const conf = confByOrder.get(o.id);
                    return {
                        id: o.id,
                        orderCode: o.orderCode,
                        customerName: userMap.get(o.userId) || 'Pelanggan',
                        invitationTitle: invMap.get(o.invitationId) || 'Undangan',
                        packageName: pkgMap.get(o.packageId) || 'Paket',
                        totalAmount: o.totalAmount,
                        status: o.status,
                        proofUrl: conf ? mediaUrl(conf.proofImagePath) : null,
                        payerName: conf?.payerName ?? null,
                        note: conf?.note ?? null,
                    };
                })}
            />
        </DashboardShell>
    );
}
