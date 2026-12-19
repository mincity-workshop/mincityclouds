<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ClientAuthController extends Controller
{
    public function login(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:120'],
            'whatsapp' => ['required', 'string', 'max:30', 'regex:/^[0-9+\-\s]{8,20}$/'],
        ], [
            'whatsapp.required' => 'Nomor WhatsApp wajib diisi.',
            'whatsapp.regex' => 'Format nomor WhatsApp tidak valid.',
        ]);

        $request->session()->put('client', [
            'name' => $data['name'],
            'email' => strtolower($data['email']),
            'whatsapp' => Order::normalizeWhatsapp($data['whatsapp']),
        ]);

        $intended = $request->input('intended');
        if ($intended === 'checkout') {
            // the front-end will re-open checkout; just go home
            return redirect()->route('home')->with('open_checkout', true);
        }

        return redirect()->route('client.dashboard')->with('status', 'Berhasil masuk ke Client Area.');
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->forget('client');

        return redirect()->route('home')->with('status', 'Anda telah keluar.');
    }
}
