<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class LevelMiddleware
{
    public function handle($request, Closure $next, $level)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        if (Auth::user()->level !== $level) {
            abort(403, 'Anda tidak memiliki akses.');
        }

        return $next($request);
    }
}
