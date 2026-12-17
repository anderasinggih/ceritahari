import { desc } from 'drizzle-orm';
import { db } from '@/db';
import { promos } from '@/db/schema';
import { getAdminShellBadges } from '@/lib/admin-shell';
import { requireAdmin } from '@/lib/auth';
import { DashboardShell } from '@/components/layouts/DashboardShell';
import { PromosManager } from '@/components/admin/CatalogManagers';

export const dynamic = 'force-dynamic';

export default async function AdminPromosPage() {
    const admin = await requireAdmin();
    const [badges, rows] = await Promise.all([
        getAdminShellBadges(),
        db.select().from(promos).orderBy(desc(promos.id)),
    ]);

    return (
        <DashboardShell title="Kode Promo" area="admin" user={admin} unreadChatCount={badges.unreadChatCount} pendingPaymentsCount={badges.pendingPaymentsCount}>
            <PromosManager items={rows} />
        </DashboardShell>
    );
}
