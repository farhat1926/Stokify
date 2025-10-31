<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Setting;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Setting::first();
        $user = Auth::user();

        $layout = match ($user->role) {
            'Admin' => 'layouts.main',
            'Pengelola Gudang' => 'layouts.gudang',
            'Supply' => 'layouts.supply',
            default => 'layouts.main',
        };

        return view('page.pengaturan.settings', compact('settings', 'layout', 'user'));
    }


    public function update(Request $request)
    {
        $settings = Setting::first() ?? new Setting();

        $data = $request->only(['app_name', 'description', 'email', 'phone', 'address']);

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('logos', 'public');
        }

        $settings->fill($data)->save();

        return back()->with('success', 'Pengaturan berhasil diperbarui!');
    }
    public function profile()
    {
        $settings = \App\Models\Setting::first();

        $layout = match (Auth::user()->role) {
            'Admin' => 'layouts.main',
            'Pengelola Gudang' => 'layouts.gudang',
            'Supply' => 'layouts.supply',
            default => 'layouts.main',
        };

        return view('page.pengaturan.profile', compact('settings', 'layout'));
    }
}
