<nav x-data="{ open: false }" class="bg-white border-b border-slate-200 sticky top-0 z-50 shadow-xs">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route(Auth::user()->role . '.dashboard') }}" class="flex items-center space-x-2.5">
                        <div class="h-8.5 w-8.5 rounded-lg bg-emerald-600 flex items-center justify-center shadow-sm">
                            <!-- Calendar Icon SVG -->
                            <svg class="h-4.5 w-4.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                        <span class="font-extrabold text-base text-slate-900 tracking-tight hidden sm:block">Magenda</span>
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link :href="route(Auth::user()->role . '.dashboard')" :active="request()->routeIs(Auth::user()->role . '.dashboard')" 
                                class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-semibold transition duration-150">
                        {{ __('Dashboard') }}
                    </x-nav-link>

                    @if(auth()->user()->role !== 'siswa')
                        <x-nav-link :href="route('agendas.index')" :active="request()->routeIs('agendas.*')" 
                                    class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-semibold transition duration-150">
                            {{ __('Kelola Agenda') }}
                        </x-nav-link>
                    @endif

                    @if(auth()->user()->role === 'admin')
                        <x-nav-link :href="route('admin.users.index')" :active="request()->routeIs('admin.users.*')" 
                                    class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-semibold transition duration-150">
                            {{ __('Kelola Pengguna') }}
                        </x-nav-link>
                    @endif
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-1.5 border border-slate-200 text-sm font-semibold rounded-lg text-slate-700 bg-slate-50 hover:bg-slate-100 hover:text-slate-950 focus:outline-none transition duration-150 shadow-xs cursor-pointer">
                            <div class="h-6 w-6 rounded bg-teal-50 text-teal-700 flex items-center justify-center font-bold text-xs mr-2 border border-teal-100">
                                {{ strtoupper(substr(Auth::user()->nama_lengkap, 0, 2)) }}
                            </div>
                            <div>{{ Auth::user()->nama_lengkap }}</div>

                            <div class="ms-1.5 text-slate-400">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')" class="font-semibold text-slate-700">
                            {{ __('Profil Saya') }}
                        </x-dropdown-link>

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();"
                                    class="font-semibold text-rose-600 hover:text-rose-700 hover:bg-rose-50">
                                {{ __('Keluar') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-lg text-slate-500 hover:text-slate-800 hover:bg-slate-100 focus:outline-none transition duration-150 border border-transparent">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-slate-50 border-t border-slate-200 transition duration-150">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route(Auth::user()->role . '.dashboard')" :active="request()->routeIs(Auth::user()->role . '.dashboard')" class="font-semibold">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>

            @if(auth()->user()->role !== 'siswa')
                <x-responsive-nav-link :href="route('agendas.index')" :active="request()->routeIs('agendas.*')" class="font-semibold">
                    {{ __('Kelola Agenda') }}
                </x-responsive-nav-link>
            @endif

            @if(auth()->user()->role === 'admin')
                <x-responsive-nav-link :href="route('admin.users.index')" :active="request()->routeIs('admin.users.*')" class="font-semibold">
                    {{ __('Kelola Pengguna') }}
                </x-responsive-nav-link>
            @endif
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-slate-200">
            <div class="px-4 flex items-center">
                <div class="h-8 w-8 rounded bg-teal-50 text-teal-700 flex items-center justify-center font-bold text-xs mr-3 border border-teal-100">
                    {{ strtoupper(substr(Auth::user()->nama_lengkap, 0, 2)) }}
                </div>
                <div>
                    <div class="font-bold text-sm text-slate-800 leading-tight">{{ Auth::user()->nama_lengkap }}</div>
                    <div class="font-medium text-xxs text-slate-500 leading-none mt-1">@<span>{{ Auth::user()->username }}</span></div>
                </div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')" class="font-semibold">
                    {{ __('Profil Saya') }}
                </x-responsive-nav-link>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();"
                            class="font-semibold text-rose-600 hover:bg-rose-50">
                        {{ __('Keluar') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>
