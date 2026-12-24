<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Spatie\Permission\Middleware\RoleMiddleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias(['role' => RoleMiddleware::class]);
        $middleware->redirectGuestsTo(fn (Request $request) =>
            $request->is('peserta/*', 'logout-peserta') || $request->routeIs('login.siswa', 'login.siswa.submit')
                ? route('login.siswa')
                : route('login')
        );
        $middleware->redirectUsersTo(fn (Request $request) =>
            $request->routeIs('login.siswa', 'login.siswa.submit')
                ? route('peserta.dashboard')
                : (auth('web')->user()?->hasRole('instruktur') ? route('instruktur.dashboard') : route('dashboard'))
        );
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
