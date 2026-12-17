<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function index(): View
    {
        return view('admin.settings', [
            'brand' => config('mincity.brand'),
            'logoUrl' => Setting::logoUrl(),
            'companyLogo' => Setting::get('company_logo'),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'company_logo' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp,svg', 'max:2048'],
        ]);

        if ($request->hasFile('company_logo')) {
            $file = $request->file('company_logo');
            $dir = public_path('uploads');
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $name = 'company-logo-' . time() . '.' . $file->getClientOriginalExtension();
            $file->move($dir, $name);
            Setting::set('company_logo', 'uploads/' . $name);
        }

        return back()->with('status', 'Pengaturan logo berhasil disimpan.');
    }
}
