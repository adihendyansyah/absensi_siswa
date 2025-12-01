<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class RedirectIfAuthenticated
{
    public function handle($request, Closure $next, ...$guards)
    {
        if (Auth::check()) {
            $user = Auth::user();

            if ($user->role === 'guru') {
                return redirect()->route('dashboard.guru');
            }

            if ($user->role === 'siswa') {
                return redirect()->route('dashboard.siswa');
            }
        }

        return $next($request);
    }
}
