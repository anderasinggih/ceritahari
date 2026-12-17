import { asc, eq, ne } from 'drizzle-orm';
import { db } from '@/db';
import { appSettings, musicTracks } from '@/db/schema';
import { getAdminShellBadges } from '@/lib/admin-shell';
import { requireAdmin } from '@/lib/auth';
import { DashboardShell } from '@/components/layouts/DashboardShell';
import { SiteSettingsClient } from '@/components/admin/SiteSettingsClient';

export const dynamic = 'force-dynamic';

export default async function AdminSettingsPage() {
    const admin = await requireAdmin();
    const [badges, rows, tracks] = await Promise.all([
        getAdminShellBadges(),
        db.select().from(appSettings).where(ne(appSettings.settingKey, 'qris_static_payload')).orderBy(asc(appSettings.id)),
        db.select().from(musicTracks).where(eq(musicTracks.isActive, true)).orderBy(asc(musicTracks.sortOrder)),
    ]);

    return (
        <DashboardShell title="Pengaturan Situs" area="admin" user={admin} unreadChatCount={badges.unreadChatCount} pendingPaymentsCount={badges.pendingPaymentsCount}>
            <SiteSettingsClient
                items={rows.map((r) => ({
                    settingKey: r.settingKey,
                    settingGroup: r.settingGroup,
                    label: r.label,
                    value: r.value,
                    valueType: r.valueType,
                }))}
                musicTracks={tracks.map((t) => ({ id: t.id, title: t.title, artist: t.artist }))}
            />
        </DashboardShell>
    );
}
