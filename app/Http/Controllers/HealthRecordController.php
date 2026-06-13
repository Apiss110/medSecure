<?php

namespace App\Http\Controllers;

use App\Models\HealthRecord; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt; 
use Illuminate\Support\Facades\Log; 
use Illuminate\Support\Facades\Storage; 

class HealthRecordController extends Controller
{
    public function index()
    {
        if (!session('mfa_verified')) {
            return redirect()->route('mfa.index')->withErrors([
                'pin' => 'Akses ditolak! Selesaikan verifikasi keamanan kedua (MFA) terlebih dahulu.'
            ]);
        }

        $records = HealthRecord::where('user_id', Auth::id())->get(); 

        // 🌟 IMPLEMENTASI NOMOR 1: Audit Trail Akses Data Medis Sensitif
        Log::info('📖 Akses Data Rekam Medis Pasien', [
            'nama_pengguna'       => Auth::user()->name,
            'email_pengguna'      => Auth::user()->email,
            'jumlah_rekam_medis'  => $records->count() . ' Berkas',
            'ip_address'          => request()->ip()
        ]);

        return view('dashboard', compact('records'));
    }

    public function store(Request $request)
    {
        if (!session('mfa_verified')) {
            return redirect()->route('mfa.index')->withErrors(['pin' => 'Selesaikan verifikasi MFA terlebih dahulu!']);
        }

        // =========================================================================
        // 🌟 IMPLEMENTASI POIN 9: DETEKSI ANOMALI SECURE FILE UPLOAD (ANTI-BACKDOOR)
        // =========================================================================
        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $extension = strtolower($file->getClientOriginalExtension());
            $allowedExtensions = ['pdf', 'png', 'jpg', 'jpeg'];

            // Jika ekstensi file yang diunggah TIDAK ada di dalam whitelist
            if (!in_array($extension, $allowedExtensions)) {
                
                // 🚨 Tembak Log Warning ke Telegram sebelum request dibatalkan
                Log::warning('🚨 Anomali Secure File Upload Dideteksi!', [
                    'nama_file'   => $file->getClientOriginalName(),
                    'ekstensi'    => $extension,
                    'ukuran_file' => round($file->getSize() / 1024, 2) . ' KB',
                    'oleh_user'   => Auth::user()->email,
                    'ip_address'  => $request->ip(),
                ]);

                // Gagalkan proses dan kembalikan pesan error ketat ke halaman web
                return redirect()->back()->withErrors([
                    'attachment' => 'Ekstensi berkas tidak diizinkan! Sistem mendeteksi aktivitas ini sebagai ancaman injeksi malware.'
                ]);
            }
        }

        // 1. VALIDASI INPUT STANDAR LARAVEL
        $request->validate([
            'patient_name' => 'required|string',
            'doctor_name' => 'required|string',
            'diagnosis' => 'required|string', 
            'medical_prescription' => 'required|string',
            'attachment' => 'nullable|file|mimes:pdf,png,jpg,jpeg|max:2048', 
        ]);

        // 2. SECURE FILE UPLOAD: Simpan ke folder private agar terisolasi
        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('private/secure_mods');
        }

        // 3. PROSES SIMPAN KE DATABASE
        $record = HealthRecord::create([
            'user_id' => auth()->id(),
            'patient_name' => $request->patient_name,
            'doctor_name' => $request->doctor_name,
            'diagnosis' => $request->diagnosis, 
            'medical_prescription' => Crypt::encryptString($request->medical_prescription), 
            'attachment_path' => $attachmentPath, 
        ]);

        // 4. 📝 AUTOMATED LOGGING (Sukses)
        Log::info('Health Record Created', [
            'record_id' => $record->id,
            'actor_id' => Auth::id(),
            'ip_address' => $request->ip(),
            'has_attachment' => $attachmentPath ? 'Yes' : 'No'
        ]);

        return redirect()->back()->with('success', 'Data rekam medis berhasil disimpan dengan aman!');
    }

    public function downloadAttachment(Request $request, $id)
    {
        if (!session('mfa_verified')) {
            return redirect()->route('mfa.index')->withErrors(['pin' => 'Selesaikan verifikasi MFA terlebih dahulu!']);
        }

        $record = HealthRecord::findOrFail($id);

        if ($record->user_id !== Auth::id()) {
            Log::warning('Unauthorized File Download Attempt!', [
                'attempted_record_id' => (string)$id,
                'actor_id' => Auth::id(),
                'ip_address' => $request->ip()
            ]);

            abort(403, 'Akses Ditolak! Anda tidak memiliki hak atas berkas rekam medis ini.');
        }

        if ($record->attachment_path && Storage::exists($record->attachment_path)) {
            return Storage::download($record->attachment_path);
        }

        return redirect()->back()->withErrors(['error' => 'Berkas fisik tidak ditemukan pada sistem penyimpanan terisolasi.']);
    }
}