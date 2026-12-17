<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Exceptions\GuestAlreadyCheckedInException;
use App\Models\Guest;
use App\Models\Invitation;
use App\Models\Wish;
use App\Services\Invitations\GuestExportService;
use App\Services\Invitations\GuestService;
use App\Services\Settings\SettingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class GuestStudioController extends Controller
{
    public function __construct(
        private readonly SettingService $settings,
        private readonly GuestService $guestService,
        private readonly GuestExportService $guestExport,
    ) {
    }

    public function index(Request $request, Invitation $invitation): View
    {
        $this->authorizeOwnership($request, $invitation);

        $invitation->load(['package', 'guests', 'wishes.reactions']);

        $shareLinks = [];
        foreach ($invitation->guests as $guest) {
            $shareLinks[$guest->id] = [
                'url' => $this->guestService->invitationUrlForGuest($invitation, $guest),
                'whatsapp' => $this->guestService->buildWhatsappUrl($invitation, $guest),
            ];
        }

        return view('customer.guests.index', [
            'siteName' => $this->settings->requireString('site_name'),
            'invitation' => $invitation,
            'shareLinks' => $shareLinks,
            'summary' => [
                'total' => $invitation->guests->count(),
                'attending' => $invitation->guests->where('rsvp_status', 'attending')->count(),
                'declined' => $invitation->guests->where('rsvp_status', 'declined')->count(),
                'checked_in' => $invitation->guests->whereNotNull('checked_in_at')->count(),
                'total_pax' => (int) $invitation->guests->where('rsvp_status', 'attending')->sum('attending_count'),
            ],
        ]);
    }

    public function exportCsv(Request $request, Invitation $invitation): StreamedResponse
    {
        $this->authorizeOwnership($request, $invitation);

        return $this->guestExport->downloadCsv($invitation);
    }

    public function storeGuest(Request $request, Invitation $invitation): RedirectResponse
    {
        $this->authorizeOwnership($request, $invitation);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:140'],
            'phone' => ['nullable', 'regex:/^08[0-9]{8,13}$/'],
            'group_label' => ['nullable', 'string', 'max:80'],
            'quota' => ['required', 'integer', 'min:1', 'max:20'],
        ], [
            'phone.regex' => 'Nomor WhatsApp tamu harus berformat 08... (10-15 digit).',
        ]);

        try {
            $this->guestService->create($invitation->load('package'), $validated);
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('status', 'Tamu berhasil ditambahkan beserta tautan personalnya.');
    }

    public function destroyGuest(Request $request, Invitation $invitation, Guest $guest): RedirectResponse
    {
        $this->authorizeOwnership($request, $invitation);
        if ($guest->invitation_id !== $invitation->id) {
            abort(404);
        }

        $guest->delete();

        return back()->with('status', 'Tamu berhasil dihapus.');
    }

    public function checkIn(Request $request, Invitation $invitation): RedirectResponse|JsonResponse
    {
        $this->authorizeOwnership($request, $invitation);

        $validated = $request->validate([
            'checkin_token' => ['required', 'string', 'max:64'],
        ]);

        try {
            $guest = $this->guestService->checkInByToken($invitation->load('package'), $validated['checkin_token']);
        } catch (GuestAlreadyCheckedInException $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'status' => 'duplicate',
                    'message' => $e->getMessage(),
                    'guest' => $this->guestPayload($e->guest),
                    'checked_in' => $invitation->guests()->whereNotNull('checked_in_at')->count(),
                ], 409);
            }

            return back()->with('error', $e->getMessage());
        } catch (RuntimeException $e) {
            if ($request->expectsJson()) {
                return response()->json(['status' => 'error', 'message' => $e->getMessage()], 422);
            }

            return back()->with('error', $e->getMessage());
        }

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'ok',
                'message' => "Check-in berhasil untuk {$guest->name}.",
                'guest' => $this->guestPayload($guest),
                'checked_in' => $invitation->guests()->whereNotNull('checked_in_at')->count(),
            ]);
        }

        return back()->with('status', "Check-in berhasil untuk {$guest->name}.");
    }

    public function toggleWish(Request $request, Invitation $invitation, Wish $wish): RedirectResponse
    {
        $this->authorizeOwnership($request, $invitation);
        if ($wish->invitation_id !== $invitation->id) {
            abort(404);
        }

        $wish->update(['is_approved' => ! $wish->is_approved]);

        return back()->with('status', 'Status tampil ucapan berhasil diperbarui.');
    }

    public function destroyWish(Request $request, Invitation $invitation, Wish $wish): RedirectResponse
    {
        $this->authorizeOwnership($request, $invitation);
        if ($wish->invitation_id !== $invitation->id) {
            abort(404);
        }

        $wish->delete();

        return back()->with('status', 'Ucapan berhasil dihapus.');
    }

    private function guestPayload(Guest $guest): array
    {
        return [
            'name' => $guest->name,
            'group' => $guest->group_label ?: 'Umum',
            'pax' => $guest->rsvp_status === 'attending' && $guest->attending_count > 0 ? $guest->attending_count : $guest->quota,
            'time' => $guest->checked_in_at?->format('H:i'),
        ];
    }

    private function authorizeOwnership(Request $request, Invitation $invitation): void
    {
        if ($invitation->user_id !== $request->user()->id) {
            abort(403, 'Anda tidak memiliki akses ke undangan ini.');
        }
    }
}
