<?php

namespace App\Services\Invitations;

use App\Models\Guest;
use App\Models\Invitation;
use App\Services\Settings\SettingService;
use Illuminate\Support\Str;
use RuntimeException;

class GuestService
{
    public function __construct(
        private readonly QuotaGuardService $quotaGuard,
        private readonly SettingService $settings,
    ) {
    }

    public function create(Invitation $invitation, array $data): Guest
    {
        $this->quotaGuard->ensureCanAddGuest($invitation);

        $baseSlug = Str::slug($data['name']);
        if ($baseSlug === '') {
            $baseSlug = 'tamu';
        }

        $slugToken = $baseSlug;
        $counter = 2;
        while ($invitation->guests()->where('slug_token', $slugToken)->exists()) {
            $slugToken = $baseSlug.'-'.$counter;
            $counter++;
        }

        return Guest::query()->create([
            'invitation_id' => $invitation->id,
            'name' => trim($data['name']),
            'slug_token' => $slugToken,
            'phone' => ! empty($data['phone']) ? trim($data['phone']) : null,
            'group_label' => ! empty($data['group_label']) ? trim($data['group_label']) : null,
            'quota' => max(1, (int) ($data['quota'] ?? 1)),
            'rsvp_status' => 'pending',
            'attending_count' => 0,
            'checkin_token' => strtoupper(Str::random(12)),
        ]);
    }

    public function invitationUrlForGuest(Invitation $invitation, Guest $guest): string
    {
        return route('public.invitation', ['slug' => $invitation->slug]).'?to='.urlencode($guest->name).'&g='.$guest->slug_token;
    }

    public function buildShareMessage(Invitation $invitation, Guest $guest): string
    {
        $template = $this->settings->requireString('wa_share_template');

        return strtr($template, [
            '{guest_name}' => $guest->name,
            '{event_title}' => $invitation->title,
            '{invitation_url}' => $this->invitationUrlForGuest($invitation, $guest),
        ]);
    }

    public function buildWhatsappUrl(Invitation $invitation, Guest $guest): string
    {
        $message = $this->buildShareMessage($invitation, $guest);
        $encoded = rawurlencode($message);

        if ($guest->phone !== null && preg_match('/^08[0-9]{8,13}$/', $guest->phone)) {
            $intlPhone = '62'.substr($guest->phone, 1);

            return "https://wa.me/{$intlPhone}?text={$encoded}";
        }

        return "https://wa.me/?text={$encoded}";
    }

    public function checkInByToken(Invitation $invitation, string $token): Guest
    {
        if ($invitation->package === null || ! $invitation->package->allow_qr_checkin) {
            throw new RuntimeException('Fitur QR Check-in belum aktif pada paket undangan ini.');
        }

        $guest = $invitation->guests()
            ->where('checkin_token', strtoupper(trim($token)))
            ->first();

        if ($guest === null) {
            throw new RuntimeException('Kode check-in tamu tidak ditemukan.');
        }

        if ($guest->checked_in_at !== null) {
            throw new RuntimeException("Tamu {$guest->name} sudah check-in pada {$guest->checked_in_at->format('d M Y H:i')}.");
        }

        $guest->update(['checked_in_at' => now()]);

        return $guest;
    }
}
