<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Throwable;

class Handler extends ExceptionHandler
{
    // Don't flash these inputs to session on validation errors
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    // Exception handling callbacks
    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            //
        });
    }
}
