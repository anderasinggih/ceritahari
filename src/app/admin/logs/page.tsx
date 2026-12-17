import { desc } from 'drizzle-orm';
import { db } from '@/db';
import { activityLogs, users } from '@/db/schema';
import { getAdminShellBadges } from '@/lib/admin-shell';
import { requireAdmin } from '@/lib/auth';
import { formatShortDate, formatShortTime } from '@/lib/format';
import { DashboardShell } from '@/components/layouts/DashboardShell';

export const dynamic = 'force-dynamic';

export default async function AdminLogsPage() {
    const admin = await requireAdmin();
    const [badges, logs, userRows] = await Promise.all([
        getAdminShellBadges(),
        db.select().from(activityLogs).orderBy(desc(activityLogs.id)).limit(150),
        db.select({ id: users.id, name: users.name }).from(users),
    ]);

    const userMap = new Map(userRows.map((u) => [u.id, u.name]));

    return (
        <DashboardShell
            title="Log Aktivitas"
            area="admin"
            user={admin}
            unreadChatCount={badges.unreadChatCount}
            pendingPaymentsCount={badges.pendingPaymentsCount}
        >
            <div className="ui-card overflow-hidden">
                <div className="border-b border-cream-300 px-5 py-4 dark:border-zinc-800">
                    <h2 className="text-sm font-semibold">Riwayat Aktivitas ({logs.length})</h2>
                </div>
                {logs.length === 0 ? (
                    <div className="px-5 py-10 text-center text-xs text-cocoa-500">Belum ada catatan aktivitas.</div>
                ) : (
                    <div className="divide-y divide-cream-300 dark:divide-zinc-800">
                        {logs.map((log) => (
                            <div key={log.id} className="flex flex-wrap items-center justify-between gap-3 px-5 py-3.5 text-sm">
                                <div className="min-w-0 flex-1">
                                    <div className="flex flex-wrap items-center gap-2">
                                        <span className="rounded-full bg-crimson-50 px-2 py-0.5 text-[10px] font-semibold uppercase text-crimson-700 dark:bg-zinc-800 dark:text-crimson-300">
                                            {log.module}
                                        </span>
                                        <span className="text-xs font-medium text-cocoa-900 dark:text-zinc-100">{log.summary}</span>
                                    </div>
                                    <div className="mt-0.5 text-[11px] text-cocoa-500 dark:text-zinc-400">
                                        {(log.actorUserId && userMap.get(log.actorUserId)) || 'Sistem'} | {log.action} ({log.entityType} #{log.entityId})
                                    </div>
                                </div>
                                <div className="shrink-0 text-[11px] text-cocoa-500 tabular-nums dark:text-zinc-400">
                                    {formatShortDate(log.createdAt)} {formatShortTime(log.createdAt)}
                                </div>
                            </div>
                        ))}
                    </div>
                )}
            </div>
        </DashboardShell>
    );
}
