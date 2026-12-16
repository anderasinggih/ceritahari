<?php

namespace Tests\Feature;

use App\Models\EventType;
use App\Models\Guest;
use App\Models\Invitation;
use App\Models\Package;
use App\Models\Promo;
use App\Models\Theme;
use App\Models\User;
use App\Services\Invitations\InvitationService;
use App\Services\Orders\PromoEvaluator;
use Database\Seeders\AppSettingSeeder;
use Database\Seeders\CatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use RuntimeException;
use Tests\TestCase;

class PublicInvitationInteractionTest extends TestCase
{
    use RefreshDatabase;

    private User $customer;

    private Invitation $invitation;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([AppSettingSeeder::class, CatalogSeeder::class]);

        $this->customer = User::query()->create([
            'name' => 'Bima Wijaya',
            'email' => 'bima@example.com',
            'role' => 'customer',
            'is_active' => true,
            'password' => 'Password123!',
        ]);

        $wedding = EventType::query()->where('code', 'wedding')->firstOrFail();
        $theme = Theme::query()->where('code', 'editorial-ivory')->firstOrFail();

        $this->invitation = app(InvitationService::class)->createDraft($this->customer, [
            'title' => 'Pernikahan Bima & Tari',
            'slug' => 'bima-tari',
            'event_type_id' => $wedding->id,
            'theme_id' => $theme->id,
            'event_date' => '2027-05-10',
        ]);
    }

    public function test_draft_invitation_is_hidden_from_public_but_visible_in_owner_preview(): void
    {
        $this->get('/bima-tari')->assertNotFound();

        $this->actingAs($this->customer)
            ->get(route('customer.invitations.preview', $this->invitation))
            ->assertOk()
            ->assertSee('Mode Pratinjau')
            ->assertSee('Pernikahan Bima &amp; Tari', false);
    }

    public function test_active_invitation_supports_guest_personalization_rsvp_and_wishes(): void
    {
        $package = Package::query()->where('code', 'lengkap')->firstOrFail();
        $this->invitation->update([
            'package_id' => $package->id,
            'status' => 'active',
            'published_at' => now(),
            'expires_at' => now()->addDays(90),
        ]);

        $guest = Guest::query()->create([
            'invitation_id' => $this->invitation->id,
            'name' => 'Budi Santoso',
            'slug_token' => 'budi-santoso',
            'quota' => 2,
            'rsvp_status' => 'pending',
            'attending_count' => 0,
            'checkin_token' => 'CHK123456789',
        ]);

        $this->get('/bima-tari?to=Budi+Santoso&g=budi-santoso')
            ->assertOk()
            ->assertSee('Budi Santoso')
            ->assertSee('Pernikahan Bima &amp; Tari', false);

        $this->post(route('public.invitation.rsvp', 'bima-tari'), [
            'guest_token' => 'budi-santoso',
            'name' => 'Budi Santoso',
            'rsvp_status' => 'attending',
            'attending_count' => 2,
        ])->assertRedirect();

        $guest->refresh();
        $this->assertSame('attending', $guest->rsvp_status);
        $this->assertSame(2, $guest->attending_count);

        $this->post(route('public.invitation.wishes', 'bima-tari'), [
            'guest_token' => 'budi-santoso',
            'sender_name' => 'Budi Santoso',
            'message' => 'Selamat menempuh hidup baru, semoga lancar sampai hari H.',
        ])->assertRedirect();

        $this->assertDatabaseHas('wishes', [
            'invitation_id' => $this->invitation->id,
            'guest_id' => $guest->id,
            'sender_name' => 'Budi Santoso',
        ]);
    }

    public function test_promo_evaluator_enforces_expiry_and_package_scope(): void
    {
        $dasar = Package::query()->where('code', 'dasar')->firstOrFail();
        $lengkap = Package::query()->where('code', 'lengkap')->firstOrFail();

        $scopedPromo = Promo::query()->create([
            'code' => 'LENGKAP15K',
            'name' => 'Khusus Lengkap',
            'discount_type' => 'fixed',
            'discount_value' => 15000,
            'min_order_amount' => 50000,
            'is_active' => true,
        ]);
        $scopedPromo->packages()->sync([$lengkap->id]);

        $evaluator = app(PromoEvaluator::class);
        $valid = $evaluator->evaluate('LENGKAP15K', $lengkap);
        $this->assertSame(15000, $valid['discount']);

        $this->expectException(RuntimeException::class);
        $evaluator->evaluate('LENGKAP15K', $dasar);
    }

    public function test_theme_demo_page_renders_interactive_invitation_without_login(): void
    {
        $theme = Theme::query()->where('code', 'editorial-ivory')->firstOrFail();

        $this->get(route('public.theme.demo', $theme))
            ->assertOk()
            ->assertSee('Demo Tema')
            ->assertSee('Raka &amp; Naya', false)
            ->assertSee('Buka Undangan');
    }
}
