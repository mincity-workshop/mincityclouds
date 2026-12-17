<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ClientAuthController extends Controller
{
    public function login(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:120'],
        ]);

        $request->session()->put('client', [
            'name' => $data['name'],
            'email' => strtolower($data['email']),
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
