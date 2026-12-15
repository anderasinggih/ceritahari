<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EventType;
use App\Services\Activity\ActivityLogService;
use App\Services\Settings\SettingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class EventTypeController extends Controller
{
    private const AVAILABLE_SECTIONS = [
        'cover' => 'Sampul',
        'hosts' => 'Mempelai / Tuan Rumah',
        'quote' => 'Kutipan / Doa',
        'events' => 'Jadwal & Lokasi Acara',
        'story' => 'Cerita Singkat',
        'gallery' => 'Galeri Foto',
        'gifts' => 'Amplop Digital / Kado',
        'rsvp' => 'RSVP & Buku Ucapan',
        'closing' => 'Penutup',
    ];

    public function __construct(
        private readonly SettingService $settings,
        private readonly ActivityLogService $activityLog,
    ) {
    }

    public function index(): View
    {
        return view('admin.event-types.index', [
            'siteName' => $this->settings->requireString('site_name'),
            'eventTypes' => EventType::query()->orderBy('sort_order')->orderBy('id')->get(),
            'availableSections' => self::AVAILABLE_SECTIONS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateEventType($request);
        $eventType = EventType::query()->create($data);

        $this->activityLog->record(
            actorUserId: $request->user()->id,
            module: 'event_types',
            action: 'create_event_type',
            entityType: 'event_type',
            entityId: (string) $eventType->id,
            summary: "Menambahkan jenis acara {$eventType->name}",
        );

        return redirect()->route('admin.event-types.index')->with('status', "Jenis acara {$eventType->name} berhasil ditambahkan.");
    }

    public function update(Request $request, EventType $eventType): RedirectResponse
    {
        $data = $this->validateEventType($request, $eventType->id);
        $eventType->update($data);

        $this->activityLog->record(
            actorUserId: $request->user()->id,
            module: 'event_types',
            action: 'update_event_type',
            entityType: 'event_type',
            entityId: (string) $eventType->id,
            summary: "Memperbarui jenis acara {$eventType->name}",
        );

        return redirect()->route('admin.event-types.index')->with('status', "Jenis acara {$eventType->name} berhasil diperbarui.");
    }

    public function destroy(Request $request, EventType $eventType): RedirectResponse
    {
        if ($eventType->invitations()->exists()) {
            return back()->with('error', 'Jenis acara yang sudah dipakai undangan tidak bisa dihapus.');
        }

        $name = $eventType->name;
        $id = (string) $eventType->id;
        $eventType->delete();

        $this->activityLog->record(
            actorUserId: $request->user()->id,
            module: 'event_types',
            action: 'delete_event_type',
            entityType: 'event_type',
            entityId: $id,
            summary: "Menghapus jenis acara {$name}",
        );

        return redirect()->route('admin.event-types.index')->with('status', "Jenis acara {$name} berhasil dihapus.");
    }

    private function validateEventType(Request $request, ?int $ignoreId = null): array
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:48', 'alpha_dash', Rule::unique('event_types', 'code')->ignore($ignoreId)],
            'name' => ['required', 'string', 'max:120'],
            'description' => ['required', 'string', 'max:255'],
            'sections' => ['required', 'array', 'min:1'],
            'sections.*' => [Rule::in(array_keys(self::AVAILABLE_SECTIONS))],
            'sort_order' => ['required', 'integer', 'min:0'],
        ]);

        $defaultSections = [];
        foreach (array_values(array_unique($validated['sections'])) as $key) {
            $defaultSections[] = [
                'key' => $key,
                'title' => self::AVAILABLE_SECTIONS[$key],
                'enabled' => true,
            ];
        }

        return [
            'code' => strtolower($validated['code']),
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name'].'-'.$validated['code']),
            'description' => $validated['description'],
            'default_sections_json' => $defaultSections,
            'is_active' => $request->boolean('is_active'),
            'sort_order' => (int) $validated['sort_order'],
        ];
    }
}
