<?php

namespace Tests\Feature;

use App\Models\Package;
use App\Models\User;
use App\Services\Qris\QrisCrc16;
use Database\Seeders\AppSettingSeeder;
use Database\Seeders\CatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDynamicManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([AppSettingSeeder::class, CatalogSeeder::class]);
        $this->admin = User::query()->create([
            'name' => 'Super Admin',
            'email' => 'admin-test@ceritahari.id',
            'role' => 'admin',
            'is_active' => true,
            'password' => 'Secret123!',
        ]);
    }

    public function test_admin_can_update_package_price_and_landing_reflects_change(): void
    {
        $package = Package::query()->where('code', 'lengkap')->firstOrFail();

        $response = $this->actingAs($this->admin)->put(route('admin.packages.update', $package), [
            'code' => 'lengkap',
            'name' => 'Lengkap Custom',
            'tagline' => 'Paket fleksibel untuk acara keluarga.',
            'price' => 115000,
            'active_days' => 200,
            'max_guests' => 600,
            'max_gallery_photos' => 20,
            'allowed_theme_tiers' => ['basic', 'plus'],
            'allow_rsvp' => 1,
            'allow_digital_gift' => 1,
            'is_active' => 1,
            'sort_order' => 2,
        ]);

        $response->assertRedirect(route('admin.packages.index'));
        $this->get('/')->assertSee('Lengkap Custom')->assertSee('Rp 115.000');
    }

    public function test_admin_can_save_valid_static_qris_and_rejects_invalid_qris(): void
    {
        $this->actingAs($this->admin)
            ->put(route('admin.qris.update'), [
                'qris_static_payload' => '00020101021153033605802ID5911CERITA HARI6007BANDUNG6304DEAD',
            ])
            ->assertSessionHasErrors('qris_static_payload');

        $merchantAccount = '0014ID.CO.QRIS.WWW0206123456';
        $tag26 = '26'.str_pad((string) strlen($merchantAccount), 2, '0', STR_PAD_LEFT).$merchantAccount;
        $body = '000201010211'.$tag26.'5204549953033605802ID5911CERITA HARI6007BANDUNG6304';
        $validQris = $body.QrisCrc16::calculate($body);

        $this->actingAs($this->admin)
            ->put(route('admin.qris.update'), [
                'qris_static_payload' => $validQris,
            ])
            ->assertRedirect(route('admin.qris.edit'));

        $this->assertDatabaseHas('app_settings', [
            'setting_key' => 'qris_static_payload',
            'value' => $validQris,
        ]);
    }
}
