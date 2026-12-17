<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (session('is_admin')) {
            return redirect()->route('admin.orders.index');
        }
        return view('admin.login', ['brand' => config('mincity.brand')]);
    }

    public function login(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $adminEmail = strtolower((string) env('ADMIN_EMAIL', 'admin@mincity.my.id'));
        $adminPassword = (string) env('ADMIN_PASSWORD', 'admin123');
        $adminName = (string) env('ADMIN_NAME', 'Admin Mincity');

        $ok = strtolower($data['email']) === $adminEmail && hash_equals($adminPassword, $data['password']);
        if (!$ok) {
            return back()->withErrors(['email' => 'Email atau password admin salah.'])->withInput();
        }

        $request->session()->put('is_admin', true);
        $request->session()->put('admin_name', $adminName);
        $request->session()->regenerate();

        return redirect()->route('admin.orders.index')->with('status', 'Berhasil masuk ke Admin Panel.');
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->forget(['is_admin', 'admin_name']);
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home')->with('status', 'Admin telah keluar.');
    }
}
