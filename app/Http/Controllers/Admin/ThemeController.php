<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EventType;
use App\Models\Theme;
use App\Services\Activity\ActivityLogService;
use App\Services\Media\ImageOptimizerService;
use App\Services\Settings\SettingService;
use App\Services\Themes\ThemeTemplateCatalog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ThemeController extends Controller
{
    public function __construct(
        private readonly SettingService $settings,
        private readonly ActivityLogService $activityLog,
        private readonly ImageOptimizerService $images,
    ) {
    }

    public function index(): View
    {
        return view('admin.themes.index', [
            'siteName' => $this->settings->requireString('site_name'),
            'themes' => Theme::query()->with('eventType')->orderBy('sort_order')->orderBy('id')->get(),
            'styleTokens' => ThemeTemplateCatalog::styleTokens(),
            'layoutStyles' => ThemeTemplateCatalog::layoutStyles(),
            'openingVariants' => ThemeTemplateCatalog::openingVariants(),
            'overlayVariants' => ThemeTemplateCatalog::overlayVariants(),
            'slideBgModes' => ThemeTemplateCatalog::slideBgModes(),
            'ribbonVariants' => ThemeTemplateCatalog::ribbonVariants(),
        ]);
    }

    public function create(): View
    {
        return view('admin.themes.builder', [
            'siteName' => $this->settings->requireString('site_name'),
            'theme' => new Theme([
                'style_token' => 'theme-crimson-ribbon',
                'layout_style' => 'editorial',
                'opening_variant' => 'envelope',
                'overlay_variant' => 'satin_ribbon',
                'slide_bg_mode' => 'photo_alternate',
                'ribbon_variant' => 'bow_top',
                'cover_layout' => 'full_bleed',
                'card_elevation' => 'deep',
                'animation_variant' => 'fade_up',
                'map_style_variant' => 'crimson',
                'tier_level' => 'basic',
                'is_active' => true,
                'sort_order' => Theme::query()->count() + 1,
            ]),
            'isEditing' => false,
            'eventTypes' => EventType::query()->orderBy('sort_order')->get(),
            'styleTokens' => ThemeTemplateCatalog::styleTokens(),
            'layoutStyles' => ThemeTemplateCatalog::layoutStyles(),
            'openingVariants' => ThemeTemplateCatalog::openingVariants(),
            'overlayVariants' => ThemeTemplateCatalog::overlayVariants(),
            'slideBgModes' => ThemeTemplateCatalog::slideBgModes(),
            'ribbonVariants' => ThemeTemplateCatalog::ribbonVariants(),
            'coverLayouts' => ThemeTemplateCatalog::coverLayouts(),
            'cardElevations' => ThemeTemplateCatalog::cardElevations(),
            'animationVariants' => ThemeTemplateCatalog::animationVariants(),
            'mapStyleVariants' => ThemeTemplateCatalog::mapStyleVariants(),
        ]);
    }

    public function edit(Theme $theme): View
    {
        return view('admin.themes.builder', [
            'siteName' => $this->settings->requireString('site_name'),
            'theme' => $theme,
            'isEditing' => true,
            'eventTypes' => EventType::query()->orderBy('sort_order')->get(),
            'styleTokens' => ThemeTemplateCatalog::styleTokens(),
            'layoutStyles' => ThemeTemplateCatalog::layoutStyles(),
            'openingVariants' => ThemeTemplateCatalog::openingVariants(),
            'overlayVariants' => ThemeTemplateCatalog::overlayVariants(),
            'slideBgModes' => ThemeTemplateCatalog::slideBgModes(),
            'ribbonVariants' => ThemeTemplateCatalog::ribbonVariants(),
            'coverLayouts' => ThemeTemplateCatalog::coverLayouts(),
            'cardElevations' => ThemeTemplateCatalog::cardElevations(),
            'animationVariants' => ThemeTemplateCatalog::animationVariants(),
            'mapStyleVariants' => ThemeTemplateCatalog::mapStyleVariants(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateTheme($request);
        if ($request->hasFile('preview_image')) {
            $data['preview_image_path'] = $this->images->storeCompressed($request->file('preview_image'), 'themes', 1400, 82);
        }

        $theme = Theme::query()->create($data);

        $this->activityLog->record(
            actorUserId: $request->user()->id,
            module: 'themes',
            action: 'create_theme',
            entityType: 'theme',
            entityId: (string) $theme->id,
            summary: "Membuat template tema {$theme->name}",
            changes: $data,
        );

        return redirect()->route('admin.themes.index')->with('status', "Template tema {$theme->name} berhasil dibuat.");
    }

    public function update(Request $request, Theme $theme): RedirectResponse
    {
        $data = $this->validateTheme($request, $theme->id);
        if ($request->hasFile('preview_image')) {
            if ($theme->preview_image_path !== null && ! str_starts_with($theme->preview_image_path, 'images/')) {
                Storage::disk('public')->delete($theme->preview_image_path);
            }
            $data['preview_image_path'] = $this->images->storeCompressed($request->file('preview_image'), 'themes', 1400, 82);
        }

        $theme->update($data);

        $this->activityLog->record(
            actorUserId: $request->user()->id,
            module: 'themes',
            action: 'update_theme',
            entityType: 'theme',
            entityId: (string) $theme->id,
            summary: "Memperbarui template tema {$theme->name}",
            changes: $data,
        );

        return redirect()->route('admin.themes.index')->with('status', "Template tema {$theme->name} berhasil diperbarui.");
    }

    public function destroy(Request $request, Theme $theme): RedirectResponse
    {
        if ($theme->invitations()->exists()) {
            return back()->with('error', 'Tema yang sudah dipakai undangan tidak bisa dihapus. Nonaktifkan saja statusnya.');
        }

        $name = $theme->name;
        $id = (string) $theme->id;
        if ($theme->preview_image_path !== null && ! str_starts_with($theme->preview_image_path, 'images/')) {
            Storage::disk('public')->delete($theme->preview_image_path);
        }
        $theme->delete();

        $this->activityLog->record(
            actorUserId: $request->user()->id,
            module: 'themes',
            action: 'delete_theme',
            entityType: 'theme',
            entityId: $id,
            summary: "Menghapus template tema {$name}",
        );

        return redirect()->route('admin.themes.index')->with('status', "Template tema {$name} berhasil dihapus.");
    }

    private function validateTheme(Request $request, ?int $ignoreId = null): array
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:48', 'alpha_dash', Rule::unique('themes', 'code')->ignore($ignoreId)],
            'name' => ['required', 'string', 'max:120'],
            'event_type_id' => ['nullable', 'integer', 'exists:event_types,id'],
            'style_token' => ['required', Rule::in(array_keys(ThemeTemplateCatalog::styleTokens()))],
            'layout_style' => ['nullable', Rule::in(array_keys(ThemeTemplateCatalog::layoutStyles()))],
            'opening_variant' => ['nullable', Rule::in(array_keys(ThemeTemplateCatalog::openingVariants()))],
            'overlay_variant' => ['nullable', Rule::in(array_keys(ThemeTemplateCatalog::overlayVariants()))],
            'slide_bg_mode' => ['nullable', Rule::in(array_keys(ThemeTemplateCatalog::slideBgModes()))],
            'ribbon_variant' => ['required', Rule::in(array_keys(ThemeTemplateCatalog::ribbonVariants()))],
            'cover_layout' => ['required', Rule::in(array_keys(ThemeTemplateCatalog::coverLayouts()))],
            'card_elevation' => ['required', Rule::in(array_keys(ThemeTemplateCatalog::cardElevations()))],
            'animation_variant' => ['required', Rule::in(array_keys(ThemeTemplateCatalog::animationVariants()))],
            'map_style_variant' => ['required', Rule::in(array_keys(ThemeTemplateCatalog::mapStyleVariants()))],
            'tier_level' => ['required', 'in:basic,plus,exclusive'],
            'sort_order' => ['required', 'integer', 'min:0'],
            'preview_image' => ['nullable', 'image', 'max:4096'],
        ]);

        return [
            'code' => strtolower($validated['code']),
            'name' => trim($validated['name']),
            'slug' => Str::slug($validated['name']),
            'event_type_id' => ! empty($validated['event_type_id']) ? (int) $validated['event_type_id'] : null,
            'style_token' => $validated['style_token'],
            'layout_style' => $validated['layout_style'] ?? 'editorial',
            'opening_variant' => $validated['opening_variant'] ?? 'envelope',
            'overlay_variant' => $validated['overlay_variant'] ?? 'none',
            'slide_bg_mode' => $validated['slide_bg_mode'] ?? 'photo_alternate',
            'ribbon_variant' => $validated['ribbon_variant'],
            'cover_layout' => $validated['cover_layout'],
            'card_elevation' => $validated['card_elevation'],
            'animation_variant' => $validated['animation_variant'],
            'map_style_variant' => $validated['map_style_variant'],
            'tier_level' => $validated['tier_level'],
            'is_active' => $request->boolean('is_active'),
            'sort_order' => (int) $validated['sort_order'],
        ];
    }
}
