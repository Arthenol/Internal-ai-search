<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\RedirectIfAuthenticated as Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RedirectIfAuthenticated extends Middleware
{
    public function handle(Request $request, $next, ...$guards)
    {
        if (Auth::check()) {
            return redirect('/');
        }

        return $next($request);
    }
}
