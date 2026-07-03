<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-lg text-slate-800 leading-tight">
            {{ __('Dashboard Staf') }}
        </h2>
    </x-slot>

    <!-- Main Container (Removed py-6 wrapper to bring content closer to the title) -->
    <div class="space-y-6">
        
        <!-- Welcome Greeting Banner (Premium Soft Gradient Card) -->
        <div class="bg-gradient-to-r from-emerald-50/60 to-[#FAF9F6]/40 border border-emerald-100/50 rounded-2xl p-6 shadow-xxs flex justify-between items-center gap-4">
            <div class="space-y-2">
                <div class="inline-flex items-center space-x-1.5 bg-emerald-100 text-emerald-800 text-[10px] font-bold uppercase rounded-md tracking-wider px-2 py-0.5 border border-emerald-200/40">
                    <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full animate-pulse"></span>
                    <span>Staf Operasional</span>
                </div>
                <h3 class="text-lg font-black text-slate-900 tracking-tight">Selamat Datang, {{ Auth::user()->nama_lengkap }}</h3>
                <p class="text-xs text-slate-550 leading-relaxed max-w-xl">
                    Portal operasional staf Smekda. Kelola agenda administratif kedinasan, rapat komite, upacara bendera, dan kegiatan harian operasional sekolah.
                </p>
            </div>
            <!-- Right side live calendar date decoration -->
            <div class="hidden sm:flex h-12 w-12 bg-white rounded-xl flex-col items-center justify-center font-bold text-xs border border-emerald-100 shadow-xxs shrink-0">
                <span class="text-emerald-700 text-sm leading-none">{{ now()->format('d') }}</span>
                <span class="text-xxs text-emerald-600 uppercase font-black tracking-tighter mt-0.5">{{ now()->translatedFormat('M') }}</span>
            </div>
        </div>

        <!-- Single Spacious Agenda Container Card -->
        <div class="bg-white border border-slate-200 rounded-2xl shadow-xs p-6 sm:p-8 space-y-6">
            <!-- Header of Card -->
            <div class="flex justify-between items-center pb-4 border-b border-slate-100">
                <div>
                    <h4 class="font-extrabold text-sm text-slate-900">Jadwal Agenda Sekolah</h4>
                    <p class="text-xxs text-slate-400 mt-0.5">Daftar agenda kegiatan Smekda aktif saat ini.</p>
                </div>
                <span class="text-xxs bg-emerald-50 text-emerald-700 px-2 py-0.5 rounded font-bold">Ter-update</span>
            </div>

            @if($agendas->isEmpty())
                <div class="py-8 text-center text-slate-500 italic text-xs">
                    Belum ada agenda sekolah saat ini.
                </div>
            @else
                <!-- Timeline List (Spacious & borderless rows) -->
                <div class="divide-y divide-slate-100">
                    @foreach($agendas as $agenda)
                        <div class="py-5 first:pt-0 last:pb-0 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                            <div class="flex items-center space-x-4">
                                <!-- Calendar Block -->
                                <div class="h-10 w-10 bg-emerald-50 text-emerald-700 rounded-xl flex flex-col items-center justify-center font-bold text-xs shrink-0">
                                    <span class="leading-none text-xs">{{ $agenda->tanggal_mulai->format('d') }}</span>
                                    <span class="text-[9px] uppercase font-black tracking-tighter mt-0.5">{{ $agenda->tanggal_mulai->translatedFormat('M') }}</span>
                                </div>
                                <!-- Title & Details -->
                                <div>
                                    <div class="flex flex-wrap items-center gap-1.5">
                                        @if($agenda->kategori === 'akademik')
                                            <span class="px-2 py-0.5 text-[9px] font-bold rounded bg-emerald-50 text-emerald-700">Akademik</span>
                                        @elseif($agenda->kategori === 'administratif')
                                            <span class="px-2 py-0.5 text-[9px] font-bold rounded bg-amber-50 text-amber-700">Administratif</span>
                                        @else
                                            <span class="px-2 py-0.5 text-[9px] font-bold rounded bg-blue-50 text-blue-700">Umum</span>
                                        @endif
                                        <span class="text-[10px] text-slate-400 font-semibold">• {{ $agenda->tanggal_mulai->format('H:i') }} WIB • {{ $agenda->lokasi ?? '-' }}</span>
                                    </div>
                                    <h5 class="font-extrabold text-slate-800 text-sm mt-1">{{ $agenda->judul }}</h5>
                                </div>
                            </div>
                            <!-- Actions -->
                            <div class="flex items-center space-x-2 shrink-0 self-end sm:self-center">
                                <a href="{{ route('agendas.show', $agenda) }}" class="text-xs font-bold text-emerald-600 hover:text-emerald-955 transition">Detail</a>
                                @if(auth()->id() === $agenda->user_id)
                                    <a href="{{ route('agendas.edit', $agenda) }}" class="text-xs font-bold text-amber-600 hover:text-amber-900 transition">Edit &rarr;</a>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Stats & Actions Grid -->
        <div class="space-y-3">
            <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Aksi Cepat & Statistik</h4>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Total Agendas created -->
                <div class="bg-white border border-slate-200 p-5 rounded-2xl shadow-xs flex items-center justify-between">
                    <div class="space-y-1">
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Agenda Buatan Saya</p>
                        <p class="text-2xl font-extrabold text-slate-800">{{ $agendas->where('user_id', auth()->id())->count() }}</p>
                    </div>
                    <div class="p-2.5 bg-emerald-50 text-emerald-600 rounded-xl">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                    </div>
                </div>

                <!-- Create Agenda -->
                <a href="{{ route('agendas.create') }}" class="bg-white border border-slate-200 rounded-2xl p-5 shadow-xs hover:border-emerald-500 hover:shadow-sm transition flex items-center space-x-4">
                    <div class="p-3 bg-emerald-50 text-emerald-600 rounded-xl">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    </div>
                    <div>
                        <h5 class="font-extrabold text-slate-800 text-sm">Buat Agenda</h5>
                        <p class="text-xxs text-slate-555 mt-0.5">Input agenda dinas, komite, atau upacara.</p>
                    </div>
                </a>

                <!-- Manage Agendas -->
                <a href="{{ route('agendas.index') }}" class="bg-white border border-slate-200 rounded-2xl p-5 shadow-xs hover:border-emerald-500 hover:shadow-sm transition flex items-center space-x-4">
                    <div class="p-3 bg-sky-50 text-sky-600 rounded-xl">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    </div>
                    <div>
                        <h5 class="font-extrabold text-slate-800 text-sm">Kelola Agenda</h5>
                        <p class="text-xxs text-slate-555 mt-0.5">Edit & hapus agenda dinas buatan Anda.</p>
                    </div>
                </a>
            </div>
        </div>

        <!-- Bottom Grid: Milestones & Stats Breakdown -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Statistik Distribusi Agenda -->
            <div class="space-y-3">
                <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Distribusi Kategori Agenda</h4>
                <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-xs space-y-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-2">
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                            <span class="text-xxs font-bold text-slate-600">Agenda Akademik</span>
                        </div>
                        <span class="text-xs font-extrabold text-slate-800">{{ $agendas->where('kategori', 'akademik')->count() }} Kegiatan</span>
                    </div>
                    <div class="flex items-center justify-between border-t border-slate-50 pt-3">
                        <div class="flex items-center space-x-2">
                            <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                            <span class="text-xxs font-bold text-slate-600">Administratif</span>
                        </div>
                        <span class="text-xs font-extrabold text-slate-800">{{ $agendas->where('kategori', 'administratif')->count() }} Kegiatan</span>
                    </div>
                    <div class="flex items-center justify-between border-t border-slate-50 pt-3">
                        <div class="flex items-center space-x-2">
                            <span class="w-2 h-2 rounded-full bg-blue-500"></span>
                            <span class="text-xxs font-bold text-slate-600">Umum & Kegiatan Sekolah</span>
                        </div>
                        <span class="text-xs font-extrabold text-slate-800">{{ $agendas->where('kategori', 'umum')->count() }} Kegiatan</span>
                    </div>
                </div>
            </div>

            <!-- Kalender Milestone & Agenda Utama Smekda -->
            <div class="lg:col-span-2 space-y-3">
                <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Milestone & Agenda Utama Smekda</h4>
                <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-xs">
                    @php
                    $milestones = [
                        [
                            'judul' => 'Penilaian Akhir Semester (PAS) Ganjil',
                            'deskripsi' => 'Ujian evaluasi teori bersama seluruh tingkat kelas.',
                            'waktu' => 'Desember 2026'
                        ],
                        [
                            'judul' => 'Ujian Kompetensi Keahlian (UKK) Produktif',
                            'deskripsi' => 'Ujian praktik kejuruan akhir kelas XII.',
                            'waktu' => 'Februari 2027'
                        ],
                        [
                            'judul' => 'Penerimaan Peserta Didik Baru (PPDB)',
                            'deskripsi' => 'Pendaftaran calon siswa baru tahun ajaran baru.',
                            'waktu' => 'Mei - Juni 2027'
                        ]
                    ];
                    @endphp

                    @if(empty($milestones))
                        <div class="py-6 text-center text-slate-450 italic text-xs">
                            Belum ada milestone agenda sekolah saat ini.
                        </div>
                    @else
                        <div class="divide-y divide-slate-100">
                            @foreach($milestones as $milestone)
                                <div class="py-3.5 first:pt-0 last:pb-0 flex items-center justify-between text-xxs gap-4">
                                    <div>
                                        <p class="font-extrabold text-slate-800 text-xs">{{ $milestone['judul'] }}</p>
                                        <p class="text-slate-450 mt-0.5">{{ $milestone['deskripsi'] }}</p>
                                    </div>
                                    <span class="px-2.5 py-1 bg-slate-100 rounded text-slate-655 font-bold shrink-0">{{ $milestone['waktu'] }}</span>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>

    </div>
</x-app-layout>
