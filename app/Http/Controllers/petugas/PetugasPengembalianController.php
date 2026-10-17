<?php

namespace App\Http\Controllers\petugas;

use App\Http\Controllers\Controller;
use App\Models\Pengembalian;
use App\Models\Peminjaman;
use App\Models\Alat;
use App\Models\LogAktivitas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PetugasPengembalianController extends Controller
{
    // Menampilkan permintaan pengembalian yang menunggu verifikasi
    public function index()
    {
        $pengembalians = Pengembalian::with([
            'peminjaman.user',
            'peminjaman.alat'
        ])
            ->where('status', 'Menunggu Verifikasi')
            ->latest()
            ->get();

        return view('petugas.pengembalian', compact('pengembalians'));
    }

    // Memverifikasi pengembalian beserta kondisi dan catatan alat
    public function verifikasi(Request $request, $id)
    {
        // Validasi data yang dikirim dari modal
        $data = $request->validate([
            'kondisi' => [
                'required',
                'in:Baik,Cukup Baik,Rusak Ringan,Rusak Berat'
            ],
            'catatan' => ['nullable', 'string', 'max:1000'],
        ], [
            'kondisi.required' => 'Kondisi alat wajib dipilih.',
            'kondisi.in' => 'Pilihan kondisi alat tidak valid.',
            'catatan.max' => 'Catatan maksimal 1000 karakter.',
        ]);

        try {
            DB::transaction(function () use ($id, $data) {
                $pengembalian = Pengembalian::whereKey($id)
                    ->lockForUpdate()
                    ->firstOrFail();

                // Pastikan pengembalian belum pernah diproses
                if ($pengembalian->status !== 'Menunggu Verifikasi') {
                    throw new \RuntimeException(
                        'Pengembalian ini sudah diproses.'
                    );
                }

                $peminjaman = Peminjaman::whereKey(
                    $pengembalian->peminjaman_id
                )
                    ->lockForUpdate()
                    ->firstOrFail();

                // Pastikan peminjaman masih aktif
                if ($peminjaman->status !== 'Disetujui') {
                    throw new \RuntimeException(
                        'Peminjaman ini tidak dalam status aktif.'
                    );
                }

                $alat = Alat::whereKey($peminjaman->alat_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                // Simpan kondisi dan catatan dari modal
                $pengembalian->kondisi = $data['kondisi'];
                $pengembalian->catatan = $data['catatan'] ?? null;

                // Tandai pengembalian selesai
                $pengembalian->status = 'Dikembalikan';
                $pengembalian->tanggal_pengembalian = now()->toDateString();
                $pengembalian->save();

                // Perbarui status transaksi peminjaman
                $peminjaman->status = 'Dikembalikan';
                $peminjaman->save();

                // Tambahkan stok hanya saat verifikasi berhasil
                $alat->increment('jumlah', $peminjaman->jumlah);

                // Catat aktivitas petugas
                LogAktivitas::create([
                    'user_id' => auth()->id(),
                    'aktivitas' => 'Verifikasi Pengembalian',
                    'keterangan' => 'Petugas memverifikasi pengembalian '
                        . $peminjaman->kode_peminjaman
                        . ' dari '
                        . ($peminjaman->user->name ?? 'Peminjam')
                        . ', alat: '
                        . ($alat->nama_alat ?? 'Alat')
                        . ', jumlah: '
                        . $peminjaman->jumlah
                        . ' unit, kondisi: '
                        . $data['kondisi']
                        . ', catatan: '
                        . ($data['catatan'] ?? '-')
                        . '.',
                ]);
            });

            return redirect()
                ->route('petugas.pengembalian')
                ->with('success', 'Pengembalian berhasil diverifikasi.');

        } catch (\RuntimeException $e) {
            return redirect()
                ->route('petugas.pengembalian')
                ->with('error', $e->getMessage());
        }
    }
}

