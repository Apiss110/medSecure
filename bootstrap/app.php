<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Illuminate\Support\Facades\Log;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // 1. Mendaftarkan Alias Middleware MFA kamu
        $middleware->alias([
            'mfa' => \App\Http\Middleware\EnsureMfaVerified::class,
        ]);

        // 🌟 2. MENDAFTARKAN SECURITY HEADERS SEBAGAI MIDDLEWARE GLOBAL
        $middleware->append(\App\Http\Middleware\AddSecurityHeaders::class);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*'),
        );

        $exceptions->reportable(function (HttpException $e) {
            if ($e->getStatusCode() === 403) {
                Log::warning('⛔ Pelanggaran Hak Akses Dideteksi (RBAC Bypass Attempt)', [
                    'akses_url'   => request()->fullUrl(),
                    'oleh_user'   => auth()->user() ? auth()->user()->email : 'Guest/Anonymous',
                    'nama_staf'   => auth()->user() ? auth()->user()->name : 'Tidak Dikenal',
                    'ip_address'  => request()->ip(),
                ]);
            }
        });
    })->create();