<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Tampilkan halaman login
    public function showLoginForm()
    {
        return view('page.products.reports.login');
    }

    // Proses login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $user = Auth::user();

            // Arahkan berdasarkan role user di database
            switch ($user->role) {
                case 'Admin':
                    return redirect()->intended('/admin');
                case 'Pengelola Gudang':
                    return redirect()->intended('/gudang');
                case 'Supply':
                    return redirect()->intended('/supply');
                default:
                    Auth::logout();
                    return back()->withErrors([
                        'email' => 'Anda tidak memiliki izin untuk mengakses sistem ini.',
                    ]);
            }
        }

        return back()->withErrors([
            'email' => 'Email atau password salah!',
        ]);
    }


    // Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}
