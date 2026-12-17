import { notFound, redirect } from 'next/navigation';
import { asc, eq } from 'drizzle-orm';
import { db } from '@/db';
import { chatConversations, invitations, packages, themes } from '@/db/schema';
import { requireUser } from '@/lib/auth';
import { DashboardShell } from '@/components/layouts/DashboardShell';
import { OrderCreateClient } from '@/components/customer/OrderCreateClient';

export const dynamic = 'force-dynamic';

export default async function CreateOrderPage({
    params,
}: {
    params: Promise<{ id: string }>;
}) {
    const user = await requireUser();
    const { id } = await params;
    const invId = parseInt(id, 10);

    const [invRows, pkgRows, convRows] = await Promise.all([
        db.select().from(invitations).where(eq(invitations.id, invId)).limit(1),
        db.select().from(packages).where(eq(packages.isActive, true)).orderBy(asc(packages.sortOrder)),
        db.select().from(chatConversations).where(eq(chatConversations.userId, user.id)).limit(1),
    ]);

    const inv = invRows[0];
    if (!inv) notFound();
    if (inv.userId !== user.id) redirect('/dashboard');

    const themeRows = await db.select().from(themes).where(eq(themes.id, inv.themeId)).limit(1);
    const theme = themeRows[0];
    if (!theme) notFound();

    return (
        <DashboardShell title="Pilih Paket & Bayar" area="customer" user={user} unreadChatCount={convRows[0]?.customerUnreadCount ?? 0}>
            <OrderCreateClient
                invitationId={inv.id}
                invitationTitle={inv.title}
                theme={{
                    name: theme.name,
                    tierLevel: theme.tierLevel,
                    photoPrice: theme.photoPrice,
                    videoPrice: theme.videoPrice,
                }}
                packages={pkgRows.map((p) => ({
                    id: p.id,
                    name: p.name,
                    tagline: p.tagline,
                    price: p.price,
                    activeDays: p.activeDays,
                    maxGuests: p.maxGuests,
                    maxGalleryPhotos: p.maxGalleryPhotos,
                    allowCustomMusic: p.allowCustomMusic,
                    allowCoverVideo: p.allowCoverVideo,
                    allowQrCheckin: p.allowQrCheckin,
                    removeBranding: p.removeBranding,
                    allowedThemeTiersJson: p.allowedThemeTiersJson ?? [],
                    isFeatured: p.isFeatured,
                }))}
            />
        </DashboardShell>
    );
}
