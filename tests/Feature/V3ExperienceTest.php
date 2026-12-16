<?php

namespace Tests\Feature;

use App\Models\EventType;
use App\Models\Invitation;
use App\Models\Package;
use App\Models\Theme;
use App\Models\User;
use App\Services\Invitations\InvitationService;
use Database\Seeders\AppSettingSeeder;
use Database\Seeders\CatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class V3ExperienceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(AppSettingSeeder::class);
        $this->seed(CatalogSeeder::class);
    }

    public function test_signature_themes_render_scroll_snap_without_bottom_nav(): void
    {
        $nikahflix = $this->get('/demo/nikahflix');
        $nikahflix->assertOk()
            ->assertSee('Nikahflix')
            ->assertSee('Putar Undangan')
            ->assertSee('Pemeran Utama')
            ->assertSee('inv-slide')
            ->assertDontSee('grid-cols-5 text-center');

        $spotify = $this->get('/demo/playlist-cinta');
        $spotify->assertOk()
            ->assertSee('Playlist Cinta')
            ->assertSee('Dinyanyikan Oleh')
            ->assertSee('inv-slide')
            ->assertDontSee('grid-cols-5 text-center');
    }

    public function test_admin_analytics_users_and_invitations_work_and_record_logs(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $customer = User::factory()->create(['role' => 'customer', 'is_active' => true]);

        $eventType = EventType::query()->firstOrFail();
        $theme = Theme::query()->firstOrFail();
        $invitation = app(InvitationService::class)->createDraft($customer, [
            'title' => 'Dina & Bayu',
            'slug' => 'dina-bayu',
            'event_type_id' => $eventType->id,
            'theme_id' => $theme->id,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Tren Pemasukan 14 Hari Terakhir')
            ->assertSee('adminChart');

        $this->actingAs($admin)
            ->get(route('admin.users.index'))
            ->assertOk()
            ->assertSee($customer->email);

        $this->actingAs($admin)
            ->patch(route('admin.users.toggle-active', $customer))
            ->assertRedirect();

        $this->assertFalse($customer->fresh()->is_active);

        $this->actingAs($admin)
            ->patch(route('admin.users.toggle-active', $admin))
            ->assertSessionHas('error');

        $this->actingAs($admin)
            ->patch(route('admin.invitations.status', $invitation), ['status' => 'suspended'])
            ->assertRedirect();

        $this->assertSame('suspended', $invitation->fresh()->status);
        $this->assertDatabaseHas('activity_logs', [
            'module' => 'invitations',
            'action' => 'update_invitation_status',
            'entity_id' => (string) $invitation->id,
        ]);
    }

    public function test_figma_inline_save_updates_canvas_and_returns_json(): void
    {
        $customer = User::factory()->create(['role' => 'customer', 'is_active' => true]);
        $eventType = EventType::query()->firstOrFail();
        $theme = Theme::query()->where('code', 'crimson-ribbon')->firstOrFail();
        $nikahflix = Theme::query()->where('code', 'nikahflix')->firstOrFail();

        $invitation = app(InvitationService::class)->createDraft($customer, [
            'title' => 'Draft Awal',
            'slug' => 'draft-inline-test',
            'event_type_id' => $eventType->id,
            'theme_id' => $theme->id,
        ]);

        $sectionsPayload = [];
        foreach ($invitation->sections as $section) {
            $sectionsPayload[$section->id] = [
                'title' => $section->title,
                'sort_order' => $section->sort_order,
                'is_enabled' => $section->is_enabled ? 1 : 0,
                'heading' => $section->section_key === 'cover' ? 'Rama & Shinta' : ($section->content_json['heading'] ?? ''),
                'subheading' => $section->content_json['subheading'] ?? '',
                'body' => $section->content_json['body'] ?? '',
                'primary_name' => $section->section_key === 'hosts' ? 'Rama Putra' : '',
                'primary_detail' => '',
                'secondary_name' => $section->section_key === 'hosts' ? 'Shinta Dewi' : '',
                'secondary_detail' => '',
            ];
        }

        $this->actingAs($customer)
            ->putJson(route('customer.invitations.inline-save', $invitation), [
                'title' => 'Rama & Shinta',
                'theme_id' => $nikahflix->id,
                'event_date' => '2027-02-14',
                'sections' => $sectionsPayload,
            ])
            ->assertOk()
            ->assertJson(['saved' => true]);

        $fresh = $invitation->fresh(['sections']);
        $this->assertSame('Rama & Shinta', $fresh->title);
        $this->assertSame($nikahflix->id, $fresh->theme_id);
        $this->assertSame('Rama & Shinta', $fresh->sections->firstWhere('section_key', 'cover')->content_json['heading']);
    }

    public function test_cover_video_upload_respects_package_permission(): void
    {
        Storage::fake('public');

        $customer = User::factory()->create(['role' => 'customer', 'is_active' => true]);
        $eventType = EventType::query()->firstOrFail();
        $theme = Theme::query()->where('tier_level', 'basic')->firstOrFail();
        $basicPkg = Package::query()->where('allow_cover_video', false)->firstOrFail();

        $invitation = app(InvitationService::class)->createDraft($customer, [
            'title' => 'Video Guard Test',
            'slug' => 'video-guard-test',
            'event_type_id' => $eventType->id,
            'theme_id' => $theme->id,
        ]);
        $invitation->update(['package_id' => $basicPkg->id]);

        $this->actingAs($customer)
            ->put(route('customer.invitations.update', $invitation), [
                'title' => 'Video Guard Test',
                'slug' => 'video-guard-test',
                'theme_id' => $theme->id,
                'cover_video' => UploadedFile::fake()->create('clip.mp4', 100, 'video/mp4'),
            ])
            ->assertSessionHasErrors('cover_video');
    }
}
