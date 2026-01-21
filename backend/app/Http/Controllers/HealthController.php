<?php

namespace App\Http\Controllers;

class HealthController extends Controller
{
    // simple health check
    public function check()
    {
        return response()->json([
            'status' => 'healthy',
            'timestamp' => now()->toIso8601String(),
            'version' => config('app.version', '1.0.0'),
        ]);
    }
}
