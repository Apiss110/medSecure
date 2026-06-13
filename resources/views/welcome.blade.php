<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MedSecure - Sistem Rekam Medis Terenkripsi</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>
</head>
<body class="antialiased bg-gradient-to-br from-slate-900 via-slate-800 to-emerald-950 min-h-screen text-slate-100 relative overflow-x-hidden" x-data="{ mobileMenu: false }">

    {{-- ✨ BACKGROUND ORNAMENT DECORATION (Efek Lampu Glowing Rumah Sakit Modern) --}}
    <div class="absolute top-[-20%] left-[-10%] w-[600px] h-[600px] bg-emerald-500/10 rounded-full blur-[120px] pointer-events-none"></div>
    <div class="absolute bottom-[-10%] right-[-5%] w-[500px] h-[500px] bg-teal-500/10 rounded-full blur-[100px] pointer-events-none"></div>

    {{-- 🌐 HEADER / NAVIGATION --}}
    <header class="relative z-50 border-b border-slate-700/40 backdrop-blur-md bg-slate-900/60 sticky top-0">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
            
            <div class="flex items-center gap-2.5">
                <div class="w-10 h-10 bg-gradient-to-tr from-emerald-500 to-teal-400 rounded-xl flex items-center justify-center text-white shadow-lg shadow-emerald-900/30">
                    <span class="text-xl">🛡️</span>
                </div>
                <span class="font-extrabold text-white tracking-tight text-xl">
                    Med<span class="text-emerald-400 font-medium">Secure</span>
                </span>
            </div>

            <div class="hidden sm:flex items-center gap-4">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ route('dashboard') }}" class="bg-emerald-500 hover:bg-emerald-600 text-slate-950 font-bold px-5 py-2.5 rounded-xl shadow-lg shadow-emerald-500/20 transition-all transform active:scale-95 text-sm">
                            Buka Dashboard 🩺
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="text-slate-300 hover:text-white font-semibold text-sm transition-colors">
                            Masuk Portal
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="bg-slate-800 hover:bg-slate-700 border border-slate-700 text-emerald-400 font-bold px-5 py-2.5 rounded-xl transition-all text-sm">
                                Daftar Akun Baru
                            </a>
                        @endif
                    @endauth
                @endif
            </div>

            <div class="sm:hidden">
                <button @click="mobileMenu = !mobileMenu" class="p-2 text-slate-400 hover:text-white focus:outline-none">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>
        </div>

        {{-- Mobile Drawer --}}
        <div x-show="mobileMenu" x-transition class="sm:hidden bg-slate-900 border-b border-slate-800 p-4 space-y-3">
            @if (Route::has('login'))
                @auth
                    <a href="{{ route('dashboard') }}" class="block w-full text-center bg-emerald-500 text-slate-950 font-bold py-2.5 rounded-xl text-sm">Dashboard 🩺</a>
                @else
                    <a href="{{ route('login') }}" class="block w-full text-center bg-slate-800 text-slate-200 py-2.5 rounded-xl text-sm">Masuk Portal</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="block w-full text-center border border-slate-700 text-emerald-400 py-2.5 rounded-xl text-sm">Daftar Akun</a>
                    @endif
                @endauth
            @endif
        </div>
    </header>

    {{-- 🔥 HERO SECTION --}}
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16 pb-24 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            
            <div class="lg:col-span-7 space-y-6 text-center lg:text-left">
                <div class="inline-flex items-center gap-2 px-3 py-1.5 bg-emerald-500/10 text-emerald-400 rounded-full text-xs font-bold border border-emerald-500/20">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                    Tugas Akhir Praktikum Keamanan Jaringan & Data
                </div>
                
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-white tracking-tight leading-tight">
                    Arsitektur Aman Perlindungan <span class="text-transparent bg-clip-text bg-gradient-to-r from-emerald-400 to-teal-300">Rekam Medis</span>
                </h1>
                
                <p class="text-slate-400 text-base sm:text-lg max-w-2xl mx-auto lg:mx-0 leading-relaxed">
                    MedSecure mengimplementasikan standar enkripsi militer <strong class="text-emerald-400 font-semibold">AES-256 (Advanced Encryption Standard)</strong> untuk mengamankan resep obat dan riwayat diagnosis pasien, dipadukan dengan pengamanan sesi berbasis Multi-Factor Authentication.
                </p>

                <div class="pt-4 flex flex-col sm:flex-row justify-center lg:justify-start items-center gap-4">
                    @auth
                        <a href="{{ route('dashboard') }}" class="w-full sm:w-auto bg-gradient-to-r from-emerald-500 to-teal-500 hover:from-emerald-600 hover:to-teal-600 text-slate-950 font-extrabold px-8 py-4 rounded-xl shadow-xl shadow-emerald-500/10 transition-all text-center tracking-wide">
                            Masuk Ke Dashboard Sistem
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="w-full sm:w-auto bg-gradient-to-r from-emerald-500 to-teal-500 hover:from-emerald-600 hover:to-teal-600 text-slate-950 font-extrabold px-8 py-4 rounded-xl shadow-xl shadow-emerald-500/10 transition-all text-center tracking-wide">
                            Mulai Simulasi Demo
                        </a>
                        <a href="#fitur" class="w-full sm:w-auto bg-slate-800/80 hover:bg-slate-800 text-slate-300 border border-slate-700/80 font-bold px-8 py-4 rounded-xl text-center transition-all">
                            Pelajari Algoritma
                        </a>
                    @endauth
                </div>

                {{-- Mini Stats Badge --}}
                <div class="pt-8 grid grid-cols-3 gap-4 border-t border-slate-800 max-w-md mx-auto lg:mx-0 text-left">
                    <div>
                        <div class="text-2xl font-extrabold text-white">AES-256</div>
                        <div class="text-xs text-slate-500 font-medium mt-0.5">Metode Kriptografi</div>
                    </div>
                    <div>
                        <div class="text-2xl font-extrabold text-white">MFA</div>
                        <div class="text-xs text-slate-500 font-medium mt-0.5">Proteksi Akun PIN</div>
                    </div>
                    <div>
                        <div class="text-2xl font-extrabold text-emerald-400">0%</div>
                        <div class="text-xs text-slate-500 font-medium mt-0.5">Plaintext Leak Risk</div>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-5 relative mt-6 lg:mt-0">
                <div class="bg-slate-850/40 p-6 rounded-3xl border border-slate-700/40 shadow-2xl bg-gradient-to-b from-slate-800/80 to-slate-900/80 backdrop-blur-xl relative overflow-hidden group">
                    <div class="absolute top-0 right-0 bg-emerald-500/10 text-emerald-400 text-[10px] font-mono px-3 py-1 rounded-bl-xl uppercase tracking-widest border-l border-b border-slate-700/50">
                        Secure Environment
                    </div>
                    
                    <div class="flex items-center gap-2 mb-6">
                        <span class="w-3 h-3 rounded-full bg-rose-500/80"></span>
                        <span class="w-3 h-3 rounded-full bg-amber-500/80"></span>
                        <span class="w-3 h-3 rounded-full bg-emerald-500/80"></span>
                        <span class="text-xs font-mono text-slate-500 ml-2">encryption_layer.log</span>
                    </div>

                    <div class="space-y-4 font-mono text-xs">
                        <div class="p-3 bg-slate-950/80 rounded-xl border border-slate-800/80">
                            <span class="text-slate-500 block text-[10px] uppercase font-bold mb-1">Incoming Input (Plaintext):</span>
                            <span class="text-slate-200">Diagnosis: Hipertensi Kronis & Resep: Amoxicillin 500mg</span>
                        </div>
                        
                        <div class="flex justify-center my-2 text-emerald-400 animate-bounce">
                            ⬇️ [ Laravel Cryptography Engine ]
                        </div>

                        <div class="p-3 bg-slate-950/80 rounded-xl border border-slate-800/80 relative">
                            <span class="text-rose-400 block text-[10px] uppercase font-bold mb-1">Stored Database Payload (Ciphertext):</span>
                            <p class="text-slate-400 break-all leading-relaxed text-[11px]">
                                eyJpdiI6InB0R09wSjFwR0F0IiwidmFsdWUiOiJRMlZ5YkhSdmNsTmxZM1Z5WlhVbU16VTFOamw0T0RFM01EWTFOalV6TWpVek16VTFOamw0T0R...
                            </p>
                        </div>
                    </div>

                    <div class="mt-6 pt-4 border-t border-slate-800 text-[11px] text-slate-500 flex justify-between items-center">
                        <span>🛡️ Anti SQL-Injection Gate</span>
                        <span class="text-emerald-400 font-bold">VERIFIED SAFE</span>
                    </div>
                </div>
            </div>

        </div>
    </main>

    {{-- 🛠️ FEATURE SECTION --}}
    <section id="fitur" class="bg-slate-950/40 border-t border-slate-800/60 py-20 relative z-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16 space-y-3">
                <h2 class="text-3xl font-extrabold text-white sm:text-4xl">
                    Pilar Proteksi Keamanan Sistem
                </h2>
                <p class="text-slate-400 text-sm sm:text-base">
                    Dirancang pertahanan berlapis untuk memenuhi standar Peraturan Menteri Kesehatan mengenai Rekam Medis Elektronik yang aman.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-slate-900/50 p-6 rounded-2xl border border-slate-800 hover:border-emerald-500/30 transition-all duration-300 group">
                    <div class="w-12 h-12 bg-emerald-500/10 text-emerald-400 rounded-xl flex items-center justify-center text-xl font-bold mb-4 group-hover:scale-110 transition-transform">
                        🔒
                    </div>
                    <h3 class="text-lg font-bold text-white mb-2">Simetris Kriptografi AES-256</h3>
                    <p class="text-slate-400 text-xs leading-relaxed">
                        Mengacak data sensitif pasien menggunakan block cipher 256-bit. Data yang bocor atau dicuri dari database mentah tetap tidak akan bisa dibaca tanpa kunci enkripsi internal.
                    </p>
                </div>

                <div class="bg-slate-900/50 p-6 rounded-2xl border border-slate-800 hover:border-emerald-500/30 transition-all duration-300 group">
                    <div class="w-12 h-12 bg-emerald-500/10 text-emerald-400 rounded-xl flex items-center justify-center text-xl font-bold mb-4 group-hover:scale-110 transition-transform">
                        🔑
                    </div>
                    <h3 class="text-lg font-bold text-white mb-2">Multi-Factor Authentication</h3>
                    <p class="text-slate-400 text-xs leading-relaxed">
                        Mencegah serangan brute force login atau kebocoran credential sandi dengan mewajibkan verifikasi kode pin otentikasi tambahan sebelum membuka rekam medis.
                    </p>
                </div>

                <div class="bg-slate-900/50 p-6 rounded-2xl border border-slate-800 hover:border-emerald-500/30 transition-all duration-300 group">
                    <div class="w-12 h-12 bg-emerald-500/10 text-emerald-400 rounded-xl flex items-center justify-center text-xl font-bold mb-4 group-hover:scale-110 transition-transform">
                        🌐
                    </div>
                    <h3 class="text-lg font-bold text-white mb-2">Wi-Fi Shareable IP Architecture</h3>
                    <p class="text-slate-400 text-xs leading-relaxed">
                        Konfigurasi jaringan host internal yang dikoneksikan dengan port lokal, memungkinkan akses multi-device secara aman menggunakan satu jaringan Wi-Fi lokal yang sama.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- 📋 FOOTER --}}
    <footer class="border-t border-slate-800 py-8 text-center text-xs text-slate-500 relative z-10">
        <p>&copy; 2026 MedSecure - Kelompok Tugas Akhir Sistem Keamanan Jaringan. All Rights Reserved.</p>
    </footer>

</body>
</html>