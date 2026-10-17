<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menjalankan migration.
     */
    public function up(): void
    {
        // Menambahkan kolom role untuk jenis pengguna SIPEMAL
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('peminjam');
        });
    }

    /**
     * Membatalkan migration.
     */
    public function down(): void
    {
        // Menghapus kolom role jika migration dibatalkan
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }
};
