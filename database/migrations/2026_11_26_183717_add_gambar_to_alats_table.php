<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Menambahkan kolom gambar pada tabel alats
        Schema::table('alats', function (Blueprint $table) {
            $table->string('gambar')->nullable()->after('kondisi');
        });
    }

    public function down(): void
    {
        // Menghapus kolom gambar jika migration dibatalkan
        Schema::table('alats', function (Blueprint $table) {
            $table->dropColumn('gambar');
        });
    }
};

