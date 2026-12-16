<?php

namespace Database\Seeders;

use App\Models\EventType;
use App\Models\Package;
use App\Models\Promo;
use App\Models\Theme;
use Illuminate\Database\Seeder;

class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        $eventTypes = [
            [
                'code' => 'wedding',
                'name' => 'Pernikahan',
                'slug' => 'pernikahan',
                'description' => 'Akad, resepsi, galeri foto, rekening amplop, dan RSVP tamu.',
                'default_sections_json' => [
                    ['key' => 'cover', 'title' => 'Sampul', 'enabled' => true],
                    ['key' => 'hosts', 'title' => 'Mempelai', 'enabled' => true],
                    ['key' => 'quote', 'title' => 'Kutipan', 'enabled' => true],
                    ['key' => 'events', 'title' => 'Jadwal Acara', 'enabled' => true],
                    ['key' => 'story', 'title' => 'Cerita Singkat', 'enabled' => true],
                    ['key' => 'gallery', 'title' => 'Galeri Foto', 'enabled' => true],
                    ['key' => 'gifts', 'title' => 'Tanda Kasih', 'enabled' => true],
                    ['key' => 'rsvp', 'title' => 'Konfirmasi & Ucapan', 'enabled' => true],
                    ['key' => 'closing', 'title' => 'Penutup', 'enabled' => true],
                ],
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'code' => 'birthday',
                'name' => 'Ulang Tahun',
                'slug' => 'ulang-tahun',
                'description' => 'Acara ulang tahun anak maupun dewasa lengkap dengan peta lokasi dan RSVP.',
                'default_sections_json' => [
                    ['key' => 'cover', 'title' => 'Sampul', 'enabled' => true],
                    ['key' => 'hosts', 'title' => 'Tuan Rumah', 'enabled' => true],
                    ['key' => 'events', 'title' => 'Waktu & Lokasi', 'enabled' => true],
                    ['key' => 'gallery', 'title' => 'Galeri Foto', 'enabled' => true],
                    ['key' => 'rsvp', 'title' => 'Konfirmasi Kehadiran', 'enabled' => true],
                    ['key' => 'closing', 'title' => 'Penutup', 'enabled' => true],
                ],
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'code' => 'aqiqah',
                'name' => 'Aqiqah & Khitanan',
                'slug' => 'aqiqah-khitanan',
                'description' => 'Tasyakuran aqiqah atau khitanan keluarga yang ringkas dan jelas.',
                'default_sections_json' => [
                    ['key' => 'cover', 'title' => 'Sampul', 'enabled' => true],
                    ['key' => 'hosts', 'title' => 'Keluarga', 'enabled' => true],
                    ['key' => 'quote', 'title' => 'Doa', 'enabled' => true],
                    ['key' => 'events', 'title' => 'Jadwal Acara', 'enabled' => true],
                    ['key' => 'rsvp', 'title' => 'Konfirmasi & Doa', 'enabled' => true],
                    ['key' => 'closing', 'title' => 'Penutup', 'enabled' => true],
                ],
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'code' => 'general',
                'name' => 'Acara Umum',
                'slug' => 'acara-umum',
                'description' => 'Syukuran, reuni, gathering komunitas, atau acara kantor.',
                'default_sections_json' => [
                    ['key' => 'cover', 'title' => 'Sampul', 'enabled' => true],
                    ['key' => 'hosts', 'title' => 'Penyelenggara', 'enabled' => true],
                    ['key' => 'events', 'title' => 'Agenda & Lokasi', 'enabled' => true],
                    ['key' => 'rsvp', 'title' => 'Konfirmasi Kehadiran', 'enabled' => true],
                    ['key' => 'closing', 'title' => 'Penutup', 'enabled' => true],
                ],
                'is_active' => true,
                'sort_order' => 4,
            ],
        ];

        $eventTypeMap = [];
        foreach ($eventTypes as $item) {
            $eventType = EventType::query()->updateOrCreate(
                ['code' => $item['code']],
                $item,
            );
            $eventTypeMap[$eventType->code] = $eventType;
        }

        $themes = [
            [
                'code' => 'crimson-ribbon',
                'name' => 'Pita Merah',
                'slug' => 'pita-merah',
                'event_type_id' => $eventTypeMap['wedding']->id,
                'preview_image_path' => 'images/demo/wedding-crimson.jpg',
                'style_token' => 'theme-crimson-ribbon',
                'ribbon_variant' => 'bow_top',
                'cover_layout' => 'arch_frame',
                'card_elevation' => 'deep',
                'animation_variant' => 'fade_up',
                'map_style_variant' => 'crimson',
                'tier_level' => 'basic',
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'code' => 'editorial-ivory',
                'name' => 'Krem Klasik',
                'slug' => 'krem-klasik',
                'event_type_id' => null,
                'preview_image_path' => 'images/demo/wedding-krem.jpg',
                'style_token' => 'theme-editorial-ivory',
                'ribbon_variant' => 'bookmark',
                'cover_layout' => 'full_bleed',
                'card_elevation' => 'soft',
                'animation_variant' => 'fade_up',
                'map_style_variant' => 'warm',
                'tier_level' => 'basic',
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'code' => 'botanical-sage',
                'name' => 'Zaitun Taman',
                'slug' => 'zaitun-taman',
                'event_type_id' => $eventTypeMap['wedding']->id,
                'preview_image_path' => 'images/demo/wedding-zaitun.jpg',
                'style_token' => 'theme-botanical-sage',
                'ribbon_variant' => 'wax_seal',
                'cover_layout' => 'full_bleed',
                'card_elevation' => 'soft',
                'animation_variant' => 'gentle_scale',
                'map_style_variant' => 'olive',
                'tier_level' => 'basic',
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'code' => 'porcelain-navy',
                'name' => 'Biru Porselen',
                'slug' => 'biru-porselen',
                'event_type_id' => null,
                'preview_image_path' => 'images/demo/wedding-navy.jpg',
                'style_token' => 'theme-porcelain-navy',
                'ribbon_variant' => 'corner_satin',
                'cover_layout' => 'editorial_card',
                'card_elevation' => 'deep',
                'animation_variant' => 'slide_soft',
                'map_style_variant' => 'navy',
                'tier_level' => 'plus',
                'is_active' => true,
                'sort_order' => 4,
            ],
            [
                'code' => 'terracotta-dusk',
                'name' => 'Terakota Senja',
                'slug' => 'terakota-senja',
                'event_type_id' => null,
                'preview_image_path' => 'images/demo/wedding-terracotta.jpg',
                'style_token' => 'theme-terracotta-dusk',
                'ribbon_variant' => 'wax_seal',
                'cover_layout' => 'arch_frame',
                'card_elevation' => 'deep',
                'animation_variant' => 'fade_up',
                'map_style_variant' => 'warm',
                'tier_level' => 'plus',
                'is_active' => true,
                'sort_order' => 5,
            ],
            [
                'code' => 'dusty-rose',
                'name' => 'Mawar Debu',
                'slug' => 'mawar-debu',
                'event_type_id' => $eventTypeMap['birthday']->id,
                'preview_image_path' => 'images/demo/wedding-rose.jpg',
                'style_token' => 'theme-dusty-rose',
                'ribbon_variant' => 'bow_top',
                'cover_layout' => 'editorial_card',
                'card_elevation' => 'soft',
                'animation_variant' => 'gentle_scale',
                'map_style_variant' => 'rose',
                'tier_level' => 'plus',
                'is_active' => true,
                'sort_order' => 6,
            ],
            [
                'code' => 'emerald-silk',
                'name' => 'Zamrud Malam',
                'slug' => 'zamrud-malam',
                'event_type_id' => $eventTypeMap['wedding']->id,
                'preview_image_path' => 'images/demo/wedding-emerald.jpg',
                'style_token' => 'theme-emerald-silk',
                'ribbon_variant' => 'bookmark',
                'cover_layout' => 'full_bleed',
                'card_elevation' => 'deep',
                'animation_variant' => 'slide_soft',
                'map_style_variant' => 'dark',
                'tier_level' => 'exclusive',
                'is_active' => true,
                'sort_order' => 7,
            ],
            [
                'code' => 'monochrome-ink',
                'name' => 'Coklat Espresso',
                'slug' => 'coklat-espresso',
                'event_type_id' => null,
                'preview_image_path' => 'images/demo/wedding-espresso.jpg',
                'style_token' => 'theme-monochrome-ink',
                'ribbon_variant' => 'corner_satin',
                'cover_layout' => 'full_bleed',
                'card_elevation' => 'deep',
                'animation_variant' => 'fade_up',
                'map_style_variant' => 'warm',
                'tier_level' => 'exclusive',
                'is_active' => true,
                'sort_order' => 8,
            ],
        ];

        foreach ($themes as $item) {
            Theme::query()->updateOrCreate(
                ['code' => $item['code']],
                $item,
            );
        }

        $packages = [
            [
                'code' => 'dasar',
                'name' => 'Dasar',
                'slug' => 'dasar',
                'tagline' => 'Cocok untuk acara kecil sampai 100 tamu.',
                'price' => 49000,
                'active_days' => 90,
                'max_guests' => 100,
                'max_gallery_photos' => 6,
                'allow_custom_music' => false,
                'allow_rsvp' => true,
                'allow_digital_gift' => true,
                'allow_qr_checkin' => false,
                'remove_branding' => false,
                'allowed_theme_tiers_json' => ['basic'],
                'is_featured' => false,
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'code' => 'lengkap',
                'name' => 'Lengkap',
                'slug' => 'lengkap',
                'tagline' => 'Pas untuk resepsi dengan galeri foto dan musik sendiri.',
                'price' => 99000,
                'active_days' => 180,
                'max_guests' => 500,
                'max_gallery_photos' => 15,
                'allow_custom_music' => true,
                'allow_rsvp' => true,
                'allow_digital_gift' => true,
                'allow_qr_checkin' => false,
                'remove_branding' => true,
                'allowed_theme_tiers_json' => ['basic', 'plus'],
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'code' => 'prioritas',
                'name' => 'Prioritas',
                'slug' => 'prioritas',
                'tagline' => 'Semua tema terbuka, tamu tanpa batas, dan check-in QR.',
                'price' => 169000,
                'active_days' => null,
                'max_guests' => null,
                'max_gallery_photos' => 30,
                'allow_custom_music' => true,
                'allow_rsvp' => true,
                'allow_digital_gift' => true,
                'allow_qr_checkin' => true,
                'remove_branding' => true,
                'allowed_theme_tiers_json' => ['basic', 'plus', 'exclusive'],
                'is_featured' => false,
                'is_active' => true,
                'sort_order' => 3,
            ],
        ];

        foreach ($packages as $item) {
            Package::query()->updateOrCreate(
                ['code' => $item['code']],
                $item,
            );
        }

        Promo::query()->updateOrCreate(
            ['code' => 'LAUNCH20'],
            [
                'name' => 'Diskon Pembukaan',
                'description' => 'Potongan 20% untuk semua paket.',
                'discount_type' => 'percent',
                'discount_value' => 20,
                'max_discount_amount' => 40000,
                'min_order_amount' => 49000,
                'usage_limit' => 200,
                'starts_at' => now()->subDay(),
                'ends_at' => now()->addMonths(3),
                'is_active' => true,
            ],
        );
    }
}
