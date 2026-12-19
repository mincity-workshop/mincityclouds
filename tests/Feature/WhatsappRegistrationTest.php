<?php

namespace Tests\Feature;

use App\Console\Commands\SendRdmExpiryReminders;
use App\Models\Order;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class WhatsappRegistrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'midtrans.server_key' => null,
            'midtrans.client_key' => null,
            'services.telegram.bot_token' => null,
            'services.telegram.chat_id' => null,
            'services.whatsapp.access_token' => null,
            'services.whatsapp.phone_number_id' => null,
        ]);
    }

    public function test_registration_requires_whatsapp_number(): void
    {
        $this->post(route('client.login'), [
            'name' => 'Madrasah Uji',
            'email' => 'uji@example.com',
        ])->assertSessionHasErrors('whatsapp');

        $this->post(route('client.login'), [
            'name' => 'Madrasah Uji',
            'email' => 'uji@example.com',
            'whatsapp' => '081234567890',
        ])->assertRedirect();

        $this->assertSame('6281234567890', session('client.whatsapp'));
    }

    public function test_order_stores_normalized_whatsapp_number(): void
    {
        $response = $this->postJson(route('orders.store'), [
            'item_code' => 'ppt-pai',
            'customer_name' => 'Madrasah Uji',
            'customer_email' => 'uji@example.com',
            'customer_whatsapp' => '081234567890',
        ]);

        $response->assertOk();

        $this->assertDatabaseHas('orders', [
            'invoice_id' => $response->json('invoice_id'),
            'customer_whatsapp' => '6281234567890',
        ]);
    }

    public function test_rdm_expiry_reminder_is_sent_two_weeks_before_expiry(): void
    {
        config([
            'services.whatsapp.access_token' => 'wa-test-token',
            'services.whatsapp.phone_number_id' => '123456789',
        ]);

        Http::fake([
            'graph.facebook.com/*' => Http::response(['success' => true]),
        ]);

        $order = Order::create([
            'invoice_id' => 'INV-RDM-REMINDER',
            'customer_name' => 'MTsN Uji',
            'customer_email' => 'rdm@example.com',
            'customer_whatsapp' => '081234567890',
            'item_code' => 'rdm-mts',
            'item_name' => 'Hosting RDM MTs',
            'price' => 350000,
            'status' => 'active',
            'expires_at' => now()->addDays(14)->toDateString(),
        ]);

        $this->artisan(SendRdmExpiryReminders::class)->assertSuccessful();

        Http::assertSent(function ($request) use ($order) {
            $body = json_decode($request->body(), true);

            return str_contains($request->url(), 'graph.facebook.com/v21.0/123456789/messages')
                && $request->hasHeader('Authorization', 'Bearer wa-test-token')
                && $body['to'] === '6281234567890'
                && str_contains($body['text']['body'], $order->invoice_id)
                && str_contains($body['text']['body'], '2 pekan');
        });

        $this->assertNotNull($order->fresh()->wa_reminder_sent_at);
    }
}
