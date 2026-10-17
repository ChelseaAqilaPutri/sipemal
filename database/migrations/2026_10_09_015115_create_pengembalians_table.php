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
    // Membuat tabel pencatatan pengembalian alat
    Schema::create('pengembalians', function (Blueprint $table) {
        $table->id();

        // Relasi ke transaksi peminjaman
        $table->foreignId('peminjaman_id')
              ->constrained('peminjamans')
              ->restrictOnDelete();

        // Tanggal alat benar-benar dikembalikan
        $table->date('tanggal_pengembalian')->nullable();

        // Status pengembalian
        $table->string('status')->default('Menunggu Verifikasi');

        // Catatan kondisi alat saat dikembalikan
        $table->text('catatan')->nullable();

        $table->timestamps();
    });
}

public function down(): void
{
    // Menghapus tabel pengembalians jika migration dibatalkan
    Schema::dropIfExists('pengembalians');
} 
};
