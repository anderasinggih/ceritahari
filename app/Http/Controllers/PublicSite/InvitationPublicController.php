<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\EventType;
use App\Models\Guest;
use App\Models\Invitation;
use App\Models\InvitationEvent;
use App\Models\InvitationGallery;
use App\Models\InvitationGift;
use App\Models\InvitationSection;
use App\Models\Theme;
use App\Models\Wish;
use App\Services\Invitations\WishReactionService;
use App\Services\Settings\SettingService;
use App\Services\Themes\ThemeTemplateCatalog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class InvitationPublicController extends Controller
{
    public function __construct(
        private readonly SettingService $settings,
        private readonly WishReactionService $wishReactions,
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

        $eventType = $theme->eventType ?? EventType::query()->where('code', 'wedding')->first() ?? new EventType(['name' => 'Pernikahan']);
        $targetDate = now()->addDays(45)->startOfDay();

        $invitation = new Invitation([
            'slug' => 'demo-'.$theme->slug,
            'title' => 'Raka & Naya',
            'event_date' => $targetDate,
            'timezone' => 'Asia/Jakarta',
            'status' => 'active',
        ]);
        $invitation->setRelation('eventType', $eventType);
        $invitation->setRelation('theme', $theme);
        $invitation->setRelation('package', null);
        $invitation->setRelation('musicTrack', null);

        $sections = new Collection([
            new InvitationSection([
                'section_key' => 'cover',
                'title' => 'Sampul',
                'is_enabled' => true,
                'sort_order' => 1,
                'content_json' => [
                    'heading' => 'Raka & Naya',
                    'subheading' => $targetDate->translatedFormat('l, d F Y'),
                    'body' => 'Dengan memohon rahmat Tuhan Yang Maha Esa, kami mengundang Anda untuk hadir di hari pernikahan kami.',
                ],
            ]),
            new InvitationSection([
                'section_key' => 'quote',
                'title' => 'Kutipan',
                'is_enabled' => true,
                'sort_order' => 2,
                'content_json' => [
                    'heading' => '',
                    'subheading' => 'QS. Ar-Rum: 21',
                    'body' => 'Dan di antara tanda-tanda kebesaran-Nya ialah Dia menciptakan pasangan-pasangan untukmu dari jenismu sendiri, agar kamu cenderung dan merasa tenteram kepadanya.',
                ],
            ]),
            new InvitationSection([
                'section_key' => 'hosts',
                'title' => 'Mempelai',
                'is_enabled' => true,
                'sort_order' => 3,
                'content_json' => [
                    'heading' => 'Mempelai',
                    'body' => 'Dengan segala kerendahan hati, kami bermaksud menyelenggarakan acara pernikahan putra-putri kami.',
                    'primary_name' => 'Raka Pratama',
                    'primary_detail' => 'Putra pertama dari Bapak Hendra Wijaya & Ibu Ratna Dewi',
                    'secondary_name' => 'Naya Putri',
                    'secondary_detail' => 'Putri kedua dari Bapak Bambang Santoso & Ibu Sri Wahyuni',
                ],
            ]),
            new InvitationSection([
                'section_key' => 'events',
                'title' => 'Jadwal & Lokasi',
                'is_enabled' => true,
                'sort_order' => 4,
                'content_json' => ['heading' => 'Rangkaian Acara'],
            ]),
            new InvitationSection([
                'section_key' => 'story',
                'title' => 'Kisah Kami',
                'is_enabled' => true,
                'sort_order' => 5,
                'content_json' => [
                    'heading' => 'Dari Pertemuan Pertama',
                    'subheading' => '2021 sampai 2026',
                    'body' => "Pertama kali bertemu di sebuah acara kampus di Bandung pada tahun 2021. Obrolan ringan yang semula biasa saja perlahan tumbuh menjadi rasa saling percaya.\n\nSetelah melewati berbagai cerita bersama keluarga kedua belah pihak, kami mantap melangkah ke babak baru kehidupan berdua.",
                ],
            ]),
            new InvitationSection([
                'section_key' => 'gallery',
                'title' => 'Galeri Foto',
                'is_enabled' => true,
                'sort_order' => 6,
                'content_json' => ['heading' => 'Galeri'],
            ]),
            new InvitationSection([
                'section_key' => 'gifts',
                'title' => 'Tanda Kasih',
                'is_enabled' => true,
                'sort_order' => 7,
                'content_json' => ['body' => 'Kehadiran dan doa restu Anda sudah cukup bagi kami. Apabila ingin menyampaikan tanda kasih, dapat melalui rekening berikut.'],
            ]),
            new InvitationSection([
                'section_key' => 'rsvp',
                'title' => 'Konfirmasi & Ucapan',
                'is_enabled' => true,
                'sort_order' => 8,
                'content_json' => ['heading' => 'Ucapan & Doa'],
            ]),
            new InvitationSection([
                'section_key' => 'closing',
                'title' => 'Penutup',
                'is_enabled' => true,
                'sort_order' => 9,
                'content_json' => [
                    'heading' => 'Terima Kasih',
                    'body' => 'Merupakan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir dan memberikan doa restu.',
                ],
            ]),
        ]);

        $events = new Collection([
            new InvitationEvent([
                'name' => 'Akad Nikah',
                'event_date' => $targetDate,
                'start_time' => '08:30:00',
                'end_time' => '10:00:00',
                'venue_name' => 'Pendopo Ciumbuleuit',
                'venue_address' => 'Jl. Ciumbuleuit No. 42, Cidadap, Bandung',
                'map_url' => 'https://maps.google.com/?q=-6.8794123,107.6048912',
                'latitude' => -6.8794123,
                'longitude' => 107.6048912,
            ]),
            new InvitationEvent([
                'name' => 'Resepsi',
                'event_date' => $targetDate,
                'start_time' => '11:00:00',
                'end_time' => '14:00:00',
                'venue_name' => 'Pendopo Ciumbuleuit',
                'venue_address' => 'Jl. Ciumbuleuit No. 42, Cidadap, Bandung',
                'map_url' => 'https://maps.google.com/?q=-6.8794123,107.6048912',
                'latitude' => null,
                'longitude' => null,
            ]),
        ]);

        $galleries = new Collection([
            new InvitationGallery(['image_path' => $theme->preview_image_path ?? 'images/demo/wedding-crimson.jpg', 'caption' => 'Raka & Naya']),
            new InvitationGallery(['image_path' => 'images/demo/wedding-krem.jpg', 'caption' => 'Momen Bersama']),
            new InvitationGallery(['image_path' => 'images/demo/wedding-zaitun.jpg', 'caption' => 'Lokasi Acara']),
        ]);

        $gifts = new Collection([
            new InvitationGift(['type' => 'bank', 'provider_name' => 'Bank BCA', 'account_number' => '7310294812', 'account_holder' => 'Raka Pratama']),
            new InvitationGift(['type' => 'ewallet', 'provider_name' => 'GoPay', 'account_number' => '081234567890', 'account_holder' => 'Naya Putri']),
        ]);

        $w1 = new Wish(['sender_name' => 'Budi Santoso', 'message' => 'Selamat menempuh hidup baru Raka dan Naya, semoga lancar sampai hari acara.', 'created_at' => now()->subHours(3)]);
        $w1->setRelation('reactions', new Collection());
        $w2 = new Wish(['sender_name' => 'Siti Rahma', 'message' => 'Semoga menjadi keluarga yang sakinah, mawaddah, warahmah. InsyaAllah hadir.', 'created_at' => now()->subHours(7)]);
        $w2->setRelation('reactions', new Collection());

        $invitation->setRelation('sections', $sections);
        $invitation->setRelation('events', $events);
        $invitation->setRelation('galleries', $galleries);
        $invitation->setRelation('gifts', $gifts);
        $invitation->setRelation('wishes', new Collection([$w1, $w2]));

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
        if ($invitation->custom_music_path !== null) {
            $audioUrl = asset('storage/'.$invitation->custom_music_path);
        } elseif ($invitation->musicTrack !== null && $invitation->musicTrack->is_active) {
            $audioUrl = asset('storage/'.$invitation->musicTrack->file_path);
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

        return view('public.invitation', [
            'siteName' => $this->settings->requireString('site_name'),
            'invitation' => $invitation,
            'guest' => $guest,
            'guestName' => $guestName,
            'coverUrl' => $coverUrl,
            'coverVideoUrl' => $coverVideoUrl,
            'audioUrl' => $audioUrl,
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
            'mapToneClass' => ThemeTemplateCatalog::mapToneClass($theme?->map_style_variant ?? 'warm'),
            'allowedEmojis' => WishReactionService::ALLOWED_EMOJIS,
            'reactionCountsByWish' => $reactionCountsByWish,
            'activeEmojisByWish' => $activeEmojisByWish,
        ]);
    }
}
