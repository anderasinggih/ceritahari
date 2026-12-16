<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Invitation;
use App\Models\InvitationEvent;
use App\Models\InvitationGallery;
use App\Models\InvitationGift;
use App\Services\Invitations\QuotaGuardService;
use App\Services\Maps\MapCoordinateParser;
use App\Services\Media\ImageOptimizerService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class InvitationItemController extends Controller
{
    public function __construct(
        private readonly QuotaGuardService $quotaGuard,
        private readonly ImageOptimizerService $images,
    ) {
    }

    public function storeEvent(Request $request, Invitation $invitation): RedirectResponse
    {
        $this->authorizeOwnership($request, $invitation);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'event_date' => ['required', 'date'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['nullable', 'date_format:H:i'],
            'venue_name' => ['required', 'string', 'max:160'],
            'venue_address' => ['required', 'string', 'max:500'],
            'map_url' => ['nullable', 'url', 'max:500'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
        ]);

        $lat = $validated['latitude'] ?? null;
        $lng = $validated['longitude'] ?? null;
        if (($lat === null || $lng === null) && ! empty($validated['map_url'])) {
            $parsed = MapCoordinateParser::parseFromUrl($validated['map_url']);
            if ($parsed !== null) {
                $lat = $parsed['latitude'];
                $lng = $parsed['longitude'];
            }
        }

        $invitation->events()->create([
            'name' => trim($validated['name']),
            'event_date' => $validated['event_date'],
            'start_time' => $validated['start_time'],
            'end_time' => $validated['end_time'] ?? null,
            'venue_name' => trim($validated['venue_name']),
            'venue_address' => trim($validated['venue_address']),
            'map_url' => $validated['map_url'] ?? null,
            'latitude' => $lat,
            'longitude' => $lng,
            'sort_order' => $invitation->events()->count() + 1,
        ]);

        return back()->with('status', 'Jadwal & lokasi acara berhasil ditambahkan.');
    }

    public function destroyEvent(Request $request, Invitation $invitation, InvitationEvent $event): RedirectResponse
    {
        $this->authorizeOwnership($request, $invitation);
        if ($event->invitation_id !== $invitation->id) {
            abort(404);
        }

        $event->delete();

        return back()->with('status', 'Jadwal acara berhasil dihapus.');
    }

    public function storeGallery(Request $request, Invitation $invitation): RedirectResponse
    {
        $this->authorizeOwnership($request, $invitation);

        try {
            $this->quotaGuard->ensureCanAddGalleryPhoto($invitation->load('package'));
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        $validated = $request->validate([
            'photo' => ['required', 'image', 'max:4096'],
            'caption' => ['nullable', 'string', 'max:160'],
        ]);

        $path = $this->images->storeCompressed($request->file('photo'), "invitations/{$invitation->id}/gallery", 1400, 80);

        $invitation->galleries()->create([
            'image_path' => $path,
            'caption' => $validated['caption'] ?? null,
            'sort_order' => $invitation->galleries()->count() + 1,
        ]);

        return back()->with('status', 'Foto galeri berhasil ditambahkan.');
    }

    public function destroyGallery(Request $request, Invitation $invitation, InvitationGallery $gallery): RedirectResponse
    {
        $this->authorizeOwnership($request, $invitation);
        if ($gallery->invitation_id !== $invitation->id) {
            abort(404);
        }

        Storage::disk('public')->delete($gallery->image_path);
        $gallery->delete();

        return back()->with('status', 'Foto galeri berhasil dihapus.');
    }

    public function storeGift(Request $request, Invitation $invitation): RedirectResponse
    {
        $this->authorizeOwnership($request, $invitation);

        $validated = $request->validate([
            'type' => ['required', 'in:bank,ewallet,qris,address'],
            'provider_name' => ['required', 'string', 'max:100'],
            'account_number' => ['required', 'string', 'max:160'],
            'account_holder' => ['required', 'string', 'max:140'],
            'qris_image' => ['nullable', 'image', 'max:4096'],
        ]);

        $qrisImagePath = null;
        if ($request->hasFile('qris_image')) {
            $qrisImagePath = $this->images->storeCompressed($request->file('qris_image'), "invitations/{$invitation->id}/gifts", 1200, 84);
        }

        $invitation->gifts()->create([
            'type' => $validated['type'],
            'provider_name' => trim($validated['provider_name']),
            'account_number' => trim($validated['account_number']),
            'account_holder' => trim($validated['account_holder']),
            'qris_image_path' => $qrisImagePath,
            'sort_order' => $invitation->gifts()->count() + 1,
        ]);

        return back()->with('status', 'Informasi tanda kasih berhasil ditambahkan.');
    }

    public function destroyGift(Request $request, Invitation $invitation, InvitationGift $gift): RedirectResponse
    {
        $this->authorizeOwnership($request, $invitation);
        if ($gift->invitation_id !== $invitation->id) {
            abort(404);
        }

        if ($gift->qris_image_path !== null) {
            Storage::disk('public')->delete($gift->qris_image_path);
        }
        $gift->delete();

        return back()->with('status', 'Informasi tanda kasih berhasil dihapus.');
    }

    private function authorizeOwnership(Request $request, Invitation $invitation): void
    {
        if ($invitation->user_id !== $request->user()->id) {
            abort(403, 'Anda tidak memiliki akses ke undangan ini.');
        }
    }
}
