<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Qris\QrisSettingsService;
use App\Services\Settings\SettingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use InvalidArgumentException;

class QrisSettingController extends Controller
{
    public function __construct(
        private readonly SettingService $settings,
        private readonly QrisSettingsService $qrisSettings,
    ) {
    }

    public function edit(): View
    {
        $qrisInfo = null;
        $qrisError = null;
        try {
            $qrisInfo = $this->qrisSettings->getInfo();
        } catch (\Throwable $e) {
            $qrisError = $e->getMessage();
        }

        return view('admin.qris.edit', [
            'siteName' => $this->settings->requireString('site_name'),
            'qrisInfo' => $qrisInfo,
            'qrisError' => $qrisError,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'qris_static_payload' => ['required', 'string', 'min:30'],
        ]);

        try {
            $info = $this->qrisSettings->save($validated['qris_static_payload'], $request->user()->id);
        } catch (InvalidArgumentException $e) {
            return back()->withErrors(['qris_static_payload' => $e->getMessage()])->withInput();
        }

        return redirect()
            ->route('admin.qris.edit')
            ->with('status', "QRIS Statis untuk merchant {$info['merchant_name']} ({$info['merchant_city']}) berhasil disimpan.");
    }

    public function destroy(Request $request): RedirectResponse
    {
        $this->qrisSettings->delete($request->user()->id);

        return redirect()->route('admin.qris.edit')->with('status', 'Payload QRIS Statis berhasil dihapus.');
    }
}
