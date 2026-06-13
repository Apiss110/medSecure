<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Note extends Model
{
    use HasFactory;

    // Daftarkan kolom yang boleh diisi
    protected $fillable = ['user_id', 'title', 'content', 'is_encrypted'];
}