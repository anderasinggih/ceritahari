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
                'value' => 'Cerita Hari',
                'value_type' => 'string',
            ],
            [
                'setting_key' => 'site_tagline',
                'setting_group' => 'branding',
                'label' => 'Tagline Singkat',
                'value' => 'Undangan digital rapi untuk pernikahan dan acara penting.',
                'value_type' => 'string',
            ],
            [
                'setting_key' => 'hero_eyebrow',
                'setting_group' => 'landing',
                'label' => 'Label Atas Hero',
                'value' => 'Platform Undangan Online Modular',
                'value_type' => 'string',
            ],
            [
                'setting_key' => 'hero_headline',
                'setting_group' => 'landing',
                'label' => 'Judul Utama Hero',
                'value' => 'Buat undangan digital yang rapi, cepat dibuka, dan siap dibagikan.',
                'value_type' => 'string',
            ],
            [
                'setting_key' => 'hero_subheadline',
                'setting_group' => 'landing',
                'label' => 'Subjudul Hero',
                'value' => 'Susun bagian acara sesuai kebutuhan, kelola daftar tamu beserta RSVP, lalu aktifkan saat semua detail sudah pas.',
                'value_type' => 'text',
            ],
            [
                'setting_key' => 'cta_primary_label',
                'setting_group' => 'landing',
                'label' => 'Teks Tombol Utama',
                'value' => 'Buat Draft Gratis',
                'value_type' => 'string',
            ],
            [
                'setting_key' => 'cta_secondary_label',
                'setting_group' => 'landing',
                'label' => 'Teks Tombol Sekunder',
                'value' => 'Lihat Paket',
                'value_type' => 'string',
            ],
            [
                'setting_key' => 'footer_note',
                'setting_group' => 'branding',
                'label' => 'Catatan Footer',
                'value' => 'Undangan digital sederhana untuk pernikahan, ulang tahun, aqiqah, dan acara keluarga.',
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
        ];

        foreach ($settings as $item) {
            AppSetting::query()->updateOrCreate(
                ['setting_key' => $item['setting_key']],
                $item,
            );
        }
    }
}
