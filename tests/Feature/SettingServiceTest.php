<?php

namespace Tests\Feature;

use App\Exceptions\MissingSettingException;
use App\Models\User;
use App\Services\Settings\SettingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SettingServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_require_string_throws_explicit_exception_when_missing(): void
    {
        $service = app(SettingService::class);

        $this->expectException(MissingSettingException::class);
        $service->requireString('non_existent_setting_key');
    }

    public function test_upsert_and_typed_getters_record_activity_log(): void
    {
        $admin = User::query()->create([
            'name' => 'Admin Test',
            'email' => 'admin-setting@ceritahari.id',
            'role' => 'admin',
            'is_active' => true,
            'password' => 'Secret123!',
        ]);

        $service = app(SettingService::class);
        $service->upsert('order_expiry_hours', 'checkout', 'Batas Waktu', '12', 'integer', $admin->id);
        $service->upsert('qris_unique_code_enabled', 'checkout', 'Kode Unik', '1', 'boolean', $admin->id);

        $this->assertSame(12, $service->requireInt('order_expiry_hours'));
        $this->assertTrue($service->requireBool('qris_unique_code_enabled'));
        $this->assertDatabaseHas('activity_logs', [
            'actor_user_id' => $admin->id,
            'module' => 'settings',
            'action' => 'update_setting',
        ]);
    }
}
