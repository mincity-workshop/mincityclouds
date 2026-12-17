<?php

namespace Tests\Feature;

use App\Models\Order;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LandingPortalTest extends TestCase
{
    use RefreshDatabase;

    public function test_landing_page_shows_active_madrasah_portal_links(): void
    {
        Order::create([
            'invoice_id' => 'INV-ACTIVE-1',
            'customer_name' => 'MA Sumber Ilmu',
            'customer_email' => 'ma@example.com',
            'item_code' => 'rdm-madrasah',
            'item_name' => 'Hosting RDM - Paket MI/MTs/MA',
            'price' => 250000,
            'status' => 'active',
            'subdomain' => 'masumberilmu.mincity.my.id',
            'service_url' => 'https://masumberilmu.mincity.my.id',
            'nsm' => '131273020001',
            'jenjang' => 'MA',
        ]);

        Order::create([
            'invoice_id' => 'INV-PENDING-1',
            'customer_name' => 'MTs Tidak Tampil',
            'customer_email' => 'mts@example.com',
            'item_code' => 'rdm-madrasah',
            'item_name' => 'Hosting RDM - Paket MI/MTs/MA',
            'price' => 250000,
            'status' => 'pending',
            'subdomain' => 'mtshidden.mincity.my.id',
            'service_url' => 'https://mtshidden.mincity.my.id',
            'jenjang' => 'MTs',
        ]);

        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('Portal Madrasah Aktif');
        $response->assertSee('MA Sumber Ilmu');
        $response->assertSee('https://masumberilmu.mincity.my.id');
        $response->assertDontSee('MTs Tidak Tampil');
    }

    public function test_landing_page_portal_is_grouped_by_jenjang_category(): void
    {
        Order::create([
            'invoice_id' => 'INV-RA-1',
            'customer_name' => 'RA Al Hidayah',
            'customer_email' => 'ra@example.com',
            'item_code' => 'rdm-ra',
            'item_name' => 'Hosting RDM - Paket RA',
            'price' => 150000,
            'status' => 'active',
            'subdomain' => 'ra-alhidayah.mincity.my.id',
            'service_url' => 'https://ra-alhidayah.mincity.my.id',
            'jenjang' => 'RA',
        ]);

        Order::create([
            'invoice_id' => 'INV-MA-2',
            'customer_name' => 'MA Nurul Amal',
            'customer_email' => 'ma2@example.com',
            'item_code' => 'rdm-madrasah',
            'item_name' => 'Hosting RDM - Paket MI/MTs/MA',
            'price' => 250000,
            'status' => 'active',
            'subdomain' => 'ma-nurulamal.mincity.my.id',
            'service_url' => 'https://ma-nurulamal.mincity.my.id',
            'jenjang' => 'MA',
        ]);

        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('RA (Raudhatul Athfal)');
        $response->assertSee('MA (Madrasah Aliyah)');
        $response->assertSee('RA Al Hidayah');
        $response->assertSee('MA Nurul Amal');
        $response->assertSee('data-category="RA"', false);
        $response->assertSee('data-category="MA"', false);
    }
}
