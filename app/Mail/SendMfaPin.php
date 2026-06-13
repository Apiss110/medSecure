<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SendMfaPin extends Mailable
{
    use Queueable, SerializesModels;

    public $pin;
    public $userName;

    public function __construct($pin, $userName)
    {
        $this->pin = $pin;
        $this->userName = $userName;
    }

    public function build()
    {
        return $this->subject('🔑 KODE OTORISASI: Verifikasi Akses MedSecure')
                    ->html("
                        <div style='font-family: sans-serif; max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #e2e8f0; rounded: 12px;'>
                            <h2 style='color: #0f172a; margin-bottom: 4px;'>MedSecure Security Core</h2>
                            <p style='color: #64748b; font-size: 14px; margin-top: 0;'>Sistem Proteksi Rekam Medis Digital</p>
                            <hr style='border: none; border-top: 1px solid #e2e8f0; margin: 20px 0;'>
                            
                            <p style='color: #334155; font-size: 15px;'>Halo, <strong>{$this->userName}</strong>,</p>
                            <p style='color: #334155; font-size: 15px; leading-height: 1.5;'>Sistem mendeteksi upaya masuk ke akun medis Anda. Gunakan kode PIN di bawah ini untuk menyelesaikan proses autentikasi dua langkah (MFA):</p>
                            
                            <div style='background-color: #f8fafc; border: 2px dashed #cbd5e1; padding: 15px; text-align: center; margin: 25px 0; border-radius: 8px;'>
                                <span style='font-size: 32px; font-weight: 800; letter-spacing: 6px; color: #059669; font-family: monospace;'>{$this->pin}</span>
                            </div>
                            
                            <p style='color: #64748b; font-size: 12px; line-height: 1.5;'>Kode ini bersifat rahasia dan hanya berlaku selama 5 menit. Jika Anda tidak merasa melakukan tindakan ini, segera hubungi Unit SIM-RS / IT Administrator untuk mengunci akun Anda.</p>
                            
                            <hr style='border: none; border-top: 1px solid #e2e8f0; margin: 20px 0;'>
                            <p style='color: #94a3b8; font-size: 11px; text-align: center; font-family: monospace;'>PRODUKSI ENV // NODE-SECURITY: AES-256 Verified</p>
                        </div>
                    ");
    }
}