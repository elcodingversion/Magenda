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
        // 1. Pembuatan Tabel Users
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('username')->unique(); // Mengganti email menjadi username untuk login 
            $table->string('nama_lengkap'); // Menyimpan nama asli user 
            $table->string('password');
            $table->enum('role', ['admin', 'guru', 'staf', 'siswa']); // Pembagian 4 role sesuai dokumen [cite: 4, 11, 19, 27]
            $table->rememberToken();
            $table->timestamps();
        });

        // 2. Pembuatan Tabel Token Reset Password (Disesuaikan ke username)
        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('username')->primary(); // Diubah jadi username agar sinkron
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        // 3. Pembuatan Tabel Sessions (Bawaan Laravel Breeze)
        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    } // Kurung kurawal tutup fungsi up() dipindah ke sini agar membungkus semua tabel

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};