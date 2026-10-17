<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pengembalian extends Model
{
    use HasFactory;

    // Kolom yang boleh diisi saat mencatat pengembalian
    protected $fillable = [
        'peminjaman_id',
        'tanggal_pengembalian',
        'status',
        'kondisi',
        'catatan',
    ];

    // Setiap pengembalian terkait dengan satu transaksi peminjaman
    public function peminjaman(): BelongsTo
    {
        return $this->belongsTo(Peminjaman::class);
    }
}


