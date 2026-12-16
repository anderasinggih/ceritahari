<?php

namespace App\Services\Invitations;

use App\Models\EventType;
use App\Models\Invitation;
use App\Models\InvitationEvent;
use App\Models\InvitationGallery;
use App\Models\InvitationGift;
use App\Models\InvitationSection;
use App\Models\Theme;
use App\Models\Wish;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class DemoContentFactory
{
    public static function cardPreviewForTheme(Theme $theme): array
    {
        $code = $theme->eventType?->code ?? 'wedding';

        return match ($code) {
            'birthday' => [
                'badge' => 'Ulang Tahun',
                'title' => 'Nadia ke-25',
                'subtitle' => 'Makan Malam & Potong Kue',
            ],
            'aqiqah' => [
                'badge' => 'Aqiqah & Khitanan',
                'title' => 'Muhammad Al-Fatih',
                'subtitle' => 'Tasyakuran & Doa Bersama',
            ],
            'general' => [
                'badge' => 'Acara Umum',
                'title' => 'Silaturahmi Keluarga',
                'subtitle' => 'Agenda & Ramah Tamah',
            ],
            default => [
                'badge' => 'Pernikahan',
                'title' => 'Raka & Naya',
                'subtitle' => 'Akad & Resepsi',
            ],
        };
    }

    public static function isCoupleEvent(?EventType $eventType): bool
    {
        return ($eventType?->code ?? 'wedding') === 'wedding';
    }

    public function buildForTheme(Theme $theme): Invitation
    {
        $eventType = $theme->eventType
            ?? EventType::query()->where('code', 'wedding')->first()
            ?? new EventType(['code' => 'wedding', 'name' => 'Pernikahan']);

        $targetDate = now()->addDays(45)->startOfDay();
        $code = $eventType->code ?? 'wedding';

        return match ($code) {
            'birthday' => $this->buildBirthdayDemo($theme, $eventType, $targetDate),
            'aqiqah' => $this->buildAqiqahDemo($theme, $eventType, $targetDate),
            'general' => $this->buildGeneralDemo($theme, $eventType, $targetDate),
            default => $this->buildWeddingDemo($theme, $eventType, $targetDate),
        };
    }

    private function buildWeddingDemo(Theme $theme, EventType $eventType, Carbon $targetDate): Invitation
    {
        $invitation = $this->makeBaseInvitation($theme, $eventType, 'Raka & Naya', $targetDate);

        $sections = new Collection([
            new InvitationSection([
                'section_key' => 'cover',
                'title' => 'Sampul',
                'is_enabled' => true,
                'sort_order' => 1,
                'content_json' => [
                    'heading' => 'Raka & Naya',
                    'subheading' => $targetDate->translatedFormat('l, d F Y'),
                    'body' => 'Dengan memohon rahmat Tuhan Yang Maha Esa, kami mengundang Anda hadir di hari pernikahan kami.',
                ],
            ]),
            new InvitationSection([
                'section_key' => 'quote',
                'title' => 'Kutipan',
                'is_enabled' => true,
                'sort_order' => 2,
                'content_json' => [
                    'heading' => '',
                    'subheading' => 'QS. Ar-Rum: 21',
                    'body' => 'Dan di antara tanda-tanda kebesaran-Nya ialah Dia menciptakan pasangan-pasangan untukmu dari jenismu sendiri, agar kamu cenderung dan merasa tenteram kepadanya.',
                ],
            ]),
            new InvitationSection([
                'section_key' => 'hosts',
                'title' => 'Mempelai',
                'is_enabled' => true,
                'sort_order' => 3,
                'content_json' => [
                    'heading' => 'Mempelai',
                    'body' => 'Dengan penuh rasa syukur, kami bermaksud menyelenggarakan pernikahan putra dan putri kami.',
                    'primary_name' => 'Raka Pratama',
                    'primary_detail' => 'Putra pertama dari Bapak Hendra Wijaya & Ibu Ratna Dewi',
                    'secondary_name' => 'Naya Putri',
                    'secondary_detail' => 'Putri kedua dari Bapak Bambang Santoso & Ibu Sri Wahyuni',
                ],
            ]),
            new InvitationSection([
                'section_key' => 'events',
                'title' => 'Jadwal & Lokasi',
                'is_enabled' => true,
                'sort_order' => 4,
                'content_json' => ['heading' => 'Rangkaian Acara'],
            ]),
            new InvitationSection([
                'section_key' => 'story',
                'title' => 'Kisah Kami',
                'is_enabled' => true,
                'sort_order' => 5,
                'content_json' => [
                    'heading' => 'Dari Pertemuan Pertama',
                    'subheading' => '2021 sampai 2026',
                    'body' => "Pertama kali bertemu di acara kampus di Bandung pada tahun 2021. Obrolan ringan perlahan tumbuh menjadi rasa saling percaya.\n\nSetelah melewati banyak cerita bersama keluarga kedua belah pihak, kami mantap melangkah ke babak baru kehidupan berdua.",
                ],
            ]),
            new InvitationSection([
                'section_key' => 'gallery',
                'title' => 'Galeri Foto',
                'is_enabled' => true,
                'sort_order' => 6,
                'content_json' => ['heading' => 'Galeri'],
            ]),
            new InvitationSection([
                'section_key' => 'gifts',
                'title' => 'Tanda Kasih',
                'is_enabled' => true,
                'sort_order' => 7,
                'content_json' => ['body' => 'Kehadiran dan doa restu Anda sudah cukup bagi kami. Apabila ingin menyampaikan tanda kasih, dapat melalui rekening berikut.'],
            ]),
            new InvitationSection([
                'section_key' => 'rsvp',
                'title' => 'Konfirmasi & Ucapan',
                'is_enabled' => true,
                'sort_order' => 8,
                'content_json' => ['heading' => 'Ucapan & Doa'],
            ]),
            new InvitationSection([
                'section_key' => 'closing',
                'title' => 'Penutup',
                'is_enabled' => true,
                'sort_order' => 9,
                'content_json' => [
                    'heading' => 'Terima Kasih',
                    'body' => 'Merupakan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir dan memberikan doa restu.',
                ],
            ]),
        ]);

        $events = new Collection([
            new InvitationEvent([
                'name' => 'Akad Nikah',
                'event_date' => $targetDate,
                'start_time' => '08:30:00',
                'end_time' => '10:00:00',
                'venue_name' => 'Pendopo Ciumbuleuit',
                'venue_address' => 'Jl. Ciumbuleuit No. 42, Cidadap, Bandung',
                'map_url' => 'https://maps.google.com/?q=-6.8794123,107.6048912',
                'latitude' => -6.8794123,
                'longitude' => 107.6048912,
            ]),
            new InvitationEvent([
                'name' => 'Resepsi',
                'event_date' => $targetDate,
                'start_time' => '11:00:00',
                'end_time' => '14:00:00',
                'venue_name' => 'Pendopo Ciumbuleuit',
                'venue_address' => 'Jl. Ciumbuleuit No. 42, Cidadap, Bandung',
                'map_url' => 'https://maps.google.com/?q=-6.8794123,107.6048912',
                'latitude' => -6.8794123,
                'longitude' => 107.6048912,
            ]),
        ]);

        $galleries = new Collection([
            new InvitationGallery(['image_path' => $theme->preview_image_path ?? 'images/demo/couple-editorial-1.jpg', 'caption' => 'Raka & Naya']),
            new InvitationGallery(['image_path' => 'images/demo/landing-story-full.jpg', 'caption' => 'Momen Bersama']),
            new InvitationGallery(['image_path' => 'images/demo/couple-editorial-1.jpg', 'caption' => 'Potret Pilihan']),
            new InvitationGallery(['image_path' => 'images/demo/wedding-crimson.jpg', 'caption' => 'Detail Hari Bahagia']),
        ]);

        $gifts = new Collection([
            new InvitationGift(['type' => 'bank', 'provider_name' => 'Bank BCA', 'account_number' => '7310294812', 'account_holder' => 'Raka Pratama']),
            new InvitationGift(['type' => 'ewallet', 'provider_name' => 'GoPay', 'account_number' => '081234567890', 'account_holder' => 'Naya Putri']),
        ]);

        $wishes = $this->makeWishes([
            ['Budi Santoso', 'Selamat menempuh hidup baru Raka dan Naya, semoga lancar sampai hari acara.', 3],
            ['Siti Rahma', 'Semoga menjadi keluarga yang sakinah, mawaddah, warahmah. InsyaAllah hadir.', 7],
        ]);

        return $this->attachRelations($invitation, $sections, $events, $galleries, $gifts, $wishes, $theme);
    }

    private function buildAqiqahDemo(Theme $theme, EventType $eventType, Carbon $targetDate): Invitation
    {
        $invitation = $this->makeBaseInvitation($theme, $eventType, 'Muhammad Al-Fatih', $targetDate);

        $sections = new Collection([
            new InvitationSection([
                'section_key' => 'cover',
                'title' => 'Sampul',
                'is_enabled' => true,
                'sort_order' => 1,
                'content_json' => [
                    'heading' => 'Muhammad Al-Fatih',
                    'subheading' => 'Tasyakuran Aqiqah & Khitanan',
                    'body' => 'Dengan memohon rahmat Allah SWT, kami mengundang Bapak/Ibu/Saudara/i untuk hadir dalam acara syukuran putra kami.',
                ],
            ]),
            new InvitationSection([
                'section_key' => 'quote',
                'title' => 'Doa Anak Shalih',
                'is_enabled' => true,
                'sort_order' => 2,
                'content_json' => [
                    'heading' => 'Doa untuk Putra Kami',
                    'subheading' => 'Doa Aqiqah & Syukuran',
                    'body' => 'Semoga Allah memberkahi anak ini, menjadikannya anak yang shalih, berbakti kepada orang tua, sehat selalu, dan bermanfaat bagi sesama.',
                ],
            ]),
            new InvitationSection([
                'section_key' => 'hosts',
                'title' => 'Keluarga',
                'is_enabled' => true,
                'sort_order' => 3,
                'content_json' => [
                    'heading' => 'Putra Kami',
                    'body' => 'Atas karunia dan amanah yang diberikan Allah SWT, kami menyelenggarakan tasyakuran untuk:',
                    'primary_name' => 'Muhammad Al-Fatih',
                    'primary_detail' => 'Putra pertama dari Bapak Fajar Pratama & Ibu Rina Lestari',
                    'secondary_name' => '',
                    'secondary_detail' => '',
                ],
            ]),
            new InvitationSection([
                'section_key' => 'events',
                'title' => 'Jadwal Acara',
                'is_enabled' => true,
                'sort_order' => 4,
                'content_json' => ['heading' => 'Waktu & Tempat'],
            ]),
            new InvitationSection([
                'section_key' => 'rsvp',
                'title' => 'Konfirmasi & Doa',
                'is_enabled' => true,
                'sort_order' => 5,
                'content_json' => ['heading' => 'Kirim Doa untuk Al-Fatih'],
            ]),
            new InvitationSection([
                'section_key' => 'closing',
                'title' => 'Penutup',
                'is_enabled' => true,
                'sort_order' => 6,
                'content_json' => [
                    'heading' => 'Wassalamualaikum Wr. Wb.',
                    'body' => 'Kehadiran serta doa dari Bapak/Ibu/Saudara/i menjadi kebahagiaan besar bagi keluarga kami. Hormat kami, Keluarga Bapak Fajar & Ibu Rina.',
                ],
            ]),
        ]);

        $events = new Collection([
            new InvitationEvent([
                'name' => 'Tasyakuran & Doa Bersama',
                'event_date' => $targetDate,
                'start_time' => '09:30:00',
                'end_time' => '12:30:00',
                'venue_name' => 'Kediaman Keluarga Fajar Pratama',
                'venue_address' => 'Jl. Setiabudi Indah Blok C No. 14, Bandung',
                'map_url' => 'https://maps.google.com/?q=-6.8632110,107.5939420',
                'latitude' => -6.8632110,
                'longitude' => 107.5939420,
            ]),
        ]);

        $galleries = new Collection([
            new InvitationGallery(['image_path' => $theme->preview_image_path ?? 'images/demo/wedding-krem.jpg', 'caption' => 'Suasana Tasyakuran']),
        ]);

        $wishes = $this->makeWishes([
            ['Ustadz Ahmad', 'Barakallahu fiikum. Semoga Muhammad Al-Fatih tumbuh menjadi anak shalih dan penyejuk hati orang tua.', 2],
            ['Keluarga Pak Hendra', 'Selamat atas tasyakuran aqiqah ananda Al-Fatih. InsyaAllah kami hadir.', 5],
        ]);

        return $this->attachRelations($invitation, $sections, $events, $galleries, new Collection(), $wishes, $theme);
    }

    private function buildBirthdayDemo(Theme $theme, EventType $eventType, Carbon $targetDate): Invitation
    {
        $invitation = $this->makeBaseInvitation($theme, $eventType, 'Ulang Tahun ke-25 Nadia', $targetDate);

        $sections = new Collection([
            new InvitationSection([
                'section_key' => 'cover',
                'title' => 'Sampul',
                'is_enabled' => true,
                'sort_order' => 1,
                'content_json' => [
                    'heading' => 'Nadia ke-25',
                    'subheading' => $targetDate->translatedFormat('l, d F Y'),
                    'body' => 'Yuk datang dan rayakan malam makan malam santai bersama teman-teman terdekat.',
                ],
            ]),
            new InvitationSection([
                'section_key' => 'hosts',
                'title' => 'Yang Berulang Tahun',
                'is_enabled' => true,
                'sort_order' => 2,
                'content_json' => [
                    'heading' => 'Babak Baru Usia 25',
                    'body' => 'Tidak terasa sudah sampai di tahun ke-25. Senang sekali bisa merayakannya bareng orang-orang tersayang.',
                    'primary_name' => 'Nadia Putri',
                    'primary_detail' => 'Dress code: Santai bernuansa krem atau merah marun',
                    'secondary_name' => '',
                    'secondary_detail' => '',
                ],
            ]),
            new InvitationSection([
                'section_key' => 'events',
                'title' => 'Waktu & Lokasi',
                'is_enabled' => true,
                'sort_order' => 3,
                'content_json' => ['heading' => 'Jadwal Acara'],
            ]),
            new InvitationSection([
                'section_key' => 'gallery',
                'title' => 'Galeri',
                'is_enabled' => true,
                'sort_order' => 4,
                'content_json' => ['heading' => 'Momen Pilihan'],
            ]),
            new InvitationSection([
                'section_key' => 'rsvp',
                'title' => 'Konfirmasi Kehadiran',
                'is_enabled' => true,
                'sort_order' => 5,
                'content_json' => ['heading' => 'Kabari Kalau Bisa Datang'],
            ]),
            new InvitationSection([
                'section_key' => 'closing',
                'title' => 'Penutup',
                'is_enabled' => true,
                'sort_order' => 6,
                'content_json' => [
                    'heading' => 'Sampai Ketemu di Sana',
                    'body' => 'Kehadiran kalian jadi kado paling menyenangkan di ulang tahun kali ini.',
                ],
            ]),
        ]);

        $events = new Collection([
            new InvitationEvent([
                'name' => 'Makan Malam & Potong Kue',
                'event_date' => $targetDate,
                'start_time' => '18:30:00',
                'end_time' => '21:30:00',
                'venue_name' => 'Rumah Kaca Bistro',
                'venue_address' => 'Jl. Riau No. 88, Bandung Wetan, Bandung',
                'map_url' => 'https://maps.google.com/?q=-6.9061230,107.6191230',
                'latitude' => -6.9061230,
                'longitude' => 107.6191230,
            ]),
        ]);

        $galleries = new Collection([
            new InvitationGallery(['image_path' => $theme->preview_image_path ?? 'images/demo/wedding-rose.jpg', 'caption' => 'Nadia Putri']),
            new InvitationGallery(['image_path' => 'images/demo/wedding-terracotta.jpg', 'caption' => 'Makan Malam']),
        ]);

        $wishes = $this->makeWishes([
            ['Dinda Laras', 'Selamat ulang tahun Nad! Sehat selalu dan makin lancar semua rencananya. Pasti datang!', 1],
            ['Rizky Aditya', 'Happy 25th Nadia! Siap meramaikan malam minggu nanti.', 4],
        ]);

        return $this->attachRelations($invitation, $sections, $events, $galleries, new Collection(), $wishes, $theme);
    }

    private function buildGeneralDemo(Theme $theme, EventType $eventType, Carbon $targetDate): Invitation
    {
        $invitation = $this->makeBaseInvitation($theme, $eventType, 'Silaturahmi Keluarga Besar', $targetDate);

        $sections = new Collection([
            new InvitationSection([
                'section_key' => 'cover',
                'title' => 'Sampul',
                'is_enabled' => true,
                'sort_order' => 1,
                'content_json' => [
                    'heading' => 'Silaturahmi Keluarga Besar',
                    'subheading' => $targetDate->translatedFormat('l, d F Y'),
                    'body' => 'Mengundang seluruh anggota keluarga dan kerabat untuk berkumpul dan makan siang bersama.',
                ],
            ]),
            new InvitationSection([
                'section_key' => 'hosts',
                'title' => 'Penyelenggara',
                'is_enabled' => true,
                'sort_order' => 2,
                'content_json' => [
                    'heading' => 'Tuan Rumah',
                    'body' => 'Acara ramah tamah tahunan ini diselenggarakan bersama oleh:',
                    'primary_name' => 'Keluarga Besar H. Darmawan',
                    'primary_detail' => 'Kontak panitia: 0812-3456-7890 (Dimas)',
                    'secondary_name' => '',
                    'secondary_detail' => '',
                ],
            ]),
            new InvitationSection([
                'section_key' => 'events',
                'title' => 'Agenda & Lokasi',
                'is_enabled' => true,
                'sort_order' => 3,
                'content_json' => ['heading' => 'Detail Agenda'],
            ]),
            new InvitationSection([
                'section_key' => 'rsvp',
                'title' => 'Konfirmasi Kehadiran',
                'is_enabled' => true,
                'sort_order' => 4,
                'content_json' => ['heading' => 'Konfirmasi & Pesan'],
            ]),
            new InvitationSection([
                'section_key' => 'closing',
                'title' => 'Penutup',
                'is_enabled' => true,
                'sort_order' => 5,
                'content_json' => [
                    'heading' => 'Terima Kasih',
                    'body' => 'Besar harapan kami seluruh keluarga dapat meluangkan waktu untuk hadir dan bersilaturahmi.',
                ],
            ]),
        ]);

        $events = new Collection([
            new InvitationEvent([
                'name' => 'Ramah Tamah & Makan Siang',
                'event_date' => $targetDate,
                'start_time' => '10:00:00',
                'end_time' => '14:30:00',
                'venue_name' => 'Paviliun Dago Atas',
                'venue_address' => 'Jl. Ir. H. Juanda No. 210, Coblong, Bandung',
                'map_url' => 'https://maps.google.com/?q=-6.8732110,107.6214320',
                'latitude' => -6.8732110,
                'longitude' => 107.6214320,
            ]),
        ]);

        $galleries = new Collection([
            new InvitationGallery(['image_path' => $theme->preview_image_path ?? 'images/demo/wedding-navy.jpg', 'caption' => 'Lokasi Acara']),
        ]);

        $wishes = $this->makeWishes([
            ['Om Hendri', 'InsyaAllah sekeluarga dari Jakarta hadir 4 orang. Sampai jumpa di Bandung!', 2],
        ]);

        return $this->attachRelations($invitation, $sections, $events, $galleries, new Collection(), $wishes, $theme);
    }

    private function makeBaseInvitation(Theme $theme, EventType $eventType, string $title, Carbon $targetDate): Invitation
    {
        $invitation = new Invitation([
            'slug' => 'demo-'.$theme->slug,
            'title' => $title,
            'event_date' => $targetDate,
            'timezone' => 'Asia/Jakarta',
            'status' => 'active',
        ]);
        $invitation->setRelation('eventType', $eventType);
        $invitation->setRelation('theme', $theme);
        $invitation->setRelation('package', null);
        $invitation->setRelation('musicTrack', null);

        return $invitation;
    }

    private function makeWishes(array $items): Collection
    {
        return collect($items)->map(function (array $row) {
            $wish = new Wish([
                'sender_name' => $row[0],
                'message' => $row[1],
                'created_at' => now()->subHours($row[2]),
            ]);
            $wish->setRelation('reactions', new Collection());

            return $wish;
        });
    }

    private function attachRelations(
        Invitation $invitation,
        Collection $sections,
        Collection $events,
        Collection $galleries,
        Collection $gifts,
        Collection $wishes,
        Theme $theme,
    ): Invitation {
        $customOrder = $theme->section_order_json;
        if (is_array($customOrder) && $customOrder !== []) {
            $orderMap = array_flip($customOrder);
            $sections = $sections
                ->sortBy(fn (InvitationSection $s) => $orderMap[$s->section_key] ?? (100 + $s->sort_order))
                ->values();
        }

        $invitation->setRelation('sections', $sections);
        $invitation->setRelation('events', $events);
        $invitation->setRelation('galleries', $galleries);
        $invitation->setRelation('gifts', $gifts);
        $invitation->setRelation('wishes', $wishes);

        return $invitation;
    }
}
