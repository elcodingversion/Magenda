<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    // 1. Admin bisa melihat SEMUA agenda tanpa terkecuali
    public function admin()
    {
        $agendas = Agenda::with('user')->latest()->get();
        return view('dashboard.admin', compact('agendas'));
    }

    // 2. Guru melihat agenda target 'semua', 'internal', atau agenda yang mereka buat sendiri
    public function guru()
    {
        $userId = auth()->id();
        $agendas = Agenda::with('user')
            ->where(function($query) use ($userId) {
                $query->whereIn('target_audiens', ['semua', 'internal'])
                      ->orWhere('user_id', $userId);
            })
            ->latest()
            ->get();
            
        return view('dashboard.guru', compact('agendas'));
    }

    // 3. Staf melihat agenda target 'semua', 'internal', atau agenda yang mereka buat sendiri
    public function staf()
    {
        $userId = auth()->id();
        $agendas = Agenda::with('user')
            ->where(function($query) use ($userId) {
                $query->whereIn('target_audiens', ['semua', 'internal'])
                      ->orWhere('user_id', $userId);
            })
            ->latest()
            ->get();

        return view('dashboard.staf', compact('agendas'));
    }

    // 4. Siswa hanya melihat agenda target 'semua' dan 'siswa'
    public function siswa()
    {
        $agendas = Agenda::with('user')
            ->whereIn('target_audiens', ['semua', 'siswa'])
            ->latest()
            ->get();
            
        return view('dashboard.siswa', compact('agendas'));
    }
}