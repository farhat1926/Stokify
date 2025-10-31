<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;
use App\Models\UserActivity;

class LogUserActivity
{
    public function handle($request, Closure $next)
    {
        $response = $next($request);

        if (Auth::check()) {
            UserActivity::create([
                'user_id' => Auth::id(),
                'activity' => $request->method() . ' ' . $request->path(),
                'ip_address' => $request->ip(),
            ]);
        }

        return $response;
    }
}
