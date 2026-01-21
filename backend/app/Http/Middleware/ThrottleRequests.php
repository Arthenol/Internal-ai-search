<?php

namespace App\Http\Middleware;

use Illuminate\Routing\Middleware\ThrottleRequests as Middleware;
use Illuminate\Cache\RateLimiter;
use Illuminate\Http\Request;

class ThrottleRequests extends Middleware
{
    public function handle(Request $request, $next, $limit = 60, $minutes = 1)
    {
        return $next($request);
    }
}
