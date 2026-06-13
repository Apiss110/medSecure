<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MedSecure - Verifikasi PIN Otoritas</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background: radial-gradient(circle at top right, #064e3b, #020617);
        }
    </style>
</head>
<body class="antialiased min-h-screen flex items-center justify-center p-6 relative overflow-hidden">

    {{-- Ornamen Latar Belakang --}}
    <div class="absolute top-[-10%] right-[-10%] w-96 h-96 bg-emerald-500/10 rounded-full blur-[100px]"></div>
    <div class="absolute bottom-[-10%] left-[-10%] w-96 h-96 bg-emerald-900/20 rounded-full blur-[100px]"></div>

    {{-- KARTU TENGAH dengan State Tambahan untuk Bantuan (showHelp) --}}
    <div class="w-full max-w-md bg-white rounded-[2.5rem] shadow-2xl p-8 sm:p-10 relative z-10 border border-white/10"
         x-data="{ 
            otp: ['', '', '', '', '', ''],
            showHelp: false,
            handleInput(e, index) {
                let val = e.target.value.replace(/[^0-9]/g, '');
                if (val.length > 1) val = val.slice(-1);
                
                this.otp[index] = val;
                e.target.value = val;
                
                if (val !== '' && index < 5) {
                    e.target.nextElementSibling.focus();
                }
            },
            handleKeyDown(e, index) {
                if (e.key === 'Backspace') {
                    if (this.otp[index] === '' && index > 0) {
                        let prevInput = e.target.previousElementSibling;
                        if (prevInput) {
                            prevInput.focus();
                            this.otp[index - 1] = '';
                            prevInput.value = '';
                        }
                    } else {
                        this.otp[index] = '';
                        e.target.value = '';
                    }
                }
            }
         }"
         x-init="$nextTick(() => { $el.querySelector('input').focus(); })">
        
        {{-- Branding --}}
        <div class="flex flex-col items-center mb-8">
            <div class="w-14 h-14 bg-emerald-500 text-white rounded-2xl flex items-center justify-center shadow-lg shadow-emerald-500/20 mb-4">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                </svg>
            </div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight text-center">Verifikasi Keamanan</h1>
            <p class="text-slate-500 text-sm text-center mt-2 leading-relaxed">
                Sistem mendeteksi akses ke data sensitif.<br>Masukkan 6 digit PIN untuk membuka enkripsi.
            </p>
        </div>

        {{-- Pesan Error --}}
        @if ($errors->any() || session('error'))
            <div class="mb-6 bg-rose-50 border-l-4 border-rose-500 p-3 rounded-lg flex items-center gap-3">
                <svg class="w-4 h-4 text-rose-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                </svg>
                <span class="text-xs font-bold text-rose-700">{{ $errors->first() ?? session('error') }}</span>
            </div>
        @endif

        {{-- 🌟 Tambahan: Pesan Sukses Kirim Ulang PIN --}}
        @if (session('success'))
            <div class="mb-6 bg-emerald-50 border-l-4 border-emerald-500 p-3 rounded-lg flex items-center gap-3">
                <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4"></path>
                </svg>
                <span class="text-xs font-bold text-emerald-700">{{ session('success') }}</span>
            </div>
        @endif

        {{-- Form PIN --}}
        <form method="POST" action="{{ route('mfa.verify') }}">
            @csrf
            
            <input type="hidden" name="pin" x-bind:value="otp.join('')">

            <div class="flex justify-between gap-2 sm:gap-3 mb-6">
                <template x-for="(i, index) in 6" :key="index">
                    <input 
                        type="text"
                        inputmode="numeric"
                        pattern="[0-9]*"
                        maxlength="1"
                        class="w-full h-14 sm:h-16 text-center text-2xl font-black bg-slate-50 border-2 border-slate-200 rounded-2xl focus:border-emerald-500 focus:ring-4 focus:ring-emerald-100 transition-all outline-none"
                        x-on:input="handleInput($event, index)"
                        x-on:keydown="handleKeyDown($event, index)"
                        placeholder="-"
                    >
                </template>
            </div>

            {{-- 🌟 GRID CONTROL BARU: Checkbox di kiri, Tombol Bantuan di kanan --}}
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-8">
                {{-- Checkbox Remember Device --}}
                <div class="flex items-center">
                    <input type="checkbox" name="remember_device" id="remember_device" 
                           class="w-4 h-4 text-emerald-600 border-slate-300 rounded focus:ring-emerald-500 cursor-pointer accent-emerald-600">
                    <label for="remember_device" class="ml-2 text-xs font-semibold text-slate-600 select-none cursor-pointer hover:text-slate-900 transition-colors">
                        Ingat perangkat ini (5 mnt)
                    </label>
                </div>

                {{-- Interactive Help Link (Lupa PIN) --}}
                <button type="button" @click="showHelp = !showHelp" class="text-xs font-bold text-emerald-600 hover:text-emerald-700 transition-colors flex items-center gap-1 self-start sm:self-auto">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Tidak tahu atau lupa PIN?
                </button>
            </div>

            {{-- 📦 INTERACTIVE DROP-DOWN MENU UNTUK OPSI BANTUAN --}}
            <div x-show="showHelp" 
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 transform -translate-y-2"
                 x-transition:enter-end="opacity-100 transform translate-y-0"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100 transform translate-y-0"
                 x-transition:leave-end="opacity-0 transform -translate-y-2"
                 class="mb-8 p-4 bg-slate-50 border border-slate-100 rounded-2xl text-xs space-y-3 text-slate-600">
                
                <p class="font-semibold text-slate-800">Prosedur Pemulihan Akses:</p>
                
                {{-- Opsi 1: Minta Kode Baru via Email (Self-Service) --}}
                <div class="flex items-start gap-2.5 pt-1">
                    <div class="w-1.5 h-1.5 rounded-full bg-emerald-500 mt-1.5 shrink-0"></div>
                    <div>
                        <span class="font-medium text-slate-700">Gunakan Opsi Pengiriman Ulang:</span>
                        <p class="text-slate-400 mt-0.5">Sistem telah mengirimkan kode awal saat login. Periksa folder <span class="font-mono text-slate-600">Inbox/Spam</span> pada email dinas Anda.</p>
                        {{-- 🌟 UPDATE: Menghubungkan ke route resend mfa kamu --}}
                        <a href="{{ route('mfa.resend') }}" class="inline-block mt-1.5 font-bold text-emerald-600 hover:underline">Kirim Ulang PIN Baru ke Email</a>
                    </div>
                </div>

                {{-- Opsi 2: Hubungi IT Administrator Rumah Sakit --}}
                <div class="flex items-start gap-2.5 pt-1 border-t border-slate-200/60">
                    <div class="w-1.5 h-1.5 rounded-full bg-amber-500 mt-1.5 shrink-0"></div>
                    <div>
                        <span class="font-medium text-slate-700">Hubungi IT Helpdesk / Admin:</span>
                        <p class="text-slate-400 mt-0.5">Jika email institusi tidak dapat diakses, silakan hubungi unit SIM-RS / Ekstensi internal <span class="font-mono text-slate-600">(Ext: 4046)</span> untuk verifikasi identitas langsung dan reset token manual.</p>
                    </div>
                </div>
            </div>

            {{-- Tombol Submit --}}
            <div class="space-y-4">
                <button type="submit" class="w-full bg-slate-900 hover:bg-emerald-600 text-white font-bold py-4 rounded-2xl shadow-xl shadow-slate-900/10 hover:shadow-emerald-500/30 transition-all duration-300 transform active:scale-95 text-sm flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                    </svg>
                    Dekripsi Data Sekarang
                </button>
                
                <a href="/login" class="block text-center text-xs font-bold text-slate-400 hover:text-rose-600 transition-colors uppercase tracking-widest">
                    Batalkan Akses
                </a>
            </div>
        </form>

        {{-- Footer --}}
        <div class="mt-10 pt-6 border-t border-slate-100 text-center">
            <p class="text-[10px] text-slate-400 font-mono flex items-center justify-center gap-1.5 uppercase tracking-tighter">
                <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full animate-pulse"></span>
                Node-Security: AES-256 Verified Layer
            </p>
        </div>
    </div>

</body>
</html>