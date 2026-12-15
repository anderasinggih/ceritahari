<?php

namespace Tests\Feature;

use App\Models\EventType;
use App\Models\Invitation;
use App\Models\Package;
use App\Models\Theme;
use App\Models\User;
use Database\Seeders\AppSettingSeeder;
use Database\Seeders\CatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InvitationStudioTest extends TestCase
{
    use RefreshDatabase;

    private User $customer;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([AppSettingSeeder::class, CatalogSeeder::class]);
        $this->customer = User::query()->create([
            'name' => 'Raka Pratama',
            'email' => 'raka@example.com',
            'phone' => '081234567890',
            'role' => 'customer',
            'is_active' => true,
            'password' => 'Password123!',
        ]);
    }

    public function test_creating_draft_initializes_modular_sections_and_rejects_reserved_slug(): void
    {
        $wedding = EventType::query()->where('code', 'wedding')->firstOrFail();
        $theme = Theme::query()->where('code', 'editorial-ivory')->firstOrFail();

        $this->actingAs($this->customer)->post(route('customer.invitations.store'), [
            'title' => 'Tes Reserved',
            'slug' => 'admin',
            'event_type_id' => $wedding->id,
            'theme_id' => $theme->id,
        ])->assertSessionHasErrors('slug');

        $this->actingAs($this->customer)->post(route('customer.invitations.store'), [
            'title' => 'Pernikahan Raka & Naya',
            'slug' => 'raka-naya',
            'event_type_id' => $wedding->id,
            'theme_id' => $theme->id,
            'event_date' => '2027-02-14',
        ])->assertRedirect();

        $invitation = Invitation::query()->where('slug', 'raka-naya')->firstOrFail();
        $this->assertSame(count($wedding->default_sections_json), $invitation->sections()->count());
        $this->assertSame('draft', $invitation->status);
    }

    public function test_guest_quota_enforced_strictly_from_active_package(): void
    {
        $wedding = EventType::query()->where('code', 'wedding')->firstOrFail();
        $theme = Theme::query()->where('code', 'editorial-ivory')->firstOrFail();
        $package = Package::query()->where('code', 'dasar')->firstOrFail();
        $package->update(['max_guests' => 1]);

        $invitation = Invitation::query()->create([
            'user_id' => $this->customer->id,
            'event_type_id' => $wedding->id,
            'theme_id' => $theme->id,
            'package_id' => $package->id,
            'slug' => 'raka-kuota',
            'title' => 'Acara Kuota',
            'status' => 'active',
        ]);

        $this->actingAs($this->customer)->post(route('customer.guests.store', $invitation), [
            'name' => 'Budi Santoso',
            'phone' => '081299990001',
            'quota' => 2,
        ])->assertSessionHas('status');

        $this->actingAs($this->customer)->post(route('customer.guests.store', $invitation), [
            'name' => 'Siti Aminah',
            'quota' => 1,
        ])->assertSessionHas('error');

        $this->assertSame(1, $invitation->guests()->count());
    }

    public function test_updating_sections_preserves_enabled_flags_and_renders_on_preview(): void
    {
        $wedding = EventType::query()->where('code', 'wedding')->firstOrFail();
        $theme = Theme::query()->where('code', 'editorial-ivory')->firstOrFail();

        $this->actingAs($this->customer)->post(route('customer.invitations.store'), [
            'title' => 'Dewi & Singgih',
            'slug' => 'dewi-singgih-test',
            'event_type_id' => $wedding->id,
            'theme_id' => $theme->id,
        ])->assertRedirect();

        $invitation = Invitation::query()->where('slug', 'dewi-singgih-test')->with('sections')->firstOrFail();
        $cover = $invitation->sections->firstWhere('section_key', 'cover');

        $payload = [];
        foreach ($invitation->sections as $section) {
            $payload[$section->id] = [
                'is_enabled' => $section->id === $cover->id ? '1' : '0',
                'title' => $section->title,
                'sort_order' => $section->sort_order,
                'heading' => $section->id === $cover->id ? 'Dewi & Singgih' : '',
                'subheading' => $section->id === $cover->id ? 'Sabtu, 20 Desember 2026' : '',
                'body' => '',
                'primary_name' => '',
                'primary_detail' => '',
                'secondary_name' => '',
                'secondary_detail' => '',
            ];
        }

        $this->actingAs($this->customer)
            ->put(route('customer.invitations.sections.update', $invitation), ['sections' => $payload])
            ->assertRedirect();

        $this->assertDatabaseHas('invitation_sections', [
            'id' => $cover->id,
            'is_enabled' => true,
        ]);

        $this->actingAs($this->customer)
            ->get(route('customer.invitations.preview', $invitation))
            ->assertOk()
            ->assertSee('Dewi &amp; Singgih', false)
            ->assertSee('Sabtu, 20 Desember 2026');
    }
}
