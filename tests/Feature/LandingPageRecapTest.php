<?php

namespace Tests\Feature;

use App\Models\Order;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LandingPageRecapTest extends TestCase
{
    use RefreshDatabase;

    public function test_landing_page_shows_active_institution_counts_by_jenjang(): void
    {
        Order::create($this->orderAttributes(['invoice_id' => 'INV-RA-1', 'item_code' => 'rdm-ra', 'jenjang' => 'RA', 'subdomain' => 'ra1.mincity.my.id']));
        Order::create($this->orderAttributes(['invoice_id' => 'INV-MI-1', 'item_code' => 'rdm-madrasah', 'jenjang' => 'MI', 'subdomain' => 'mi1.mincity.my.id']));
        Order::create($this->orderAttributes(['invoice_id' => 'INV-MTS-1', 'item_code' => 'rdm-madrasah', 'jenjang' => 'MTs', 'subdomain' => 'mts1.mincity.my.id']));
        Order::create($this->orderAttributes(['invoice_id' => 'INV-MA-1', 'item_code' => 'rdm-madrasah', 'jenjang' => 'MA', 'subdomain' => 'ma1.mincity.my.id']));
        Order::create($this->orderAttributes(['invoice_id' => 'INV-MA-2', 'item_code' => 'rdm-madrasah', 'jenjang' => 'MA', 'subdomain' => 'ma2.mincity.my.id', 'customer_email' => 'other@example.com']));
        Order::create($this->orderAttributes(['invoice_id' => 'INV-CANCEL', 'item_code' => 'rdm-madrasah', 'jenjang' => 'MI', 'status' => 'cancelled', 'subdomain' => 'mi2.mincity.my.id', 'customer_email' => 'cancel@example.com']));

        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('Lembaga yang Menggunakan Mincity Cloud');
        $response->assertViewHas('jenjangCounts', [
            'RA' => 1,
            'MI' => 1,
            'MTs' => 1,
            'MA' => 2,
        ]);
        $response->assertViewHas('totalLembaga', 5);
    }

    /**
     * @param  array<string, mixed>  $attributes
     * @return array<string, mixed>
     */
    private function orderAttributes(array $attributes = []): array
    {
        return array_merge([
            'customer_name' => 'Madrasah Contoh',
            'customer_email' => 'madrasah@example.com',
            'item_name' => 'Hosting RDM',
            'price' => 150000,
            'status' => 'active',
            'payment_url' => null,
            'nsm' => null,
            'npsn' => null,
            'rdm_token' => null,
        ], $attributes);
    }
}
