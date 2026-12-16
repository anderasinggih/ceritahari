<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\EventType;
use App\Models\Invitation;
use App\Models\MusicTrack;
use App\Models\Theme;
use App\Services\Invitations\DemoContentFactory;
use App\Services\Invitations\InvitationService;
use App\Services\Invitations\QuotaGuardService;
use App\Services\Invitations\SlugGuard;
use App\Services\Media\ImageOptimizerService;
use App\Services\Media\YouTubeAudioParser;
use App\Services\Settings\SettingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use InvalidArgumentException;
use RuntimeException;

class InvitationController extends Controller
{
    public function __construct(
        private readonly SettingService $settings,
        private readonly InvitationService $invitationService,
        private readonly QuotaGuardService $quotaGuard,
        private readonly ImageOptimizerService $images,
    ) {
    }

    public function create(): View
    {
        return view('customer.invitations.create', [
            'siteName' => $this->settings->requireString('site_name'),
            'eventTypes' => EventType::query()->where('is_active', true)->orderBy('sort_order')->get(),
            'themes' => Theme::query()->with('eventType')->where('is_active', true)->orderBy('sort_order')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge(['slug' => Str::slug((string) $request->input('slug'))]);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'slug' => ['required', 'string', 'min:3', 'max:120', 'alpha_dash', 'unique:invitations,slug'],
            'event_type_id' => ['required', 'integer', Rule::exists('event_types', 'id')->where('is_active', true)],
            'theme_id' => ['required', 'integer', Rule::exists('themes', 'id')->where('is_active', true)],
            'event_date' => ['nullable', 'date'],
        ]);

        try {
            $invitation = $this->invitationService->createDraft($request->user(), $validated);
        } catch (InvalidArgumentException $e) {
            return back()->withErrors(['slug' => $e->getMessage()])->withInput();
        }

        return redirect()
            ->route('customer.invitations.edit', $invitation)
            ->with('status', 'Draft undangan berhasil dibuat. Lengkapi blok acara lalu pratinjau sebelum publikasi.');
    }

    public function edit(Request $request, Invitation $invitation): View
    {
        $this->authorizeOwnership($request, $invitation);

        $invitation->load(['eventType', 'theme', 'package', 'musicTrack', 'sections', 'events', 'galleries', 'gifts']);

        return view('customer.invitations.edit', [
            'siteName' => $this->settings->requireString('site_name'),
            'invitation' => $invitation,
            'isCoupleEvent' => DemoContentFactory::isCoupleEvent($invitation->eventType),
            'youtubeStartParts' => YouTubeAudioParser::splitSeconds((int) ($invitation->youtube_music_start_seconds ?? 0)),
            'themes' => Theme::query()->where('is_active', true)->orderBy('sort_order')->get(),
            'musicTracks' => MusicTrack::query()->where('is_active', true)->orderBy('sort_order')->get(),
        ]);
    }

    public function update(Request $request, Invitation $invitation): RedirectResponse
    {
        $this->authorizeOwnership($request, $invitation);

        $request->merge(['slug' => Str::slug((string) $request->input('slug'))]);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'slug' => ['required', 'string', 'min:3', 'max:120', 'alpha_dash', Rule::unique('invitations', 'slug')->ignore($invitation->id)],
            'theme_id' => ['required', 'integer', Rule::exists('themes', 'id')->where('is_active', true)],
            'event_date' => ['nullable', 'date'],
            'music_track_id' => ['nullable', 'integer', Rule::exists('music_tracks', 'id')->where('is_active', true)],
            'cover_image' => ['nullable', 'image', 'max:4096'],
            'cover_video' => ['nullable', 'file', 'mimes:mp4,webm', 'max:20480'],
            'custom_music' => ['nullable', 'file', 'mimes:mp3,wav,ogg,m4a', 'max:10240'],
            'youtube_music_url' => ['nullable', 'string', 'max:255'],
            'youtube_start_minutes' => ['nullable', 'integer', 'min:0', 'max:600'],
            'youtube_start_seconds' => ['nullable', 'integer', 'min:0', 'max:59'],
        ]);

        if (SlugGuard::isReserved($validated['slug'])) {
            return back()->withErrors(['slug' => 'Alamat link tidak tersedia. Pilih nama lain.'])->withInput();
        }

        $theme = Theme::query()->findOrFail($validated['theme_id']);
        if ($invitation->package !== null) {
            try {
                $this->quotaGuard->ensureThemeAllowedForPackage($theme, $invitation->package);
            } catch (RuntimeException $e) {
                return back()->withErrors(['theme_id' => $e->getMessage()])->withInput();
            }
        }

        $coverPath = $invitation->cover_image_path;
        if ($request->hasFile('cover_image')) {
            if ($coverPath !== null) {
                Storage::disk('public')->delete($coverPath);
            }
            $coverPath = $this->images->storeCompressed($request->file('cover_image'), "invitations/{$invitation->id}/cover", 1400, 82);
        }

        $coverVideoPath = $invitation->cover_video_path;
        if ($request->boolean('remove_cover_video') && $coverVideoPath !== null) {
            Storage::disk('public')->delete($coverVideoPath);
            $coverVideoPath = null;
        }
        if ($request->hasFile('cover_video')) {
            try {
                $this->quotaGuard->ensureCanUploadCoverVideo($invitation);
            } catch (RuntimeException $e) {
                return back()->withErrors(['cover_video' => $e->getMessage()])->withInput();
            }
            if ($coverVideoPath !== null) {
                Storage::disk('public')->delete($coverVideoPath);
            }
            $coverVideoPath = $request->file('cover_video')->store("invitations/{$invitation->id}/video", 'public');
        }

        $customMusicPath = $invitation->custom_music_path;
        if ($request->boolean('remove_custom_music') && $customMusicPath !== null) {
            Storage::disk('public')->delete($customMusicPath);
            $customMusicPath = null;
        }
        if ($request->hasFile('custom_music')) {
            if ($invitation->package !== null && ! $invitation->package->allow_custom_music) {
                return back()->withErrors(['custom_music' => "Musik custom tidak tersedia pada paket {$invitation->package->name}."])->withInput();
            }
            if ($customMusicPath !== null) {
                Storage::disk('public')->delete($customMusicPath);
            }
            $customMusicPath = $request->file('custom_music')->store("invitations/{$invitation->id}/music", 'public');
        }

        $youtubeUrl = trim((string) ($validated['youtube_music_url'] ?? ''));
        $youtubeStartSeconds = YouTubeAudioParser::toStartSeconds(
            (int) ($validated['youtube_start_minutes'] ?? 0),
            (int) ($validated['youtube_start_seconds'] ?? 0),
        );

        if ($youtubeUrl !== '') {
            if ($invitation->package !== null && ! $invitation->package->allow_youtube_music) {
                return back()->withErrors(['youtube_music_url' => "Musik YouTube belum tersedia di paket {$invitation->package->name}."])->withInput();
            }
            try {
                YouTubeAudioParser::extractVideoId($youtubeUrl);
            } catch (InvalidArgumentException $e) {
                return back()->withErrors(['youtube_music_url' => $e->getMessage()])->withInput();
            }
        } else {
            $youtubeUrl = null;
            $youtubeStartSeconds = 0;
        }

        $invitation->update([
            'title' => trim($validated['title']),
            'slug' => $validated['slug'],
            'theme_id' => $theme->id,
            'event_date' => $validated['event_date'] ?? null,
            'music_track_id' => ! empty($validated['music_track_id']) ? (int) $validated['music_track_id'] : null,
            'cover_image_path' => $coverPath,
            'cover_video_path' => $coverVideoPath,
            'custom_music_path' => $customMusicPath,
            'youtube_music_url' => $youtubeUrl,
            'youtube_music_start_seconds' => $youtubeStartSeconds,
        ]);

        return back()->with('status', 'Pengaturan dasar undangan berhasil disimpan.');
    }

    public function updateSections(Request $request, Invitation $invitation): RedirectResponse
    {
        $this->authorizeOwnership($request, $invitation);

        $validated = $request->validate([
            'sections' => ['required', 'array'],
            'sections.*.is_enabled' => ['nullable', 'boolean'],
            'sections.*.title' => ['required', 'string', 'max:140'],
            'sections.*.sort_order' => ['required', 'integer', 'min:1', 'max:99'],
            'sections.*.heading' => ['nullable', 'string', 'max:200'],
            'sections.*.subheading' => ['nullable', 'string', 'max:255'],
            'sections.*.body' => ['nullable', 'string', 'max:2000'],
            'sections.*.primary_name' => ['nullable', 'string', 'max:140'],
            'sections.*.primary_detail' => ['nullable', 'string', 'max:255'],
            'sections.*.secondary_name' => ['nullable', 'string', 'max:140'],
            'sections.*.secondary_detail' => ['nullable', 'string', 'max:255'],
        ]);

        $this->invitationService->syncSections($invitation->load('sections'), $validated['sections']);

        return back()->with('status', 'Susunan dan isi blok berhasil disimpan.');
    }

    public function saveInline(Request $request, Invitation $invitation): JsonResponse
    {
        $this->authorizeOwnership($request, $invitation);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'theme_id' => ['required', 'integer', Rule::exists('themes', 'id')->where('is_active', true)],
            'event_date' => ['nullable', 'date'],
            'music_track_id' => ['nullable', 'integer', Rule::exists('music_tracks', 'id')->where('is_active', true)],
            'sections' => ['required', 'array'],
            'sections.*.is_enabled' => ['nullable', 'boolean'],
            'sections.*.title' => ['required', 'string', 'max:140'],
            'sections.*.sort_order' => ['required', 'integer', 'min:1', 'max:99'],
            'sections.*.heading' => ['nullable', 'string', 'max:200'],
            'sections.*.subheading' => ['nullable', 'string', 'max:255'],
            'sections.*.body' => ['nullable', 'string', 'max:2000'],
            'sections.*.primary_name' => ['nullable', 'string', 'max:140'],
            'sections.*.primary_detail' => ['nullable', 'string', 'max:255'],
            'sections.*.secondary_name' => ['nullable', 'string', 'max:140'],
            'sections.*.secondary_detail' => ['nullable', 'string', 'max:255'],
        ]);

        $theme = Theme::query()->findOrFail($validated['theme_id']);
        if ($invitation->package !== null) {
            try {
                $this->quotaGuard->ensureThemeAllowedForPackage($theme, $invitation->package);
            } catch (RuntimeException $e) {
                return response()->json(['message' => $e->getMessage()], 422);
            }
        }

        $invitation->update([
            'title' => trim($validated['title']),
            'theme_id' => $theme->id,
            'event_date' => $validated['event_date'] ?? null,
            'music_track_id' => ! empty($validated['music_track_id']) ? (int) $validated['music_track_id'] : null,
        ]);

        $this->invitationService->syncSections($invitation->load('sections'), $validated['sections']);

        return response()->json([
            'saved' => true,
            'message' => 'Perubahan kanvas tersimpan.',
            'saved_at' => now()->format('H:i:s'),
        ]);
    }

    public function destroy(Request $request, Invitation $invitation): RedirectResponse
    {
        $this->authorizeOwnership($request, $invitation);

        if ($invitation->orders()->exists()) {
            return back()->with('error', 'Undangan yang sudah memiliki riwayat order tidak dapat dihapus.');
        }

        Storage::disk('public')->deleteDirectory("invitations/{$invitation->id}");
        $invitation->delete();

        return redirect()->route('customer.dashboard')->with('status', 'Draft undangan berhasil dihapus.');
    }

    private function authorizeOwnership(Request $request, Invitation $invitation): void
    {
        if ($invitation->user_id !== $request->user()->id) {
            abort(403, 'Anda tidak memiliki akses ke undangan ini.');
        }
    }
}
