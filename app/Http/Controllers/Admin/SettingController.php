<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AppSetting;
use App\Models\MusicTrack;
use App\Services\Media\YouTubeAudioParser;
use App\Services\Settings\SettingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use InvalidArgumentException;

class SettingController extends Controller
{
    public function __construct(
        private readonly SettingService $settings,
    ) {
    }

    public function edit(): View
    {
        $grouped = AppSetting::query()
            ->where('setting_key', '!=', 'qris_static_payload')
            ->orderBy('setting_group')
            ->orderBy('id')
            ->get()
            ->groupBy('setting_group');

        return view('admin.settings.edit', [
            'siteName' => $this->settings->requireString('site_name'),
            'groupedSettings' => $grouped,
            'musicTracks' => MusicTrack::query()->where('is_active', true)->orderBy('sort_order')->get(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $allSettings = AppSetting::query()
            ->where('setting_key', '!=', 'qris_static_payload')
            ->get();

        $values = $request->input('settings', []);

        foreach ($allSettings as $setting) {
            $key = $setting->setting_key;
            if ($setting->value_type === 'boolean') {
                $newValue = isset($values[$key]) && in_array((string) $values[$key], ['1', 'true', 'on'], true) ? '1' : '0';
            } elseif (in_array($key, ['landing_music_track_id', 'landing_youtube_url'], true)) {
                $raw = trim((string) ($values[$key] ?? ''));
                if ($key === 'landing_youtube_url' && $raw !== '') {
                    try {
                        YouTubeAudioParser::extractVideoId($raw);
                    } catch (InvalidArgumentException $e) {
                        return back()->withErrors([$key => $e->getMessage()])->withInput();
                    }
                }
                if ($key === 'landing_music_track_id' && $raw !== '' && ! MusicTrack::query()->whereKey($raw)->exists()) {
                    return back()->withErrors([$key => 'Musik latar yang dipilih tidak ditemukan.'])->withInput();
                }
                $newValue = $raw;
            } else {
                $raw = trim((string) ($values[$key] ?? ''));
                if ($raw === '') {
                    return back()->withErrors([$key => "Pengaturan {$setting->label} wajib diisi."])->withInput();
                }
                if ($setting->value_type === 'integer' && ! preg_match('/^[0-9]+$/', $raw)) {
                    return back()->withErrors([$key => "Pengaturan {$setting->label} harus berupa angka bulat."])->withInput();
                }
                if ($key === 'admin_whatsapp' && ! preg_match('/^08[0-9]{8,13}$/', $raw)) {
                    return back()->withErrors([$key => 'Nomor WhatsApp admin harus berformat 08... (10-15 digit).'])->withInput();
                }
                $newValue = $raw;
            }

            if ($newValue !== $setting->value) {
                $this->settings->upsert(
                    key: $setting->setting_key,
                    group: $setting->setting_group,
                    label: $setting->label,
                    value: $newValue,
                    valueType: $setting->value_type,
                    actorUserId: $request->user()->id,
                );
            }
        }

        return redirect()->route('admin.settings.edit')->with('status', 'Pengaturan situs berhasil disimpan.');
    }
}
