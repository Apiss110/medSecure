<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        // 1. Validasi kecocokan email & password dari form login
        $request->authenticate();

        // 2. Amankan session id baru
        $request->session()->regenerate();

        /**
         * 🔒 POIN TAMBAHAN NILAI: Multi-Factor Authentication (MFA)
         * Set status verifikasi faktor kedua menjadi FALSE saat awal login.
         * Ini memaksa user melewati sistem checkpoint PIN sebelum mengakses data medis.
         */
        session(['mfa_verified' => false]);

        // 3. Alihkan alur login ke route pengecekan PIN MFA, bukan langsung ke dashboard
        return redirect()->route('mfa.index');
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}