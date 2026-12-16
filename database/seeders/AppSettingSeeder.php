<?php

namespace Database\Seeders;

use App\Models\AppSetting;
use Illuminate\Database\Seeder;

class AppSettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            [
                'setting_key' => 'site_name',
                'setting_group' => 'branding',
                'label' => 'Nama Brand',
                'value' => 'Cerita Hari Ini',
                'value_type' => 'string',
            ],
            [
                'setting_key' => 'site_tagline',
                'setting_group' => 'branding',
                'label' => 'Tagline Singkat',
                'value' => 'Kabar bahagia untuk orang-orang tersayang.',
                'value_type' => 'string',
            ],
            [
                'setting_key' => 'hero_eyebrow',
                'setting_group' => 'landing',
                'label' => 'Label Singkat Hero',
                'value' => 'Cerita Hari Ini',
                'value_type' => 'string',
            ],
            [
                'setting_key' => 'hero_headline',
                'setting_group' => 'landing',
                'label' => 'Judul Utama Hero',
                'value' => 'Bagikan kabar bahagiamu ke orang-orang tersayang.',
                'value_type' => 'string',
            ],
            [
                'setting_key' => 'hero_subheadline',
                'setting_group' => 'landing',
                'label' => 'Subjudul Hero',
                'value' => 'Pilih tema yang sesuai acaramu, tulis nama tiap tamu, lalu kirim satu tautan lewat WhatsApp. Jadwal, arah lokasi, dan ucapan hadir tersusun rapi di satu halaman.',
                'value_type' => 'text',
            ],
            [
                'setting_key' => 'cta_primary_label',
                'setting_group' => 'landing',
                'label' => 'Teks Tombol Utama',
                'value' => 'Buat Gratis',
                'value_type' => 'string',
            ],
            [
                'setting_key' => 'cta_secondary_label',
                'setting_group' => 'landing',
                'label' => 'Teks Tombol Sekunder',
                'value' => 'Lihat Tema',
                'value_type' => 'string',
            ],
            [
                'setting_key' => 'footer_note',
                'setting_group' => 'branding',
                'label' => 'Catatan Footer',
                'value' => 'Untuk hari pernikahan, ulang tahun, aqiqah, dan kumpul keluarga.',
                'value_type' => 'string',
            ],
            [
                'setting_key' => 'admin_whatsapp',
                'setting_group' => 'contact',
                'label' => 'Nomor WhatsApp Admin',
                'value' => '081200000001',
                'value_type' => 'string',
            ],
            [
                'setting_key' => 'support_email',
                'setting_group' => 'contact',
                'label' => 'Email Bantuan',
                'value' => 'halo@ceritahari.id',
                'value_type' => 'string',
            ],
            [
                'setting_key' => 'order_expiry_hours',
                'setting_group' => 'checkout',
                'label' => 'Batas Waktu Pembayaran (Jam)',
                'value' => '24',
                'value_type' => 'integer',
            ],
            [
                'setting_key' => 'qris_unique_code_enabled',
                'setting_group' => 'checkout',
                'label' => 'Aktifkan Kode Unik QRIS',
                'value' => '1',
                'value_type' => 'boolean',
            ],
            [
                'setting_key' => 'qris_unique_code_min',
                'setting_group' => 'checkout',
                'label' => 'Kode Unik Minimal',
                'value' => '11',
                'value_type' => 'integer',
            ],
            [
                'setting_key' => 'qris_unique_code_max',
                'setting_group' => 'checkout',
                'label' => 'Kode Unik Maksimal',
                'value' => '299',
                'value_type' => 'integer',
            ],
            [
                'setting_key' => 'wa_share_template',
                'setting_group' => 'invitation',
                'label' => 'Template Pesan Kirim WhatsApp Tamu',
                'value' => "Halo {guest_name},\n\nKami mengundang Anda untuk hadir di acara {event_title}.\n\nDetail jadwal dan konfirmasi kehadiran dapat dibuka melalui tautan berikut:\n{invitation_url}\n\nTerima kasih.",
                'value_type' => 'text',
            ],
            [
                'setting_key' => 'landing_music_enabled',
                'setting_group' => 'landing',
                'label' => 'Aktifkan Musik Latar Halaman Utama',
                'value' => '0',
                'value_type' => 'boolean',
            ],
            [
                'setting_key' => 'landing_music_track_id',
                'setting_group' => 'landing',
                'label' => 'Pilih Musik Latar Halaman Utama (Koleksi Admin)',
                'value' => '',
                'value_type' => 'string',
            ],
            [
                'setting_key' => 'landing_youtube_url',
                'setting_group' => 'landing',
                'label' => 'Atau Link YouTube Musik Halaman Utama (Audio Saja)',
                'value' => '',
                'value_type' => 'string',
            ],
            [
                'setting_key' => 'landing_youtube_start_seconds',
                'setting_group' => 'landing',
                'label' => 'Mulai Musik YouTube Halaman Utama di Detik ke',
                'value' => '0',
                'value_type' => 'integer',
            ],
        ];

        foreach ($settings as $item) {
            AppSetting::query()->updateOrCreate(
                ['setting_key' => $item['setting_key']],
                $item,
            );
        }
    }
}
