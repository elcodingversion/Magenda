<?php

namespace Database\Seeders;

use App\Models\User; // <-- PASTIKAN BARIS INI ADA DAN TIDAK TERHAPUS
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Akun Admin
        User::create([
            'username' => 'admin123',
            'nama_lengkap' => 'Ahmad Admin, S.Kom',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // 2. Akun Guru
        User::create([
            'username' => 'guru123',
            'nama_lengkap' => 'Budi Guru, S.Pd',
            'password' => Hash::make('password'),
            'role' => 'guru',
        ]);

        // 3. Akun Staf
        User::create([
            'username' => 'staf123',
            'nama_lengkap' => 'Siti Staf, A.Md',
            'password' => Hash::make('password'),
            'role' => 'staf',
        ]);

        // 4. Akun Siswa
        User::create([
            'username' => 'siswa123',
            'nama_lengkap' => 'Randi Siswa',
            'password' => Hash::make('password'),
            'role' => 'siswa',
        ]);
    }
}