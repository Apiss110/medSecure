<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\SendMfaPin;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cookie; // 🍪 IMPORT FACADE COOKIE

class MfaController extends Controller
{
    /**
     * Menampilkan halaman input PIN MFA
     */
    public function showMfaForm()
    {
        $user = auth()->user();

        // 1. CEK UX: Jika session MFA sudah aktif ATAU browser memiliki Cookie "Trust Device" yang valid
        if (session('mfa_verified') || Cookie::has('mfa_remember_device_' . $user->id)) {
            
            // Auto-verify session-nya jika didapat dari Cookie trust device
            session(['mfa_verified' => true]); 
            
            return redirect('/dashboard');
        }

        // OTOMATISASI: Jika belum ada PIN di session, generate dan kirim email
        if (!session()->has('mfa_pin')) {
            $this->generateAndSendPin($user);
        }

        return view('auth.mfa');
    }

    /**
     * Memproses verifikasi input PIN dari form
     */
    public function verifyPin(Request $request)
    {
        $request->validate([
            'pin' => 'required|numeric|digits:6',
        ]);

        $user = auth()->user();
        $sessionPin = session('mfa_pin');
        $expiresAt = session('mfa_expires_at');
        $attempts = session('mfa_attempts', 0);

        if (!$sessionPin || !$expiresAt) {
            return redirect()->route('mfa.index')->withErrors(['pin' => 'Sesi verifikasi tidak valid. Silakan kirim ulang PIN.']);
        }

        if (now()->gt($expiresAt)) {
            return back()->withErrors(['pin' => 'Kode PIN telah kadaluwarsa. Silakan klik kirim ulang PIN baru.']);
        }

        // =========================================================================
        // ✅ JIKA PIN BENAR
        // =========================================================================
        if ($request->pin == $sessionPin) {
            session(['mfa_verified' => true]); 
            session()->forget('mfa_attempts'); 

            // 🌟 LOGIKA UX: Jika dokter mencentang "Ingat Perangkat Ini"
            if ($request->has('remember_device')) {
                // Buat Cookie unik berdasarkan ID user, value: true, durasi: 5 menit
                Cookie::queue('mfa_remember_device_' . $user->id, true, 5);
            }
            
            return redirect('/dashboard');
        }

        // =========================================================================
        // 🚨 LOGIKA JIKA INPUT PIN SALAH
        // =========================================================================
        $attempts++;
        session(['mfa_attempts' => $attempts]);

        if ($attempts >= 5) {
            Log::alert('⚠️ DETEKSI ANOMALI / BRUTE FORCE MFA!', [
                'user_id'     => $user->id,
                'nama_dokter' => $user->name,
                'ip_address'  => $request->ip(),          
                'waktu'       => now()->toDateTimeString()
            ]);

            session()->forget(['mfa_pin', 'mfa_expires_at', 'mfa_attempts']);

            return redirect()->route('mfa.index')->withErrors([
                'pin' => 'Akses diblokir sementara karena salah memasukkan PIN sebanyak 5 kali. Silakan minta PIN baru.'
            ]);
        }

        Log::warning('❌ Percobaan PIN MFA Salah', [
            'nama_dokter' => $user->name,
            'percobaan_ke'=> $attempts
        ]);

        return back()->withErrors([
            'pin' => 'Kode PIN yang Anda masukkan salah. Sisa percobaan: ' . (5 - $attempts)
        ]);
    }

    /**
     * Mengirim ulang PIN baru
     */
    public function resendPin()
    {
        $user = auth()->user();
        session()->forget('mfa_attempts');
        $this->generateAndSendPin($user);

        return back()->with('success', 'Kode PIN baru berhasil dikirimkan ke email institusi Anda.');
    }

    private function generateAndSendPin($user)
    {
        $pin = rand(100000, 999999);

        session([
            'mfa_pin' => $pin,
            'mfa_expires_at' => now()->addMinutes(5),
        ]);

        Mail::to($user->email)->send(new SendMfaPin($pin, $user->name));
    }
}