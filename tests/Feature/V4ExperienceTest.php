<?php

namespace Tests\Feature;

use App\Models\AppSetting;
use App\Models\EventType;
use App\Models\Theme;
use App\Models\User;
use App\Services\Invitations\InvitationService;
use Database\Seeders\AppSettingSeeder;
use Database\Seeders\CatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class V4ExperienceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(AppSettingSeeder::class);
        $this->seed(CatalogSeeder::class);
    }

    public function test_aqiqah_and_birthday_demos_do_not_show_wedding_couple_copy(): void
    {
        $aqiqah = $this->get('/demo/tasyakuran-safa');
        $aqiqah->assertOk()
            ->assertSee('Muhammad Al-Fatih')
            ->assertSee('Tasyakuran Aqiqah')
            ->assertDontSee('Raka &amp; Naya', false)
            ->assertDontSee('Akad Nikah');

        $birthday = $this->get('/demo/kartu-pesta');
        $birthday->assertOk()
            ->assertSee('Nadia ke-25')
            ->assertSee('Makan Malam &amp; Potong Kue', false)
            ->assertDontSee('Raka &amp; Naya', false)
            ->assertDontSee('Akad Nikah');
    }

    public function test_anti_mainstream_newspaper_and_boarding_pass_themes_render_distinct_structures(): void
    {
        $newspaper = $this->get('/demo/koran-pernikahan');
        $newspaper->assertOk()
            ->assertSee('Kabar Bahagia')
            ->assertSee('news-rule-double')
            ->assertSee('Pengumuman Jadwal')
            ->assertSee('map-tone-crimson');

        $boarding = $this->get('/demo/boarding-pass');
        $boarding->assertOk()
            ->assertSee('Boarding Pass')
            ->assertSee('ticket-barcode')
            ->assertSee('Jadwal Keberangkatan 01')
            ->assertSee('map-tone-crimson');
    }

    public function test_pita_merah_renders_3d_envelope_and_photo_backed_slides(): void
    {
        $this->get('/demo/pita-merah')
            ->assertOk()
            ->assertSee('env-flap-3d')
            ->assertSee('env-letter-sheet')
            ->assertSee('inv-slide-photo-bg')
            ->assertSee('map-tone-crimson');
    }

    public function test_customer_can_save_youtube_audio_embed_with_start_time(): void
    {
        $customer = User::factory()->create(['role' => 'customer', 'is_active' => true]);
        $eventType = EventType::query()->where('code', 'wedding')->firstOrFail();
        $theme = Theme::query()->where('code', 'crimson-ribbon')->firstOrFail();

        $invitation = app(InvitationService::class)->createDraft($customer, [
            'title' => 'Ardi & Mira',
            'slug' => 'ardi-mira-yt',
            'event_type_id' => $eventType->id,
            'theme_id' => $theme->id,
        ]);

        $this->actingAs($customer)
            ->put(route('customer.invitations.update', $invitation), [
                'title' => 'Ardi & Mira',
                'slug' => 'ardi-mira-yt',
                'theme_id' => $theme->id,
                'youtube_music_url' => 'https://youtu.be/dQw4w9WgXcQ',
                'youtube_start_minutes' => 1,
                'youtube_start_seconds' => 15,
            ])
            ->assertSessionHasNoErrors();

        $fresh = $invitation->fresh();
        $this->assertSame('https://youtu.be/dQw4w9WgXcQ', $fresh->youtube_music_url);
        $this->assertSame(75, $fresh->youtube_music_start_seconds);

        $this->actingAs($customer)
            ->get(route('customer.invitations.preview', $fresh))
            ->assertOk()
            ->assertSee('sr-only-player')
            ->assertSee('dQw4w9WgXcQ');
    }

    public function test_landing_page_music_appears_when_enabled_by_admin(): void
    {
        AppSetting::query()->where('setting_key', 'landing_music_enabled')->update(['value' => '1']);
        AppSetting::query()->where('setting_key', 'landing_youtube_url')->update(['value' => 'https://youtu.be/dQw4w9WgXcQ']);
        AppSetting::query()->where('setting_key', 'landing_youtube_start_seconds')->update(['value' => '30']);

        $this->get('/')
            ->assertOk()
            ->assertSee('landingMusicPlayer')
            ->assertSee('dQw4w9WgXcQ')
            ->assertSee('Putar Musik');
    }
}
