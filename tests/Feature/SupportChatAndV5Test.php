<?php

namespace Tests\Feature;

use App\Models\ChatConversation;
use App\Models\User;
use Database\Seeders\AppSettingSeeder;
use Database\Seeders\CatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SupportChatAndV5Test extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(AppSettingSeeder::class);
        $this->seed(CatalogSeeder::class);
    }

    public function test_guest_must_login_before_using_chat(): void
    {
        $this->get('/chat')->assertRedirect('/login');
        $this->postJson('/chat/messages', ['body' => 'Halo'])->assertUnauthorized();
    }

    public function test_customer_and_admin_can_exchange_chat_messages_with_unread_tracking(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $customer = User::factory()->create(['role' => 'customer', 'is_active' => true]);

        $this->actingAs($customer)
            ->postJson(route('customer.chat.store'), ['body' => 'Halo admin, mau tanya paket prioritas'])
            ->assertCreated()
            ->assertJsonPath('message.sender_role', 'customer');

        $conversation = ChatConversation::query()->where('user_id', $customer->id)->firstOrFail();
        $this->assertSame(1, $conversation->admin_unread_count);
        $this->assertSame(0, $conversation->customer_unread_count);

        $this->actingAs($admin)
            ->get(route('admin.chat.index', ['c' => $conversation->id]))
            ->assertOk()
            ->assertSee($customer->name)
            ->assertSee('Halo admin, mau tanya paket prioritas');

        $this->assertSame(0, $conversation->fresh()->admin_unread_count);

        $this->actingAs($admin)
            ->postJson(route('admin.chat.store', $conversation), ['body' => 'Halo kak, paket prioritas sudah termasuk video sampul.'])
            ->assertCreated()
            ->assertJsonPath('message.sender_role', 'admin');

        $this->assertSame(1, $conversation->fresh()->customer_unread_count);

        $this->actingAs($customer)
            ->getJson(route('customer.chat.messages'))
            ->assertOk()
            ->assertJsonCount(2, 'messages');

        $this->assertSame(0, $conversation->fresh()->customer_unread_count);
    }

    public function test_v5_visual_upgrades_render_cleanly(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('phone-3d-edge-right')
            ->assertSee('phone-3d-edge-bottom')
            ->assertSee('phone-glass-sheen')
            ->assertSee('Chat Admin Langsung');

        $this->get('/demo/boarding-pass')
            ->assertOk()
            ->assertSee('ticket-stub-half')
            ->assertSee('plane-icon-fly')
            ->assertSee('ticket-swipe-track')
            ->assertSee('Geser ke kanan untuk menyobek tiket');

        $this->get('/demo/nikahflix')
            ->assertOk()
            ->assertSee('cinema-reel-slide');
    }

    public function test_pwa_manifest_targets_admin_and_chat_renders_fullscreen(): void
    {
        $manifest = json_decode(file_get_contents(public_path('manifest.webmanifest')), true);
        $this->assertSame('/admin', $manifest['start_url'] ?? null);
        $this->assertSame('standalone', $manifest['display'] ?? null);
        $this->assertFileExists(public_path('sw.js'));
        $this->assertFileExists(public_path('icons/icon-192.png'));
        $this->assertFileExists(public_path('icons/icon-512.png'));

        $this->get('/')
            ->assertOk()
            ->assertSee('manifest.webmanifest')
            ->assertSee('apple-stage-copy')
            ->assertSee('landing-hd-1.jpg')
            ->assertDontSee('Undangan online yang rapi, ringan di HP, dan cepat dibuat.');

        $customer = User::factory()->create(['role' => 'customer', 'is_active' => true]);
        $this->actingAs($customer)
            ->get(route('customer.chat.index'))
            ->assertOk()
            ->assertSee('chat-wa-wallpaper');

        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $this->actingAs($admin)
            ->get(route('admin.chat.index'))
            ->assertOk()
            ->assertSee('chat-wa-wallpaper');
    }
}
