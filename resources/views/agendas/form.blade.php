<x-app-layout>
    <x-slot name="header">
        <h2 class="font-extrabold text-2xl text-slate-800 leading-tight">
            {{ $isEdit ? __('Edit Agenda Sekolah') : __('Tambah Agenda Baru') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto">
            <div class="bg-white border border-slate-200/80 shadow-xs rounded-xl p-8 space-y-6">
                
                <div class="border-b border-slate-150 pb-4">
                    <p class="text-xs text-slate-500">Silakan isi formulir di bawah ini untuk {{ $isEdit ? 'memperbarui data' : 'membuat' }} agenda kegiatan sekolah.</p>
                </div>

                <form action="{{ $isEdit ? route('agendas.update', $agenda) : route('agendas.store') }}" method="POST" class="space-y-5">
                    @csrf
                    @if($isEdit)
                        @method('PUT')
                    @endif

                    <!-- Judul Agenda -->
                    <div>
                        <x-input-label for="judul" :value="__('Judul Kegiatan')" class="text-xs font-bold text-slate-650 uppercase tracking-wider mb-1" />
                        <x-text-input id="judul" name="judul" type="text" class="block w-full focus:border-teal-500 focus:ring-teal-200" :value="old('judul', $agenda->judul)" required autofocus placeholder="Contoh: Rapat Koordinasi Kurikulum" />
                        <x-input-error class="mt-2" :messages="$errors->get('judul')" />
                    </div>

                    <!-- Deskripsi Agenda -->
                    <div>
                        <x-input-label for="deskripsi" :value="__('Deskripsi Detail')" class="text-xs font-bold text-slate-650 uppercase tracking-wider mb-1" />
                        <textarea id="deskripsi" name="deskripsi" rows="5" class="block w-full rounded-lg border-slate-300 shadow-sm focus:border-teal-500 focus:ring focus:ring-teal-200 focus:ring-opacity-50 text-slate-850 text-sm py-2 px-3 transition duration-150" required placeholder="Jelaskan detail jalannya acara, pembahasan, maupun hal-hal penting lainnya...">{{ old('deskripsi', $agenda->deskripsi) }}</textarea>
                        <x-input-error class="mt-2" :messages="$errors->get('deskripsi')" />
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Kategori Agenda (Dibatasi berdasarkan Role) -->
                        <div>
                            <x-input-label for="kategori" :value="__('Kategori Agenda')" class="text-xs font-bold text-slate-650 uppercase tracking-wider mb-1" />
                            
                            @php
                                $role = auth()->user()->role;
                            @endphp

                            @if($role === 'guru')
                                <!-- Guru hanya boleh Akademik -->
                                <select id="kategori" name="kategori" required class="block w-full rounded-lg border-slate-300 shadow-sm focus:border-teal-500 focus:ring focus:ring-teal-200 focus:ring-opacity-50 text-sm py-2 bg-slate-50">
                                    <option value="akademik" selected>Akademik</option>
                                </select>
                                <p class="text-xxs text-emerald-600 mt-1.5 font-bold">Sebagai Guru, kategori agenda dibatasi pada Akademik.</p>
                            @elseif($role === 'staf')
                                <!-- Staf boleh Administratif atau Umum -->
                                <select id="kategori" name="kategori" required class="block w-full rounded-lg border-slate-300 shadow-sm focus:border-teal-500 focus:ring focus:ring-teal-200 focus:ring-opacity-50 text-sm py-2">
                                    <option value="administratif" {{ old('kategori', $agenda->kategori) === 'administratif' ? 'selected' : '' }}>Administratif</option>
                                    <option value="umum" {{ old('kategori', $agenda->kategori) === 'umum' ? 'selected' : '' }}>Umum</option>
                                </select>
                                <p class="text-xxs text-amber-600 mt-1.5 font-bold">Sebagai Staf, kategori dibatasi pada Administratif dan Umum.</p>
                            @else
                                <!-- Admin boleh apa saja -->
                                <select id="kategori" name="kategori" required class="block w-full rounded-lg border-slate-300 shadow-sm focus:border-teal-500 focus:ring focus:ring-teal-200 focus:ring-opacity-50 text-sm py-2">
                                    <option value="akademik" {{ old('kategori', $agenda->kategori) === 'akademik' ? 'selected' : '' }}>Akademik</option>
                                    <option value="administratif" {{ old('kategori', $agenda->kategori) === 'administratif' ? 'selected' : '' }}>Administratif</option>
                                    <option value="umum" {{ old('kategori', $agenda->kategori) === 'umum' ? 'selected' : '' }}>Umum</option>
                                </select>
                            @endif
                            <x-input-error class="mt-2" :messages="$errors->get('kategori')" />
                        </div>

                        <!-- Target Audiens -->
                        <div>
                            <x-input-label for="target_audiens" :value="__('Target Audiens')" class="text-xs font-bold text-slate-650 uppercase tracking-wider mb-1" />
                            <select id="target_audiens" name="target_audiens" required class="block w-full rounded-lg border-slate-300 shadow-sm focus:border-teal-500 focus:ring focus:ring-teal-200 focus:ring-opacity-50 text-sm py-2">
                                <option value="semua" {{ old('target_audiens', $agenda->target_audiens) === 'semua' ? 'selected' : '' }}>Semua (Publik & Siswa)</option>
                                <option value="internal" {{ old('target_audiens', $agenda->target_audiens) === 'internal' ? 'selected' : '' }}>Internal (Hanya Guru/Staf/Admin)</option>
                                <option value="siswa" {{ old('target_audiens', $agenda->target_audiens) === 'siswa' ? 'selected' : '' }}>Khusus Siswa & Guru terkait</option>
                            </select>
                            <x-input-error class="mt-2" :messages="$errors->get('target_audiens')" />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Waktu Mulai -->
                        <div>
                            <x-input-label for="tanggal_mulai" :value="__('Waktu Mulai')" class="text-xs font-bold text-slate-650 uppercase tracking-wider mb-1" />
                            <input id="tanggal_mulai" name="tanggal_mulai" type="datetime-local" class="block w-full rounded-lg border-slate-300 shadow-sm focus:border-teal-500 focus:ring focus:ring-teal-200 focus:ring-opacity-50 text-sm py-2" 
                                   value="{{ old('tanggal_mulai', $agenda->tanggal_mulai ? $agenda->tanggal_mulai->format('Y-m-d\TH:i') : '') }}" required />
                            <x-input-error class="mt-2" :messages="$errors->get('tanggal_mulai')" />
                        </div>

                        <!-- Waktu Selesai -->
                        <div>
                            <x-input-label for="tanggal_selesai" :value="__('Waktu Selesai')" class="text-xs font-bold text-slate-650 uppercase tracking-wider mb-1" />
                            <input id="tanggal_selesai" name="tanggal_selesai" type="datetime-local" class="block w-full rounded-lg border-slate-300 shadow-sm focus:border-teal-500 focus:ring focus:ring-teal-200 focus:ring-opacity-50 text-sm py-2" 
                                   value="{{ old('tanggal_selesai', $agenda->tanggal_selesai ? $agenda->tanggal_selesai->format('Y-m-d\TH:i') : '') }}" required />
                            <x-input-error class="mt-2" :messages="$errors->get('tanggal_selesai')" />
                        </div>
                    </div>

                    <!-- Lokasi -->
                    <div>
                        <x-input-label for="lokasi" :value="__('Lokasi Kegiatan')" class="text-xs font-bold text-slate-650 uppercase tracking-wider mb-1" />
                        <x-text-input id="lokasi" name="lokasi" type="text" class="block w-full focus:border-teal-500 focus:ring-teal-500" :value="old('lokasi', $agenda->lokasi)" placeholder="Contoh: Ruang Rapat Lt. 2 atau Aula Sekolah" />
                        <x-input-error class="mt-2" :messages="$errors->get('lokasi')" />
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex items-center justify-end space-x-3 pt-6 border-t border-slate-100">
                        <a href="{{ route('agendas.index') }}" class="inline-flex items-center px-4 py-2.5 bg-white border border-slate-300 rounded-lg font-semibold text-xs text-slate-700 uppercase tracking-widest shadow-sm hover:bg-slate-50 transition cursor-pointer">
                            Batal
                        </a>
                        <x-primary-button>
                            {{ $isEdit ? __('Simpan Perubahan') : __('Buat Agenda') }}
                        </x-primary-button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
