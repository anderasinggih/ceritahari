<?php

namespace Tests\Feature;

use App\Models\Package;
use App\Models\User;
use App\Services\Settings\SettingService;
use Database\Seeders\AppSettingSeeder;
use Database\Seeders\CatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicAndAuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([AppSettingSeeder::class, CatalogSeeder::class]);
    }

    public function test_landing_page_renders_dynamic_settings_and_packages_from_database(): void
    {
        $settings = app(SettingService::class);
        $settings->upsert('hero_headline', 'landing', 'Judul Utama', 'Undangan digital rapi tanpa ribet.', 'string');

        $package = Package::query()->where('code', 'dasar')->firstOrFail();
        $package->update(['price' => 57000]);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Undangan digital rapi tanpa ribet.');
        $response->assertSee('Rp 57.000');
    }

    public function test_customer_registration_validates_indonesian_phone_format(): void
    {
        $badResponse = $this->post('/register', [
            'name' => 'Rani Putri',
            'email' => 'rani@example.com',
            'phone' => '+628123456789',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ]);
        $badResponse->assertSessionHasErrors('phone');

        $goodResponse = $this->post('/register', [
            'name' => 'Rani Putri',
            'email' => 'rani@example.com',
            'phone' => '081234567890',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ]);
        $goodResponse->assertRedirect(route('customer.dashboard'));
        $this->assertDatabaseHas('users', [
            'email' => 'rani@example.com',
            'phone' => '081234567890',
            'role' => 'customer',
        ]);
    }

    public function test_customer_cannot_access_admin_routes(): void
    {
        $customer = User::query()->create([
            'name' => 'Tamu User',
            'email' => 'user@example.com',
            'role' => 'customer',
            'is_active' => true,
            'password' => 'Password123!',
        ]);

        $this->actingAs($customer)
            ->get('/admin')
            ->assertForbidden();
    }

    public function test_admin_can_access_both_admin_panel_and_customer_studio(): void
    {
        $admin = User::query()->create([
            'name' => 'Admin Utama',
            'email' => 'admin-access@ceritahari.id',
            'role' => 'admin',
            'is_active' => true,
            'password' => 'Password123!',
        ]);

        $this->actingAs($admin)->get('/admin')->assertOk();
        $this->actingAs($admin)->get('/dashboard')->assertOk();
    }
}
