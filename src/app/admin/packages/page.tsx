import { asc } from 'drizzle-orm';
import { db } from '@/db';
import { packages } from '@/db/schema';
import { getAdminShellBadges } from '@/lib/admin-shell';
import { requireAdmin } from '@/lib/auth';
import { DashboardShell } from '@/components/layouts/DashboardShell';
import { PackagesManager } from '@/components/admin/CatalogManagers';

export const dynamic = 'force-dynamic';

export default async function AdminPackagesPage() {
    const admin = await requireAdmin();
    const [badges, rows] = await Promise.all([
        getAdminShellBadges(),
        db.select().from(packages).orderBy(asc(packages.sortOrder)),
    ]);

    return (
        <DashboardShell title="Paket & Harga" area="admin" user={admin} unreadChatCount={badges.unreadChatCount} pendingPaymentsCount={badges.pendingPaymentsCount}>
            <PackagesManager items={rows} />
        </DashboardShell>
    );
}
