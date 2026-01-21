<?php

return [

    // View template paths
    'paths' => [
        resource_path('views'),
    ],

    // Compiled Blade templates path
    'compiled' => env(
        'VIEW_COMPILED_PATH',
        realpath(storage_path('framework/views'))
    ),

];
