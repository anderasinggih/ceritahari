<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Services\Settings\SettingService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private readonly SettingService $settings,
    ) {
    }

    public function index(Request $request): View
    {
        $invitations = $request->user()
            ->invitations()
            ->with(['eventType', 'theme', 'package'])
            ->withCount([
                'guests',
                'guests as attending_guests_count' => fn ($q) => $q->where('rsvp_status', 'attending'),
                'wishes',
            ])
            ->latest()
            ->get();

        return view('customer.dashboard', [
            'siteName' => $this->settings->requireString('site_name'),
            'invitations' => $invitations,
        ]);
    }
}
