<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\Guest;
use App\Models\Invitation;
use App\Models\Wish;
use App\Services\Settings\SettingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class InvitationPublicController extends Controller
{
    public function __construct(
        private readonly SettingService $settings,
    ) {
    }

    public function show(Request $request, string $slug): View
    {
        $invitation = Invitation::query()
            ->with([
                'eventType',
                'theme',
                'package',
                'musicTrack',
                'sections' => fn ($q) => $q->where('is_enabled', true)->orderBy('sort_order'),
                'events',
                'galleries',
                'gifts',
                'wishes' => fn ($q) => $q->where('is_approved', true)->latest('created_at')->limit(60),
            ])
            ->where('slug', $slug)
            ->first();

        if ($invitation === null || ! $invitation->isCurrentlyActive()) {
            abort(404, 'Undangan tidak ditemukan atau sudah tidak aktif.');
        }

        return $this->renderInvitation($request, $invitation, isPreview: false);
    }

    public function preview(Request $request, Invitation $invitation): View
    {
        $user = $request->user();
        if ($user === null || (! $user->isAdmin() && $invitation->user_id !== $user->id)) {
            abort(403, 'Anda tidak memiliki akses pratinjau undangan ini.');
        }

        $invitation->load([
            'eventType',
            'theme',
            'package',
            'musicTrack',
            'sections' => fn ($q) => $q->where('is_enabled', true)->orderBy('sort_order'),
            'events',
            'galleries',
            'gifts',
            'wishes' => fn ($q) => $q->where('is_approved', true)->latest('created_at')->limit(60),
        ]);

        return $this->renderInvitation($request, $invitation, isPreview: true);
    }

    public function submitRsvp(Request $request, string $slug): RedirectResponse
    {
        $invitation = Invitation::query()
            ->with('package')
            ->where('slug', $slug)
            ->firstOrFail();

        if (! $invitation->isCurrentlyActive()) {
            abort(404);
        }

        if ($invitation->package !== null && ! $invitation->package->allow_rsvp) {
            return back()->with('error', 'Fitur konfirmasi kehadiran tidak aktif pada undangan ini.');
        }

        $validated = $request->validate([
            'guest_token' => ['nullable', 'string', 'max:140'],
            'name' => ['required', 'string', 'max:140'],
            'rsvp_status' => ['required', 'in:attending,declined'],
            'attending_count' => ['required', 'integer', 'min:0', 'max:20'],
        ]);

        $guest = null;
        if (! empty($validated['guest_token'])) {
            $guest = $invitation->guests()->where('slug_token', $validated['guest_token'])->first();
        }

        $count = $validated['rsvp_status'] === 'attending' ? max(1, (int) $validated['attending_count']) : 0;

        if ($guest !== null) {
            $guest->update([
                'rsvp_status' => $validated['rsvp_status'],
                'attending_count' => min($count, $guest->quota),
                'rsvp_at' => now(),
            ]);
        } else {
            if ($invitation->package !== null && $invitation->package->max_guests !== null && $invitation->guests()->count() >= $invitation->package->max_guests) {
                return back()->with('error', 'Kuota daftar tamu untuk undangan ini sudah penuh.');
            }

            $baseSlug = Str::slug($validated['name']) ?: 'tamu';
            $slugToken = $baseSlug.'-'.strtolower(Str::random(4));

            Guest::query()->create([
                'invitation_id' => $invitation->id,
                'name' => trim($validated['name']),
                'slug_token' => $slugToken,
                'quota' => max(1, $count),
                'rsvp_status' => $validated['rsvp_status'],
                'attending_count' => $count,
                'rsvp_at' => now(),
                'checkin_token' => strtoupper(Str::random(12)),
            ]);
        }

        return back()->with('status', 'Terima kasih, konfirmasi kehadiran Anda sudah tercatat.');
    }

    public function submitWish(Request $request, string $slug): RedirectResponse
    {
        $invitation = Invitation::query()
            ->with('package')
            ->where('slug', $slug)
            ->firstOrFail();

        if (! $invitation->isCurrentlyActive()) {
            abort(404);
        }

        if ($invitation->package !== null && ! $invitation->package->allow_rsvp) {
            return back()->with('error', 'Buku ucapan tidak aktif pada undangan ini.');
        }

        $validated = $request->validate([
            'guest_token' => ['nullable', 'string', 'max:140'],
            'sender_name' => ['required', 'string', 'max:120'],
            'message' => ['required', 'string', 'min:3', 'max:800'],
        ]);

        $guest = null;
        if (! empty($validated['guest_token'])) {
            $guest = $invitation->guests()->where('slug_token', $validated['guest_token'])->first();
        }

        Wish::query()->create([
            'invitation_id' => $invitation->id,
            'guest_id' => $guest?->id,
            'sender_name' => trim($validated['sender_name']),
            'message' => trim($validated['message']),
            'is_approved' => true,
            'created_at' => now(),
        ]);

        return back()->with('status', 'Ucapan Anda berhasil dikirim.');
    }

    private function renderInvitation(Request $request, Invitation $invitation, bool $isPreview): View
    {
        $guestToken = trim((string) $request->query('g', ''));
        $guest = $guestToken !== ''
            ? $invitation->guests()->where('slug_token', $guestToken)->first()
            : null;

        $guestName = $guest?->name ?? trim((string) $request->query('to', ''));
        if ($guestName === '') {
            $guestName = null;
        }

        $audioUrl = null;
        if ($invitation->custom_music_path !== null) {
            $audioUrl = asset('storage/'.$invitation->custom_music_path);
        } elseif ($invitation->musicTrack !== null && $invitation->musicTrack->is_active) {
            $audioUrl = asset('storage/'.$invitation->musicTrack->file_path);
        }

        return view('public.invitation', [
            'siteName' => $this->settings->requireString('site_name'),
            'invitation' => $invitation,
            'guest' => $guest,
            'guestName' => $guestName,
            'audioUrl' => $audioUrl,
            'isPreview' => $isPreview,
            'showBranding' => ! ($invitation->package?->remove_branding ?? false),
            'allowRsvp' => $invitation->package?->allow_rsvp ?? true,
            'allowDigitalGift' => $invitation->package?->allow_digital_gift ?? true,
        ]);
    }
}
