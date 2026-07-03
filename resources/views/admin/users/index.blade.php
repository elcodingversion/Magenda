<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h2 class="font-extrabold text-2xl text-slate-800 tracking-tight">
                    {{ __('Kelola Data Pengguna') }}
                </h2>
                <p class="text-xs text-slate-500 mt-1">Manajemen akun administrator, guru, staf administrasi, dan siswa sekolah.</p>
            </div>
            <button @click="openCreateModal = true" class="inline-flex items-center px-4 py-2 bg-teal-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-teal-700 active:bg-teal-800 focus:outline-none transition shadow-sm cursor-pointer">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Tambah Pengguna
            </button>
        </div>
    </x-slot>

    <!-- Main Container (Removed py-6 wrapper to bring content closer to the title) -->
    <div class="space-y-6" x-data="{ 
        openCreateModal: false, 
        openEditModal: false, 
        searchQuery: '',
        roleFilter: 'semua',
        editUser: { id: '', username: '', nama_lengkap: '', role: '' },
        users: {{ $users->map(fn($u) => [
            'id' => $u->id,
            'nama_lengkap' => strtolower($u->nama_lengkap),
            'username' => strtolower($u->username),
            'role' => $u->role
        ])->toJson() }},
        get hasMatches() {
            return this.users.some(u => {
                let matchSearch = this.searchQuery === '' || u.nama_lengkap.includes(this.searchQuery.toLowerCase()) || u.username.includes(this.searchQuery.toLowerCase());
                let matchRole = this.roleFilter === 'semua' || u.role === this.roleFilter;
                return matchSearch && matchRole;
            });
        }
    }">
        <!-- Alert Messages -->
        @if(session('success'))
            <div class="bg-emerald-55 border-l-4 border-emerald-500 p-4 rounded-r-lg shadow-xs flex items-center justify-between transition">
                <div class="flex items-center">
                    <svg class="w-5 h-5 text-emerald-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span class="text-emerald-800 font-semibold text-sm">{{ session('success') }}</span>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="bg-rose-50 border-l-4 border-rose-500 p-4 rounded-r-lg shadow-xs flex items-center justify-between transition">
                <div class="flex items-center">
                    <svg class="w-5 h-5 text-rose-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span class="text-rose-800 font-semibold text-sm">{{ session('error') }}</span>
                </div>
            </div>
        @endif

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Total -->
            <div class="bg-white p-6 rounded-xl border border-slate-200/80 shadow-xs flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Total Pengguna</p>
                    <p class="text-2xl font-extrabold text-slate-800 mt-1">{{ $users->count() }}</p>
                </div>
                <div class="p-2.5 bg-slate-50 text-slate-500 rounded-lg border border-slate-150">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                </div>
            </div>
            <!-- Guru -->
            <div class="bg-white p-6 rounded-xl border border-slate-200/80 shadow-xs flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Tenaga Pengajar</p>
                    <p class="text-2xl font-extrabold text-emerald-600 mt-1">{{ $users->where('role', 'guru')->count() }}</p>
                </div>
                <div class="p-2.5 bg-emerald-50 text-emerald-600 rounded-lg border border-emerald-100">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                </div>
            </div>
            <!-- Staf -->
            <div class="bg-white p-6 rounded-xl border border-slate-200/80 shadow-xs flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Staf Administrasi</p>
                    <p class="text-2xl font-extrabold text-amber-600 mt-1">{{ $users->where('role', 'staf')->count() }}</p>
                </div>
                <div class="p-2.5 bg-amber-50 text-amber-600 rounded-lg border border-amber-100">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                </div>
            </div>
            <!-- Siswa -->
            <div class="bg-white p-6 rounded-xl border border-slate-200/80 shadow-xs flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Siswa Terdaftar</p>
                    <p class="text-2xl font-extrabold text-sky-600 mt-1">{{ $users->where('role', 'siswa')->count() }}</p>
                </div>
                <div class="p-2.5 bg-sky-50 text-sky-600 rounded-lg border border-sky-100">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"></path></svg>
                </div>
            </div>
        </div>

        <!-- Filter & Table Card -->
        <div class="bg-white border border-slate-200/80 rounded-xl shadow-xs overflow-hidden">
            <div class="p-5 border-b border-slate-150 bg-slate-50/50 flex flex-col sm:flex-row gap-4 items-center justify-between">
                <!-- Search -->
                <div class="w-full sm:w-72 relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-slate-400">
                        <svg class="h-4.5 w-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </span>
                    <input x-model="searchQuery" type="text" placeholder="Cari nama atau username..." 
                           class="pl-9 block w-full rounded-lg border-slate-300 focus:border-teal-500 focus:ring focus:ring-teal-200 focus:ring-opacity-50 text-sm py-2">
                </div>

                <!-- Role Filter -->
                <div class="flex items-center space-x-2 w-full sm:w-auto">
                    <span class="text-xs font-bold text-slate-500 uppercase tracking-wider whitespace-nowrap">Filter Role:</span>
                    <select x-model="roleFilter" class="block w-full sm:w-40 rounded-lg border-slate-300 focus:border-teal-500 focus:ring focus:ring-teal-200 focus:ring-opacity-50 text-sm py-2">
                        <option value="semua">Semua Role</option>
                        <option value="admin">Admin</option>
                        <option value="guru">Guru</option>
                        <option value="staf">Staf</option>
                        <option value="siswa">Siswa</option>
                    </select>
                </div>
            </div>

            <!-- Table -->
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-6 py-3.5 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Nama Lengkap</th>
                            <th class="px-6 py-3.5 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Username</th>
                            <th class="px-6 py-3.5 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Role</th>
                            <th class="px-6 py-3.5 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Tanggal Dibuat</th>
                            <th class="px-6 py-3.5 text-right text-xs font-bold text-slate-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-slate-100">
                        @foreach($users as $user)
                            <tr x-show="(searchQuery === '' || '{{ strtolower($user->nama_lengkap) }}'.includes(searchQuery.toLowerCase()) || '{{ strtolower($user->username) }}'.includes(searchQuery.toLowerCase())) && (roleFilter === 'semua' || roleFilter === '{{ $user->role }}')" 
                                class="hover:bg-slate-50/50 transition">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="h-8.5 w-8.5 rounded-lg bg-slate-100 text-slate-650 flex items-center justify-center font-bold text-xs border border-slate-200">
                                            {{ strtoupper(substr($user->nama_lengkap, 0, 2)) }}
                                        </div>
                                        <div class="ms-3">
                                            <div class="text-sm font-bold text-slate-800">{{ $user->nama_lengkap }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600">
                                    {{ $user->username }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($user->role === 'admin')
                                        <span class="px-2.5 py-0.5 text-xxs font-bold rounded-md bg-rose-50 text-rose-700 border border-rose-100">Admin</span>
                                    @elseif($user->role === 'guru')
                                        <span class="px-2.5 py-0.5 text-xxs font-bold rounded-md bg-emerald-50 text-emerald-700 border border-emerald-100">Guru</span>
                                    @elseif($user->role === 'staf')
                                        <span class="px-2.5 py-0.5 text-xxs font-bold rounded-md bg-amber-50 text-amber-700 border border-amber-100">Staf</span>
                                    @else
                                        <span class="px-2.5 py-0.5 text-xxs font-bold rounded-md bg-sky-50 text-sky-700 border border-sky-100">Siswa</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-550">
                                    {{ $user->created_at->format('d M Y H:i') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-xs font-semibold space-x-1">
                                    <button @click="
                                        editUser.id = '{{ $user->id }}';
                                        editUser.username = '{{ $user->username }}';
                                        editUser.nama_lengkap = '{{ $user->nama_lengkap }}';
                                        editUser.role = '{{ $user->role }}';
                                        openEditModal = true;
                                    " class="text-teal-650 hover:text-teal-900 bg-teal-50 hover:bg-teal-100 px-2.5 py-1.5 rounded-md transition cursor-pointer">Edit</button>

                                    @if(auth()->id() !== $user->id)
                                        <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus user ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-rose-600 hover:text-rose-900 bg-rose-50 hover:bg-rose-100 px-2.5 py-1.5 rounded-md transition cursor-pointer">Hapus</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach

                        <!-- Empty Search Fallback State (Alpine.js driven) -->
                        <tr x-show="!hasMatches" style="display: none;">
                            <td colspan="5" class="px-6 py-12 text-center text-slate-500 text-sm">
                                <div class="flex flex-col items-center justify-center space-y-3">
                                    <div class="h-10 w-10 bg-slate-50 border border-slate-200 rounded-xl flex items-center justify-center text-slate-400">
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    </div>
                                    <div>
                                        <h5 class="font-extrabold text-slate-800 text-xs">Pencarian Tidak Cocok</h5>
                                        <p class="text-[10px] text-slate-450 mt-1">Tidak ada data pengguna yang sesuai dengan kata kunci pencarian Anda.</p>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Create User Modal -->
        <div x-show="openCreateModal" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
            <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
                <div class="fixed inset-0 transition-opacity" aria-hidden="true" @click="openCreateModal = false">
                    <div class="absolute inset-0 bg-slate-900/40 backdrop-blur-xs"></div>
                </div>

                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

                <div class="inline-block align-bottom bg-white border border-slate-200 rounded-xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                    <form action="{{ route('admin.users.store') }}" method="POST">
                        @csrf
                        <div class="bg-white px-6 pt-6 pb-4 sm:p-6">
                            <h3 class="text-lg font-bold text-slate-800 mb-4 border-b border-slate-100 pb-2">Tambah Pengguna Baru</h3>
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">Username</label>
                                    <input type="text" name="username" required class="block w-full rounded-lg border-slate-300 shadow-sm focus:border-teal-500 focus:ring focus:ring-teal-200 focus:ring-opacity-50 text-sm py-2 px-3" placeholder="Contoh: guru_budi">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">Nama Lengkap</label>
                                    <input type="text" name="nama_lengkap" required class="block w-full rounded-lg border-slate-300 shadow-sm focus:border-teal-500 focus:ring focus:ring-teal-200 focus:ring-opacity-50 text-sm py-2 px-3" placeholder="Contoh: Budi Cahyono, S.Pd">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">Password</label>
                                    <input type="password" name="password" required class="block w-full rounded-lg border-slate-300 shadow-sm focus:border-teal-500 focus:ring focus:ring-teal-200 focus:ring-opacity-50 text-sm py-2 px-3" placeholder="Minimal 8 karakter">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">Role</label>
                                    <select name="role" required class="block w-full rounded-lg border-slate-300 shadow-sm focus:border-teal-500 focus:ring focus:ring-teal-200 focus:ring-opacity-50 text-sm py-2 px-3">
                                        <option value="siswa">Siswa</option>
                                        <option value="guru">Guru</option>
                                        <option value="staf">Staf</option>
                                        <option value="admin">Admin</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="bg-slate-50 px-6 py-4 flex flex-row-reverse gap-2 border-t border-slate-100">
                            <button type="submit" class="inline-flex justify-center rounded-lg border border-transparent shadow-sm px-4 py-2 bg-teal-650 text-sm font-semibold text-white hover:bg-teal-700 transition cursor-pointer">Simpan</button>
                            <button type="button" @click="openCreateModal = false" class="inline-flex justify-center rounded-lg border border-slate-300 shadow-sm px-4 py-2 bg-white text-sm font-semibold text-slate-700 hover:bg-slate-50 transition cursor-pointer">Batal</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Edit User Modal -->
        <div x-show="openEditModal" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
            <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
                <div class="fixed inset-0 transition-opacity" aria-hidden="true" @click="openEditModal = false">
                    <div class="absolute inset-0 bg-slate-900/40 backdrop-blur-xs"></div>
                </div>

                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

                <div class="inline-block align-bottom bg-white border border-slate-200 rounded-xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                    <form :action="'{{ route('admin.users.index') }}/' + editUser.id" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="bg-white px-6 pt-6 pb-4 sm:p-6">
                            <h3 class="text-lg font-bold text-slate-800 mb-4 border-b border-slate-100 pb-2">Edit Data Pengguna</h3>
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">Username</label>
                                    <input type="text" name="username" :value="editUser.username" @input="editUser.username = $event.target.value" required class="block w-full rounded-lg border-slate-300 shadow-sm focus:border-teal-500 focus:ring focus:ring-teal-200 focus:ring-opacity-50 text-sm py-2 px-3">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">Nama Lengkap</label>
                                    <input type="text" name="nama_lengkap" :value="editUser.nama_lengkap" @input="editUser.nama_lengkap = $event.target.value" required class="block w-full rounded-lg border-slate-300 shadow-sm focus:border-teal-500 focus:ring focus:ring-teal-200 focus:ring-opacity-50 text-sm py-2 px-3">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">Password (Kosongkan jika tidak diubah)</label>
                                    <input type="password" name="password" class="block w-full rounded-lg border-slate-300 shadow-sm focus:border-teal-500 focus:ring focus:ring-teal-200 focus:ring-opacity-50 text-sm py-2 px-3" placeholder="Minimal 8 karakter">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">Role</label>
                                    <select name="role" :value="editUser.role" @change="editUser.role = $event.target.value" required class="block w-full rounded-lg border-slate-300 shadow-sm focus:border-teal-500 focus:ring focus:ring-teal-200 focus:ring-opacity-50 text-sm py-2 px-3">
                                        <option value="siswa">Siswa</option>
                                        <option value="guru">Guru</option>
                                        <option value="staf">Staf</option>
                                        <option value="admin">Admin</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="bg-slate-50 px-6 py-4 flex flex-row-reverse gap-2 border-t border-slate-100">
                            <button type="submit" class="inline-flex justify-center rounded-lg border border-transparent shadow-sm px-4 py-2 bg-teal-650 text-sm font-semibold text-white hover:bg-teal-700 transition cursor-pointer">Simpan</button>
                            <button type="button" @click="openEditModal = false" class="inline-flex justify-center rounded-lg border border-slate-300 shadow-sm px-4 py-2 bg-white text-sm font-semibold text-slate-700 hover:bg-slate-50 transition cursor-pointer">Batal</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
