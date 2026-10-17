<?php

namespace App\Http\Controllers\peminjam;

use App\Http\Controllers\Controller; 
use App\Models\Alat;
use App\Models\Kategori;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AlatController extends Controller
{
    // Menampilkan daftar alat untuk halaman peminjam
    public function index(Request $request)
    {
        $query = Alat::with('kategori');

        // Filter berdasarkan nama alat
        if ($request->filled('cari')) {
            $query->where(
                'nama_alat',
                'like',
                '%' . $request->cari . '%'
            );
        }

        // Filter berdasarkan kategori
        if (
            $request->filled('kategori') &&
            $request->kategori !== 'semua'
        ) {
            $query->where('kategori_id', $request->kategori);
        }

        $alats = $query->orderBy('nama_alat')->get();
        $kategoris = Kategori::orderBy('nama_kategori')->get();

        // Mengambil status pengajuan milik peminjam yang login
        $statusPeminjaman = Peminjaman::where('user_id', Auth::id())
            ->whereIn('status', ['Menunggu', 'Disetujui'])
            ->get()
            ->groupBy('alat_id');

        return view('peminjam.daftar-alat', compact(
            'alats',
            'kategoris',
            'statusPeminjaman'
        ));
    }
}


