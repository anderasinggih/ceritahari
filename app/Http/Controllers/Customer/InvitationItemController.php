<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Invitation;
use App\Models\InvitationEvent;
use App\Models\InvitationGallery;
use App\Models\InvitationGift;
use App\Services\Invitations\QuotaGuardService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class InvitationItemController extends Controller
{
    public function __construct(
        private readonly QuotaGuardService $quotaGuard,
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
        ]);

        $invitation->events()->create([
            ...$validated,
            'sort_order' => $invitation->events()->count() + 1,
        ]);

        return back()->with('status', 'Jadwal acara berhasil ditambahkan.');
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

        $path = $request->file('photo')->store("invitations/{$invitation->id}/gallery", 'public');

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
            'type' => ['required', 'in:bank,ewallet,address'],
            'provider_name' => ['required', 'string', 'max:100'],
            'account_number' => ['required', 'string', 'max:160'],
            'account_holder' => ['required', 'string', 'max:140'],
        ]);

        $invitation->gifts()->create([
            ...$validated,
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
