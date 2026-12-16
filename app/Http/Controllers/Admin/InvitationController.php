<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invitation;
use App\Services\Activity\ActivityLogService;
use App\Services\Settings\SettingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InvitationController extends Controller
{
    public function __construct(
        private readonly SettingService $settings,
        private readonly ActivityLogService $activityLog,
    ) {
    }

    public function index(Request $request): View
    {
        $status = (string) $request->query('status', 'all');
        $search = trim((string) $request->query('q', ''));

        $query = Invitation::query()
            ->with(['user', 'theme', 'package', 'eventType'])
            ->withCount(['guests', 'wishes'])
            ->latest();

        if (in_array($status, ['draft', 'pending_payment', 'active', 'expired', 'suspended'], true)) {
            $query->where('status', $status);
        }

        if ($search !== '') {
            $query->where(function ($builder) use ($search) {
                $builder
                    ->where('title', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%")
                    ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%"));
            });
        }

        return view('admin.invitations.index', [
            'siteName' => $this->settings->requireString('site_name'),
            'invitations' => $query->paginate(20)->withQueryString(),
            'status' => $status,
            'search' => $search,
        ]);
    }

    public function updateStatus(Request $request, Invitation $invitation): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:draft,active,suspended'],
        ]);

        $previous = $invitation->status;
        $next = $validated['status'];
        $updateData = ['status' => $next];

        if ($next === 'active' && $invitation->published_at === null) {
            $updateData['published_at'] = now();
        }

        $invitation->update($updateData);

        $this->activityLog->record(
            actorUserId: $request->user()->id,
            module: 'invitations',
            action: 'update_invitation_status',
            entityType: 'invitation',
            entityId: (string) $invitation->id,
            summary: "Mengubah status undangan /{$invitation->slug} dari {$previous} ke {$next}",
            changes: ['before' => $previous, 'after' => $next],
        );

        return back()->with('status', "Status undangan {$invitation->title} diperbarui menjadi {$next}.");
    }
}
