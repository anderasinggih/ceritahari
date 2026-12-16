<?php

namespace Tests\Feature;

use App\Models\EventType;
use App\Models\Guest;
use App\Models\Invitation;
use App\Models\Package;
use App\Models\Theme;
use App\Models\User;
use App\Models\Wish;
use App\Services\Invitations\InvitationService;
use Database\Seeders\AppSettingSeeder;
use Database\Seeders\CatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class WishReactionAndRsvpTest extends TestCase
{
    use RefreshDatabase;

    private User $customer;

    private Invitation $invitation;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        $this->seed([AppSettingSeeder::class, CatalogSeeder::class]);

        $this->customer = User::query()->create([
            'name' => 'Nadia Sari',
            'email' => 'nadia@example.com',
            'role' => 'customer',
            'is_active' => true,
            'password' => 'Password123!',
        ]);

        $wedding = EventType::query()->where('code', 'wedding')->firstOrFail();
        $theme = Theme::query()->where('code', 'crimson-ribbon')->firstOrFail();
        $package = Package::query()->where('code', 'lengkap')->firstOrFail();

        $this->invitation = app(InvitationService::class)->createDraft($this->customer, [
            'title' => 'Pernikahan Nadia & Fajar',
            'slug' => 'nadia-fajar',
            'event_type_id' => $wedding->id,
            'theme_id' => $theme->id,
            'event_date' => '2027-03-20',
        ]);

        $this->invitation->update([
            'package_id' => $package->id,
            'status' => 'active',
            'published_at' => now(),
            'expires_at' => now()->addDays(90),
        ]);
    }

    public function test_event_extracts_coordinates_from_map_url_and_qris_gift_uploads_cleanly(): void
    {
        $this->actingAs($this->customer)
            ->post(route('customer.invitations.events.store', $this->invitation), [
                'name' => 'Akad Nikah',
                'event_date' => '2027-03-20',
                'start_time' => '08:30',
                'end_time' => '10:00',
                'venue_name' => 'Gedung Sate',
                'venue_address' => 'Jl. Diponegoro No. 22, Bandung',
                'map_url' => 'https://www.google.com/maps/place/Gedung+Sate/@-6.9024715,107.6187018,17z',
            ])
            ->assertSessionHas('status');

        $event = $this->invitation->events()->firstOrFail();
        $this->assertSame(-6.9024715, $event->latitude);
        $this->assertSame(107.6187018, $event->longitude);

        $this->actingAs($this->customer)
            ->post(route('customer.invitations.gifts.store', $this->invitation), [
                'type' => 'qris',
                'provider_name' => 'QRIS Nadia',
                'account_number' => 'ID1020001234',
                'account_holder' => 'Nadia Sari',
                'qris_image' => UploadedFile::fake()->image('qris-personal.png', 400, 400),
            ])
            ->assertSessionHas('status');

        $gift = $this->invitation->gifts()->firstOrFail();
        $this->assertSame('qris', $gift->type);
        $this->assertNotNull($gift->qris_image_path);
    }

    public function test_rsvp_records_session_and_note_and_csv_exports_cleanly(): void
    {
        $guest = Guest::query()->create([
            'invitation_id' => $this->invitation->id,
            'name' => 'Hendra Gunawan',
            'slug_token' => 'hendra-gunawan',
            'quota' => 3,
            'rsvp_status' => 'pending',
            'attending_count' => 0,
            'checkin_token' => 'CHK998877665',
        ]);

        $this->post(route('public.invitation.rsvp', 'nadia-fajar'), [
            'guest_token' => 'hendra-gunawan',
            'name' => 'Hendra Gunawan',
            'rsvp_status' => 'attending',
            'attending_count' => 2,
            'rsvp_session' => 'Akad Nikah',
            'rsvp_note' => 'Datang bersama istri',
        ])->assertRedirect();

        $guest->refresh();
        $this->assertSame('attending', $guest->rsvp_status);
        $this->assertSame('Akad Nikah', $guest->rsvp_session);
        $this->assertSame('Datang bersama istri', $guest->rsvp_note);

        $csvResponse = $this->actingAs($this->customer)
            ->get(route('customer.guests.export', $this->invitation));

        $csvResponse->assertOk();
        $csvContent = $csvResponse->streamedContent();
        $this->assertStringContainsString('Hendra Gunawan', $csvContent);
        $this->assertStringContainsString('Akad Nikah', $csvContent);
        $this->assertStringContainsString('Datang bersama istri', $csvContent);
    }

    public function test_wish_emoji_reactions_toggle_atomically_per_visitor(): void
    {
        $wish = Wish::query()->create([
            'invitation_id' => $this->invitation->id,
            'sender_name' => 'Tamu Doa',
            'message' => 'Semoga lancar dan bahagia selalu.',
            'is_approved' => true,
            'created_at' => now(),
        ]);

        $first = $this->postJson(route('public.invitation.wishes.react', ['nadia-fajar', $wish]), [
            'emoji' => 'heart',
        ]);
        $first->assertOk()->assertJson([
            'active' => true,
            'counts' => ['heart' => 1],
        ]);

        $second = $this->postJson(route('public.invitation.wishes.react', ['nadia-fajar', $wish]), [
            'emoji' => 'heart',
        ]);
        $second->assertOk()->assertJson([
            'active' => false,
            'counts' => ['heart' => 0],
        ]);
    }
}
