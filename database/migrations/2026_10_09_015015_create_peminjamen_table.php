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
    // Membuat tabel pengajuan peminjaman alat
    Schema::create('peminjamans', function (Blueprint $table) {
        $table->id();

        // Nomor pengajuan, contoh: PJM-001
        $table->string('kode_peminjaman')->unique();

        // Pengguna yang mengajukan peminjaman
        $table->foreignId('user_id')
              ->constrained('users')
              ->restrictOnDelete();

        // Alat yang diajukan
        $table->foreignId('alat_id')
              ->constrained('alats')
              ->restrictOnDelete();

        // Jumlah unit yang diajukan
        $table->unsignedInteger('jumlah');

        // Tujuan penggunaan alat
        $table->text('tujuan');

        // Tanggal pinjam dan batas pengembalian
        $table->date('tanggal_pinjam');
        $table->date('tanggal_kembali');

        // Status pengajuan dari petugas
        $table->string('status')->default('Menunggu');

        // Catatan opsional dari petugas
        $table->text('catatan')->nullable();

        $table->timestamps();
    });
}

public function down(): void
{
    // Menghapus tabel peminjamans jika migration dibatalkan
    Schema::dropIfExists('peminjamans');
}
};

