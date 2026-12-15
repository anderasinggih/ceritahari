<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Package;
use App\Models\Promo;
use App\Services\Activity\ActivityLogService;
use App\Services\Settings\SettingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PromoController extends Controller
{
    public function __construct(
        private readonly SettingService $settings,
        private readonly ActivityLogService $activityLog,
    ) {
    }

    public function index(): View
    {
        return view('admin.promos.index', [
            'siteName' => $this->settings->requireString('site_name'),
            'promos' => Promo::query()->with('packages')->latest()->get(),
            'packages' => Package::query()->orderBy('sort_order')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        [$data, $packageIds] = $this->validatePromo($request);
        $promo = Promo::query()->create($data);
        $promo->packages()->sync($packageIds);

        $this->activityLog->record(
            actorUserId: $request->user()->id,
            module: 'promos',
            action: 'create_promo',
            entityType: 'promo',
            entityId: (string) $promo->id,
            summary: "Menambahkan promo {$promo->code}",
            changes: $data,
        );

        return redirect()->route('admin.promos.index')->with('status', "Promo {$promo->code} berhasil ditambahkan.");
    }

    public function edit(Promo $promo): View
    {
        return view('admin.promos.edit', [
            'siteName' => $this->settings->requireString('site_name'),
            'promo' => $promo->load('packages'),
            'packages' => Package::query()->orderBy('sort_order')->get(),
        ]);
    }

    public function update(Request $request, Promo $promo): RedirectResponse
    {
        [$data, $packageIds] = $this->validatePromo($request, $promo->id);
        $promo->update($data);
        $promo->packages()->sync($packageIds);

        $this->activityLog->record(
            actorUserId: $request->user()->id,
            module: 'promos',
            action: 'update_promo',
            entityType: 'promo',
            entityId: (string) $promo->id,
            summary: "Memperbarui promo {$promo->code}",
            changes: $data,
        );

        return redirect()->route('admin.promos.index')->with('status', "Promo {$promo->code} berhasil diperbarui.");
    }

    public function destroy(Request $request, Promo $promo): RedirectResponse
    {
        if ($promo->orders()->exists()) {
            return back()->with('error', 'Promo yang sudah dipakai order tidak bisa dihapus. Nonaktifkan saja statusnya.');
        }

        $code = $promo->code;
        $id = (string) $promo->id;
        $promo->delete();

        $this->activityLog->record(
            actorUserId: $request->user()->id,
            module: 'promos',
            action: 'delete_promo',
            entityType: 'promo',
            entityId: $id,
            summary: "Menghapus promo {$code}",
        );

        return redirect()->route('admin.promos.index')->with('status', "Promo {$code} berhasil dihapus.");
    }

    private function validatePromo(Request $request, ?int $ignoreId = null): array
    {
        $request->merge(['code' => strtoupper(trim((string) $request->input('code')))]);

        $validated = $request->validate([
            'code' => ['required', 'string', 'max:48', 'alpha_num', Rule::unique('promos', 'code')->ignore($ignoreId)],
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:255'],
            'discount_type' => ['required', 'in:percent,fixed'],
            'discount_value' => ['required', 'integer', 'min:1'],
            'max_discount_amount' => ['nullable', 'integer', 'min:1'],
            'min_order_amount' => ['required', 'integer', 'min:0'],
            'usage_limit' => ['nullable', 'integer', 'min:1'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
            'package_ids' => ['nullable', 'array'],
            'package_ids.*' => ['integer', 'exists:packages,id'],
        ]);

        if ($validated['discount_type'] === 'percent' && (int) $validated['discount_value'] > 100) {
            abort(422, 'Diskon persen maksimal 100%.');
        }

        return [
            [
                'code' => $validated['code'],
                'name' => $validated['name'],
                'description' => $validated['description'] ?? null,
                'discount_type' => $validated['discount_type'],
                'discount_value' => (int) $validated['discount_value'],
                'max_discount_amount' => $validated['max_discount_amount'] ?: null,
                'min_order_amount' => (int) $validated['min_order_amount'],
                'usage_limit' => $validated['usage_limit'] ?: null,
                'starts_at' => $validated['starts_at'] ?: null,
                'ends_at' => $validated['ends_at'] ?: null,
                'is_active' => $request->boolean('is_active'),
            ],
            $validated['package_ids'] ?? [],
        ];
    }
}
