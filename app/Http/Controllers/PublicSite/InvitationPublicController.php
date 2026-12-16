<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\Invitation;
use App\Models\Theme;
use App\Models\Wish;
use App\Services\Invitations\DemoContentFactory;
use App\Services\Invitations\WishReactionService;
use App\Services\Media\YouTubeAudioParser;
use App\Services\Settings\SettingService;
use App\Services\Themes\ThemeTemplateCatalog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use App\Models\Guest;

class InvitationPublicController extends Controller
{
    public function __construct(
        private readonly SettingService $settings,
        private readonly WishReactionService $wishReactions,
        private readonly DemoContentFactory $demoFactory,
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
                'wishes' => fn ($q) => $q->with('reactions')->where('is_approved', true)->latest('created_at')->limit(60),
            ])
            ->where('slug', $slug)
            ->first();

        if ($invitation === null || ! $invitation->isCurrentlyActive()) {
            abort(404, 'Undangan tidak ditemukan atau sudah tidak aktif.');
        }

        return $this->renderInvitation($request, $invitation, isPreview: false, isDemo: false);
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
            'wishes' => fn ($q) => $q->with('reactions')->where('is_approved', true)->latest('created_at')->limit(60),
        ]);

        return $this->renderInvitation($request, $invitation, isPreview: true, isDemo: false);
    }

    public function demo(Request $request, Theme $theme): View
    {
        if (! $theme->is_active) {
            abort(404);
        }

        $theme->load('eventType');
        $invitation = $this->demoFactory->buildForTheme($theme);

        return $this->renderInvitation($request, $invitation, isPreview: true, isDemo: true);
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
            'rsvp_session' => ['nullable', 'string', 'max:80'],
            'rsvp_note' => ['nullable', 'string', 'max:300'],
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
                'rsvp_session' => $validated['rsvp_session'] ?? null,
                'rsvp_note' => $validated['rsvp_note'] ?? null,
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
                'rsvp_session' => $validated['rsvp_session'] ?? null,
                'rsvp_note' => $validated['rsvp_note'] ?? null,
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

    public function reactWish(Request $request, string $slug, Wish $wish): JsonResponse
    {
        $invitation = Invitation::query()->where('slug', $slug)->firstOrFail();
        if (! $invitation->isCurrentlyActive() || $wish->invitation_id !== $invitation->id || ! $wish->is_approved) {
            abort(404);
        }

        $validated = $request->validate([
            'emoji' => ['required', Rule::in(array_keys(WishReactionService::ALLOWED_EMOJIS))],
        ]);

        $visitorHash = WishReactionService::visitorHash(
            (string) $request->ip(),
            (string) $request->userAgent(),
        );

        $result = $this->wishReactions->toggle($wish, $validated['emoji'], $visitorHash);

        return response()->json($result);
    }

    private function renderInvitation(Request $request, Invitation $invitation, bool $isPreview, bool $isDemo): View
    {
        $guestToken = trim((string) $request->query('g', ''));
        $guest = ! $isDemo && $guestToken !== ''
            ? $invitation->guests()->where('slug_token', $guestToken)->first()
            : null;

        $guestName = $guest?->name ?? trim((string) $request->query('to', ''));
        if ($guestName === '') {
            $guestName = $isDemo ? 'Budi Santoso' : null;
        }

        $audioUrl = null;
        $youtubeVideoId = null;
        $youtubeStartSeconds = (int) ($invitation->youtube_music_start_seconds ?? 0);

        if ($invitation->youtube_music_url !== null && trim($invitation->youtube_music_url) !== '') {
            try {
                $youtubeVideoId = YouTubeAudioParser::extractVideoId($invitation->youtube_music_url);
            } catch (\InvalidArgumentException) {
                $youtubeVideoId = null;
            }
        }

        if ($youtubeVideoId === null) {
            if ($invitation->custom_music_path !== null) {
                $audioUrl = asset('storage/'.$invitation->custom_music_path);
            } elseif ($invitation->musicTrack !== null && $invitation->musicTrack->is_active) {
                $audioUrl = asset('storage/'.$invitation->musicTrack->file_path);
            }
        }

        $coverUrl = null;
        if ($invitation->cover_image_path !== null) {
            $coverUrl = asset('storage/'.$invitation->cover_image_path);
        } elseif ($invitation->theme?->preview_image_path !== null) {
            $path = $invitation->theme->preview_image_path;
            $coverUrl = str_starts_with($path, 'images/') ? asset($path) : asset('storage/'.$path);
        }

        $coverVideoUrl = $invitation->cover_video_path !== null
            ? asset('storage/'.$invitation->cover_video_path)
            : null;

        $visitorHash = WishReactionService::visitorHash(
            (string) $request->ip(),
            (string) $request->userAgent(),
        );

        $reactionCountsByWish = [];
        $activeEmojisByWish = [];
        foreach ($invitation->wishes as $idx => $wish) {
            $wishKey = $wish->id ?? ('demo-'.$idx);
            $counts = [];
            foreach (array_keys(WishReactionService::ALLOWED_EMOJIS) as $emojiKey) {
                $counts[$emojiKey] = 0;
            }
            $activeList = [];
            foreach ($wish->reactions ?? [] as $reaction) {
                if (isset($counts[$reaction->emoji])) {
                    $counts[$reaction->emoji]++;
                }
                if ($reaction->visitor_hash === $visitorHash) {
                    $activeList[] = $reaction->emoji;
                }
            }
            $reactionCountsByWish[$wishKey] = $counts;
            $activeEmojisByWish[$wishKey] = array_values(array_unique($activeList));
        }

        $theme = $invitation->theme;
        $slidePhotoPool = [];
        if ($coverUrl !== null) {
            $slidePhotoPool[] = $coverUrl;
        }
        foreach ($invitation->galleries as $photo) {
            $url = str_starts_with($photo->image_path, 'images/')
                ? asset($photo->image_path)
                : asset('storage/'.$photo->image_path);
            if (! in_array($url, $slidePhotoPool, true)) {
                $slidePhotoPool[] = $url;
            }
        }

        $orderedSections = $invitation->sections;
        if (! $isDemo && is_array($theme?->section_order_json) && $theme->section_order_json !== []) {
            $orderMap = array_flip($theme->section_order_json);
            $orderedSections = $invitation->sections
                ->sortBy(fn ($s) => $orderMap[$s->section_key] ?? (100 + $s->sort_order))
                ->values();
            $invitation->setRelation('sections', $orderedSections);
        }

        return view('public.invitation', [
            'siteName' => $this->settings->requireString('site_name'),
            'invitation' => $invitation,
            'guest' => $guest,
            'guestName' => $guestName,
            'coverUrl' => $coverUrl,
            'coverVideoUrl' => $coverVideoUrl,
            'audioUrl' => $audioUrl,
            'youtubeVideoId' => $youtubeVideoId,
            'youtubeStartSeconds' => $youtubeStartSeconds,
            'slidePhotoPool' => $slidePhotoPool,
            'slideBgMode' => $theme?->slide_bg_mode ?? 'photo_alternate',
            'isCoupleEvent' => DemoContentFactory::isCoupleEvent($invitation->eventType),
            'isPreview' => $isPreview,
            'isDemo' => $isDemo,
            'showBranding' => ! ($invitation->package?->remove_branding ?? false),
            'allowRsvp' => $invitation->package?->allow_rsvp ?? true,
            'allowDigitalGift' => $invitation->package?->allow_digital_gift ?? true,
            'layoutStyle' => $theme?->layout_style ?? 'editorial',
            'openingVariant' => $theme?->opening_variant ?? 'envelope',
            'overlayVariant' => $theme?->overlay_variant ?? 'none',
            'isDarkTheme' => ThemeTemplateCatalog::isDarkStyle($theme?->style_token ?? 'theme-crimson-ribbon'),
            'ribbonVariant' => $theme?->ribbon_variant ?? 'none',
            'coverLayout' => $theme?->cover_layout ?? 'full_bleed',
            'elevationClass' => ThemeTemplateCatalog::elevationClass($theme?->card_elevation ?? 'soft'),
            'animationClass' => ThemeTemplateCatalog::animationClass($theme?->animation_variant ?? 'fade_up'),
            'mapToneClass' => ThemeTemplateCatalog::mapToneClass($theme?->map_style_variant ?? 'crimson'),
            'allowedEmojis' => WishReactionService::ALLOWED_EMOJIS,
            'reactionCountsByWish' => $reactionCountsByWish,
            'activeEmojisByWish' => $activeEmojisByWish,
        ]);
    }
}
