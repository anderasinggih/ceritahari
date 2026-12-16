<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Package;
use App\Services\Activity\ActivityLogService;
use App\Services\Settings\SettingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PackageController extends Controller
{
    public function __construct(
        private readonly SettingService $settings,
        private readonly ActivityLogService $activityLog,
    ) {
    }

    public function index(): View
    {
        return view('admin.packages.index', [
            'siteName' => $this->settings->requireString('site_name'),
            'packages' => Package::query()->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatePackage($request);
        $package = Package::query()->create($data);

        $this->activityLog->record(
            actorUserId: $request->user()->id,
            module: 'packages',
            action: 'create_package',
            entityType: 'package',
            entityId: (string) $package->id,
            summary: "Menambahkan paket {$package->name} ({$package->code})",
            changes: $data,
        );

        return redirect()->route('admin.packages.index')->with('status', "Paket {$package->name} berhasil ditambahkan.");
    }

    public function edit(Package $package): View
    {
        return view('admin.packages.edit', [
            'siteName' => $this->settings->requireString('site_name'),
            'package' => $package,
        ]);
    }

    public function update(Request $request, Package $package): RedirectResponse
    {
        $data = $this->validatePackage($request, $package->id);
        $before = $package->only(array_keys($data));
        $package->update($data);

        $this->activityLog->record(
            actorUserId: $request->user()->id,
            module: 'packages',
            action: 'update_package',
            entityType: 'package',
            entityId: (string) $package->id,
            summary: "Memperbarui paket {$package->name}",
            changes: ['before' => $before, 'after' => $data],
        );

        return redirect()->route('admin.packages.index')->with('status', "Paket {$package->name} berhasil diperbarui.");
    }

    public function destroy(Request $request, Package $package): RedirectResponse
    {
        if ($package->orders()->exists() || $package->invitations()->exists()) {
            return back()->with('error', 'Paket yang sudah dipakai order atau undangan tidak bisa dihapus. Nonaktifkan saja statusnya.');
        }

        $name = $package->name;
        $id = (string) $package->id;
        $package->delete();

        $this->activityLog->record(
            actorUserId: $request->user()->id,
            module: 'packages',
            action: 'delete_package',
            entityType: 'package',
            entityId: $id,
            summary: "Menghapus paket {$name}",
        );

        return redirect()->route('admin.packages.index')->with('status', "Paket {$name} berhasil dihapus.");
    }

    private function validatePackage(Request $request, ?int $ignoreId = null): array
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:48', 'alpha_dash', Rule::unique('packages', 'code')->ignore($ignoreId)],
            'name' => ['required', 'string', 'max:120'],
            'tagline' => ['required', 'string', 'max:200'],
            'price' => ['required', 'integer', 'min:1000'],
            'active_days' => ['nullable', 'integer', 'min:1'],
            'max_guests' => ['nullable', 'integer', 'min:1'],
            'max_gallery_photos' => ['required', 'integer', 'min:0', 'max:200'],
            'allowed_theme_tiers' => ['required', 'array', 'min:1'],
            'allowed_theme_tiers.*' => ['in:basic,plus,exclusive'],
            'sort_order' => ['required', 'integer', 'min:0'],
        ]);

        return [
            'code' => strtolower($validated['code']),
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name'].'-'.$validated['code']),
            'tagline' => $validated['tagline'],
            'price' => (int) $validated['price'],
            'active_days' => $validated['active_days'] !== null && $validated['active_days'] !== '' ? (int) $validated['active_days'] : null,
            'max_guests' => $validated['max_guests'] !== null && $validated['max_guests'] !== '' ? (int) $validated['max_guests'] : null,
            'max_gallery_photos' => (int) $validated['max_gallery_photos'],
            'allow_custom_music' => $request->boolean('allow_custom_music'),
            'allow_youtube_music' => $request->boolean('allow_youtube_music'),
            'allow_cover_video' => $request->boolean('allow_cover_video'),
            'allow_rsvp' => $request->boolean('allow_rsvp'),
            'allow_digital_gift' => $request->boolean('allow_digital_gift'),
            'allow_qr_checkin' => $request->boolean('allow_qr_checkin'),
            'remove_branding' => $request->boolean('remove_branding'),
            'allowed_theme_tiers_json' => array_values(array_unique($validated['allowed_theme_tiers'])),
            'is_featured' => $request->boolean('is_featured'),
            'is_active' => $request->boolean('is_active'),
            'sort_order' => (int) $validated['sort_order'],
        ];
    }
}
