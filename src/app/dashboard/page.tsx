import Link from 'next/link';
import { desc, eq } from 'drizzle-orm';
import { db } from '@/db';
import { chatConversations, eventTypes, invitations, packages, themes } from '@/db/schema';
import { requireUser } from '@/lib/auth';
import { DashboardShell } from '@/components/layouts/DashboardShell';

export const dynamic = 'force-dynamic';

export default async function CustomerDashboardPage() {
    const user = await requireUser();

    const [invRows, themeRows, etRows, pkgRows, convRows] = await Promise.all([
        db.select().from(invitations).where(eq(invitations.userId, user.id)).orderBy(desc(invitations.id)),
        db.select().from(themes),
        db.select().from(eventTypes),
        db.select().from(packages),
        db.select().from(chatConversations).where(eq(chatConversations.userId, user.id)).limit(1),
    ]);

    const themeMap = new Map(themeRows.map((t) => [t.id, t]));
    const etMap = new Map(etRows.map((e) => [e.id, e]));
    const pkgMap = new Map(pkgRows.map((p) => [p.id, p]));
    const unreadChat = convRows[0]?.customerUnreadCount ?? 0;

    return (
        <DashboardShell title="Undangan Saya" area="customer" user={user} unreadChatCount={unreadChat}>
            <div className="mb-6 flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 className="text-base font-semibold">Halo, {user.name}</h2>
                    <p className="text-xs text-cocoa-500 dark:text-zinc-400">Kelola draf dan undangan aktif milikmu.</p>
                </div>
                <Link href="/invitations/create" className="ui-btn ui-btn-primary ui-btn-sm">
                    Buat Undangan
                </Link>
            </div>

            {invRows.length === 0 ? (
                <div className="ui-card px-6 py-12 text-center">
                    <div className="text-sm font-semibold">Belum ada undangan</div>
                    <p className="mt-1 text-xs text-cocoa-500 dark:text-zinc-400">
                        Pilih tema, isi detail acara, lalu pratinjau langsung di layar HP.
                    </p>
                    <Link href="/invitations/create" className="ui-btn ui-btn-primary ui-btn-sm mt-5">
                        Buat Undangan Pertama
                    </Link>
                </div>
            ) : (
                <div className="grid gap-4 md:grid-cols-2">
                    {invRows.map((inv) => {
                        const theme = themeMap.get(inv.themeId);
                        const et = etMap.get(inv.eventTypeId);
                        const pkg = inv.packageId ? pkgMap.get(inv.packageId) : null;
                        return (
                            <div key={inv.id} className="ui-card flex flex-col justify-between p-5">
                                <div>
                                    <div className="flex items-start justify-between gap-2">
                                        <div>
                                            <h3 className="text-base font-semibold">{inv.title}</h3>
                                            <div className="mt-0.5 text-xs text-cocoa-500 dark:text-zinc-400">
                                                /{inv.slug} | {et?.name || 'Acara'} | {theme?.name || 'Tema'}
                                            </div>
                                        </div>
                                        <span className="rounded-full bg-crimson-50 px-2.5 py-1 text-[11px] font-medium text-crimson-700 dark:bg-zinc-800 dark:text-crimson-300">
                                            {inv.status}
                                        </span>
                                    </div>
                                    {pkg && (
                                        <div className="mt-2 text-xs text-cocoa-500 dark:text-zinc-400">Paket {pkg.name}</div>
                                    )}
                                </div>

                                <div className="mt-5 flex flex-wrap gap-2">
                                    <Link href={`/invitations/${inv.id}/edit`} className="ui-btn ui-btn-primary ui-btn-sm">
                                        Edit
                                    </Link>
                                    <Link href={`/invitations/${inv.id}/guests`} className="ui-btn ui-btn-secondary ui-btn-sm">
                                        Tamu &amp; QR
                                    </Link>
                                    <a href={inv.status === 'active' ? `/${inv.slug}` : `/preview/${inv.id}`} target="_blank" rel="noopener noreferrer" className="ui-btn ui-btn-secondary ui-btn-sm">
                                        {inv.status === 'active' ? 'Buka' : 'Pratinjau'}
                                    </a>
                                    {inv.status !== 'active' && (
                                        <Link href={`/orders/create/${inv.id}`} className="ui-btn ui-btn-secondary ui-btn-sm">
                                            Aktifkan
                                        </Link>
                                    )}
                                </div>
                            </div>
                        );
                    })}
                </div>
            )}
        </DashboardShell>
    );
}
