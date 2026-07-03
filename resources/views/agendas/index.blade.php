<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h2 class="font-bold text-lg text-slate-800 tracking-tight">
                    {{ __('Kelola Agenda Sekolah') }}
                </h2>
                <p class="text-xs text-slate-500 mt-1">Daftar agenda kegiatan akademik, administratif, dan umum sekolah.</p>
            </div>
            <a href="{{ route('agendas.create') }}" class="inline-flex items-center px-4 py-2 bg-emerald-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-emerald-700 active:bg-emerald-805 focus:outline-none transition shadow-sm cursor-pointer">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Tambah Agenda Baru
            </a>
        </div>
    </x-slot>

    <!-- Removed py-6 wrapper to bring content closer to the title -->
    <div class="space-y-6" x-data="{ 
        searchQuery: '', 
        categoryFilter: 'semua',
        targetFilter: 'semua',
        agendas: {{ $agendas->map(fn($a) => [
            'id' => $a->id,
            'judul' => strtolower($a->judul),
            'lokasi' => strtolower($a->lokasi ?? ''),
            'kategori' => $a->kategori,
            'target_audiens' => $a->target_audiens
        ])->toJson() }},
        get hasMatches() {
            return this.agendas.some(a => {
                let matchSearch = this.searchQuery === '' || a.judul.includes(this.searchQuery.toLowerCase()) || a.lokasi.includes(this.searchQuery.toLowerCase());
                let matchCategory = this.categoryFilter === 'semua' || a.kategori === this.categoryFilter;
                let matchTarget = this.targetFilter === 'semua' || (this.targetFilter === 'publik' && a.target_audiens === 'semua') || a.target_audiens === this.targetFilter;
                return matchSearch && matchCategory && matchTarget;
            });
        }
    }">
        <!-- Alert Messages -->
        @if(session('success'))
            <div class="bg-emerald-50 border-l-4 border-emerald-500 p-4 rounded-r-lg shadow-xs flex items-center justify-between transition duration-300">
                <div class="flex items-center">
                    <svg class="w-5 h-5 text-emerald-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span class="text-emerald-800 font-semibold text-sm">{{ session('success') }}</span>
                </div>
            </div>
        @endif

        <!-- Filter & Search Bar -->
        <div class="bg-white border border-slate-200/80 rounded-xl shadow-xs p-5 flex flex-col md:flex-row gap-4 items-center justify-between">
            <div class="w-full md:w-72 relative">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-slate-400">
                    <svg class="h-4.5 w-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </span>
                <input x-model="searchQuery" type="text" placeholder="Cari judul atau lokasi..." 
                       class="pl-9 block w-full rounded-lg border-slate-300 focus:border-emerald-500 focus:ring focus:ring-emerald-200 focus:ring-opacity-50 text-sm py-2">
            </div>

            <div class="flex flex-col sm:flex-row gap-3 w-full md:w-auto">
                <select x-model="categoryFilter" class="rounded-lg border-slate-300 focus:border-emerald-500 focus:ring focus:ring-emerald-200 focus:ring-opacity-50 text-sm py-2">
                    <option value="semua">Semua Kategori</option>
                    <option value="akademik">Akademik</option>
                    <option value="administratif">Administratif</option>
                    <option value="umum">Umum</option>
                </select>
                
                <select x-model="targetFilter" class="rounded-lg border-slate-300 focus:border-emerald-500 focus:ring focus:ring-emerald-200 focus:ring-opacity-50 text-sm py-2">
                    <option value="semua">Semua Target</option>
                    <option value="publik">Target: Semua</option>
                    <option value="internal">Target: Internal</option>
                    <option value="siswa">Target: Siswa</option>
                </select>
            </div>
        </div>

        <!-- Agendas Grid -->
        @if($agendas->isEmpty())
            <div class="bg-white border border-slate-200/80 rounded-xl p-12 text-center shadow-xs">
                <svg class="mx-auto h-12 w-12 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                <p class="mt-4 text-slate-500 font-medium italic text-sm">Belum ada agenda sekolah.</p>
            </div>
        @else
            <!-- 3 Column Grid for modern, compact cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($agendas as $agenda)
                    <div x-show="(searchQuery === '' || '{{ strtolower($agenda->judul) }}'.includes(searchQuery.toLowerCase()) || '{{ strtolower($agenda->lokasi ?? '') }}'.includes(searchQuery.toLowerCase())) && (categoryFilter === 'semua' || categoryFilter === '{{ $agenda->kategori }}') && (targetFilter === 'semua' || (targetFilter === 'publik' && '{{ $agenda->target_audiens }}' === 'semua') || (targetFilter === '{{ $agenda->target_audiens }}'))" 
                        class="bg-white border border-slate-200 rounded-2xl p-5 shadow-xs hover:shadow-sm hover:border-emerald-500/30 transition duration-350 flex flex-col justify-between relative overflow-hidden group"
                        style="display: flex;">
                        
                        <!-- Left border accent color line -->
                        @if($agenda->kategori === 'akademik')
                            <div class="absolute left-0 top-0 bottom-0 w-1 bg-emerald-500"></div>
                        @elseif($agenda->kategori === 'administratif')
                            <div class="absolute left-0 top-0 bottom-0 w-1 bg-amber-500"></div>
                        @else
                            <div class="absolute left-0 top-0 bottom-0 w-1 bg-blue-500"></div>
                        @endif

                        <div class="space-y-4">
                            <!-- Badges & Calendar block -->
                            <div class="flex justify-between items-start gap-2">
                                <div class="h-10 w-10 bg-slate-50 text-slate-700 rounded-xl flex flex-col items-center justify-center font-bold text-xs border border-slate-100/50 shrink-0">
                                    <span class="leading-none text-xs">{{ $agenda->tanggal_mulai->format('d') }}</span>
                                    <span class="text-[9px] uppercase font-black tracking-tighter mt-0.5">{{ $agenda->tanggal_mulai->translatedFormat('M') }}</span>
                                </div>
                                
                                <div class="flex flex-wrap gap-1.5 justify-end">
                                    @if($agenda->target_audiens === 'semua')
                                        <span class="px-2 py-0.5 text-[9px] font-bold rounded bg-cyan-50 text-cyan-700 border border-cyan-100">Semua</span>
                                    @elseif($agenda->target_audiens === 'internal')
                                        <span class="px-2 py-0.5 text-[9px] font-bold rounded bg-slate-100 text-slate-700 border border-slate-200">Internal</span>
                                    @else
                                        <span class="px-2 py-0.5 text-[9px] font-bold rounded bg-pink-50 text-pink-700 border border-pink-100">Siswa</span>
                                    @endif
                                </div>
                            </div>

                            <!-- Title & Desc -->
                            <div class="space-y-1.5">
                                <a href="{{ route('agendas.show', $agenda) }}" class="text-sm font-extrabold text-slate-900 group-hover:text-emerald-600 transition duration-200 block line-clamp-2">
                                    {{ $agenda->judul }}
                                </a>
                                <p class="text-xxs text-slate-500 line-clamp-3 leading-relaxed">
                                    {{ $agenda->deskripsi }}
                                </p>
                            </div>

                            <!-- Info Row -->
                            <div class="pt-3.5 border-t border-slate-100 space-y-1 text-xxs text-slate-550 font-semibold">
                                <div class="flex items-center">
                                    <svg class="w-3.5 h-3.5 text-slate-400 mr-2 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    <span class="truncate">Pukul {{ $agenda->tanggal_mulai->format('H:i') }} WIB</span>
                                </div>
                                <div class="flex items-center">
                                    <svg class="w-3.5 h-3.5 text-slate-400 mr-2 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                    <span class="truncate text-slate-700">{{ $agenda->lokasi ?? '-' }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Actions (Only shown for owners/admins) -->
                        @if(auth()->user()->role === 'admin' || auth()->id() === $agenda->user_id)
                            <div class="mt-4 pt-3 border-t border-slate-100 flex justify-between items-center text-[10px] font-bold">
                                <span class="text-[9px] text-slate-400 font-normal">Oleh: {{ $agenda->user->username }}</span>
                                <div class="flex items-center space-x-1.5">
                                    <a href="{{ route('agendas.edit', $agenda) }}" class="text-emerald-600 hover:text-emerald-800 bg-emerald-50 hover:bg-emerald-100 px-2.5 py-1.5 rounded-lg transition">Edit</a>
                                    
                                    <form action="{{ route('agendas.destroy', $agenda) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus agenda ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-rose-650 hover:text-rose-900 bg-rose-50 hover:bg-rose-100 px-2.5 py-1.5 rounded-lg transition cursor-pointer">Hapus</button>
                                    </form>
                                </div>
                            </div>
                        @else
                            <div class="mt-4 pt-3 border-t border-slate-100 flex justify-between items-center text-[10px] text-slate-400 font-normal">
                                <span>Oleh: {{ $agenda->user->username }}</span>
                                <a href="{{ route('agendas.show', $agenda) }}" class="text-emerald-600 font-bold hover:underline">Detail &rarr;</a>
                            </div>
                        @endif

                    </div>
                @endforeach

                <!-- Empty Search Fallback State (Alpine.js driven) -->
                <div x-show="!hasMatches" class="bg-white border border-slate-200/80 rounded-2xl p-12 text-center shadow-xs w-full col-span-1 md:col-span-2 lg:col-span-3 flex flex-col items-center justify-center space-y-4" style="display: none;">
                    <div class="h-12 w-12 bg-slate-50 border border-slate-200 rounded-xl flex items-center justify-center text-slate-450">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <div>
                        <h5 class="font-extrabold text-slate-800 text-sm">Pencarian Tidak Cocok</h5>
                        <p class="text-xxs text-slate-450 mt-1">Tidak ada agenda yang sesuai dengan kata kunci pencarian Anda.</p>
                    </div>
                </div>
            </div>
        @endif
    </div>
</x-app-layout>
