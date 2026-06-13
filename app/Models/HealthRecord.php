<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HealthRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'patient_name',
        'doctor_name',
        'diagnosis',
        'medical_prescription',
        'attachment_path',
    ];

    /**
     * 🔒 POIN TAMBAHAN NILAI: Enkripsi Data Sensitif
     * Kolom di bawah ini akan otomatis dienkripsi (AES-256) saat disimpan ke database
     * dan otomatis didekripsi saat dipanggil di aplikasi menggunakan APP_KEY.
     */
    protected $casts = [
        'diagnosis' => 'encrypted',
        'medical_prescription' => 'encrypted',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}