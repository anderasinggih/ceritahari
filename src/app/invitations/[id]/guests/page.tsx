import { notFound, redirect } from 'next/navigation';
import { desc, eq } from 'drizzle-orm';
import { db } from '@/db';
import { chatConversations, guests, invitations, packages, wishes } from '@/db/schema';
import { requireUser } from '@/lib/auth';
import { formatShortTime, toWhatsappIntl } from '@/lib/format';
import { requireSetting } from '@/lib/settings';
import { DashboardShell } from '@/components/layouts/DashboardShell';
import { GuestStudioClient } from '@/components/customer/GuestStudioClient';

export const dynamic = 'force-dynamic';

export default async function GuestsPage({
    params,
}: {
    params: Promise<{ id: string }>;
}) {
    const user = await requireUser();
    const { id } = await params;
    const invId = parseInt(id, 10);

    const invRows = await db.select().from(invitations).where(eq(invitations.id, invId)).limit(1);
    const inv = invRows[0];
    if (!inv) {
        notFound();
    }
    if (user.role !== 'admin' && inv.userId !== user.id) {
        redirect('/dashboard');
    }

    const [pkgRows, guestRows, wishRows, waTemplate, convRows] = await Promise.all([
        inv.packageId ? db.select().from(packages).where(eq(packages.id, inv.packageId)).limit(1) : Promise.resolve([]),
        db.select().from(guests).where(eq(guests.invitationId, inv.id)).orderBy(desc(guests.id)),
        db.select().from(wishes).where(eq(wishes.invitationId, inv.id)).orderBy(desc(wishes.createdAt)),
        requireSetting('wa_share_template'),
        db.select().from(chatConversations).where(eq(chatConversations.userId, user.id)).limit(1),
    ]);

    const appUrl = (process.env.APP_URL || 'http://127.0.0.1:3000').replace(/\/$/, '');
    const mappedGuests = guestRows.map((g) => {
        const shareUrl = `${appUrl}/${inv.slug}?to=${encodeURIComponent(g.name)}&g=${encodeURIComponent(g.slugToken)}`;
        const msg = waTemplate
            .replaceAll('{guest_name}', g.name)
            .replaceAll('{event_title}', inv.title)
            .replaceAll('{invitation_url}', shareUrl);
        const waBase = g.phone ? `https://wa.me/${toWhatsappIntl(g.phone)}` : 'https://wa.me/';
        return {
            id: g.id,
            name: g.name,
            groupLabel: g.groupLabel,
            quota: g.quota,
            rsvpStatus: g.rsvpStatus,
            attendingCount: g.attendingCount,
            rsvpSession: g.rsvpSession,
            rsvpNote: g.rsvpNote,
            checkinToken: g.checkinToken,
            checkedInTime: g.checkedInAt ? formatShortTime(g.checkedInAt) : null,
            shareUrl,
            whatsappUrl: `${waBase}?text=${encodeURIComponent(msg)}`,
        };
    });

    const summary = {
        total: guestRows.length,
        attending: guestRows.filter((g) => g.rsvpStatus === 'attending').length,
        declined: guestRows.filter((g) => g.rsvpStatus === 'declined').length,
        checkedIn: guestRows.filter((g) => g.checkedInAt !== null).length,
        totalPax: guestRows.filter((g) => g.rsvpStatus === 'attending').reduce((s, g) => s + g.attendingCount, 0),
    };

    return (
        <DashboardShell title={`Tamu & QR | ${inv.title}`} area="customer" user={user} unreadChatCount={convRows[0]?.customerUnreadCount ?? 0}>
            <GuestStudioClient
                invitationId={inv.id}
                canCheckIn={Boolean(pkgRows[0]?.allowQrCheckin)}
                summary={summary}
                guests={mappedGuests}
                wishes={wishRows.map((w) => ({
                    id: w.id,
                    senderName: w.senderName,
                    message: w.message,
                    isApproved: w.isApproved,
                }))}
            />
        </DashboardShell>
    );
}
