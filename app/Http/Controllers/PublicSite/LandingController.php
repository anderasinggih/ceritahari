<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\EventType;
use App\Models\Package;
use App\Models\Promo;
use App\Models\Theme;
use App\Services\Settings\SettingService;
use Illuminate\View\View;

class LandingController extends Controller
{
    public function __construct(
        private readonly SettingService $settings,
    ) {
    }

    public function index(): View
    {
        $now = now();

        $activePromos = Promo::query()
            ->where('is_active', true)
            ->where(function ($query) use ($now) {
                $query->whereNull('starts_at')->orWhere('starts_at', '<=', $now);
            })
            ->where(function ($query) use ($now) {
                $query->whereNull('ends_at')->orWhere('ends_at', '>=', $now);
            })
            ->where(function ($query) {
                $query->whereNull('usage_limit')->orWhereColumn('used_count', '<', 'usage_limit');
            })
            ->orderByDesc('discount_value')
            ->get();

        return view('public.landing', [
            'siteName' => $this->settings->requireString('site_name'),
            'siteTagline' => $this->settings->requireString('site_tagline'),
            'heroEyebrow' => $this->settings->requireString('hero_eyebrow'),
            'heroHeadline' => $this->settings->requireString('hero_headline'),
            'heroSubheadline' => $this->settings->requireString('hero_subheadline'),
            'ctaPrimaryLabel' => $this->settings->requireString('cta_primary_label'),
            'ctaSecondaryLabel' => $this->settings->requireString('cta_secondary_label'),
            'footerNote' => $this->settings->requireString('footer_note'),
            'supportEmail' => $this->settings->requireString('support_email'),
            'adminWhatsapp' => $this->settings->requireString('admin_whatsapp'),
            'eventTypes' => EventType::query()->where('is_active', true)->orderBy('sort_order')->get(),
            'themes' => Theme::query()->with('eventType')->where('is_active', true)->orderBy('sort_order')->get(),
            'packages' => Package::query()->where('is_active', true)->orderBy('sort_order')->get(),
            'activePromos' => $activePromos,
        ]);
    }
}
