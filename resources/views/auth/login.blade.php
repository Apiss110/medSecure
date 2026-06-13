<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MedSecure - Log In</title>
    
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
        
        {{-- 🎛️ SISI KIRI: FORM LOGIN --}}
        <div class="lg:col-span-5 flex flex-col justify-between p-8 sm:p-12 bg-white relative z-10 shadow-2xl">
            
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

            <div class="w-full max-w-md mx-auto my-auto pt-10 pb-10" x-data="{ showPassword: false }">
                <div class="space-y-2 mb-8">
                    <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Selamat Datang</h1>
                    <p class="text-sm text-slate-500">Silakan masuk menggunakan kredensial medis terdaftar Anda.</p>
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
                            <span class="font-bold block text-rose-700">Peringatan Autentikasi:</span>
                            <ul class="list-disc list-inside pl-1 text-rose-600">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif

                {{-- FORM AUTHENTICATION --}}
                <form method="POST" action="{{ route('login') }}" class="space-y-5">
                    @csrf

                    <div>
                        <label for="email" class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Alamat Email Dinas</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 002-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                </svg>
                            </span>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" 
                                class="block w-full pl-11 pr-4 py-3.5 bg-slate-50 border border-slate-200/80 rounded-xl text-sm focus:bg-white focus:border-emerald-500 focus:ring focus:ring-emerald-100 transition-all placeholder-slate-400 font-medium" 
                                placeholder="nama@medsecure.id">
                        </div>
                    </div>

                    <div>
                        <div class="flex justify-between items-center mb-2">
                            <label for="password" class="block text-xs font-bold text-slate-400 uppercase tracking-wider">Kata Sandi</label>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="text-xs font-bold text-emerald-600 hover:text-emerald-700 transition-colors">Lupa Sandi?</a>
                            @endif
                        </div>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                                </svg>
                            </span>
                            <input id="password" :type="showPassword ? 'text' : 'password'" name="password" required autocomplete="current-password" 
                                class="block w-full pl-11 pr-12 py-3.5 bg-slate-50 border border-slate-200/80 rounded-xl text-sm focus:bg-white focus:border-emerald-500 focus:ring focus:ring-emerald-100 transition-all placeholder-slate-400 font-mono tracking-wide" 
                                placeholder="••••••••">
                            
                            <button type="button" @click="showPassword = !showPassword" class="absolute inset-y-0 right-0 flex items-center pr-4 text-xs font-bold text-slate-400 hover:text-emerald-600 transition-colors focus:outline-none">
                                <span x-text="showPassword ? 'SEMBUNYIKAN' : 'LIHAT'"></span>
                            </button>
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-1">
                        <label for="remember_me" class="inline-flex items-center cursor-pointer select-none">
                            <input id="remember_me" type="checkbox" name="remember" class="rounded border-slate-300 text-emerald-500 shadow-sm focus:border-emerald-300 focus:ring focus:ring-emerald-200 focus:ring-opacity-50 w-4 h-4 cursor-pointer">
                            <span class="ml-2 text-xs font-semibold text-slate-500">Ingat sesi perangkat ini</span>
                        </label>
                    </div>

                    <div class="pt-2">
                        <button type="submit" class="w-full bg-slate-900 hover:bg-emerald-600 text-white font-bold py-3.5 px-4 rounded-xl shadow-lg shadow-slate-950/10 hover:shadow-emerald-500/20 transition-all duration-300 transform active:scale-[0.98] tracking-wide text-sm">
                            Verifikasi Kredensial & Masuk
                        </button>
                    </div>
                </form>

                @if (Route::has('register'))
                    <p class="text-center text-xs text-slate-500 mt-8 font-medium">
                        Belum punya hak akses? 
                        <a href="{{ route('register') }}" class="text-emerald-600 hover:text-emerald-700 font-bold underline decoration-2 decoration-emerald-500/30 hover:decoration-emerald-500 transition-all">Hubungi Admin / Daftar</a>
                    </p>
                @endif
            </div>

            <div class="text-[11px] text-slate-400 text-center lg:text-left border-t border-slate-100 pt-4">
                Enkripsi Sesi Dilindungi Autentikasi Lapisan Ganda (MFA).
            </div>
        </div>

        {{-- 🖼️ SISI KANAN: FULLSCREEN VISUAL DENGAN OPACITY YANG DITURUNKAN --}}
        <div class="hidden lg:col-span-7 lg:flex flex-col justify-between p-12 relative bg-slate-950 items-start overflow-hidden">
            
            <div class="absolute inset-0 z-0 opacity-15 mix-blend-luminosity pointer-events-none">
                <div class="absolute inset-0 bg-[linear-gradient(to_right,#0f172a_1px,transparent_1px),linear-gradient(to_bottom,#0f172a_1px,transparent_1px)] bg-[size:4rem_4rem] [mask-image:radial-gradient(ellipse_60%_50%_at_50%_0%,#000_70%,transparent_100%)]"></div>
                <div class="absolute top-0 left-0 right-0 bottom-0 bg-gradient-to-br from-emerald-500 via-teal-700 to-slate-900"></div>
            </div>

            <div class="absolute top-[20%] right-[-10%] w-[400px] h-[400px] bg-emerald-400/10 rounded-full blur-[100px] pointer-events-none"></div>
            <div class="absolute bottom-[-10%] left-[10%] w-[350px] h-[350px] bg-teal-500/10 rounded-full blur-[90px] pointer-events-none"></div>

            {{-- Label Atas --}}
            <div class="relative z-10 inline-flex items-center gap-2 px-3 py-1.5 bg-emerald-500/10 text-emerald-400 rounded-full text-xs font-mono border border-emerald-500/20">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-ping"></span>
                CORE GATEWAY: ACTIVE PROTECTED
            </div>

            {{-- Konten Utama Sisi Kanan --}}
            <div class="relative z-10 max-w-xl space-y-4 my-auto">
                <h2 class="text-4xl font-extrabold text-white tracking-tight leading-tight">
                    Integritas Data Klinis,<br>Prioritas Utama Kami.
                </h2>
                <p class="text-slate-400 text-sm leading-relaxed font-medium">
                    Setiap rekam medis digital yang diproses melalui gerbang MedSecure secara otomatis melewati modul standardisasi kriptografi militer sebelum disimpan ke kluster database lokal.
                </p>
                
                <div class="p-4 rounded-2xl bg-white/[0.03] border border-white/[0.08] backdrop-blur-md font-mono text-[11px] text-slate-400 space-y-1 max-w-md">
                    <span class="text-emerald-400 font-bold block">SPECIFICATION LAYER:</span>
                    <p>• Cipher Mechanism: AES-256-CBC</p>
                    <p>• Integrity Check: SHA-256 MAC Verification</p>
                    <p>• Attack Mitigation: SQLi Filter & CSRF Protection</p>
                </div>
            </div>

            {{-- Footer Sisi Kanan --}}
            <div class="relative z-10 w-full flex justify-between items-center text-xs text-slate-500 font-mono border-t border-slate-800/80 pt-4">
                <span>SYSTEM VERSION: v2.4.0-CC</span>
                <span>PRODUCTION ENV</span>
            </div>
        </div>

    </div>

</body>
</html>