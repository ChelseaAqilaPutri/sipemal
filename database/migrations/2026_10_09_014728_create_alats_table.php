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
    // Membuat tabel data alat
    Schema::create('alats', function (Blueprint $table) {
        $table->id();

        // Kode unik alat, contoh: ALT-001
        $table->string('kode_alat')->unique();

        // Nama alat
        $table->string('nama_alat');

        // Relasi ke tabel kategoris
        $table->foreignId('kategori_id')
              ->constrained('kategoris')
              ->restrictOnDelete();

        // Jumlah stok alat
        $table->unsignedInteger('jumlah');

        // Kondisi alat, contoh: Baik atau Cukup Baik
        $table->string('kondisi')->default('Baik');

        $table->timestamps();
    });
}

public function down(): void
{
    // Menghapus tabel alats jika migration dibatalkan
    Schema::dropIfExists('alats');
}
};
