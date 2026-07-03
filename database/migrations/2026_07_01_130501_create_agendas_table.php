<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('agendas', function (Blueprint $table) {
            $table->id();
            // Menghubungkan ke tabel users (siapa pembuat agendanya) [cite: 6, 13, 21]
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); 
            
            $table->string('judul'); // Judul kegiatan/agenda [cite: 3]
            $table->text('deskripsi'); // Deskripsi detail info agenda [cite: 29]
            
            // Kategori agenda sesuai hak akses role [cite: 15, 23, 40]
            $table->enum('kategori', ['akademik', 'administratif', 'umum']); 
            
            // Solusi visibilitas: menentukan target audiens yang bisa melihat [cite: 35, 38]
            $table->enum('target_audiens', ['semua', 'internal', 'siswa']); 
            // Keterangan:
            // 'semua'   = semua role bisa lihat [cite: 9, 40]
            // 'internal' = hanya admin, guru, staf (rapat evaluasi, dll) [cite: 36]
            // 'siswa'    = admin, guru/staf terkait, dan siswa [cite: 37, 41]

            $table->dateTime('tanggal_mulai'); // Waktu mulai acara [cite: 29]
            $table->dateTime('tanggal_selesai'); // Waktu selesai acara [cite: 29]
            $table->string('lokasi')->nullable(); // Lokasi kegiatan [cite: 29]
            $table->timestamps(); // Mengotomatisasi created_at dan updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('agendas');
    }
};