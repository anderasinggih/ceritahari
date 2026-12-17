import type { Metadata } from 'next';
import { headers } from 'next/headers';
import { notFound } from 'next/navigation';
import { and, eq } from 'drizzle-orm';
import { db } from '@/db';
import { guests, invitations } from '@/db/schema';
import { formatDateId } from '@/lib/format';
import { hashVisitor, isInvitationActive, loadPublicInvitationView } from '@/lib/invitations';
import { requireSetting } from '@/lib/settings';
import { InvitationExperience } from '@/components/invitation/InvitationExperience';

export const dynamic = 'force-dynamic';

export async function generateMetadata({
    params,
    searchParams,
}: {
    params: Promise<{ slug: string }>;
    searchParams: Promise<{ to?: string; g?: string }>;
}): Promise<Metadata> {
    const { slug } = await params;
    const sp = await searchParams;
    const invRows = await db.select().from(invitations).where(eq(invitations.slug, slug)).limit(1);
    const inv = invRows[0];
    if (!inv || !isInvitationActive(inv)) {
        return { title: 'Undangan Tidak Ditemukan' };
    }

    const siteName = await requireSetting('site_name');
    let guestName = sp.to?.trim() || '';
    if (!guestName && sp.g) {
        const gRows = await db
            .select({ name: guests.name })
            .from(guests)
            .where(and(eq(guests.invitationId, inv.id), eq(guests.slugToken, sp.g.trim())))
            .limit(1);
        guestName = gRows[0]?.name || '';
    }

    const appUrl = (process.env.APP_URL || 'http://127.0.0.1:3000').replace(/\/$/, '');
    const ogQuery = new URLSearchParams({ slug });
    if (sp.g) ogQuery.set('g', sp.g);
    if (guestName) ogQuery.set('to', guestName);
    const ogImageUrl = `${appUrl}/api/og?${ogQuery.toString()}`;

    const fullTitle = guestName ? `Undangan ${inv.title} untuk ${guestName}` : `Undangan ${inv.title}`;
    const descDate = inv.eventDate ? formatDateId(inv.eventDate) : 'Buka tautan untuk melihat jadwal, lokasi, dan konfirmasi kehadiran.';
    const description = guestName
        ? `Kepada Yth. ${guestName}, kami mengundang Anda hadir di ${inv.title} (${descDate}).`
        : `${inv.title} (${descDate}).`;

    return {
        title: `${fullTitle} | ${siteName}`,
        description,
        openGraph: {
            title: fullTitle,
            description,
            siteName,
            type: 'website',
            url: `${appUrl}/${slug}`,
            images: [{ url: ogImageUrl, width: 1200, height: 630, alt: fullTitle }],
        },
        twitter: {
            card: 'summary_large_image',
            title: fullTitle,
            description,
            images: [ogImageUrl],
        },
    };
}

export default async function PublicInvitationPage({
    params,
    searchParams,
}: {
    params: Promise<{ slug: string }>;
    searchParams: Promise<{ to?: string; g?: string }>;
}) {
    const { slug } = await params;
    const sp = await searchParams;
    const h = await headers();
    const ip = h.get('x-forwarded-for')?.split(',')[0]?.trim() || '127.0.0.1';
    const ua = h.get('user-agent') || '';

    const data = await loadPublicInvitationView({
        slug,
        guestToken: sp.g ?? null,
        toName: sp.to ?? null,
        visitorHash: hashVisitor(ip, ua),
        isPreview: false,
    });

    if (!data) {
        notFound();
    }

    return <InvitationExperience data={data} />;
}
