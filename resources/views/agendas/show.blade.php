<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-extrabold text-2xl text-slate-800 leading-tight">
                {{ __('Detail Agenda Kegiatan') }}
            </h2>
            <a href="{{ url()->previous() == url()->current() ? route('dashboard') : url()->previous() }}" class="inline-flex items-center px-4 py-2 bg-white border border-slate-300 rounded-lg font-semibold text-xs text-slate-700 uppercase tracking-widest shadow-sm hover:bg-slate-50 transition cursor-pointer">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto">
            <div class="bg-white border border-slate-200 shadow-sm rounded-xl p-8 space-y-8">
                
                <!-- Title & Meta Data -->
                <div class="space-y-4">
                    <div class="flex flex-wrap gap-2">
                        <!-- Kategori Badge -->
                        @if($agenda->kategori === 'akademik')
                            <span class="px-2.5 py-0.5 text-xxs font-bold rounded bg-emerald-50 text-emerald-700 border border-emerald-100">Akademik</span>
                        @elseif($agenda->kategori === 'administratif')
                            <span class="px-2.5 py-0.5 text-xxs font-bold rounded bg-amber-50 text-amber-700 border border-amber-100">Administratif</span>
                        @else
                            <span class="px-2.5 py-0.5 text-xxs font-bold rounded bg-blue-50 text-blue-700 border border-blue-100">Umum</span>
                        @endif

                        <!-- Target Audiens Badge -->
                        @if($agenda->target_audiens === 'semua')
                            <span class="px-2.5 py-0.5 text-xxs font-bold rounded bg-cyan-50 text-cyan-700 border border-cyan-100">Target: Semua</span>
                        @elseif($agenda->target_audiens === 'internal')
                            <span class="px-2.5 py-0.5 text-xxs font-bold rounded bg-slate-100 text-slate-700 border border-slate-200">Target: Internal (Guru/Staf)</span>
                        @else
                            <span class="px-2.5 py-0.5 text-xxs font-bold rounded bg-pink-50 text-pink-700 border border-pink-100">Target: Siswa</span>
                        @endif
                    </div>

                    <h1 class="text-2xl font-black text-slate-800 leading-tight">
                        {{ $agenda->judul }}
                    </h1>

                    <div class="flex items-center space-x-2 text-xs text-slate-500 pt-1">
                        <div class="h-7 w-7 rounded bg-slate-100 text-slate-700 flex items-center justify-center font-bold border border-slate-200">
                            {{ strtoupper(substr($agenda->user->nama_lengkap, 0, 2)) }}
                        </div>
                        <div>
                            Dibuat oleh <span class="font-bold text-slate-700">{{ $agenda->user->nama_lengkap }}</span> ({{ ucfirst($agenda->user->role) }})
                            <span class="mx-1.5 text-slate-350">•</span>
                            {{ $agenda->created_at->diffForHumans() }}
                        </div>
                    </div>
                </div>

                <!-- Event Details Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 bg-slate-50 p-6 rounded-xl border border-slate-200/60 shadow-xs">
                    <div class="flex items-start">
                        <div class="p-2.5 bg-white text-teal-600 rounded-lg shadow-xs mr-4 border border-slate-200">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        </div>
                        <div>
                            <h4 class="text-xxs font-bold text-slate-400 uppercase tracking-wider">Waktu Mulai</h4>
                            <p class="text-sm font-bold text-slate-800 mt-1">{{ $agenda->tanggal_mulai->format('d F Y') }}</p>
                            <p class="text-xs text-slate-500">{{ $agenda->tanggal_mulai->format('H:i') }} WIB</p>
                        </div>
                    </div>

                    <div class="flex items-start">
                        <div class="p-2.5 bg-white text-teal-600 rounded-lg shadow-xs mr-4 border border-slate-200">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <div>
                            <h4 class="text-xxs font-bold text-slate-400 uppercase tracking-wider">Waktu Selesai</h4>
                            <p class="text-sm font-bold text-slate-800 mt-1">{{ $agenda->tanggal_selesai->format('d F Y') }}</p>
                            <p class="text-xs text-slate-500">{{ $agenda->tanggal_selesai->format('H:i') }} WIB</p>
                        </div>
                    </div>

                    <div class="flex items-start md:col-span-2">
                        <div class="p-2.5 bg-white text-teal-600 rounded-lg shadow-xs mr-4 border border-slate-200">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        </div>
                        <div>
                            <h4 class="text-xxs font-bold text-slate-400 uppercase tracking-wider">Lokasi Kegiatan</h4>
                            <p class="text-sm font-bold text-slate-800 mt-1">{{ $agenda->lokasi ?? 'Lokasi belum ditentukan' }}</p>
                        </div>
                    </div>
                </div>

                <!-- Description Block -->
                <div class="space-y-3">
                    <h3 class="text-sm font-bold text-slate-800 border-b border-slate-150 pb-2 uppercase tracking-wider">Deskripsi Kegiatan</h3>
                    <div class="text-slate-700 leading-relaxed whitespace-pre-line text-sm">
                        {{ $agenda->deskripsi }}
                    </div>
                </div>

                <!-- Footer Operations (Edit/Delete - Only for Owner/Admin) -->
                @if(auth()->user()->role === 'admin' || auth()->id() === $agenda->user_id)
                    <div class="pt-6 border-t border-slate-100 flex justify-end space-x-3 text-xs font-semibold">
                        <a href="{{ route('agendas.edit', $agenda) }}" class="inline-flex items-center px-4 py-2.5 bg-teal-650 border border-transparent rounded-lg font-semibold text-white hover:bg-teal-700 transition shadow-sm">
                            Edit Agenda
                        </a>
                        <form action="{{ route('agendas.destroy', $agenda) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus agenda ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-flex items-center px-4 py-2.5 bg-rose-600 border border-transparent rounded-lg font-semibold text-white hover:bg-rose-700 transition shadow-sm cursor-pointer">
                                Hapus Agenda
                            </button>
                        </form>
                    </div>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>
