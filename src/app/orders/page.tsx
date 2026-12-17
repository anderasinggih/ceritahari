import Link from 'next/link';
import { desc, eq } from 'drizzle-orm';
import { db } from '@/db';
import { chatConversations, invitations, orders, packages } from '@/db/schema';
import { requireUser } from '@/lib/auth';
import { formatRupiah, formatShortDate } from '@/lib/format';
import { DashboardShell } from '@/components/layouts/DashboardShell';

export const dynamic = 'force-dynamic';

export default async function CustomerOrdersPage() {
    const user = await requireUser();
    const [orderRows, invRows, pkgRows, convRows] = await Promise.all([
        db.select().from(orders).where(eq(orders.userId, user.id)).orderBy(desc(orders.id)),
        db.select().from(invitations).where(eq(invitations.userId, user.id)),
        db.select().from(packages),
        db.select().from(chatConversations).where(eq(chatConversations.userId, user.id)).limit(1),
    ]);

    const invMap = new Map(invRows.map((i) => [i.id, i]));
    const pkgMap = new Map(pkgRows.map((p) => [p.id, p]));

    return (
        <DashboardShell title="Pesanan" area="customer" user={user} unreadChatCount={convRows[0]?.customerUnreadCount ?? 0}>
            <div className="ui-card overflow-hidden">
                <div className="border-b border-cream-300 px-5 py-4 dark:border-zinc-800">
                    <h2 className="text-sm font-semibold">Riwayat Pesanan</h2>
                </div>
                {orderRows.length === 0 ? (
                    <div className="px-5 py-10 text-center text-xs text-cocoa-500">Belum ada pesanan.</div>
                ) : (
                    <div className="divide-y divide-cream-300 dark:divide-zinc-800">
                        {orderRows.map((o) => (
                            <div key={o.id} className="flex flex-wrap items-center justify-between gap-3 px-5 py-4 text-sm">
                                <div>
                                    <div className="font-semibold">{o.orderCode}</div>
                                    <div className="text-xs text-cocoa-500 dark:text-zinc-400">
                                        {invMap.get(o.invitationId)?.title} | Paket {pkgMap.get(o.packageId)?.name} | {formatShortDate(o.createdAt)}
                                    </div>
                                </div>
                                <div className="flex items-center gap-3">
                                    <span className="font-semibold tabular-nums">{formatRupiah(o.totalAmount)}</span>
                                    <span className="rounded-full bg-crimson-50 px-2.5 py-1 text-[11px] font-medium text-crimson-700 dark:bg-zinc-800 dark:text-crimson-300">
                                        {({
                                            unpaid: 'Belum Dibayar',
                                            pending_verification: 'Menunggu Verifikasi',
                                            paid: 'Lunas',
                                            rejected: 'Ditolak',
                                            expired: 'Kedaluwarsa',
                                            cancelled: 'Dibatalkan',
                                        } as Record<string, string>)[o.status] ?? o.status}
                                    </span>
                                    <Link href={`/orders/${o.id}`} className="ui-btn ui-btn-secondary ui-btn-sm">
                                        Detail
                                    </Link>
                                </div>
                            </div>
                        ))}
                    </div>
                )}
            </div>
        </DashboardShell>
    );
}
