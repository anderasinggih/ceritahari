import { notFound, redirect } from 'next/navigation';
import { eq } from 'drizzle-orm';
import { db } from '@/db';
import { chatConversations, invitations, themes } from '@/db/schema';
import { requireUser } from '@/lib/auth';
import { mediaUrl } from '@/lib/format';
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

    const [invRows, convRows] = await Promise.all([
        db.select().from(invitations).where(eq(invitations.id, invId)).limit(1),
        db.select().from(chatConversations).where(eq(chatConversations.userId, user.id)).limit(1),
    ]);

    const inv = invRows[0];
    if (!inv) notFound();
    if (inv.userId !== user.id) redirect('/dashboard');

    const themeRows = await db.select().from(themes).where(eq(themes.id, inv.themeId)).limit(1);
    const theme = themeRows[0];
    if (!theme) notFound();

    return (
        <DashboardShell title="Pembayaran Undangan" area="customer" user={user} unreadChatCount={convRows[0]?.customerUnreadCount ?? 0}>
            <OrderCreateClient
                invitationId={inv.id}
                invitationTitle={inv.title}
                theme={{
                    name: theme.name,
                    basePrice: theme.basePrice,
                    strikePrice: theme.strikePrice,
                    photoPrice: theme.photoPrice,
                    videoPrice: theme.videoPrice,
                    previewUrl: mediaUrl(theme.previewImagePath),
                }}
            />
        </DashboardShell>
    );
}
