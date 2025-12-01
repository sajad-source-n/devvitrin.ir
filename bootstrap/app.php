<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Foundation\Configuration\Exceptions;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {

        $middleware->alias([

            // Spatie Permission  (مسیر درست برای نسخه تو)
            'role' => \Spatie\Permission\Middleware\RoleMiddleware::class,
            'permission' => \Spatie\Permission\Middleware\PermissionMiddleware::class,
            'role_or_permission' => \Spatie\Permission\Middleware\RoleOrPermissionMiddleware::class,

            // Custom middlewares
            'admin' => \App\Http\Middleware\AdminAuth::class,
            'permission_redirect' => \App\Http\Middleware\PermissionRedirect::class,
        ]);



    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })
    ->create();
