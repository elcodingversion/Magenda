<!-- Top Header -->
<header class="h-16 bg-white border-b border-slate-200/80 flex items-center justify-between px-6 sticky top-0 z-30 shadow-xs">
    <!-- Left: Hamburger toggle & Breadcrumbs -->
    <div class="flex items-center space-x-3">
        <!-- Toggle Button (Mobile only) -->
        <button @click="sidebarOpen = !sidebarOpen" 
                class="p-2 -ml-2 rounded-lg text-slate-500 hover:text-slate-800 hover:bg-slate-50 md:hidden focus:outline-none transition">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
        </button>

        <!-- Dynamic Page Label -->
        <div class="flex items-center text-sm font-semibold text-slate-500">
            <span>Portal Agenda</span>
            <span class="mx-2 text-slate-300">/</span>
            <span class="text-slate-800 font-bold">
                @if(request()->routeIs('*dashboard'))
                    Dashboard {{ ucfirst(Auth::user()->role) }}
                @elseif(request()->routeIs('agendas.*'))
                    Kelola Agenda
                @elseif(request()->routeIs('admin.users.*'))
                    Kelola Pengguna
                @elseif(request()->routeIs('profile.*'))
                    Profil Saya
                @else
                    Halaman Utama
                @endif
            </span>
        </div>
    </div>

    <!-- Right: Date/Time Info -->
    <div class="text-xs text-slate-400 font-medium hidden sm:block">
        {{ now()->translatedFormat('l, d F Y') }}
    </div>
</header>
