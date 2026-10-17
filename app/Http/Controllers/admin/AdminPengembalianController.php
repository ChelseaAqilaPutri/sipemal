<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Pengembalian;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\LogAktivitas;

class AdminPengembalianController extends Controller
{
    // Menampilkan data pengembalian dari database.
    public function index()
    {
        // Mengambil catatan pengembalian beserta data peminjaman,
        // pengguna, dan alat yang terkait.
        $pengembalians = Pengembalian::with([
            'peminjaman.user',
            'peminjaman.alat',
        ])->latest()->get();

        // Mengambil peminjaman yang sudah disetujui
        // dan belum memiliki catatan pengembalian.
        $peminjamans = Peminjaman::with(['user', 'alat'])
            ->where('status', 'Disetujui')
            ->whereDoesntHave('pengembalian')
            ->latest()
            ->get();

        // Mengirim data ke halaman Pengembalian.
        return view('admin.pengembalian', compact(
            'pengembalians',
            'peminjamans'
        ));
    }

// Menyimpan catatan pengembalian ke database.
public function store(Request $request)
{
    // Memvalidasi data dari form.
    $validated = $request->validate([
        'peminjaman_id' => 'required|exists:peminjamans,id',
        'tanggal_pengembalian' => 'required|date',
        'status' => 'required|in:Baik,Cukup Baik,Rusak Ringan,Rusak Berat',
        'catatan' => 'nullable|string',
    ]);

    // Memastikan transaksi masih disetujui dan belum dikembalikan.
    $peminjaman = Peminjaman::whereKey($validated['peminjaman_id'])
        ->where('status', 'Disetujui')
        ->whereDoesntHave('pengembalian')
        ->firstOrFail();

    // Simpan catatan dan perbarui status secara bersamaan.
    DB::transaction(function () use ($validated, $peminjaman) {
        Pengembalian::create([
            'peminjaman_id' => $validated['peminjaman_id'],
            'tanggal_pengembalian' => $validated['tanggal_pengembalian'],
            'status' => $validated['status'],
            'catatan' => $validated['catatan'] ?? null,
        ]);

        // Tandai transaksi peminjaman sudah dikembalikan.
        $peminjaman->update([
            'status' => 'Dikembalikan',
        ]);

        
        // Catat aktivitas ke log secara otomatis.
        LogAktivitas::create([
            'user_id' => auth()->id(),
            'aktivitas' => 'Pencatatan Kembali',
            'keterangan' => 'Mencatat pengembalian untuk peminjaman '
                . $peminjaman->kode_peminjaman
                . '. Kondisi alat: ' . $validated['status'],
        ]);

    });

    // Kembali ke halaman dengan notifikasi sukses.
    return redirect()
        ->route('admin.pengembalian')
        ->with('success', 'Pengembalian berhasil dicatat');
}


public function update(Request $request, $id)
{
    // Memvalidasi perubahan data pengembalian.
    $validated = $request->validate([
        'tanggal_pengembalian' => 'required|date',
        'status' => 'required|in:Baik,Cukup Baik,Rusak Ringan,Rusak Berat',
        'catatan' => 'nullable|string|max:1000',
    ]);

    // Mengambil data pengembalian yang akan diperbarui.
    $pengembalian = Pengembalian::findOrFail($id);

    // Perbarui tanggal, kondisi fisik, dan catatan.
    // Status proses tidak diubah karena sudah ditetapkan Petugas.
    $pengembalian->update([
        'tanggal_pengembalian' => $validated['tanggal_pengembalian'],
        'kondisi' => $validated['status'],
        'catatan' => $validated['catatan'] ?? null,
    ]);

    // Mencatat aktivitas perubahan data.
    LogAktivitas::create([
        'user_id' => auth()->id(),
        'aktivitas' => 'Ubah Pengembalian',
        'keterangan' => 'Memperbarui data pengembalian ID '
            . $pengembalian->id
            . '. Kondisi alat: ' . $validated['status'],
    ]);

    // Kembali ke halaman dengan notifikasi berhasil.
    return redirect()
        ->route('admin.pengembalian')
        ->with('success', 'Data pengembalian berhasil diperbarui.');
}



/**
 * Menghapus data pengembalian.
 */
public function destroy($id)
{
    $pengembalian = Pengembalian::findOrFail($id);

    DB::transaction(function () use ($pengembalian) {
        // Ambil transaksi peminjaman yang terkait.
        $peminjaman = $pengembalian->peminjaman;

        
        // Catat aktivitas sebelum data pengembalian dihapus.
        LogAktivitas::create([
            'user_id' => auth()->id(),
            'aktivitas' => 'Hapus Pengembalian',
            'keterangan' => 'Menghapus data pengembalian ID '
                . $pengembalian->id,
        ]);

        // Hapus data pengembalian.
        $pengembalian->delete();

        
        // Kembalikan status peminjaman agar dapat diproses kembali.
        if ($peminjaman && $peminjaman->status === 'Dikembalikan') {
            $peminjaman->update([
                'status' => 'Disetujui',
            ]);
        }
    });

    return redirect()
        ->route('admin.pengembalian')
        ->with('success', 'Data pengembalian berhasil dihapus');
}

}

