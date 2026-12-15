<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MusicTrack;
use App\Services\Activity\ActivityLogService;
use App\Services\Settings\SettingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class MusicTrackController extends Controller
{
    public function __construct(
        private readonly SettingService $settings,
        private readonly ActivityLogService $activityLog,
    ) {
    }

    public function index(): View
    {
        return view('admin.music-tracks.index', [
            'siteName' => $this->settings->requireString('site_name'),
            'tracks' => MusicTrack::query()->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:140'],
            'artist' => ['required', 'string', 'max:120'],
            'category' => ['required', 'string', 'max:60'],
            'audio_file' => ['required', 'file', 'mimes:mp3,wav,ogg,m4a', 'max:10240'],
            'sort_order' => ['required', 'integer', 'min:0'],
        ]);

        $path = $request->file('audio_file')->store('music', 'public');

        $track = MusicTrack::query()->create([
            'title' => $validated['title'],
            'artist' => $validated['artist'],
            'category' => $validated['category'],
            'file_path' => $path,
            'duration_seconds' => 0,
            'is_active' => $request->boolean('is_active', true),
            'sort_order' => (int) $validated['sort_order'],
        ]);

        $this->activityLog->record(
            actorUserId: $request->user()->id,
            module: 'music',
            action: 'create_track',
            entityType: 'music_track',
            entityId: (string) $track->id,
            summary: "Menambahkan musik latar {$track->title}",
        );

        return redirect()->route('admin.music-tracks.index')->with('status', "Musik {$track->title} berhasil ditambahkan.");
    }

    public function toggle(Request $request, MusicTrack $musicTrack): RedirectResponse
    {
        $musicTrack->update(['is_active' => ! $musicTrack->is_active]);

        $this->activityLog->record(
            actorUserId: $request->user()->id,
            module: 'music',
            action: 'toggle_track',
            entityType: 'music_track',
            entityId: (string) $musicTrack->id,
            summary: "Mengubah status aktif musik {$musicTrack->title}",
        );

        return redirect()->route('admin.music-tracks.index')->with('status', 'Status musik berhasil diperbarui.');
    }

    public function destroy(Request $request, MusicTrack $musicTrack): RedirectResponse
    {
        $title = $musicTrack->title;
        $id = (string) $musicTrack->id;
        Storage::disk('public')->delete($musicTrack->file_path);
        $musicTrack->delete();

        $this->activityLog->record(
            actorUserId: $request->user()->id,
            module: 'music',
            action: 'delete_track',
            entityType: 'music_track',
            entityId: $id,
            summary: "Menghapus musik {$title}",
        );

        return redirect()->route('admin.music-tracks.index')->with('status', "Musik {$title} berhasil dihapus.");
    }
}
