<?php

namespace App\Http\Controllers\peminjam;

use App\Http\Controllers\Controller; 
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\LogAktivitas; 

class PengembalianController extends Controller
{
    // Menampilkan daftar alat yang dapat diajukan pengembaliannya
    public function index()
    {
        $user = Auth::user();

        $peminjamans = Peminjaman::with(['alat', 'pengembalian'])
            ->where('user_id', $user->id)
            ->where('status', 'Disetujui')
            ->latest()
            ->get();

        return view('peminjam.pengembalian', compact(
            'user',
            'peminjamans'
        ));
    }

    // Menyimpan pengajuan pengembalian alat
    public function store(Request $request, $id)
    {
        $user = Auth::user();

        // Pastikan transaksi milik pengguna yang sedang login
        $peminjaman = Peminjaman::where('user_id', $user->id)
            ->where('status', 'Disetujui')
            ->findOrFail($id);

        // Cegah pengajuan pengembalian berulang
        if ($peminjaman->pengembalian()->exists()) {
            return back()->with(
                'error',
                'Pengajuan pengembalian untuk transaksi ini sudah tercatat.'
            );
        }

DB::transaction(function () use ($peminjaman, $user) {
    // Membuat pengajuan pengembalian.
    Pengembalian::create([
        'peminjaman_id' => $peminjaman->id,
        'tanggal_pengembalian' => null,
        'status' => 'Menunggu Verifikasi',
        'catatan' => null,
    ]);

    // Mencatat aktivitas pengajuan pengembalian.
    LogAktivitas::create([
        'user_id' => $user->id,
        'aktivitas' => 'Ajukan Pengembalian',
        'keterangan' => 'Peminjam mengajukan pengembalian '
            . $peminjaman->kode_peminjaman
            . ', alat: '
            . ($peminjaman->alat->nama_alat ?? 'Alat')
            . ', jumlah: '
            . $peminjaman->jumlah
            . ' unit.',
    ]);
});


        return redirect()
            ->route('peminjam.pengembalian')
            ->with(
                'success',
                'Pengajuan pengembalian berhasil dikirim. Silakan tunggu verifikasi petugas.'
            );
    }
}

