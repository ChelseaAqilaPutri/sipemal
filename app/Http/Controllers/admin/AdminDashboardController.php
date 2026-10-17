<?php

namespace App\Http\Controllers\admin;

// Mengimpor Controller utama Laravel sebagai induk controller Admin
use App\Http\Controllers\Controller;

// Mengimpor model untuk mengakses tabel database
use App\Models\User;
use App\Models\Alat;
use App\Models\Peminjaman;
use App\Models\Pengembalian;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // Menghitung jumlah seluruh pengguna yang terdaftar
        $totalUser = User::count();

        // Menjumlahkan seluruh unit stok alat di database
        $totalAlat = Alat::sum('jumlah');

        // Menghitung transaksi peminjaman yang sudah disetujui
        $totalPeminjaman = Peminjaman::where(
            'status',
            'Disetujui'
        )->count();

        // Menghitung pengembalian yang sudah diverifikasi
        $totalPengembalian = Pengembalian::where(
            'status',
            'Dikembalikan'
        )->count();

        // Mengambil lima transaksi peminjaman terbaru
        // Beserta data pengguna dan alat yang dipinjam
        $aktivitasTerbaru = Peminjaman::with([
            'user',
            'alat'
        ])
            ->latest()
            ->take(5)
            ->get();

        // Mengirim data statistik dan aktivitas terbaru
        // ke halaman Dashboard Admin
        return view('admin.dashboard', compact(
            'totalUser',
            'totalAlat',
            'totalPeminjaman',
            'totalPengembalian',
            'aktivitasTerbaru'
        ));
    }
}

