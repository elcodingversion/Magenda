<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AgendaController extends Controller
{
    /**
     * Tampilkan daftar agenda untuk pengelolaan (Admin, Guru, Staf)
     */
    public function index()
    {
        $user = auth()->user();
        
        if ($user->role === 'siswa') {
            abort(403, 'Siswa tidak memiliki akses ke menu pengelolaan agenda.');
        }

        // Tampilkan agenda berdasarkan izin visibilitas role masing-masing
        if ($user->role === 'admin') {
            $agendas = Agenda::with('user')->latest()->get();
        } else {
            // Guru dan Staf melihat agenda yang ditargetkan untuk mereka ATAU buatan mereka sendiri
            $agendas = Agenda::with('user')
                ->whereIn('target_audiens', ['semua', 'internal'])
                ->orWhere('user_id', $user->id)
                ->latest()
                ->get();
        }

        return view('agendas.index', compact('agendas'));
    }

    /**
     * Tampilkan form tambah agenda
     */
    public function create()
    {
        if (auth()->user()->role === 'siswa') {
            abort(403);
        }
        return view('agendas.form', [
            'agenda' => new Agenda(),
            'isEdit' => false
        ]);
    }

    /**
     * Simpan agenda baru ke database
     */
    public function store(Request $request)
    {
        $user = auth()->user();
        if ($user->role === 'siswa') {
            abort(403);
        }

        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'deskripsi' => ['required', 'string'],
            'kategori' => ['required', Rule::in(['akademik', 'administratif', 'umum'])],
            'target_audiens' => ['required', Rule::in(['semua', 'internal', 'siswa'])],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai' => ['required', 'date', 'after_or_equal:tanggal_mulai'],
            'lokasi' => ['nullable', 'string', 'max:255'],
        ]);

        // Validasi Kategori berdasarkan Role
        if ($user->role === 'guru' && $validated['kategori'] !== 'akademik') {
            return back()->withInput()->withErrors(['kategori' => 'Guru hanya diizinkan membuat agenda dengan kategori Akademik.']);
        }

        if ($user->role === 'staf' && !in_array($validated['kategori'], ['administratif', 'umum'])) {
            return back()->withInput()->withErrors(['kategori' => 'Staf hanya diizinkan membuat agenda dengan kategori Administratif atau Umum.']);
        }

        Agenda::create([
            'user_id' => $user->id,
            'judul' => $validated['judul'],
            'deskripsi' => $validated['deskripsi'],
            'kategori' => $validated['kategori'],
            'target_audiens' => $validated['target_audiens'],
            'tanggal_mulai' => $validated['tanggal_mulai'],
            'tanggal_selesai' => $validated['tanggal_selesai'],
            'lokasi' => $validated['lokasi'],
        ]);

        return redirect()->route('agendas.index')->with('success', 'Agenda berhasil ditambahkan.');
    }

    /**
     * Detail agenda (Dapat diakses semua role termasuk siswa)
     */
    public function show(Agenda $agenda)
    {
        $user = auth()->user();

        // Cek Otorisasi Visibilitas Agenda
        if ($user->role !== 'admin' && $agenda->user_id !== $user->id) {
            if ($user->role === 'siswa' && !in_array($agenda->target_audiens, ['semua', 'siswa'])) {
                abort(403, 'Anda tidak memiliki hak akses melihat detail agenda ini.');
            }
            if (in_array($user->role, ['guru', 'staf']) && !in_array($agenda->target_audiens, ['semua', 'internal'])) {
                abort(403, 'Anda tidak memiliki hak akses melihat detail agenda ini.');
            }
        }

        return view('agendas.show', compact('agenda'));
    }

    /**
     * Tampilkan form edit agenda
     */
    public function edit(Agenda $agenda)
    {
        $user = auth()->user();
        if ($user->role === 'siswa') {
            abort(403);
        }

        // Hanya pembuat agenda atau admin yang boleh mengedit
        if ($user->role !== 'admin' && $agenda->user_id !== $user->id) {
            abort(403, 'Anda tidak memiliki hak untuk mengedit agenda ini.');
        }

        return view('agendas.form', [
            'agenda' => $agenda,
            'isEdit' => true
        ]);
    }

    /**
     * Simpan perubahan agenda
     */
    public function update(Request $request, Agenda $agenda)
    {
        $user = auth()->user();
        if ($user->role === 'siswa') {
            abort(403);
        }

        // Hanya pembuat agenda atau admin yang boleh memperbarui
        if ($user->role !== 'admin' && $agenda->user_id !== $user->id) {
            abort(403, 'Anda tidak memiliki hak untuk memperbarui agenda ini.');
        }

        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'deskripsi' => ['required', 'string'],
            'kategori' => ['required', Rule::in(['akademik', 'administratif', 'umum'])],
            'target_audiens' => ['required', Rule::in(['semua', 'internal', 'siswa'])],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai' => ['required', 'date', 'after_or_equal:tanggal_mulai'],
            'lokasi' => ['nullable', 'string', 'max:255'],
        ]);

        // Validasi Kategori berdasarkan Role
        if ($user->role === 'guru' && $validated['kategori'] !== 'akademik') {
            return back()->withInput()->withErrors(['kategori' => 'Guru hanya diizinkan membuat/mengedit agenda dengan kategori Akademik.']);
        }

        if ($user->role === 'staf' && !in_array($validated['kategori'], ['administratif', 'umum'])) {
            return back()->withInput()->withErrors(['kategori' => 'Staf hanya diizinkan membuat/mengedit agenda dengan kategori Administratif atau Umum.']);
        }

        $agenda->update([
            'judul' => $validated['judul'],
            'deskripsi' => $validated['deskripsi'],
            'kategori' => $validated['kategori'],
            'target_audiens' => $validated['target_audiens'],
            'tanggal_mulai' => $validated['tanggal_mulai'],
            'tanggal_selesai' => $validated['tanggal_selesai'],
            'lokasi' => $validated['lokasi'],
        ]);

        return redirect()->route('agendas.index')->with('success', 'Agenda berhasil diperbarui.');
    }

    /**
     * Hapus agenda dari database
     */
    public function destroy(Agenda $agenda)
    {
        $user = auth()->user();
        if ($user->role === 'siswa') {
            abort(403);
        }

        // Hanya pembuat agenda atau admin yang boleh menghapus
        if ($user->role !== 'admin' && $agenda->user_id !== $user->id) {
            abort(403, 'Anda tidak memiliki hak untuk menghapus agenda ini.');
        }

        $agenda->delete();

        return redirect()->route('agendas.index')->with('success', 'Agenda berhasil dihapus.');
    }
}
