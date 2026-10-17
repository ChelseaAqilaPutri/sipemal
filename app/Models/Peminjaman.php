<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Peminjaman extends Model
{
    use HasFactory;

    protected $table = 'peminjamans';

    // Kolom yang boleh diisi saat membuat pengajuan
    protected $fillable = [
        'kode_peminjaman',
        'user_id',
        'alat_id',
        'jumlah',
        'tujuan',
        'tanggal_pinjam',
        'tanggal_kembali',
        'status',
        'catatan',
    ];

    // Setiap peminjaman dimiliki oleh satu pengguna
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Setiap peminjaman berkaitan dengan satu alat
    public function alat(): BelongsTo
    {
        return $this->belongsTo(Alat::class);
    }

    // Satu peminjaman memiliki satu catatan pengembalian
    public function pengembalian(): HasOne
    {
        return $this->hasOne(Pengembalian::class);
    }
}
