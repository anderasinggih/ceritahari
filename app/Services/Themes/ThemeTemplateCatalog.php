<?php

namespace App\Services\Themes;

class ThemeTemplateCatalog
{
    public static function styleTokens(): array
    {
        return [
            'theme-crimson-ribbon' => 'Merah Pita (Putih & Burgundy)',
            'theme-newspaper' => 'Koran Klasik (Kertas Hangat & Tinta Hitam)',
            'theme-boarding' => 'Boarding Pass (Putih Tiket & Navy Merah)',
            'theme-editorial-ivory' => 'Krem Klasik (Putih & Coklat Kopi)',
            'theme-botanical-sage' => 'Zaitun Taman (Putih & Hijau Zaitun)',
            'theme-porcelain-navy' => 'Biru Porselen (Putih & Biru Navy)',
            'theme-terracotta-dusk' => 'Terakota Senja (Krem & Bata Hangat)',
            'theme-dusty-rose' => 'Mawar Debu (Putih & Mawar Lembut)',
            'theme-emerald-silk' => 'Zamrud Malam (Hijau Zamrud & Emas)',
            'theme-monochrome-ink' => 'Coklat Espresso (Espresso & Krem)',
            'theme-nikahflix' => 'Nikahflix Cinema (Gelap & Merah Sinema)',
            'theme-playlist-cinta' => 'Playlist Cinta (Gelap & Hijau Musik)',
            'theme-retro' => 'Retro Kaset (Krem, Jingga & Biru Tua)',
            'theme-bw' => 'Hitam Putih (Putih & Hitam Pekat)',
            'theme-redblack' => 'Merah Hitam (Hitam & Merah Tajam)',
            'theme-rose-garden' => 'Taman Mawar (Putih Blush & Mawar)',
            'theme-forest' => 'Hutan Alam (Hijau Daun & Krem)',
            'theme-ocean' => 'Ombak Laut (Biru Laut & Putih Pasir)',
        ];
    }

    public static function freshLayouts(): array
    {
        return ['retro', 'mono', 'red_black', 'rose_garden', 'forest', 'ocean'];
    }

    public static function specialCoverLayouts(): array
    {
        return array_merge(['newspaper', 'boarding_pass', 'netflix', 'spotify'], self::freshLayouts());
    }

    public static function photoToneClass(string $layoutStyle): string
    {
        return match ($layoutStyle) {
            'mono' => 'photo-tone-mono',
            'retro' => 'photo-tone-retro',
            default => '',
        };
    }

    public static function layoutStyles(): array
    {
        return [
            'editorial' => 'Editorial Elegan',
            'newspaper' => 'Koran Pernikahan (Broadsheet)',
            'boarding_pass' => 'Tiket Boarding Pass',
            'netflix' => 'Konsep Cinema (Ala Netflix)',
            'spotify' => 'Konsep Playlist (Ala Spotify)',
            'tasyakuran' => 'Tasyakuran Aqiqah & Khitanan',
            'party_poster' => 'Poster Ulang Tahun',
            'minimal_event' => 'Agenda Acara Umum',
            'retro' => 'Retro Kaset',
            'mono' => 'Hitam Putih Editorial',
            'red_black' => 'Poster Merah Hitam',
            'rose_garden' => 'Taman Mawar',
            'forest' => 'Hutan Alam',
            'ocean' => 'Ombak Laut',
        ];
    }

    public static function openingVariants(): array
    {
        return [
            'envelope' => 'Amplop Segel Lilin 3D (Scroll)',
            'ribbon_curtain' => 'Tirai Pita Satin Terbuka',
            'petal_veil' => 'Sampul Kelopak Bunga Halus',
            'cinema_intro' => 'Poster Film & Tombol Putar',
            'music_card' => 'Kartu Album & Pemutar Lagu',
        ];
    }

    public static function overlayVariants(): array
    {
        return [
            'none' => 'Tanpa Overlay',
            'satin_ribbon' => 'Pita Satin Mengalir',
            'falling_petals' => 'Kelopak Bunga Jatuh Halus',
            'film_grain' => 'Garis Bingkai Sinema',
            'equalizer' => 'Gelombang Musik Halus',
        ];
    }

    public static function slideBgModes(): array
    {
        return [
            'photo_alternate' => 'Latar Foto Pudar Bergantian',
            'photo_full' => 'Latar Foto Lembut di Semua Slide',
            'editorial_clean' => 'Kertas Editorial Bersih',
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
            'crimson' => 'Peta Merah Cerita Hari (Standar)',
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
            'olive' => 'map-tone-olive',
            'navy' => 'map-tone-navy',
            'rose' => 'map-tone-rose',
            'dark' => 'map-tone-dark',
            'warm' => 'map-tone-warm',
            default => 'map-tone-crimson',
        };
    }

    public static function isDarkStyle(string $styleToken): bool
    {
        return in_array($styleToken, [
            'theme-emerald-silk',
            'theme-monochrome-ink',
            'theme-nikahflix',
            'theme-playlist-cinta',
            'theme-redblack',
        ], true);
    }

    public static function conceptLabel(string $layoutStyle): string
    {
        return match ($layoutStyle) {
            'newspaper' => 'Konsep Koran',
            'boarding_pass' => 'Konsep Boarding Pass',
            'netflix' => 'Konsep Film',
            'spotify' => 'Konsep Musik',
            'tasyakuran' => 'Aqiqah & Khitanan',
            'party_poster' => 'Ulang Tahun',
            'minimal_event' => 'Acara Umum',
            'retro' => 'Konsep Retro',
            'mono' => 'Konsep Hitam Putih',
            'red_black' => 'Konsep Merah Hitam',
            'rose_garden' => 'Konsep Mawar',
            'forest' => 'Konsep Alam',
            'ocean' => 'Konsep Laut',
            default => 'Editorial',
        };
    }
}
