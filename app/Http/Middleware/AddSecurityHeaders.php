<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AddSecurityHeaders
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // 🛡️ ATURAN CSP BALI (Bebas, Aman, Lancar Jaya untuk Lingkungan Dev & Semua Jalur Vite/CDN)
        $cspPolicy = "default-src 'self' 'unsafe-inline' 'unsafe-eval' http: https: data: blob: ws: wss:; " .
                     "script-src 'self' 'unsafe-inline' 'unsafe-eval' http: https:; " .
                     "style-src 'self' 'unsafe-inline' http: https:; " .
                     "img-src 'self' data: http: https:; " .
                     "font-src 'self' data: https:; " .
                     "connect-src 'self' http: https: ws: wss:;";

        // Suntikkan seluruh HTTP Security Headers ke browser
        $response->headers->set('X-Frame-Options', 'DENY');
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('X-XSS-Protection', '1; mode=block');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('Content-Security-Policy', $cspPolicy);

        return $response;
    }
}