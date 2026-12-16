<?php

namespace Tests\Feature;

use App\Models\Theme;
use App\Models\User;
use Database\Seeders\AppSettingSeeder;
use Database\Seeders\CatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminTemplateBuilderTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        $this->seed([AppSettingSeeder::class, CatalogSeeder::class]);

        $this->admin = User::query()->create([
            'name' => 'Admin Template',
            'email' => 'admin-tpl@ceritahari.id',
            'role' => 'admin',
            'is_active' => true,
            'password' => 'Secret123!',
        ]);
    }

    public function test_admin_can_create_custom_template_and_preview_it_live_on_demo(): void
    {
        $this->actingAs($this->admin)
            ->get(route('admin.themes.create'))
            ->assertOk()
            ->assertSee('Susun Konfigurasi Template');

        $this->actingAs($this->admin)
            ->post(route('admin.themes.store'), [
                'code' => 'satin-custom',
                'name' => 'Satin Custom',
                'style_token' => 'theme-crimson-ribbon',
                'ribbon_variant' => 'wax_seal',
                'cover_layout' => 'arch_frame',
                'card_elevation' => 'deep',
                'animation_variant' => 'gentle_scale',
                'map_style_variant' => 'crimson',
                'tier_level' => 'plus',
                'sort_order' => 9,
                'is_active' => 1,
                'preview_image' => UploadedFile::fake()->image('cover.jpg', 600, 800),
            ])
            ->assertRedirect(route('admin.themes.index'));

        $theme = Theme::query()->where('code', 'satin-custom')->firstOrFail();
        $this->assertSame('wax_seal', $theme->ribbon_variant);
        $this->assertSame('arch_frame', $theme->cover_layout);
        $this->assertNotNull($theme->preview_image_path);

        $this->get(route('public.theme.demo', $theme))
            ->assertOk()
            ->assertSee('Satin Custom')
            ->assertSee('Buka Undangan');
    }
}
