import { desc } from 'drizzle-orm';
import { db } from '@/db';
import { invitations, users } from '@/db/schema';
import { getAdminShellBadges } from '@/lib/admin-shell';
import { requireAdmin } from '@/lib/auth';
import { DashboardShell } from '@/components/layouts/DashboardShell';
import { InvitationsManager } from '@/components/admin/CatalogManagers';

export const dynamic = 'force-dynamic';

export default async function AdminInvitationsPage() {
    const admin = await requireAdmin();
    const [badges, invRows, userRows] = await Promise.all([
        getAdminShellBadges(),
        db.select().from(invitations).orderBy(desc(invitations.id)),
        db.select({ id: users.id, name: users.name }).from(users),
    ]);
    const userMap = new Map(userRows.map((u) => [u.id, u.name]));

    return (
        <DashboardShell title="Semua Undangan" area="admin" user={admin} unreadChatCount={badges.unreadChatCount} pendingPaymentsCount={badges.pendingPaymentsCount}>
            <InvitationsManager
                items={invRows.map((i) => ({
                    id: i.id,
                    title: i.title,
                    slug: i.slug,
                    ownerName: userMap.get(i.userId) || 'Pelanggan',
                    status: i.status,
                }))}
            />
        </DashboardShell>
    );
}
