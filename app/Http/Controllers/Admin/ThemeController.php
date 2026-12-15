<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EventType;
use App\Models\Theme;
use App\Services\Activity\ActivityLogService;
use App\Services\Settings\SettingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ThemeController extends Controller
{
    private const STYLE_TOKENS = [
        'theme-editorial-ivory' => 'Krem Klasik (Linen & Coklat Kopi)',
        'theme-monochrome-ink' => 'Coklat Espresso (Pasir & Kayu Gelap)',
        'theme-botanical-sage' => 'Zaitun Hangat (Krem & Zaitun)',
    ];

    public function __construct(
        private readonly SettingService $settings,
        private readonly ActivityLogService $activityLog,
    ) {
    }

    public function index(): View
    {
        return view('admin.themes.index', [
            'siteName' => $this->settings->requireString('site_name'),
            'themes' => Theme::query()->with('eventType')->orderBy('sort_order')->orderBy('id')->get(),
            'eventTypes' => EventType::query()->orderBy('sort_order')->get(),
            'styleTokens' => self::STYLE_TOKENS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateTheme($request);
        $theme = Theme::query()->create($data);

        $this->activityLog->record(
            actorUserId: $request->user()->id,
            module: 'themes',
            action: 'create_theme',
            entityType: 'theme',
            entityId: (string) $theme->id,
            summary: "Menambahkan tema {$theme->name}",
        );

        return redirect()->route('admin.themes.index')->with('status', "Tema {$theme->name} berhasil ditambahkan.");
    }

    public function update(Request $request, Theme $theme): RedirectResponse
    {
        $data = $this->validateTheme($request, $theme->id);
        $theme->update($data);

        $this->activityLog->record(
            actorUserId: $request->user()->id,
            module: 'themes',
            action: 'update_theme',
            entityType: 'theme',
            entityId: (string) $theme->id,
            summary: "Memperbarui tema {$theme->name}",
        );

        return redirect()->route('admin.themes.index')->with('status', "Tema {$theme->name} berhasil diperbarui.");
    }

    public function destroy(Request $request, Theme $theme): RedirectResponse
    {
        if ($theme->invitations()->exists()) {
            return back()->with('error', 'Tema yang sudah dipakai undangan tidak bisa dihapus.');
        }

        $name = $theme->name;
        $id = (string) $theme->id;
        $theme->delete();

        $this->activityLog->record(
            actorUserId: $request->user()->id,
            module: 'themes',
            action: 'delete_theme',
            entityType: 'theme',
            entityId: $id,
            summary: "Menghapus tema {$name}",
        );

        return redirect()->route('admin.themes.index')->with('status', "Tema {$name} berhasil dihapus.");
    }

    private function validateTheme(Request $request, ?int $ignoreId = null): array
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:48', 'alpha_dash', Rule::unique('themes', 'code')->ignore($ignoreId)],
            'name' => ['required', 'string', 'max:120'],
            'event_type_id' => ['nullable', 'integer', 'exists:event_types,id'],
            'style_token' => ['required', Rule::in(array_keys(self::STYLE_TOKENS))],
            'tier_level' => ['required', 'in:basic,plus,exclusive'],
            'sort_order' => ['required', 'integer', 'min:0'],
        ]);

        return [
            'code' => strtolower($validated['code']),
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name'].'-'.$validated['code']),
            'event_type_id' => $validated['event_type_id'] ?: null,
            'style_token' => $validated['style_token'],
            'tier_level' => $validated['tier_level'],
            'is_active' => $request->boolean('is_active'),
            'sort_order' => (int) $validated['sort_order'],
        ];
    }
}
