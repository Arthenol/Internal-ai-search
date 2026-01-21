<?php

namespace App\Http\Middleware;

use Illuminate\Routing\Middleware\ValidateSignature as Middleware;
use Illuminate\Http\Request;

class ValidateSignature extends Middleware
{
    protected $except = [
        'api/webhook/*',
    ];
}
