<?php

namespace App\Http\Controllers\peminjam;

use App\Http\Controllers\Controller;
use App\Models\Alat;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\LogAktivitas;

class PeminjamanController extends Controller
{
    // Menyimpan pengajuan peminjaman dari halaman peminjam
    public function store(Request $request)
    {
        // Validasi data dari formulir
        $validated = $request->validate([
            'alat_id' => ['required', 'exists:alats,id'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'tujuan' => ['required', 'string', 'max:1000'],
            'tanggal_pinjam' => ['required', 'date'],
            'tanggal_kembali' => [
                'required',
                'date',
                'after_or_equal:tanggal_pinjam',
            ],
        ]);

        // Pastikan pengguna sudah login
        if (!Auth::check()) {
            return redirect('/')->with(
                'error',
                'Silakan login terlebih dahulu.'
            );
        }

        // Simpan pengajuan ke database
        DB::transaction(function () use ($validated) {
            $alat = Alat::whereKey($validated['alat_id'])
                ->lockForUpdate()
                ->firstOrFail();

            // Pastikan jumlah yang diajukan masuk akal
            if ($validated['jumlah'] > $alat->jumlah) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'jumlah' => 'Jumlah alat melebihi stok yang tersedia.',
                ]);
            }

            
$peminjaman = Peminjaman::create([
    'kode_peminjaman' => 'PJM-' . Str::upper(Str::random(8)),
    'user_id' => Auth::id(),
    'alat_id' => $alat->id,
    'jumlah' => $validated['jumlah'],
    'tujuan' => $validated['tujuan'],
    'tanggal_pinjam' => $validated['tanggal_pinjam'],
    'tanggal_kembali' => $validated['tanggal_kembali'],
    'status' => 'Menunggu',
    'catatan' => null,
]);

// Mencatat aktivitas pengajuan peminjaman.
LogAktivitas::create([
    'user_id' => Auth::id(),
    'aktivitas' => 'Ajukan Peminjaman',
    'keterangan' => 'Peminjam mengajukan '
        . $peminjaman->kode_peminjaman
        . ', alat: '
        . $alat->nama_alat
        . ', jumlah: '
        . $peminjaman->jumlah
        . ' unit.',
]);

        });

        // Kembali ke halaman daftar alat dengan pesan sukses
        return redirect()
            ->route('peminjam.daftar-alat')
            ->with('success', 'Pengajuan berhasil dikirim. Silakan tunggu persetujuan petugas.');
    }
}
