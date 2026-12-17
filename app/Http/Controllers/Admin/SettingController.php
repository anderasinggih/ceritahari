<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AppSetting;
use App\Models\MusicTrack;
use App\Services\Media\YouTubeAudioParser;
use App\Services\Settings\SiteFooterService;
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

    private const OPTIONAL_KEYS = [
        'contact_phone',
        'contact_whatsapp_message',
        'office_hours',
        'office_maps_url',
    ];

    private const GROUP_LABELS = [
        'branding' => 'Brand',
        'landing' => 'Halaman Depan',
        'contact' => 'Kontak',
        'footer' => 'Footer',
        'social' => 'Media Sosial',
        'checkout' => 'Pembayaran',
        'invitation' => 'Undangan',
    ];

    private const GROUP_ORDER = ['branding', 'landing', 'contact', 'footer', 'social', 'checkout', 'invitation'];

    private const HINTS = [
        'admin_whatsapp' => 'Tombol WhatsApp di footer akan membuka chat ke nomor ini. Format 08...',
        'contact_whatsapp_message' => 'Teks yang sudah terisi saat pengunjung membuka chat WhatsApp.',
        'footer_menu_links' => 'Satu tautan per baris, format: Nama | alamat. Contoh: Tema | /#tema',
        'footer_copyright' => 'Gunakan {year} untuk tahun otomatis dan {site_name} untuk nama brand.',
        'social_instagram' => 'Isi username atau link lengkap. Kosongkan jika tidak dipakai.',
        'social_tiktok' => 'Isi username atau link lengkap. Kosongkan jika tidak dipakai.',
        'social_facebook' => 'Isi nama halaman atau link lengkap. Kosongkan jika tidak dipakai.',
        'social_youtube' => 'Isi nama channel atau link lengkap. Kosongkan jika tidak dipakai.',
        'social_x' => 'Isi username atau link lengkap. Kosongkan jika tidak dipakai.',
        'office_maps_url' => 'Tempel link Google Maps agar muncul tombol Lihat di peta.',
    ];

    private function isOptional(string $key): bool
    {
        return str_starts_with($key, 'social_') || in_array($key, self::OPTIONAL_KEYS, true);
    }

    public function edit(): View
    {
        $grouped = AppSetting::query()
            ->where('setting_key', '!=', 'qris_static_payload')
            ->orderBy('id')
            ->get()
            ->groupBy('setting_group')
            ->sortBy(fn ($items, $group) => ($pos = array_search($group, self::GROUP_ORDER, true)) === false ? 99 : $pos);

        return view('admin.settings.edit', [
            'siteName' => $this->settings->requireString('site_name'),
            'groupedSettings' => $grouped,
            'groupLabels' => self::GROUP_LABELS,
            'hints' => self::HINTS,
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
                if ($raw === '' && ! $this->isOptional($key)) {
                    return back()->withErrors([$key => "Pengaturan {$setting->label} wajib diisi."])->withInput();
                }
                if ($key === 'footer_menu_links') {
                    foreach (preg_split('/\r\n|\r|\n/', $raw) as $line) {
                        $line = trim($line);
                        if ($line !== '' && ! SiteFooterService::isValidMenuLine($line)) {
                            return back()->withErrors([$key => "Baris menu footer \"{$line}\" tidak valid. Pakai format: Nama | /alamat atau Nama | https://..."])->withInput();
                        }
                    }
                }
                if ($key === 'office_maps_url' && $raw !== '' && ! preg_match('#^https?://#i', $raw)) {
                    return back()->withErrors([$key => 'Link peta kantor harus diawali http:// atau https://.'])->withInput();
                }
                if ($key === 'support_email' && ! filter_var($raw, FILTER_VALIDATE_EMAIL)) {
                    return back()->withErrors([$key => 'Email bantuan tidak valid.'])->withInput();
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
