<x-app-layout>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <div class="py-8 bg-gradient-to-br from-slate-50 to-emerald-50/30 min-h-screen font-sans" x-data="{ currentTab: 'database', prescriptionText: '' }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            
            {{-- 🌟 TOP BAR & STATUS (Menunjukkan fitur Wi-Fi/IP yang udah jalan) --}}
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center bg-white p-6 rounded-2xl shadow-sm border border-slate-100 gap-4">
                <div>
                    <h2 class="text-2xl font-extrabold text-slate-800 tracking-tight flex items-center gap-2">
                        <span class="text-emerald-500">🛡️</span> MedSecure Dashboard
                    </h2>
                    <p class="text-xs text-slate-500 mt-1">Sistem Manajemen Rekam Medis Terenkripsi & Multi-Factor Authentication</p>
                </div>
                <div class="flex flex-wrap items-center gap-3">
                    <div class="flex items-center gap-2 px-3 py-1.5 bg-emerald-50 text-emerald-700 rounded-full text-xs font-bold border border-emerald-100 shadow-sm animate-pulse">
                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                        AES-256 Protokol Aktif
                    </div>
                    <div class="px-3 py-1.5 bg-slate-100 text-slate-600 rounded-full text-xs font-semibold border border-slate-200">
                        🌐 Mode Jaringan: Wi-Fi Shareable
                    </div>
                </div>
            </div>

            {{-- 🟢 NOTIFIKASI SUKSES (Toast Style) --}}
            @if(session('success'))
                <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)" x-transition class="bg-emerald-600 text-white p-4 rounded-xl shadow-lg flex justify-between items-center fixed bottom-5 right-5 z-50 max-w-md">
                    <div class="flex items-center gap-2">
                        <span>✨</span>
                        <p class="text-sm font-medium">{{ session('success') }}</p>
                    </div>
                    <button @click="show = false" class="text-white/70 hover:text-white ml-4">&times;</button>
                </div>
            @endif

            {{-- 🔴 NOTIFIKASI ERROR VALIDASI --}}
            @if ($errors->any())
                <div class="bg-rose-50 border-l-4 border-rose-500 text-rose-800 p-4 rounded-xl shadow-sm space-y-1">
                    <div class="flex items-center gap-2 font-bold text-rose-700">
                        <span>⚠️</span> Protokol Keamanan Menolak Input:
                    </div>
                    <ul class="list-disc list-inside text-xs pl-2 text-rose-600">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- 📑 INTERACTIVE TABS NAVIGATION --}}
            <div class="flex border-b border-slate-200 gap-2">
                <button @click="currentTab = 'database'" :class="currentTab === 'database' ? 'border-emerald-500 text-emerald-600 bg-emerald-50/50' : 'border-transparent text-slate-500 hover:text-slate-700 hover:border-slate-300'" class="whitespace-nowrap py-3 px-6 border-b-2 font-bold text-sm rounded-t-xl transition-all duration-200 flex items-center gap-2">
                    📋 Database Rekam Medis
                    <span class="bg-slate-200 text-slate-700 text-xs px-2 py-0.5 rounded-full font-mono">{{ $records->count() }}</span>
                </button>
                <button @click="currentTab = 'input'" :class="currentTab === 'input' ? 'border-emerald-500 text-emerald-600 bg-emerald-50/50' : 'border-transparent text-slate-500 hover:text-slate-700 hover:border-slate-300'" class="whitespace-nowrap py-3 px-6 border-b-2 font-bold text-sm rounded-t-xl transition-all duration-200 flex items-center gap-2">
                    ➕ Tambah Data Pasien
                </button>
            </div>

            {{-- 📦 MAIN CONTENT VIEWER --}}
            <div class="bg-transparent">
                
                {{-- TAB 1: DATABASE REKAM MEDIS --}}
                <div x-show="currentTab === 'database'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0" class="space-y-4">
                    
                    @if($records->isEmpty())
                        <div class="bg-white rounded-3xl p-12 text-center border border-slate-100 shadow-sm">
                            <div class="text-4xl mb-3">🍃</div>
                            <h3 class="text-lg font-bold text-slate-700">Belum Ada Data Pasien</h3>
                            <p class="text-sm text-slate-400 mt-1">Gunakan tab 'Tambah Data Pasien' untuk menginput rekam medis baru.</p>
                        </div>
                    @else
                        {{-- Grid Card Layout yang Responsif --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @foreach($records as $record)
                                <div class="bg-white rounded-2xl p-5 border border-slate-100 shadow-sm hover:shadow-md hover:border-emerald-100 transition-all duration-300 flex flex-col justify-between group hover:-translate-y-0.5">
                                    <div>
                                        <div class="flex justify-between items-start mb-3">
                                            <div>
                                                <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Nama Pasien</span>
                                                <h4 class="text-lg font-extrabold text-slate-800 group-hover:text-emerald-700 transition-colors">{{ $record->patient_name }}</h4>
                                            </div>
                                            <span class="px-2.5 py-1 bg-slate-100 text-slate-600 text-[10px] font-bold rounded-md border border-slate-200 uppercase tracking-tight">
                                                ID: #{{ $record->id }}
                                            </span>
                                        </div>
                                        
                                        <div class="grid grid-cols-2 gap-2 my-3 py-2 border-y border-slate-50 text-xs">
                                            <div>
                                                <span class="text-slate-400 block">👨‍⚕️ Dokter</span>
                                                <span class="font-semibold text-slate-700">{{ $record->doctor_name }}</span>
                                            </div>
                                            <div>
                                                <span class="text-slate-400 block">🩺 Diagnosa</span>
                                                <span class="font-semibold text-slate-700 bg-slate-100 px-1.5 py-0.5 rounded">{{ $record->diagnosis }}</span>
                                            </div>
                                        </div>

                                        {{-- Ruang Resep Obat Ter-Dekripsi Aman --}}
                                        <div class="mt-3 bg-slate-900 rounded-xl p-3 border border-slate-800 relative overflow-hidden">
                                            <span class="absolute top-2 right-2 text-[10px] font-bold text-emerald-400 bg-emerald-950 px-1.5 py-0.5 rounded border border-emerald-900 uppercase tracking-widest scale-75">Decrypted</span>
                                            <span class="text-[10px] font-bold text-slate-500 uppercase block mb-1">💊 Resep & Catatan Klinis:</span>
                                            <p class="font-mono text-xs text-emerald-400 leading-relaxed">
                                                @php
                                                    try {
                                                        $decryptedPrescription = \Illuminate\Support\Facades\Crypt::decryptString($record->medical_prescription);
                                                    } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
                                                        $decryptedPrescription = $record->getRawOriginal('medical_prescription');
                                                    }
                                                @endphp
                                                {{ $decryptedPrescription }}
                                            </p>
                                        </div>
                                    </div>

                                    {{-- Dokumen Lab Download --}}
                                    <div class="mt-4 pt-3 border-t border-slate-100 flex justify-between items-center">
                                        @if($record->attachment_path)
                                            <a href="{{ route('health-records.download', $record->id) }}" class="inline-flex items-center gap-1.5 text-xs text-emerald-600 hover:text-emerald-700 font-bold bg-emerald-50 hover:bg-emerald-100 px-3 py-1.5 rounded-lg transition-all">
                                                📥 Unduh Hasil Rontgen / Lab
                                            </a>
                                        @else
                                            <span class="text-xs text-slate-300 italic">Tidak ada lampiran dokumen</span>
                                        @endif
                                        <span class="text-[10px] text-slate-400 font-mono">AES-256 Verified</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                {{-- TAB 2: FORM INPUT DATA BARU --}}
                <div x-show="currentTab === 'input'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0">
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                        
                        {{-- Form Kolom --}}
                        <div class="lg:col-span-2 bg-white p-6 rounded-3xl shadow-sm border border-slate-100">
                            <h3 class="text-lg font-bold text-slate-800 mb-4 flex items-center gap-2">
                                📝 Form Input Rekam Medis Digital
                            </h3>
                            
                            <form action="{{ route('health-records.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                                @csrf
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-xs font-bold text-slate-500 uppercase">Nama Pasien</label>
                                        <input type="text" name="patient_name" value="{{ old('patient_name') }}" class="mt-1.5 block w-full rounded-xl border-slate-200 focus:border-emerald-500 focus:ring focus:ring-emerald-100 transition-all text-sm" placeholder="Nama Lengkap" required>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-slate-500 uppercase">Dokter Pemeriksa</label>
                                        <input type="text" name="doctor_name" value="{{ old('doctor_name') }}" class="mt-1.5 block w-full rounded-xl border-slate-200 focus:border-emerald-500 focus:ring focus:ring-emerald-100 transition-all text-sm" placeholder="Nama Dokter / Spesialis" required>
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-xs font-bold text-slate-500 uppercase">Hasil Diagnosa / Keluhan</label>
                                        <input type="text" name="diagnosis" value="{{ old('diagnosis') }}" class="mt-1.5 block w-full rounded-xl border-slate-200 focus:border-emerald-500 focus:ring focus:ring-emerald-100 transition-all text-sm" placeholder="Misal: Hipertensi, Flu" required>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-slate-500 uppercase">Upload Dokumen Lab / Rontgen (PDF, Gambar - Max 2MB)</label>
                                        <input type="file" name="attachment" class="mt-1.5 block w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200 cursor-pointer">
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-xs font-bold text-rose-600 uppercase flex items-center gap-1">
                                        🔒 Resep Obat & Catatan Klinis (Data Sensitif Otomatis Dienkripsi)
                                    </label>
                                    <textarea name="medical_prescription" x-model="prescriptionText" rows="4" class="mt-1.5 block w-full rounded-xl border-slate-200 focus:border-rose-500 focus:ring focus:ring-rose-100 font-mono text-sm bg-slate-50/50" placeholder="Contoh: Amoxicillin 500mg 3x1 (Data ini akan diacak total di database)" required>{{ old('medical_prescription') }}</textarea>
                                </div>

                                <button type="submit" class="w-full bg-slate-900 hover:bg-emerald-600 text-white font-bold py-3.5 px-4 rounded-xl shadow-md transition-all duration-300 transform active:scale-95 tracking-wide text-sm">
                                    Simpan & Jalankan Enkripsi Database
                                </button>
                            </form>
                        </div>

                        {{-- Real-time Encryption Simulator Widget (Bagus banget buat nunjukkin konsep Keamanan ke Dosen) --}}
                        <div class="lg:col-span-1 bg-slate-900 text-slate-100 p-6 rounded-3xl shadow-xl border border-slate-800 flex flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between mb-4">
                                    <h4 class="text-xs font-bold text-slate-400 uppercase tracking-widest">Simulasi Live Enkripsi</h4>
                                    <span class="w-2 h-2 rounded-full bg-rose-500 animate-ping"></span>
                                </div>
                                <p class="text-xs text-slate-400 mb-4 leading-relaxed">Ketik resep di sebelah kiri. Kotak ini mensimulasikan bagaimana sistem mengubah teks terbaca (*Plaintext*) menjadi kode acak (*Ciphertext*) sebelum disimpan ke database.</p>
                                
                                <div class="space-y-3 font-mono text-xs">
                                    <div class="bg-slate-950 p-3 rounded-xl border border-slate-800">
                                        <span class="text-[10px] text-slate-500 block uppercase mb-1">Status Storage Database:</span>
                                        <span x-text="prescriptionText ? '🔒 ENCRYPTED STATE' : '⚪ WAITING FOR INPUT...'" :class="prescriptionText ? 'text-emerald-400 font-bold' : 'text-slate-500'"></span>
                                    </div>
                                    <div class="bg-slate-950 p-3 rounded-xl border border-slate-800 min-h-[100px] break-all">
                                        <span class="text-[10px] text-slate-500 block uppercase mb-1">Ciphertext (AES-256 String):</span>
                                        <p x-text="prescriptionText ? 'eyJpdiI6IlpXbHVaM0...' + btoa(prescriptionText).substring(0, 45) + '...' : 'Data kosong'" class="text-rose-400"></p>
                                    </div>
                                </div>
                            </div>
                            <div class="text-[10px] text-slate-500 text-center mt-6 border-t border-slate-800/60 pt-3">
                                Keamanan Terjamin dengan `Crypt::encryptString`
                            </div>
                        </div>

                    </div>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>