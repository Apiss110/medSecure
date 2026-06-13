<nav x-data="{ openMobile: false, openDropdown: false }" class="bg-white border-b border-slate-100 sticky top-0 z-40 shadow-sm backdrop-blur-md bg-white/90">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2 group">
                        <div class="w-9 h-9 bg-gradient-to-tr from-emerald-500 to-teal-400 rounded-xl flex items-center justify-center text-white shadow-md shadow-emerald-100 group-hover:scale-105 transition-transform">
                            <span class="text-lg">🛡️</span>
                        </div>
                        <span class="font-extrabold text-slate-800 tracking-tight text-lg group-hover:text-emerald-600 transition-colors">
                            Med<span class="text-emerald-500 font-medium">Secure</span>
                        </span>
                    </a>
                </div>

                <div class="hidden space-x-8 sm:-my-px sm:ml-10 sm:flex">
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center px-1 pt-1 border-b-2 {{ request()->routeIs('dashboard') ? 'border-emerald-500 text-slate-900 font-bold' : 'border-transparent text-slate-500 hover:text-slate-700 hover:border-slate-300' }} text-sm transition-all duration-200">
                        🩺 Main Dashboard
                    </a>
                    </div>
            </div>

            <div class="hidden sm:flex sm:items-center sm:ml-6">
                <div class="relative">
                    <button @click="openDropdown = !openDropdown" @click.outside="openDropdown = false" class="inline-flex items-center px-3 py-2 border border-slate-200/60 text-sm leading-4 font-semibold rounded-xl text-slate-600 bg-slate-50/50 hover:bg-slate-50 hover:text-slate-800 transition-all focus:outline-none gap-2">
                        <div class="w-6 h-6 rounded-full bg-emerald-500 text-white flex items-center justify-center text-xs font-bold uppercase">
                            {{ substr(Auth::user()->name ?? 'D', 0, 1) }}
                        </div>
                        <div>{{ Auth::user()->name ?? 'Dokter Penguji' }}</div>
                        <svg class="fill-current h-4 w-4 text-slate-400 transition-transform duration-200" :class="{'rotate-180': openDropdown}" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                            <path d="M7.41 8.59L12 13.17l4.59-4.58L18 10l-6 6-6-6 1.41-1.41z"/>
                        </svg>
                    </button>

                    <div x-show="openDropdown" x-transition:enter="transition ease-out duration-100" x-transition:enter-start="transform opacity-0 scale-95" x-transition:enter-end="transform opacity-100 scale-100" x-transition:leave="transition ease-in duration-75" x-transition:leave-start="transform opacity-100 scale-100" x-transition:leave-end="transform opacity-0 scale-95" class="absolute right-0 mt-2 w-48 rounded-2xl shadow-xl py-1 bg-white border border-slate-100 ring-1 ring-black ring-opacity-5 focus:outline-none" style="display: none;">
                        <div class="px-4 py-2 text-xs text-slate-400 border-b border-slate-50 font-medium">
                            Otoritas Pemegang Sesi
                        </div>
                        
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full text-left block px-4 py-2.5 text-sm text-rose-600 hover:bg-rose-50/60 font-bold transition-all flex items-center gap-2">
                                🚪 Keluar Aplikasi
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="-mr-2 flex items-center sm:hidden">
                <button @click="openMobile = !openMobile" class="inline-flex items-center justify-center p-2 rounded-xl text-slate-400 hover:text-slate-500 hover:bg-slate-100 focus:outline-none transition-colors">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': openMobile, 'inline-flex': !openMobile }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': !openMobile, 'inline-flex': openMobile }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div x-show="openMobile" x-transition class="sm:hidden border-t border-slate-100 bg-white" style="display: none;">
        <div class="pt-2 pb-3 space-y-1">
            <a href="{{ route('dashboard') }}" class="block pl-3 pr-4 py-2 border-l-4 {{ request()->routeIs('dashboard') ? 'border-emerald-500 bg-emerald-50/50 text-emerald-700 font-bold' : 'border-transparent text-slate-600' }} text-base font-medium">
                🩺 Main Dashboard
            </a>
        </div>

        <div class="pt-4 pb-1 border-t border-slate-100 bg-slate-50/50">
            <div class="px-4 flex items-center gap-2">
                <div class="w-7 h-7 rounded-full bg-emerald-500 text-white flex items-center justify-center text-xs font-bold">
                    {{ substr(Auth::user()->name ?? 'D', 0, 1) }}
                </div>
                <div>
                    <div class="text-sm font-bold text-slate-800">{{ Auth::user()->name ?? 'Dokter Penguji' }}</div>
                    <div class="text-xs font-medium text-slate-500">{{ Auth::user()->email ?? 'admin@medsecure.id' }}</div>
                </div>
            </div>

            <div class="mt-3 px-2 pb-2">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left block px-3 py-2.5 rounded-xl text-base font-bold text-rose-600 hover:bg-rose-50 transition-colors flex items-center gap-2">
                        🚪 Keluar Aplikasi
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>