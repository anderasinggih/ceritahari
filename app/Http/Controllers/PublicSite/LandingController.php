<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\EventType;
use App\Models\MusicTrack;
use App\Models\Package;
use App\Models\Promo;
use App\Models\Theme;
use App\Services\Media\YouTubeAudioParser;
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

        $landingMusicEnabled = $this->settings->optionalString('landing_music_enabled') === '1';
        $landingAudioUrl = null;
        $landingYoutubeId = null;
        $landingYoutubeStart = (int) ($this->settings->optionalString('landing_youtube_start_seconds') ?? 0);

        if ($landingMusicEnabled) {
            $ytUrl = $this->settings->optionalString('landing_youtube_url');
            if ($ytUrl !== null && trim($ytUrl) !== '') {
                try {
                    $landingYoutubeId = YouTubeAudioParser::extractVideoId($ytUrl);
                } catch (\InvalidArgumentException) {
                    $landingYoutubeId = null;
                }
            }

            if ($landingYoutubeId === null) {
                $trackId = $this->settings->optionalString('landing_music_track_id');
                if ($trackId !== null && $trackId !== '') {
                    $track = MusicTrack::query()->whereKey($trackId)->where('is_active', true)->first();
                    if ($track !== null) {
                        $landingAudioUrl = asset('storage/'.$track->file_path);
                    }
                }
            }
        }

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
            'landingAudioUrl' => $landingAudioUrl,
            'landingYoutubeId' => $landingYoutubeId,
            'landingYoutubeStart' => $landingYoutubeStart,
        ]);
    }
}
