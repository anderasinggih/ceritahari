import { asc, eq } from 'drizzle-orm';
import { db } from '@/db';
import { chatConversations, eventTypes, themes } from '@/db/schema';
import { requireUser } from '@/lib/auth';
import { mediaUrl } from '@/lib/format';
import { DashboardShell } from '@/components/layouts/DashboardShell';
import { CreateInvitationForm } from '@/components/customer/CreateInvitationForm';

export const dynamic = 'force-dynamic';

export default async function CreateInvitationPage({
    searchParams,
}: {
    searchParams: Promise<{ theme?: string }>;
}) {
    const [user, params] = await Promise.all([requireUser(), searchParams]);
    const [etRows, themeRows, convRows] = await Promise.all([
        db.select().from(eventTypes).where(eq(eventTypes.isActive, true)).orderBy(asc(eventTypes.sortOrder)),
        db.select().from(themes).where(eq(themes.isActive, true)).orderBy(asc(themes.sortOrder)),
        db.select().from(chatConversations).where(eq(chatConversations.userId, user.id)).limit(1),
    ]);

    return (
        <DashboardShell title="Buat Undangan" area="customer" user={user} unreadChatCount={convRows[0]?.customerUnreadCount ?? 0}>
            <CreateInvitationForm
                initialThemeSlug={params.theme?.trim() || null}
                eventTypes={etRows.map((e) => ({ id: e.id, name: e.name }))}
                themes={themeRows.map((t) => ({
                    id: t.id,
                    name: t.name,
                    slug: t.slug,
                    eventTypeId: t.eventTypeId,
                    basePrice: t.basePrice,
                    strikePrice: t.strikePrice,
                    photoPrice: t.photoPrice,
                    videoPrice: t.videoPrice,
                    previewUrl: mediaUrl(t.previewImagePath),
                }))}
            />
        </DashboardShell>
    );
}
