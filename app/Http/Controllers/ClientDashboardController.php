<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ClientDashboardController extends Controller
{
    public function index(Request $request): View
    {
        $client = $request->session()->get('client');
        abort_unless($client, 403);

        $orders = Order::where('customer_email', $client['email'])
            ->orderByDesc('created_at')
            ->get();

        return view('client.dashboard', [
            'client' => $client,
            'orders' => $orders,
            'brand' => config('mincity.brand'),
        ]);
    }
}
