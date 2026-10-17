<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Models\User;
use App\Models\Alat;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\LogAktivitas;

class AdminPeminjamanController extends Controller
{
    // Menampilkan halaman Manajemen Peminjaman.
    public function index()
    {
        // Mengambil data peminjaman beserta relasi pengguna dan alat.
        $peminjamans = Peminjaman::with(['user', 'alat'])
            ->latest()
            ->get();

        // Mengambil daftar pengguna untuk dropdown form.
        $users = User::orderBy('name')->get();

        // Mengambil daftar alat untuk dropdown form.
        $alats = Alat::orderBy('nama_alat')->get();

        // Mengirim data ke halaman Blade.
        return view('admin.peminjaman', compact(
            'peminjamans',
            'users',
            'alats'
        ));
    }

    
    // Menyimpan pengajuan peminjaman baru ke database.
    public function store(Request $request)
    {
        // Memvalidasi data yang dikirim dari form.
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'alat_id' => 'required|exists:alats,id',
            'jumlah' => 'required|integer|min:1',
            'tujuan' => 'required|string',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_pinjam',
        ], [
            'user_id.required' => 'Peminjam wajib dipilih.',
            'user_id.exists' => 'Pengguna yang dipilih tidak ditemukan.',
            'alat_id.required' => 'Alat wajib dipilih.',
            'alat_id.exists' => 'Alat yang dipilih tidak ditemukan.',
            'jumlah.required' => 'Jumlah alat wajib diisi.',
            'jumlah.min' => 'Jumlah alat minimal 1.',
            'tujuan.required' => 'Tujuan peminjaman wajib diisi.',
            'tanggal_kembali.after_or_equal' =>
                'Tanggal kembali tidak boleh sebelum tanggal pinjam.',
        ]);

        // Memastikan jumlah yang diajukan tidak melebihi stok alat.
        $alat = Alat::findOrFail($validated['alat_id']);

        if ($validated['jumlah'] > $alat->jumlah) {
            return back()
                ->withInput()
                ->withErrors([
                    'jumlah' => 'Jumlah yang dipinjam melebihi stok alat yang tersedia.',
                ]);
        }

        // Membuat kode peminjaman unik secara otomatis.
        do {
            $kodePeminjaman = 'PJM-' . strtoupper(Str::random(8));
        } while (
            Peminjaman::where('kode_peminjaman', $kodePeminjaman)->exists()
        );

        // Menyimpan transaksi baru dengan status awal Menunggu.
        
        // Menyimpan transaksi peminjaman baru.
        $peminjaman = Peminjaman::create([
            'kode_peminjaman' => $kodePeminjaman,
            'user_id' => $validated['user_id'],
            'alat_id' => $validated['alat_id'],
            'jumlah' => $validated['jumlah'],
            'tujuan' => $validated['tujuan'],
            'tanggal_pinjam' => $validated['tanggal_pinjam'],
            'tanggal_kembali' => $validated['tanggal_kembali'],
            'status' => 'Menunggu',
        ]);

        // Mencatat aktivitas penambahan peminjaman.
        LogAktivitas::create([
            'user_id' => auth()->id(),
            'aktivitas' => 'Tambah Peminjaman',
            'keterangan' => 'Mencatat peminjaman '
                . $peminjaman->kode_peminjaman
                . ' untuk ' . $peminjaman->user->name
                . ', alat: ' . $peminjaman->alat->nama_alat
                . ', jumlah: ' . $peminjaman->jumlah,
        ]);


        // Kembali ke halaman Peminjaman dengan notifikasi sukses.
        return redirect()
            ->route('admin.peminjaman')
            ->with('success', 'Pengajuan peminjaman berhasil ditambahkan.');
    }



    // Memperbarui data peminjaman yang sudah tersimpan.
    public function update(Request $request, $id)
    {
        // Memastikan data yang dikirim valid.
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'alat_id' => 'required|exists:alats,id',
            'tanggal_pinjam' => 'required|date',
            'status' => 'required|in:Menunggu,Disetujui,Ditolak,Dikembalikan',
        ], [
            'user_id.required' => 'Peminjam wajib dipilih.',
            'alat_id.required' => 'Alat wajib dipilih.',
            'tanggal_pinjam.required' => 'Tanggal pinjam wajib diisi.',
            'status.required' => 'Status peminjaman wajib dipilih.',
        ]);

        // Mencari transaksi yang akan diperbarui.
        $peminjaman = Peminjaman::findOrFail($id);

        // Memperbarui kolom yang tersedia pada form Edit.
        $peminjaman->update([
            'user_id' => $validated['user_id'],
            'alat_id' => $validated['alat_id'],
            'tanggal_pinjam' => $validated['tanggal_pinjam'],
            'status' => $validated['status'],
        ]);

        
        // Mencatat perubahan data peminjaman.
        LogAktivitas::create([
            'user_id' => auth()->id(),
            'aktivitas' => 'Ubah Peminjaman',
            'keterangan' => 'Memperbarui peminjaman '
                . $peminjaman->kode_peminjaman
                . '. Status terbaru: ' . $peminjaman->status,
        ]);


        // Kembali ke halaman Peminjaman dengan notifikasi.
        return redirect()
            ->route('admin.peminjaman')
            ->with('success', 'Data peminjaman berhasil diperbarui.');
    }

// Menghapus data peminjaman dari database.

    // Menghapus data peminjaman dan mencatat aktivitasnya.
    public function destroy($id)
    {
        $peminjaman = Peminjaman::with(['user', 'alat'])
            ->findOrFail($id);

        // Simpan informasi sebelum data dihapus.
        $kode = $peminjaman->kode_peminjaman;
        $namaUser = $peminjaman->user->name ?? 'Pengguna';
        $namaAlat = $peminjaman->alat->nama_alat ?? 'Alat';

        // Catat aktivitas sebelum menghapus peminjaman.
        LogAktivitas::create([
            'user_id' => auth()->id(),
            'aktivitas' => 'Hapus Peminjaman',
            'keterangan' => 'Menghapus peminjaman ' . $kode
                . ' milik ' . $namaUser
                . ', alat: ' . $namaAlat,
        ]);

        // Hapus data peminjaman.
        $peminjaman->delete();

        return redirect()
            ->route('admin.peminjaman')
            ->with('success', 'Data peminjaman berhasil dihapus.');
    }

}

