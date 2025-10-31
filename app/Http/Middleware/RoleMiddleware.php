<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        if (!Auth::check()) {
            // Kalau belum login → ke halaman login
            return redirect('/login');
        }

        $user = Auth::user();

        // Jika role user tidak ada dalam daftar role yang diizinkan
        if (!in_array($user->role, $roles)) {
            // Kembalikan ke dashboard sesuai rolenya
            switch ($user->role) {
                case 'Admin':
                    return redirect('/admin');
                case 'Pengelola Gudang':
                    return redirect('/gudang');
                case 'Supply':
                    return redirect('/supply');
                default:
                    Auth::logout();
                    return redirect('/login')->withErrors(['email' => 'Akses ditolak.']);
            }
        }

        return $next($request);
    }
}
