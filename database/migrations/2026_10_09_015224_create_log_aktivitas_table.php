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
    // Membuat tabel untuk menyimpan riwayat aktivitas pengguna
    Schema::create('log_aktivitas', function (Blueprint $table) {
        $table->id();

        // Pengguna yang melakukan aktivitas, boleh kosong jika akun dihapus
        $table->foreignId('user_id')
              ->nullable()
              ->constrained('users')
              ->nullOnDelete();

        // Jenis aktivitas, contoh: Tambah Peminjaman
        $table->string('aktivitas');

        // Keterangan aktivitas secara detail
        $table->text('keterangan')->nullable();

        $table->timestamps();
    });
}

public function down(): void
{
    // Menghapus tabel log_aktivitas jika migration dibatalkan
    Schema::dropIfExists('log_aktivitas');
}
};
