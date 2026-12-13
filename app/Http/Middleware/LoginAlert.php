<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class LoginAlert
{
    public function handle(Request $request, Closure $next)
    {
        if (! $request->user()) {
            return redirect()->guest(route('login'))->with('error', 'Anda harus login terlebih dahulu');
        }

        return $next($request);
    }
}
