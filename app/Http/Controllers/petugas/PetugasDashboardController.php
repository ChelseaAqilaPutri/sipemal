<?php

namespace App\Http\Controllers\petugas;

use App\Http\Controllers\Controller; 
use App\Models\Peminjaman;
use App\Models\Pengembalian;

class PetugasDashboardController extends Controller
{
    public function index()
    {
        // Jumlah pengajuan yang menunggu persetujuan
        $menungguPersetujuan = Peminjaman::where(
            'status',
            'Menunggu'
        )->count();

        // Jumlah peminjaman yang masih aktif
        $sedangDipinjam = Peminjaman::where(
            'status',
            'Disetujui'
        )->count();

        // Jumlah pengembalian yang sudah diverifikasi hari ini
        $pengembalianHariIni = Pengembalian::where(
            'status',
            'Dikembalikan'
        )->whereDate(
            'tanggal_pengembalian',
            today()
        )->count();

        return view('petugas.dashboard', compact(
            'menungguPersetujuan',
            'sedangDipinjam',
            'pengembalianHariIni'
        ));
    }
}
