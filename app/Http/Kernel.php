<?php

namespace App\Http;

use Illuminate\Foundation\Http\Kernel as HttpKernel;

class Kernel extends HttpKernel
{
    /**
     * The application's route middleware.
     *
     * These middleware may be assigned to groups or used individually.
     *
     * @var array<string, string>
     */
    protected $routeMiddleware = [
        'admin_user' => \App\Http\Middleware\CheckAdminUser::class,
    ];

    protected $middlewareGroups = [
        'api' => [
            \App\Http\Middleware\CorsMiddleware::class,
        ],
    ];
}
