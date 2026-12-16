<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\Activity\ActivityLogService;
use App\Services\Settings\SettingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    public function __construct(
        private readonly SettingService $settings,
        private readonly ActivityLogService $activityLog,
    ) {
    }

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $role = (string) $request->query('role', 'all');

        $query = User::query()
            ->withCount(['invitations', 'orders'])
            ->latest();

        if ($search !== '') {
            $query->where(function ($builder) use ($search) {
                $builder
                    ->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if (in_array($role, ['admin', 'customer'], true)) {
            $query->where('role', $role);
        }

        return view('admin.users.index', [
            'siteName' => $this->settings->requireString('site_name'),
            'users' => $query->paginate(20)->withQueryString(),
            'search' => $search,
            'role' => $role,
        ]);
    }

    public function toggleActive(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->with('error', 'Akun admin yang sedang dipakai tidak bisa dinonaktifkan.');
        }

        $nextState = ! $user->is_active;
        $user->update(['is_active' => $nextState]);

        $this->activityLog->record(
            actorUserId: $request->user()->id,
            module: 'users',
            action: $nextState ? 'activate_user' : 'deactivate_user',
            entityType: 'user',
            entityId: (string) $user->id,
            summary: ($nextState ? 'Mengaktifkan' : 'Menonaktifkan')." akun {$user->name} ({$user->email})",
            changes: ['is_active' => $nextState],
        );

        return back()->with('status', "Status akun {$user->name} berhasil diperbarui.");
    }
}
