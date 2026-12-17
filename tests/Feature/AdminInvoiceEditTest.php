<?php

namespace Tests\Feature;

use App\Models\Order;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminInvoiceEditTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_open_invoice_edit_page(): void
    {
        $order = $this->createOrder();

        $this->withSession(['is_admin' => true])
            ->get(route('admin.orders.edit', $order))
            ->assertOk()
            ->assertSee($order->invoice_id);
    }

    public function test_admin_can_update_invoice_data(): void
    {
        $order = $this->createOrder();
        $itemCode = config('mincity.products.0.code');

        $this->withSession(['is_admin' => true])
            ->put(route('admin.orders.update_details', $order), [
                'invoice_id' => 'INV-EDITED-001',
                'invoice_date' => '2026-01-15T10:30',
                'status' => 'active',
                'payment_method' => 'Transfer Bank',
                'payment_id' => 'TRX-123',
                'customer_name' => 'Madrasah Updated',
                'customer_email' => 'updated@example.com',
                'item_code' => $itemCode,
                'price' => 999000,
                'service_url' => 'https://updated.mincity.my.id',
                'subdomain' => 'updated',
                'nsm' => '1234567890',
                'npsn' => '20256789',
                'rdm_token' => 'token-baru',
            ])
            ->assertRedirect(route('admin.orders.index'));

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'invoice_id' => 'INV-EDITED-001',
            'customer_name' => 'Madrasah Updated',
            'customer_email' => 'updated@example.com',
            'item_code' => $itemCode,
            'price' => 999000,
            'status' => 'active',
            'payment_method' => 'Transfer Bank',
            'payment_id' => 'TRX-123',
            'subdomain' => 'updated.mincity.my.id',
            'nsm' => '1234567890',
            'npsn' => '20256789',
        ]);

        $order->refresh();
        $this->assertSame('2026-01-15 10:30:00', $order->created_at->toDateTimeString());
        $this->assertSame('token-baru', $order->rdm_token);
    }

    public function test_custom_item_code_is_preserved_when_editing(): void
    {
        $order = $this->createOrder(['item_code' => 'custom-layanan', 'item_name' => 'Layanan Custom']);

        $this->withSession(['is_admin' => true])
            ->put(route('admin.orders.update_details', $order), [
                'invoice_id' => $order->invoice_id,
                'invoice_date' => '2026-02-01T09:00',
                'status' => 'pending',
                'customer_name' => $order->customer_name,
                'customer_email' => $order->customer_email,
                'item_code' => 'custom-layanan',
                'price' => 125000,
            ])
            ->assertRedirect(route('admin.orders.index'));

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'item_code' => 'custom-layanan',
            'item_name' => 'Layanan Custom',
            'price' => 125000,
        ]);
    }

    public function test_guest_cannot_open_invoice_edit_page(): void
    {
        $order = $this->createOrder();

        $this->get(route('admin.orders.edit', $order))
            ->assertRedirect(route('admin.login'));
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function createOrder(array $attributes = []): Order
    {
        return Order::create(array_merge([
            'invoice_id' => 'INV-TEST-001',
            'customer_name' => 'Madrasah Contoh',
            'customer_email' => 'customer@example.com',
            'item_code' => config('mincity.packages.0.code'),
            'item_name' => config('mincity.packages.0.name'),
            'price' => 150000,
            'status' => 'pending',
        ], $attributes));
    }
}
