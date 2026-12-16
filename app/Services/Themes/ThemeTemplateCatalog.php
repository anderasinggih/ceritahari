<?php

namespace App\Services\Themes;

class ThemeTemplateCatalog
{
    public static function styleTokens(): array
    {
        return [
            'theme-crimson-ribbon' => 'Merah Pita (Putih & Burgundy)',
            'theme-editorial-ivory' => 'Krem Klasik (Putih & Coklat Kopi)',
            'theme-botanical-sage' => 'Zaitun Taman (Putih & Hijau Zaitun)',
            'theme-porcelain-navy' => 'Biru Porselen (Putih & Biru Navy)',
            'theme-terracotta-dusk' => 'Terakota Senja (Krem & Bata Hangat)',
            'theme-dusty-rose' => 'Mawar Debu (Putih & Mawar Lembut)',
            'theme-emerald-silk' => 'Zamrud Malam (Hijau Zamrud & Emas)',
            'theme-monochrome-ink' => 'Coklat Espresso (Espresso & Krem)',
        ];
    }

    public static function ribbonVariants(): array
    {
        return [
            'none' => 'Tanpa Pita',
            'bow_top' => 'Pita Simpul Atas',
            'bookmark' => 'Pita Pembatas Vertikal',
            'wax_seal' => 'Segel Lilin & Pita',
            'corner_satin' => 'Pita Sudut Satin',
        ];
    }

    public static function coverLayouts(): array
    {
        return [
            'full_bleed' => 'Foto Penuh (Full Screen)',
            'arch_frame' => 'Bingkai Lengkung (Arch)',
            'editorial_card' => 'Kartu Editorial Bersih',
        ];
    }

    public static function cardElevations(): array
    {
        return [
            'soft' => 'Shadow Lembut',
            'deep' => 'Shadow Berbobot',
            'flat_hairline' => 'Garis Tipis Minimalis',
        ];
    }

    public static function animationVariants(): array
    {
        return [
            'fade_up' => 'Muncul Halus ke Atas',
            'gentle_scale' => 'Zoom Halus',
            'slide_soft' => 'Geser Lembut',
        ];
    }

    public static function mapStyleVariants(): array
    {
        return [
            'crimson' => 'Peta Aksen Merah Pita',
            'warm' => 'Peta Hangat Sepia',
            'olive' => 'Peta Hijau Zaitun',
            'navy' => 'Peta Biru Klasik',
            'rose' => 'Peta Mawar Lembut',
            'dark' => 'Peta Gelap Elegan',
        ];
    }

    public static function elevationClass(string $variant): string
    {
        return match ($variant) {
            'deep' => 'inv-elev-deep',
            'flat_hairline' => 'inv-elev-flat',
            default => 'inv-elev-soft',
        };
    }

    public static function animationClass(string $variant): string
    {
        return match ($variant) {
            'gentle_scale' => 'anim-scale',
            'slide_soft' => 'anim-slide',
            default => 'anim-fade-up',
        };
    }

    public static function mapToneClass(string $variant): string
    {
        return match ($variant) {
            'crimson' => 'map-tone-crimson',
            'olive' => 'map-tone-olive',
            'navy' => 'map-tone-navy',
            'rose' => 'map-tone-rose',
            'dark' => 'map-tone-dark',
            default => 'map-tone-warm',
        };
    }
}
