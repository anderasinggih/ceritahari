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
                'description' => 'Undangan akad, resepsi, galeri foto, amplop digital, dan konfirmasi kehadiran tamu.',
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
                'description' => 'Undangan perayaan ulang tahun anak maupun dewasa lengkap dengan lokasi dan RSVP.',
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
                'description' => 'Undangan tasyakuran aqiqah atau khitanan keluarga yang ringkas dan jelas.',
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
                'description' => 'Undangan untuk syukuran, reuni, gathering komunitas, atau acara kantor.',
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
                'code' => 'editorial-ivory',
                'name' => 'Editorial Ivory',
                'slug' => 'editorial-ivory',
                'event_type_id' => null,
                'preview_image_path' => null,
                'style_token' => 'theme-editorial-ivory',
                'tier_level' => 'basic',
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'code' => 'monochrome-ink',
                'name' => 'Monochrome Ink',
                'slug' => 'monochrome-ink',
                'event_type_id' => null,
                'preview_image_path' => null,
                'style_token' => 'theme-monochrome-ink',
                'tier_level' => 'plus',
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'code' => 'botanical-sage',
                'name' => 'Botanical Sage',
                'slug' => 'botanical-sage',
                'event_type_id' => $eventTypeMap['wedding']->id,
                'preview_image_path' => null,
                'style_token' => 'theme-botanical-sage',
                'tier_level' => 'exclusive',
                'is_active' => true,
                'sort_order' => 3,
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
                'tagline' => 'Untuk acara intim dengan kebutuhan undangan pokok.',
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
                'tagline' => 'Pilihan utama untuk pernikahan dengan tamu dan galeri lebih luas.',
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
                'tagline' => 'Akses seluruh tema, tamu tanpa batas, dan QR check-in di lokasi.',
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
                'name' => 'Potongan Pembukaan',
                'description' => 'Diskon 20% untuk semua paket saat peluncuran.',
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
