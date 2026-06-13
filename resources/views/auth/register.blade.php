<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MedSecure - Registrasi Akun</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="antialiased bg-slate-50 min-h-screen flex text-slate-800 overflow-hidden">

    <div class="w-full min-h-screen grid grid-cols-1 lg:grid-cols-12">
        
        {{-- 🎛️ SISI KIRI: FORM REGISTER --}}
        <div class="lg:col-span-5 flex flex-col justify-between p-8 sm:p-12 bg-white relative z-10 shadow-2xl overflow-y-auto">
            
            <div class="flex items-center gap-2.5">
                <a href="/" class="flex items-center gap-2.5 group">
                    <div class="w-9 h-9 bg-gradient-to-tr from-emerald-500 to-teal-400 rounded-xl flex items-center justify-center text-white shadow-md shadow-emerald-100">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                        </svg>
                    </div>
                    <span class="font-extrabold text-slate-800 tracking-tight text-lg">
                        Med<span class="text-emerald-500 font-medium">Secure</span>
                    </span>
                </a>
            </div>

            <div class="w-full max-w-md mx-auto py-10" x-data="{ showPassword: false }">
                <div class="space-y-2 mb-8">
                    <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Daftar Akun</h1>
                    <p class="text-sm text-slate-500">Buat identitas digital terproteksi untuk akses rekam medis.</p>
                </div>

                {{-- 🔴 ERROR VALIDATION BANNER --}}
                @if ($errors->any())
                    <div class="mb-6 bg-rose-50 border-l-4 border-rose-500 text-rose-800 p-4 rounded-xl text-xs flex gap-3">
                        <div class="text-rose-500 shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                            </svg>
                        </div>
                        <div class="space-y-1">
                            <span class="font-bold block text-rose-700">Validasi Pendaftaran Gagal:</span>
                            <ul class="list-disc list-inside pl-1 text-rose-600">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif

                {{-- FORM REGISTRATION --}}
                <form method="POST" action="{{ route('register') }}" class="space-y-5">
                    @csrf

                    {{-- Nama --}}
                    <div>
                        <label for="name" class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Nama Lengkap Dokter/Staff</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                            </span>
                            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" 
                                class="block w-full pl-11 pr-4 py-3 bg-slate-50 border border-slate-200/80 rounded-xl text-sm focus:bg-white focus:border-emerald-500 focus:ring focus:ring-emerald-100 transition-all placeholder-slate-400 font-medium" 
                                placeholder="Contoh: Dr. Budi Santoso">
                        </div>
                    </div>

                    {{-- Email --}}
                    <div>
                        <label for="email" class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Email Institusi</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 002-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                </svg>
                            </span>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" 
                                class="block w-full pl-11 pr-4 py-3 bg-slate-50 border border-slate-200/80 rounded-xl text-sm focus:bg-white focus:border-emerald-500 focus:ring focus:ring-emerald-100 transition-all placeholder-slate-400 font-medium" 
                                placeholder="nama@medsecure.id">
                        </div>
                    </div>

                    {{-- Password --}}
                    <div>
                        <label for="password" class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Kata Sandi Baru</label>
                        <div class="relative" x-data="{ localShow: false }">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                                </svg>
                            </span>
                            <input id="password" :type="localShow ? 'text' : 'password'" name="password" required autocomplete="new-password" 
                                class="block w-full pl-11 pr-12 py-3 bg-slate-50 border border-slate-200/80 rounded-xl text-sm focus:bg-white focus:border-emerald-500 focus:ring focus:ring-emerald-100 transition-all font-mono tracking-wide" 
                                placeholder="••••••••">
                            <button type="button" @click="localShow = !localShow" class="absolute inset-y-0 right-0 flex items-center pr-4 text-[10px] font-bold text-slate-400 hover:text-emerald-600 focus:outline-none transition-colors">
                                <span x-text="localShow ? 'SEMBUNYIKAN' : 'LIHAT'"></span>
                            </button>
                        </div>
                    </div>

                    {{-- Confirm Password --}}
                    <div>
                        <label for="password_confirmation" class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Konfirmasi Kata Sandi</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                            </span>
                            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" 
                                class="block w-full pl-11 pr-4 py-3 bg-slate-50 border border-slate-200/80 rounded-xl text-sm focus:bg-white focus:border-emerald-500 focus:ring focus:ring-emerald-100 transition-all font-mono tracking-wide" 
                                placeholder="••••••••">
                        </div>
                    </div>

                    <div class="pt-2">
                        <button type="submit" class="w-full bg-slate-900 hover:bg-emerald-600 text-white font-bold py-3.5 px-4 rounded-xl shadow-lg shadow-slate-950/10 hover:shadow-emerald-500/20 transition-all duration-300 transform active:scale-[0.98] tracking-wide text-sm">
                            Daftarkan Akun Medis
                        </button>
                    </div>
                </form>

                <p class="text-center text-xs text-slate-500 mt-8 font-medium">
                    Sudah memiliki kredensial? 
                    <a href="{{ route('login') }}" class="text-emerald-600 hover:text-emerald-700 font-bold underline decoration-2 decoration-emerald-500/30 hover:decoration-emerald-500 transition-all">Masuk ke Portal</a>
                </p>
            </div>

            <div class="text-[11px] text-slate-400 text-center lg:text-left border-t border-slate-100 pt-4">
                Pendaftaran ini tunduk pada Protokol Keamanan Data PMK No. 24 Tahun 2022.
            </div>
        </div>

        {{-- 🖼️ SISI KANAN: FULLSCREEN VISUAL --}}
        <div class="hidden lg:col-span-7 lg:flex flex-col justify-between p-12 relative bg-slate-950 items-start overflow-hidden">
            
            <div class="absolute inset-0 z-0 opacity-15 mix-blend-luminosity pointer-events-none">
                <div class="absolute inset-0 bg-[linear-gradient(to_right,#0f172a_1px,transparent_1px),linear-gradient(to_bottom,#0f172a_1px,transparent_1px)] bg-[size:4rem_4rem] [mask-image:radial-gradient(ellipse_60%_50%_at_50%_0%,#000_70%,transparent_100%)]"></div>
                <div class="absolute top-0 left-0 right-0 bottom-0 bg-gradient-to-br from-emerald-500 via-teal-700 to-slate-900"></div>
            </div>

            <div class="absolute top-[20%] right-[-10%] w-[400px] h-[400px] bg-emerald-400/10 rounded-full blur-[100px] pointer-events-none"></div>

            {{-- Label Atas --}}
            <div class="relative z-10 inline-flex items-center gap-2 px-3 py-1.5 bg-emerald-500/10 text-emerald-400 rounded-full text-xs font-mono border border-emerald-500/20">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                REGISTRATION GATEWAY: PROTECTED
            </div>

            {{-- Konten Utama Sisi Kanan --}}
            <div class="relative z-10 max-w-xl space-y-4 my-auto">
                <h2 class="text-4xl font-extrabold text-white tracking-tight leading-tight">
                    Keamanan Dimulai dari<br>Identitas yang Terverifikasi.
                </h2>
                <p class="text-slate-400 text-sm leading-relaxed font-medium">
                    Setiap akun baru yang terdaftar di MedSecure secara otomatis akan mendapatkan enkripsi unik di tingkat basis data untuk menjamin isolasi data antar pengguna.
                </p>
                
                <div class="grid grid-cols-1 gap-3 mt-6">
                    <div class="p-4 rounded-2xl bg-white/[0.03] border border-white/[0.08] backdrop-blur-md flex items-start gap-3">
                        <div class="text-emerald-400 mt-1">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                            </svg>
                        </div>
                        <div>
                            <h4 class="text-xs font-bold text-white uppercase">Keamanan Password</h4>
                            <p class="text-[10px] text-slate-500 mt-1">Disimpan menggunakan algoritma hashing BCrypt standar industri.</p>
                        </div>
                    </div>
                    
                    <div class="p-4 rounded-2xl bg-white/[0.03] border border-white/[0.08] backdrop-blur-md flex items-start gap-3">
                        <div class="text-emerald-400 mt-1">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path>
                            </svg>
                        </div>
                        <div>
                            <h4 class="text-xs font-bold text-white uppercase">Otoritas Akses</h4>
                            <p class="text-[10px] text-slate-500 mt-1">Hanya email institusi yang diizinkan untuk mengelola rekam medis.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="relative z-10 w-full flex justify-between items-center text-xs text-slate-500 font-mono border-t border-slate-800/80 pt-4">
                <span>ENCRYPTION NODE: 0x2A19</span>
                <span>SECURE REGISTER</span>
            </div>
        </div>

    </div>

</body>
</html>