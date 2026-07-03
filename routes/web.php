<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AgendaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $agendas = collect();
    if (\Illuminate\Support\Facades\Schema::hasTable('agendas')) {
        $agendas = \App\Models\Agenda::with('user')
            ->where('target_audiens', 'semua')
            ->where('tanggal_selesai', '>=', now()->startOfDay())
            ->orderBy('tanggal_mulai', 'asc')
            ->take(6)
            ->get();
    }
    return view('welcome', compact('agendas'));
});

// Route khusus yang butuh Login
Route::middleware(['auth', 'verified'])->group(function () {
    
    // 1. Kelompok Dashboard Admin
    Route::middleware(['role:admin'])->prefix('admin')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'admin'])->name('admin.dashboard');
        Route::resource('users', UserController::class)->names('admin.users');
    });

    // 2. Kelompok Dashboard Guru
    Route::middleware(['role:guru'])->prefix('guru')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'guru'])->name('guru.dashboard');
    });

    // 3. Kelompok Dashboard Staf
    Route::middleware(['role:staf'])->prefix('staf')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'staf'])->name('staf.dashboard');
    });

    // 4. Kelompok Dashboard Siswa
    Route::middleware(['role:siswa'])->prefix('siswa')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'siswa'])->name('siswa.dashboard');
    });

    // Rute agenda (CRUD dikelola di controller berdasarkan hak akses)
    Route::resource('agendas', AgendaController::class);

    // Jalur dashboard umum (redirect sesuai role)
    Route::get('/dashboard', function () {
        return redirect()->route(auth()->user()->role . '.dashboard');
    })->name('dashboard');

    // Fitur Profile bawaan Breeze
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';