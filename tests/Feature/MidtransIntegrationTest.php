<?php

namespace Tests\Feature;

use App\Models\Order;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class MidtransIntegrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'midtrans.server_key' => 'SB-Mid-server-test',
            'midtrans.client_key' => 'SB-Mid-client-test',
            'midtrans.is_production' => false,
            'services.telegram.bot_token' => null,
            'services.telegram.chat_id' => null,
            'services.whatsapp.access_token' => null,
            'services.whatsapp.phone_number_id' => null,
        ]);
    }

    public function test_order_creates_midtrans_snap_transaction(): void
    {
        Http::fake([
            'api.sandbox.midtrans.com/snap/v1/transactions' => Http::response([
                'token' => 'snap-token-abc',
                'redirect_url' => 'https://app.sandbox.midtrans.com/snap/v2/token/snap-token-abc',
            ]),
        ]);

        $response = $this->postJson(route('orders.store'), [
            'item_code' => 'ppt-pai',
            'customer_name' => 'Madrasah Uji',
            'customer_email' => 'uji@example.com',
            'customer_whatsapp' => '081234567890',
        ]);

        $response->assertOk()
            ->assertJsonPath('snap_token', 'snap-token-abc')
            ->assertJsonPath('payment_url', 'https://app.sandbox.midtrans.com/snap/v2/token/snap-token-abc');

        Http::assertSent(function ($request) use ($response) {
            $body = json_decode($request->body(), true);

            return $request->url() === 'https://api.sandbox.midtrans.com/snap/v1/transactions'
                && $request->hasHeader('Content-Type', 'application/json')
                && $body['transaction_details']['gross_amount'] === 150000
                && $body['transaction_details']['order_id'] === $response->json('invoice_id');
        });

        $this->assertDatabaseHas('orders', [
            'invoice_id' => $response->json('invoice_id'),
            'payment_url' => 'https://app.sandbox.midtrans.com/snap/v2/token/snap-token-abc',
            'status' => 'pending',
        ]);
    }

    public function test_midtrans_notification_updates_order_status_with_valid_signature(): void
    {
        $order = Order::create([
            'invoice_id' => 'INV-MIDTRANS-1',
            'customer_name' => 'Madrasah Uji',
            'customer_email' => 'uji@example.com',
            'item_code' => 'ppt-pai',
            'item_name' => 'Bundle PPT Interaktif PAI',
            'price' => 150000,
            'status' => 'pending',
        ]);

        $payload = [
            'order_id' => $order->invoice_id,
            'status_code' => '200',
            'gross_amount' => '150000',
            'transaction_status' => 'settlement',
            'payment_type' => 'bank_transfer',
            'transaction_id' => 'TRX-123456',
        ];
        $payload['signature_key'] = hash('sha512', $payload['order_id'].$payload['status_code'].$payload['gross_amount'].'SB-Mid-server-test');

        $this->postJson(route('midtrans.notification'), $payload)->assertOk();

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'processing',
            'payment_method' => 'bank_transfer',
            'payment_id' => 'TRX-123456',
        ]);
    }

    public function test_midtrans_notification_ignores_invalid_signature_without_updating_order(): void
    {
        Order::create([
            'invoice_id' => 'INV-MIDTRANS-2',
            'customer_name' => 'Madrasah Uji',
            'customer_email' => 'uji@example.com',
            'item_code' => 'ppt-pai',
            'item_name' => 'Bundle PPT Interaktif PAI',
            'price' => 150000,
            'status' => 'pending',
        ]);

        $this->postJson(route('midtrans.notification'), [
            'order_id' => 'INV-MIDTRANS-2',
            'status_code' => '200',
            'gross_amount' => '150000',
            'transaction_status' => 'settlement',
            'signature_key' => 'bad-signature',
        ])->assertOk()->assertJson(['message' => 'Ignored: invalid signature.']);

        $this->assertDatabaseHas('orders', [
            'invoice_id' => 'INV-MIDTRANS-2',
            'status' => 'pending',
        ]);
    }
}
