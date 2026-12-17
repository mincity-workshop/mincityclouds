<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $activeOrders = Order::query()
            ->where('status', 'active')
            ->get(['id', 'item_code', 'jenjang', 'customer_email', 'customer_name', 'subdomain', 'service_url', 'nsm']);

        $jenjangCounts = ['RA' => 0, 'MI' => 0, 'MTs' => 0, 'MA' => 0];
        $seen = [];

        foreach ($activeOrders as $order) {
            $jenjang = $order->jenjang ?: ($order->item_code === 'rdm-ra' ? 'RA' : null);
            if (! $jenjang || ! isset($jenjangCounts[$jenjang])) {
                continue;
            }

            $key = $jenjang.'|'.strtolower($order->subdomain ?: $order->customer_email ?: (string) $order->id);
            if (isset($seen[$key])) {
                continue;
            }

            $seen[$key] = true;
            $jenjangCounts[$jenjang]++;
        }

        $portalLinks = $activeOrders
            ->filter(fn (Order $order) => filled($order->service_url) || filled($order->subdomain))
            ->map(function (Order $order) {
                $url = $order->normalized_service_url;
                if (! $url && $order->subdomain) {
                    $url = 'https://'.ltrim($order->subdomain, '/');
                }

                return [
                    'name' => $order->customer_name,
                    'jenjang' => $order->jenjang ?: ($order->item_code === 'rdm-ra' ? 'RA' : null),
                    'url' => $url,
                    'host' => $order->subdomain ?: parse_url((string) $url, PHP_URL_HOST),
                    'nsm' => $order->nsm,
                ];
            })
            ->filter(fn (array $item) => filled($item['url']))
            ->unique('url')
            ->sortBy('name')
            ->values();

        $jenjangMeta = [
            'RA' => ['label' => 'RA (Raudhatul Athfal)', 'icon' => 'fa-child-reaching', 'color' => 'red'],
            'MI' => ['label' => 'MI (Madrasah Ibtidaiyah)', 'icon' => 'fa-school', 'color' => 'blue'],
            'MTs' => ['label' => 'MTs (Madrasah Tsanawiyah)', 'icon' => 'fa-building-columns', 'color' => 'amber'],
            'MA' => ['label' => 'MA (Madrasah Aliyah)', 'icon' => 'fa-user-graduate', 'color' => 'emerald'],
        ];

        $portalGroups = collect($jenjangMeta)->map(function (array $meta, string $key) use ($portalLinks) {
            return array_merge($meta, [
                'key' => $key,
                'items' => $portalLinks->where('jenjang', $key)->values(),
            ]);
        })->values();

        $portalOther = $portalLinks->filter(fn (array $item) => ! in_array($item['jenjang'], array_keys($jenjangMeta), true))->values();
        if ($portalOther->isNotEmpty()) {
            $portalGroups->push([
                'key' => 'Lainnya',
                'label' => 'Lainnya',
                'icon' => 'fa-building-circle-check',
                'color' => 'gray',
                'items' => $portalOther,
            ]);
        }

        return view('pages.home', [
            'brand' => config('mincity.brand'),
            'packages' => config('mincity.packages'),
            'products' => config('mincity.products'),
            'jenjangCounts' => $jenjangCounts,
            'totalLembaga' => array_sum($jenjangCounts),
            'portalLinks' => $portalLinks,
            'portalGroups' => $portalGroups,
        ]);
    }
}
