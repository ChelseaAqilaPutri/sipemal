<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LogAktivitas extends Model
{
    // Menggunakan tabel log_aktivitas.
    protected $table = 'log_aktivitas';

    // Kolom yang boleh diisi.
    protected $fillable = [
        'user_id',
        'aktivitas',
        'keterangan',
    ];

    // Relasi dengan pengguna.
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}


