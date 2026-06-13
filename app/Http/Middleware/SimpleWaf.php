<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SimpleWaf
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
public function handle($request, \Closure $next)
{
    $payload = json_encode($request->all());

    // Deteksi kata kunci berbahaya (XSS & SQLi)
    if (preg_match('/(<script>|select|union|insert|drop|--|\' OR)/i', $payload)) {
        \Log::alert('WAF Security Blocked Request!', [
            'ip' => $request->ip(),
            'payload' => $request->all()
        ]);
        abort(403, 'Akses Ditolak oleh WAF: Payload berbahaya terdeteksi!');
    }

    return $next($request);
}
}
