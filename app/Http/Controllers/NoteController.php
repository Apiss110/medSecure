<?php

namespace App\Http\Controllers;

use App\Models\Note;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;

class NoteController extends Controller
{
    // 1. Menampilkan semua catatan milik user yang sedang login
    public function index()
    {
        // Fitur Keamanan (Anti-IDOR): User HANYA bisa melihat catatannya sendiri
        $notes = Note::where('user_id', Auth::id())->latest()->get();
        
        return view('dashboard', compact('notes'));
    }

    // 2. Menyimpan catatan baru ke database
    public function store(Request $request)
    {
        // Validasi input di sisi server (Server-Side Validation)
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        // Fitur Keamanan (Anti-SQL Injection): Menggunakan Eloquent ORM (Mass Assignment)
Note::create([
    'user_id' => Auth::id(),
    'title' => $request->title,
    // Mengenkripsi isi catatan sebelum masuk database
    'content' => Crypt::encryptString($request->content), 
]);

        return redirect()->back()->with('success', 'Catatan rahasia berhasil disimpan dengan aman!');
    }
}