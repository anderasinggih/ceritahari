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
}
