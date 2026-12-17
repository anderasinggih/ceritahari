<?php

namespace Tests\Feature;

use App\Models\EventType;
use App\Models\Package;
use App\Models\Theme;
use App\Models\User;
use App\Services\Invitations\GuestService;
use App\Services\Invitations\InvitationService;
use Database\Seeders\AppSettingSeeder;
use Database\Seeders\CatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class V9ThemesQrAndFooterTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([AppSettingSeeder::class, CatalogSeeder::class]);
    }

    public function test_six_new_themes_render_distinct_layouts_and_guest_qr_in_demo(): void
    {
        $slugs = [
            'retro-kaset' => 'inv-lay-retro',
            'hitam-putih' => 'inv-lay-mono',
            'merah-hitam' => 'inv-lay-red_black',
            'taman-mawar' => 'inv-lay-rose_garden',
            'hutan-alam' => 'inv-lay-forest',
            'ombak-laut' => 'inv-lay-ocean',
        ];

        foreach ($slugs as $slug => $layoutClass) {
            $this->get('/demo/'.$slug)
                ->assertOk()
                ->assertSee($layoutClass)
                ->assertSee('guestQr(');
        }
    }

    public function test_qr_checkin_json_handles_ok_duplicate_and_invalid_tokens(): void
    {
        $customer = User::factory()->create(['role' => 'customer', 'is_active' => true]);
        $eventType = EventType::query()->firstOrFail();
        $theme = Theme::query()->where('code', 'crimson-ribbon')->firstOrFail();
        $package = Package::query()->where('code', 'prioritas')->firstOrFail();

        $invitation = app(InvitationService::class)->createDraft($customer, [
            'title' => 'Arif & Nia',
            'slug' => 'arif-nia-qr',
            'event_type_id' => $eventType->id,
            'theme_id' => $theme->id,
        ]);
        $invitation->update([
            'package_id' => $package->id,
            'status' => 'active',
            'published_at' => now(),
        ]);

        $guest = app(GuestService::class)->create($invitation->fresh('package'), [
            'name' => 'Sinta Dewi',
            'group_label' => 'Keluarga',
            'quota' => 2,
        ]);

        $this->get('/arif-nia-qr?g='.$guest->slug_token)
            ->assertOk()
            ->assertSee($guest->checkin_token)
            ->assertSee('guestQr(');

        $url = route('customer.guests.checkin', $invitation);

        $this->actingAs($customer)
            ->postJson($url, ['checkin_token' => $guest->checkin_token])
            ->assertOk()
            ->assertJsonPath('status', 'ok')
            ->assertJsonPath('guest.name', 'Sinta Dewi')
            ->assertJsonPath('checked_in', 1);

        $this->actingAs($customer)
            ->postJson($url, ['checkin_token' => $guest->checkin_token])
            ->assertStatus(409)
            ->assertJsonPath('status', 'duplicate')
            ->assertJsonPath('guest.name', 'Sinta Dewi');

        $this->actingAs($customer)
            ->postJson($url, ['checkin_token' => 'INVALIDTOKEN'])
            ->assertStatus(422)
            ->assertJsonPath('status', 'error');
    }

    public function test_landing_has_non_sticky_nav_and_dynamic_footer_contacts_from_settings(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);

        $this->actingAs($admin)
            ->get(route('admin.settings.edit'))
            ->assertOk()
            ->assertSee('Alamat Kantor')
            ->assertSee('Instagram (Opsional)');

        $response = $this->get('/');
        $response->assertOk()
            ->assertSee('landingNav')
            ->assertSee('https://wa.me/6281200000001')
            ->assertSee('Chat WhatsApp')
            ->assertSee('Bandung, Jawa Barat')
            ->assertSee('https://instagram.com/ceritaharini')
            ->assertDontSee('WhatsApp (081200000001)');
    }
}
