<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\CheckAdminSession;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        channels: base_path('routes/channels.php'),
    )
    ->withMiddleware(function (Illuminate\Foundation\Configuration\Middleware $middleware) {
        // 👇 TAMBAHKAN ALIAS ANDA DI SINI
        $middleware->alias([
            'admin.auth' => \App\Http\Middleware\CheckAdminSession::class,
            'pelanggan.auth' => \App\Http\Middleware\PelangganAuth::class,
        ]);

        $middleware->validateCsrfTokens(except: [
        'webhook/*' // Pengecualian untuk Midtrans
    ]);
        // Mungkin ada kode lain di sini, biarkan saja.
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();