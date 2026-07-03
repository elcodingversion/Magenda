<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Magenda Smekda - Portal Agenda SMK Negeri 2</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased text-slate-800 bg-[#FAF9F6] min-h-screen flex flex-col justify-between">
        
        <!-- Navigation Bar -->
        <header class="bg-[#FAF9F6]/85 backdrop-blur-md sticky top-0 z-50 transition-all duration-200">
            <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
                <!-- Left: School Brand Logo with Calendar Icon -->
                <div class="flex items-center space-x-3">
                    <div class="h-9 w-9 rounded-xl bg-emerald-600 flex items-center justify-center shadow-xs">
                        <!-- Calendar Icon SVG -->
                        <svg class="h-5 w-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <div class="flex flex-col">
                        <span class="font-black text-sm text-slate-900 tracking-tight leading-none">Magenda</span>
                        <span class="text-[10px] text-emerald-600 font-bold tracking-wider mt-0.5">SMEKDA</span>
                    </div>
                </div>

                <!-- Middle: School Navigation Links -->
                <div class="hidden md:flex items-center space-x-8 text-xs font-semibold text-slate-500">
                    <a href="#agenda-sekolah" class="hover:text-slate-900 transition">Agenda Terbaru</a>
                    <a href="#petunjuk-akses" class="hover:text-slate-900 transition">Petunjuk Akses</a>
                </div>

                <!-- Right: Portal Sign In -->
                <div>
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ route('dashboard') }}" 
                               class="inline-flex items-center px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-xl transition duration-200 shadow-sm shadow-emerald-900/10 cursor-pointer">
                                Buka Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" 
                               class="inline-flex items-center px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-xl transition duration-200 shadow-sm shadow-emerald-900/10 cursor-pointer">
                                Masuk Portal
                            </a>
                        @endauth
                    @endif
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="flex-1 w-full max-w-7xl mx-auto px-6 py-12 lg:py-16 space-y-24">
            
            <!-- Hero / School Greeting Section -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                <!-- Left: Copywriting -->
                <div class="lg:col-span-7 space-y-6">
                    <div class="inline-flex items-center space-x-2 bg-emerald-50 border border-emerald-100/50 px-3.5 py-1 rounded-full text-xxs font-bold text-emerald-750 uppercase tracking-wider">
                        <span>PORTAL RESMI SMEKDA</span>
                    </div>

                    <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black text-slate-900 tracking-tight leading-none">
                        Sistem Informasi Manajemen Agenda <span class="text-emerald-600">Smekda</span>
                    </h1>
                    <p class="text-slate-500 text-sm sm:text-base leading-relaxed max-w-xl">
                        Selamat datang di portal Magenda Smekda. Sistem informasi resmi yang mengintegrasikan pencatatan agenda akademik guru, jadwal rapat dinas staf, agenda ujian, serta seluruh pengumuman penting bagi warga sekolah.
                    </p>

                    <div class="flex items-center space-x-4 pt-2">
                        @auth
                            <a href="{{ route('dashboard') }}" class="px-6 py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm rounded-xl transition duration-200 shadow-md shadow-emerald-900/10 cursor-pointer">
                                Masuk Dashboard Internal
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="px-6 py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm rounded-xl transition duration-200 shadow-md shadow-emerald-900/10 cursor-pointer">
                                Login Portal Smekda
                            </a>
                        @endauth
                        <a href="#agenda-sekolah" class="text-slate-650 hover:text-slate-900 font-bold text-sm transition">
                            Lihat Agenda Hari Ini &rarr;
                        </a>
                    </div>
                </div>

                <!-- Right: Dashboard/Agenda Preview Mockup -->
                <div class="lg:col-span-5">
                    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-6 space-y-5 relative">
                        <!-- Mockup Header -->
                        <div class="flex items-center justify-between border-b border-slate-150 pb-3">
                            <div class="flex items-center space-x-2">
                                <div class="h-3 w-3 rounded-full bg-slate-200"></div>
                                <div class="h-3 w-3 rounded-full bg-slate-200"></div>
                                <div class="h-3 w-3 rounded-full bg-slate-200"></div>
                            </div>
                            <span class="text-xxs font-bold text-slate-400 uppercase tracking-widest">magenda.smekda</span>
                        </div>

                        <!-- Mockup List -->
                        <div class="space-y-3.5">
                            <div class="flex items-center space-x-3.5 p-3.5 bg-slate-50 rounded-xl">
                                <div class="h-10 w-10 bg-emerald-50 text-emerald-700 rounded-lg flex flex-col items-center justify-center font-bold text-xs shrink-0 border border-emerald-150/40">
                                    <span>04</span>
                                    <span class="text-xxs uppercase tracking-wider font-extrabold mt-0.5">Jul</span>
                                </div>
                                <div class="overflow-hidden">
                                    <h4 class="font-bold text-xs text-slate-800 truncate">Rapat Pleno Dewan Guru</h4>
                                    <p class="text-xxs text-slate-450 mt-0.5 truncate">08:00 WIB • Aula Utama Smekda</p>
                                </div>
                            </div>

                            <div class="flex items-center space-x-3.5 p-3.5 bg-slate-50 rounded-xl">
                                <div class="h-10 w-10 bg-emerald-50 text-emerald-700 rounded-lg flex flex-col items-center justify-center font-bold text-xs shrink-0 border border-emerald-150/40">
                                    <span>06</span>
                                    <span class="text-xxs uppercase tracking-wider font-extrabold mt-0.5">Jul</span>
                                </div>
                                <div class="overflow-hidden">
                                    <h4 class="font-bold text-xs text-slate-800 truncate">Penerimaan Siswa Baru (PPDB)</h4>
                                    <p class="text-xxs text-slate-455 mt-0.5 truncate">07:30 WIB • Ruang Sekretariat</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Agenda Board Section (Structured Info Cards) -->
            <div id="agenda-sekolah" class="space-y-10 scroll-mt-24">
                <div class="border-b border-slate-200 pb-4 flex justify-between items-end">
                    <div>
                        <h2 class="text-xl font-extrabold text-slate-900 tracking-tight">Agenda Sekolah Mendatang</h2>
                        <p class="text-xs text-slate-500 mt-1">Daftar kegiatan Smekda terbaru yang dibuka untuk akses publik.</p>
                    </div>
                    <span class="text-xxs bg-emerald-50 text-emerald-700 px-3 py-1 rounded-full border border-emerald-100 font-bold uppercase tracking-wider">Terbuka</span>
                </div>

                @if($agendas->isEmpty())
                    <div class="bg-white border border-slate-200 rounded-2xl p-12 text-center shadow-xs">
                        <p class="text-slate-500 italic text-sm">Belum ada agenda sekolah mendatang saat ini.</p>
                    </div>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($agendas as $agenda)
                            <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-xs hover:shadow-md hover:border-emerald-500/30 transition duration-300 flex flex-col justify-between group">
                                <div class="space-y-4">
                                    <!-- Header: Category & Date -->
                                    <div class="flex justify-between items-center">
                                        @if($agenda->kategori === 'akademik')
                                            <span class="px-2.5 py-0.5 text-xxs font-bold rounded bg-emerald-50 text-emerald-700 border border-emerald-100">Akademik</span>
                                        @elseif($agenda->kategori === 'administratif')
                                            <span class="px-2.5 py-0.5 text-xxs font-bold rounded bg-amber-50 text-amber-700 border border-amber-100">Administratif</span>
                                        @else
                                            <span class="px-2.5 py-0.5 text-xxs font-bold rounded bg-blue-50 text-blue-700 border border-blue-100">Umum</span>
                                        @endif

                                        <div class="flex items-center space-x-1 text-slate-400 text-xxs font-bold uppercase tracking-wider">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                            <span>{{ $agenda->tanggal_mulai->format('d M Y') }}</span>
                                        </div>
                                    </div>

                                    <!-- Content: Title & Desc -->
                                    <div class="space-y-2">
                                        <h3 class="text-base font-extrabold text-slate-900 group-hover:text-emerald-650 transition duration-200 leading-snug">
                                            {{ $agenda->judul }}
                                        </h3>
                                        <p class="text-xs text-slate-550 leading-relaxed line-clamp-3">
                                            {{ $agenda->deskripsi }}
                                        </p>
                                    </div>
                                </div>

                                <!-- Info Board (Clock & Venue in a clean footer section) -->
                                <div class="mt-6 pt-4 border-t border-slate-100 space-y-2 text-xxs font-semibold text-slate-500">
                                    <div class="flex items-center">
                                        <svg class="w-4 h-4 text-emerald-600 mr-2 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                        <span>{{ $agenda->tanggal_mulai->format('H:i') }} - {{ $agenda->tanggal_selesai->format('H:i') }} WIB</span>
                                    </div>
                                    <div class="flex items-center">
                                        <svg class="w-4 h-4 text-emerald-600 mr-2 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                        <span class="truncate">Lokasi: <strong class="text-slate-700 font-bold">{{ $agenda->lokasi ?? '-' }}</strong></span>
                                    </div>
                                    <div class="pt-3 border-t border-slate-100/50 flex justify-between items-center text-xxs mt-2">
                                        <span class="text-slate-400 font-normal">Penyelenggara: {{ $agenda->user->nama_lengkap }}</span>
                                        <a href="{{ route('agendas.show', $agenda) }}" class="text-emerald-600 hover:text-emerald-850 font-extrabold transition">Detail &rarr;</a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- School Access Instructions -->
            <div id="petunjuk-akses" class="bg-[#F0EFEA] rounded-[2rem] p-8 sm:p-10 space-y-6 shadow-xs scroll-mt-24">
                <div class="space-y-2">
                    <span class="text-xxs font-bold tracking-wider text-slate-500 uppercase">PETUNJUK OTORISASI PORTAL</span>
                    <h2 class="text-xl font-extrabold text-slate-900 leading-tight">Panduan Hak Baca & Akses Agenda</h2>
                    <p class="text-slate-650 text-xs leading-relaxed max-w-xl">
                        Untuk memelihara keamanan informasi internal, Magenda Smekda membatasi visibilitas agenda berdasarkan pembagian peran berikut:
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 pt-2">
                    <div class="space-y-1">
                        <span class="text-xxs font-bold text-emerald-700 uppercase tracking-wider block">1. Hak Baca Semua (Publik)</span>
                        <p class="text-xs text-slate-500 leading-relaxed">Terbuka bagi wali murid dan tamu umum tanpa perlu login portal untuk melihat agenda besar sekolah.</p>
                    </div>
                    <div class="space-y-1 border-t md:border-t-0 md:border-l border-slate-300/65 pt-4 md:pt-0 md:pl-6">
                        <span class="text-xxs font-bold text-emerald-700 uppercase tracking-wider block">2. Hak Baca Internal</span>
                        <p class="text-xs text-slate-500 leading-relaxed">Hanya dapat diakses oleh guru dan staf administrasi Smekda yang telah login untuk keperluan koordinasi rapat dinas.</p>
                    </div>
                    <div class="space-y-1 border-t md:border-t-0 md:border-l border-slate-300/65 pt-4 md:pt-0 md:pl-6">
                        <span class="text-xxs font-bold text-emerald-750 uppercase tracking-wider block">3. Hak Baca Siswa</span>
                        <p class="text-xs text-slate-500 leading-relaxed">Dikhususkan bagi para siswa untuk memantau jadwal ujian, tugas kelas, dan pengumuman pembimbing OSIS.</p>
                    </div>
                </div>
            </div>

            <!-- Footer Banner Smekda (Teal-to-Emerald solid styling with high-contrast text) -->
            <div class="bg-emerald-700 rounded-2xl p-8 sm:p-12 text-center text-white space-y-5 shadow-lg shadow-emerald-900/10">
                <h2 class="text-3xl font-black tracking-tight leading-none text-white">Portal Koordinasi Internal Smekda</h2>
                <p class="text-emerald-100 text-sm max-w-xl mx-auto leading-relaxed">
                    Masuk menggunakan akun dinas atau akun belajar Anda untuk mengelola agenda kegiatan sekolah hari ini.
                </p>
                <div class="pt-2">
                    @auth
                        <a href="{{ route('dashboard') }}" class="inline-flex px-6 py-3 bg-white hover:bg-slate-50 text-emerald-700 font-bold text-sm rounded-xl transition cursor-pointer">
                            Buka Dashboard Portal &rarr;
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="inline-flex px-6 py-3 bg-white hover:bg-slate-50 text-emerald-700 font-bold text-sm rounded-xl transition cursor-pointer">
                            Masuk Portal Sekarang &rarr;
                        </a>
                    @endauth
                </div>
            </div>

        </main>

        <!-- Footer -->
        <footer class="py-10 text-center text-xs text-slate-455 font-semibold bg-[#F6F5F0] border-t border-slate-200/40">
            <div class="max-w-7xl mx-auto px-6 flex flex-col sm:flex-row items-center justify-between gap-4">
                <span>&copy; {{ date('Y') }} SMK Negeri 2 (Smekda). Portal Sistem Informasi Manajemen Agenda.</span>
                <span class="text-xxs text-slate-400">Hubungi Admin jika Mengalami Kendala Akses</span>
            </div>
        </footer>

    </body>
</html>
