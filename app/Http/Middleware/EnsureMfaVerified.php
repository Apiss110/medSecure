<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureMfaVerified {
    public function handle(Request $request, Closure $next) {
        if (!session()->has('mfa_verified') || session('mfa_verified') !== true) {
            return redirect()->route('mfa.index')->withErrors(['pin' => 'Wajib verifikasi MFA!']);
        }
        return $next($request);
    }
}