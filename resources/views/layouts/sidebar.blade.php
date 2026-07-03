<!-- Sidebar -->
<div :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" 
     class="fixed md:static inset-y-0 left-0 z-50 w-64 bg-slate-900 text-slate-300 transform md:translate-x-0 transition-transform duration-200 ease-in-out flex flex-col justify-between border-r border-slate-850 shrink-0 shadow-lg">
    
    <!-- Top Brand & Profile -->
    <div class="flex flex-col">
        <!-- Brand -->
        <div class="h-16 px-6 flex items-center border-b border-slate-800 bg-slate-950">
            <a href="{{ route(Auth::user()->role . '.dashboard') }}" class="flex items-center space-x-3">
                <div class="h-8 w-8 rounded-lg bg-emerald-600 flex items-center justify-center shadow-md shadow-emerald-900/50">
                    <!-- Calendar Icon SVG -->
                    <svg class="h-4.5 w-4.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                </div>
                <span class="font-extrabold text-base text-white tracking-tight">Magenda</span>
            </a>
        </div>

        <!-- Profile Widget -->
        <div class="p-6 border-b border-slate-800 bg-slate-900/50">
            <div class="flex items-center space-x-3">
                <div class="h-10 w-10 rounded-xl bg-slate-800 text-teal-400 flex items-center justify-center font-bold text-sm border border-slate-700">
                    {{ strtoupper(substr(Auth::user()->nama_lengkap, 0, 2)) }}
                </div>
                <div class="overflow-hidden">
                    <div class="font-bold text-sm text-white truncate">{{ Auth::user()->nama_lengkap }}</div>
                    <div class="flex items-center mt-1">
                        @if(Auth::user()->role === 'admin')
                            <span class="px-2 py-0.5 text-xxs font-semibold bg-rose-500/10 text-rose-400 rounded-md border border-rose-500/20">Admin</span>
                        @elseif(Auth::user()->role === 'guru')
                            <span class="px-2 py-0.5 text-xxs font-semibold bg-emerald-500/10 text-emerald-400 rounded-md border border-emerald-500/20">Guru</span>
                        @elseif(Auth::user()->role === 'staf')
                            <span class="px-2 py-0.5 text-xxs font-semibold bg-amber-500/10 text-amber-400 rounded-md border border-amber-500/20">Staf</span>
                        @else
                            <span class="px-2 py-0.5 text-xxs font-semibold bg-sky-500/10 text-sky-400 rounded-md border border-sky-500/20">Siswa</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Navigation Menu -->
        <div class="p-4 space-y-1.5">
            <p class="px-3 text-xxs font-bold text-slate-500 uppercase tracking-wider mb-2">Menu Utama</p>

            <!-- Dashboard Link -->
            <a href="{{ route(Auth::user()->role . '.dashboard') }}" 
               class="flex items-center px-3 py-2.5 rounded-lg text-sm font-semibold transition {{ request()->routeIs(Auth::user()->role . '.dashboard') ? 'bg-teal-600 text-white shadow-md shadow-teal-900/30' : 'text-slate-400 hover:text-white hover:bg-slate-800' }}">
                <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2v-4zM14 16a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2h-2a2 2 0 01-2-2v-4z"></path></svg>
                Dashboard
            </a>

            <!-- Kelola Agenda (Admin, Guru, Staf) -->
            @if(Auth::user()->role !== 'siswa')
                <a href="{{ route('agendas.index') }}" 
                   class="flex items-center px-3 py-2.5 rounded-lg text-sm font-semibold transition {{ request()->routeIs('agendas.*') ? 'bg-teal-600 text-white shadow-md shadow-teal-900/30' : 'text-slate-400 hover:text-white hover:bg-slate-800' }}">
                    <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    Kelola Agenda
                </a>
            @endif

            <!-- Kelola Pengguna (Admin) -->
            @if(Auth::user()->role === 'admin')
                <a href="{{ route('admin.users.index') }}" 
                   class="flex items-center px-3 py-2.5 rounded-lg text-sm font-semibold transition {{ request()->routeIs('admin.users.*') ? 'bg-teal-600 text-white shadow-md shadow-teal-900/30' : 'text-slate-400 hover:text-white hover:bg-slate-800' }}">
                    <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    Kelola Pengguna
                </a>
            @endif

            <!-- Profile Settings -->
            <a href="{{ route('profile.edit') }}" 
               class="flex items-center px-3 py-2.5 rounded-lg text-sm font-semibold transition {{ request()->routeIs('profile.edit') ? 'bg-teal-600 text-white shadow-md shadow-teal-900/30' : 'text-slate-400 hover:text-white hover:bg-slate-800' }}">
                <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                Profil Saya
            </a>
        </div>
    </div>

    <!-- Bottom Actions -->
    <div class="p-4 border-t border-slate-850 bg-slate-950/40">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" 
                    class="w-full flex items-center justify-center px-3 py-2.5 rounded-lg text-sm font-semibold text-rose-450 hover:text-rose-300 hover:bg-rose-500/10 border border-transparent hover:border-rose-500/20 transition cursor-pointer">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                Keluar Aplikasi
            </button>
        </form>
    </div>
</div>
