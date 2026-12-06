<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Alias para proteger rutas por rol: ->middleware('role:gerente')
        $middleware->alias([
            'role' => \App\Http\Middleware\RoleMiddleware::class,
        ]);

        // Invitado que intenta entrar a una ruta protegida -> login
        $middleware->redirectGuestsTo(fn () => route('login'));

        // Usuario ya autenticado que abre /login o /registro -> su dashboard
        $middleware->redirectUsersTo(
            fn (Request $request) => route($request->user()->dashboardRoute())
        );

        // Railway entrega el tráfico HTTPS a través de un proxy:
        // se confía en sus cabeceras para generar URLs https://
        $middleware->trustProxies(at: '*');
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();