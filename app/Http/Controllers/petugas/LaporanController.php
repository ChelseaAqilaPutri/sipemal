<?php

namespace App\Http\Controllers\petugas;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use App\Models\LogAktivitas; 

class LaporanController extends Controller
{
   
public function index(Request $request)
{
    // Mengambil tanggal dari filter laporan.
    $tanggalAwal = $request->input('tanggal_awal');
    $tanggalAkhir = $request->input('tanggal_akhir');

    // Mengambil data peminjaman beserta pengguna dan alat.
    $query = Peminjaman::with(['user', 'alat']);

    // Memfilter peminjaman mulai tanggal yang dipilih.
    if ($tanggalAwal) {
        $query->whereDate('tanggal_pinjam', '>=', $tanggalAwal);
    }

    // Memfilter peminjaman sampai tanggal yang dipilih.
    if ($tanggalAkhir) {
        $query->whereDate('tanggal_pinjam', '<=', $tanggalAkhir);
    }

    // Menampilkan peminjaman terbaru di baris paling atas.
    $peminjamans = $query
        ->orderByDesc('created_at')
        ->get();

    // Mengirim data ke halaman laporan.
    return view('petugas.laporan', compact(
        'peminjamans',
        'tanggalAwal',
        'tanggalAkhir'
    ));
}

    
    // Mencatat permintaan cetak laporan.
    public function cetak()
    {
        // Mengambil rentang tanggal dari permintaan cetak.
        $tanggalAwal = request('tanggal_awal');
        $tanggalAkhir = request('tanggal_akhir');

        // Menyimpan aktivitas cetak ke database.
        LogAktivitas::create([
            'user_id' => auth()->id(),
            'aktivitas' => 'Cetak Laporan',
            'keterangan' => 'Petugas meminta cetak laporan peminjaman'
                . ($tanggalAwal ? ' dari ' . $tanggalAwal : '')
                . ($tanggalAkhir ? ' sampai ' . $tanggalAkhir : '')
                . '.',
        ]);

        
        // Mengirim respons sukses ke JavaScript.
        return response()->json([
            'success' => true,
        ]);

    }

}

