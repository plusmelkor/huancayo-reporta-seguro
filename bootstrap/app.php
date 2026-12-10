<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Alias del middleware de autorización por rol: ->middleware('rol:admin')
        $middleware->alias([
            'rol' => \App\Http\Middleware\VerificarRol::class,
        ]);

        // Usuarios no autenticados que intentan entrar a una página protegida.
        $middleware->redirectGuestsTo('/login');
        // Usuarios ya autenticados que abren /login o /registro.
        $middleware->redirectUsersTo('/reportes');
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
