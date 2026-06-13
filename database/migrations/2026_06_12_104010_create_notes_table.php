<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notes', function (Blueprint $table) {
            $table->id();
            // Menghubungkan catatan dengan user yang login (Mencegah manipulasi IDOR)
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); 
            $table->string('title');
            $table->text('content'); // Kolom ini yang akan kita pakai buat simulasi XSS besok
            $table->boolean('is_encrypted')->default(false); // Untuk opsi demo enkripsi data
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notes');
    }
};