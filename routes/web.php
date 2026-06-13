<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HealthRecordController;
use App\Http\Controllers\Auth\MfaController; 
use Illuminate\Http\Request;

// Halaman Utama Publik
Route::get('/', function () {
    return view('welcome');
});

// =========================================================================
// 🔒 ROUTE MULTI-FACTOR AUTHENTICATION (MFA)
// =========================================================================
Route::middleware('auth')->group(function () {
    
    // Halaman Form Input PIN 2FA (Diambil dari Controller)
    Route::get('/mfa', [MfaController::class, 'showMfaForm'])->name('mfa.index');

    // Proses Verifikasi PIN 2FA saat disubmit (Diambil dari Controller)
    // Membatasi submit PIN maksimal 5 kali per 1 menit
    Route::post('/mfa', [MfaController::class, 'verifyPin'])
        ->name('mfa.verify')
        ->middleware('throttle:5,1');

    // Mengirim ulang PIN baru ke email dinas dokter saat tombol bantuan diklik
    Route::get('/mfa/resend', [MfaController::class, 'resendPin'])->name('mfa.resend');
    
});


// =========================================================================
// 🛡️ ROUTE TERPROTEKSI LOGIN (MFA akan dicek di Controller)
// =========================================================================
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [HealthRecordController::class, 'index'])->name('dashboard')->middleware('mfa');
    Route::post('/health-records', [HealthRecordController::class, 'store'])->name('health-records.store')->middleware('mfa');
    Route::get('/health-records/download/{id}', [HealthRecordController::class, 'downloadAttachment'])->name('health-records.download')->middleware('mfa');

    // 🛠️ ROUTE SIMULASI SIDANG: Poin Nomor 2 (Pelanggaran Hak Akses / RBAC Bypass)
    Route::get('/dashboard/admin-secret-panel', function () {
        // 🚨 Mencatat log peringatan keamanan secara langsung sebelum sistem down ke 403
        \Illuminate\Support\Facades\Log::warning('⛔ Pelanggaran Hak Akses Dideteksi (RBAC Bypass Attempt)', [
            'akses_url'   => request()->fullUrl(),
            'oleh_user'   => auth()->user() ? auth()->user()->email : 'Guest/Anonymous',
            'nama_staf'   => auth()->user() ? auth()->user()->name : 'Tidak Dikenal',
            'ip_address'  => request()->ip(),
        ]);

        // Memaksa sistem memuntahkan error 403 Forbidden seolah user biasa membajak URL Admin
        abort(403, 'Akses Ditolak! Anda tidak memiliki hak akses Administrator.');
    });
});


// =========================================================================
// 👤 ROUTE MANAJEMEN PROFILE
// =========================================================================
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';