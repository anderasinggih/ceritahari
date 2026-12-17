<?php

namespace App\Services\Settings;

class SiteFooterService
{
    private const SOCIAL_PLATFORMS = [
        'instagram' => ['label' => 'Instagram', 'base' => 'https://instagram.com/'],
        'tiktok' => ['label' => 'TikTok', 'base' => 'https://www.tiktok.com/@'],
        'facebook' => ['label' => 'Facebook', 'base' => 'https://facebook.com/'],
        'youtube' => ['label' => 'YouTube', 'base' => 'https://youtube.com/@'],
        'x' => ['label' => 'X', 'base' => 'https://x.com/'],
    ];

    public function __construct(
        private readonly SettingService $settings,
    ) {
    }

    public function build(): array
    {
        $siteName = $this->settings->requireString('site_name');

        return [
            'siteName' => $siteName,
            'about' => $this->settings->optionalString('footer_note'),
            'menuLinks' => $this->parseMenuLinks($this->settings->optionalString('footer_menu_links')),
            'contacts' => $this->buildContacts(),
            'socials' => $this->buildSocials(),
            'address' => $this->settings->optionalString('office_address'),
            'hours' => $this->settings->optionalString('office_hours'),
            'mapsUrl' => $this->settings->optionalString('office_maps_url'),
            'copyright' => strtr(
                $this->settings->optionalString('footer_copyright') ?? '',
                ['{year}' => now()->format('Y'), '{site_name}' => $siteName],
            ),
        ];
    }

    public function parseMenuLinks(?string $raw): array
    {
        if ($raw === null) {
            return [];
        }

        $links = [];
        foreach (preg_split('/\r\n|\r|\n/', $raw) as $line) {
            $line = trim($line);
            if ($line === '' || ! str_contains($line, '|')) {
                continue;
            }
            [$label, $href] = array_map('trim', explode('|', $line, 2));
            if ($label === '' || $href === '') {
                continue;
            }
            $links[] = ['label' => $label, 'href' => $href];
        }

        return $links;
    }

    public static function isValidMenuLine(string $line): bool
    {
        if (! str_contains($line, '|')) {
            return false;
        }
        [$label, $href] = array_map('trim', explode('|', $line, 2));

        return $label !== '' && preg_match('#^(/|\#|https?://|mailto:|tel:)#', $href) === 1;
    }

    private function buildContacts(): array
    {
        $contacts = [];

        $whatsapp = $this->settings->optionalString('admin_whatsapp');
        if ($whatsapp !== null) {
            $digits = preg_replace('/[^0-9]/', '', $whatsapp);
            $intl = str_starts_with($digits, '0') ? '62'.substr($digits, 1) : $digits;
            $message = $this->settings->optionalString('contact_whatsapp_message');
            $href = 'https://wa.me/'.$intl.($message !== null ? '?text='.rawurlencode($message) : '');
            $contacts[] = ['type' => 'whatsapp', 'label' => 'Chat WhatsApp', 'value' => $whatsapp, 'href' => $href, 'external' => true];
        }

        $email = $this->settings->optionalString('support_email');
        if ($email !== null) {
            $contacts[] = ['type' => 'email', 'label' => 'Email', 'value' => $email, 'href' => 'mailto:'.$email, 'external' => false];
        }

        $phone = $this->settings->optionalString('contact_phone');
        if ($phone !== null) {
            $contacts[] = ['type' => 'phone', 'label' => 'Telepon', 'value' => $phone, 'href' => 'tel:'.preg_replace('/[^0-9+]/', '', $phone), 'external' => false];
        }

        return $contacts;
    }

    private function buildSocials(): array
    {
        $socials = [];
        foreach (self::SOCIAL_PLATFORMS as $key => $platform) {
            $value = $this->settings->optionalString('social_'.$key);
            if ($value === null) {
                continue;
            }
            $href = preg_match('#^https?://#i', $value) === 1
                ? $value
                : $platform['base'].ltrim($value, '@/');
            $socials[] = ['key' => $key, 'label' => $platform['label'], 'href' => $href];
        }

        return $socials;
    }
}
