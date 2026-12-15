<?php

namespace Tests\Feature;

use App\Models\EventType;
use App\Models\Invitation;
use App\Models\Order;
use App\Models\Package;
use App\Models\Promo;
use App\Models\Theme;
use App\Models\User;
use App\Services\Qris\QrisCrc16;
use App\Services\Qris\QrisParser;
use App\Services\Qris\QrisSettingsService;
use App\Services\Qris\QrisValidator;
use Database\Seeders\AppSettingSeeder;
use Database\Seeders\CatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class OrderAndPaymentFlowTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $customer;

    private Invitation $invitation;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
        Storage::fake('public');
        $this->seed([AppSettingSeeder::class, CatalogSeeder::class]);

        $this->admin = User::query()->create([
            'name' => 'Admin Verifier',
            'email' => 'admin-pay@ceritahari.id',
            'role' => 'admin',
            'is_active' => true,
            'password' => 'Secret123!',
        ]);

        $this->customer = User::query()->create([
            'name' => 'Dina Kusuma',
            'email' => 'dina@example.com',
            'phone' => '081234567891',
            'role' => 'customer',
            'is_active' => true,
            'password' => 'Password123!',
        ]);

        $wedding = EventType::query()->where('code', 'wedding')->firstOrFail();
        $theme = Theme::query()->where('code', 'editorial-ivory')->firstOrFail();

        $this->invitation = Invitation::query()->create([
            'user_id' => $this->customer->id,
            'event_type_id' => $wedding->id,
            'theme_id' => $theme->id,
            'slug' => 'dina-arif',
            'title' => 'Pernikahan Dina & Arif',
            'status' => 'draft',
        ]);
    }

    private function seedStaticQris(): void
    {
        $merchantAccount = '0014ID.CO.QRIS.WWW0206123456';
        $tag26 = '26'.str_pad((string) strlen($merchantAccount), 2, '0', STR_PAD_LEFT).$merchantAccount;
        $body = '000201010211'.$tag26.'5204549953033605802ID5911CERITA HARI6007BANDUNG6304';
        $validQris = $body.QrisCrc16::calculate($body);

        app(QrisSettingsService::class)->save($validQris, $this->admin->id);
    }

    public function test_checkout_fails_explicitly_when_static_qris_is_not_configured(): void
    {
        $package = Package::query()->where('code', 'dasar')->firstOrFail();

        $this->actingAs($this->customer)
            ->post(route('customer.orders.store', $this->invitation), [
                'package_id' => $package->id,
            ])
            ->assertSessionHas('error');

        $this->assertDatabaseCount('orders', 0);
    }

    public function test_full_qris_checkout_reject_reupload_and_admin_approval_publishes_invitation(): void
    {
        $this->seedStaticQris();
        $package = Package::query()->where('code', 'lengkap')->firstOrFail();
        $promo = Promo::query()->where('code', 'LAUNCH20')->firstOrFail();

        $this->actingAs($this->customer)
            ->post(route('customer.orders.store', $this->invitation), [
                'package_id' => $package->id,
                'promo_code' => $promo->code,
            ])
            ->assertRedirect();

        $order = Order::query()->firstOrFail();
        $this->assertSame('unpaid', $order->status);
        $this->assertSame(99000, $order->base_amount);
        $this->assertSame(19800, $order->discount_amount);
        $this->assertGreaterThan(0, $order->unique_code_amount);
        $this->assertSame(99000 - 19800 + $order->unique_code_amount, $order->total_amount);

        $qrisCheck = QrisValidator::validate($order->qris_dynamic_payload);
        $this->assertTrue($qrisCheck['valid']);
        $parsed = QrisParser::parse($order->qris_dynamic_payload);
        $this->assertSame('12', $parsed['pointOfInitiation']);
        $this->assertSame((string) $order->total_amount, $parsed['amount']);

        $this->actingAs($this->customer)
            ->post(route('customer.orders.upload-proof', $order), [
                'sender_name' => 'Dina Kusuma',
                'paid_amount_claimed' => $order->total_amount,
                'proof_image' => UploadedFile::fake()->image('bukti-1.jpg', 600, 800),
            ])
            ->assertRedirect(route('customer.orders.show', $order));

        $order->refresh();
        $this->assertSame('pending_verification', $order->status);

        $this->actingAs($this->admin)
            ->post(route('admin.payments.reject', $order), [
                'rejection_reason' => 'Foto bukti buram, mohon unggah ulang.',
            ])
            ->assertSessionHas('status');

        $order->refresh();
        $this->assertSame('rejected', $order->status);

        $this->actingAs($this->customer)
            ->post(route('customer.orders.upload-proof', $order), [
                'sender_name' => 'Dina Kusuma',
                'paid_amount_claimed' => $order->total_amount,
                'proof_image' => UploadedFile::fake()->image('bukti-2.jpg', 600, 800),
            ])
            ->assertRedirect(route('customer.orders.show', $order));

        $this->actingAs($this->admin)
            ->post(route('admin.payments.approve', $order))
            ->assertSessionHas('status');

        $order->refresh();
        $this->invitation->refresh();
        $promo->refresh();

        $this->assertSame('paid', $order->status);
        $this->assertNotNull($order->paid_at);
        $this->assertSame('active', $this->invitation->status);
        $this->assertSame($package->id, $this->invitation->package_id);
        $this->assertNotNull($this->invitation->published_at);
        $this->assertNotNull($this->invitation->expires_at);
        $this->assertSame(1, $promo->used_count);
    }
}
