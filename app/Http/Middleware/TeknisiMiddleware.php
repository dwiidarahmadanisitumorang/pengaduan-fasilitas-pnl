<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class TeknisiMiddleware
{
    public function handle($request, Closure $next)
    {
        if (!Auth::guard('teknisi')->check()) {
            return redirect()->route('teknisi.login')->with('error', 'Silakan login sebagai teknisi!');
        }

        return $next($request);
    }
}
