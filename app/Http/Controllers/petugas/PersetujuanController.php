<?php

namespace App\Http\Controllers\petugas;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Models\Alat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\LogAktivitas; 

class PersetujuanController extends Controller
{
    // Menampilkan pengajuan peminjaman yang menunggu persetujuan
    public function index()
    {
        $peminjamans = Peminjaman::with(['user', 'alat'])
            ->where('status', 'Menunggu')
            ->latest()
            ->get();

        return view('petugas.persetujuan', compact('peminjamans'));
    }

    // Menyetujui pengajuan peminjaman
    public function setujui($id)
    {
        try {
            DB::transaction(function () use ($id) {
                $peminjaman = Peminjaman::whereKey($id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($peminjaman->status !== 'Menunggu') {
                    throw new \RuntimeException(
                        'Pengajuan ini sudah diproses.'
                    );
                }

                $alat = Alat::whereKey($peminjaman->alat_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($alat->jumlah < $peminjaman->jumlah) {
                    throw new \RuntimeException(
                        'Stok alat tidak mencukupi untuk menyetujui pengajuan ini.'
                    );
                }

                // Stok berkurang setelah pengajuan disetujui
                $alat->decrement('jumlah', $peminjaman->jumlah);

                $peminjaman->status = 'Disetujui';
                $peminjaman->save();

                
                // Mencatat aktivitas persetujuan peminjaman.
                LogAktivitas::create([
                    'user_id' => auth()->id(),
                    'aktivitas' => 'Setujui Peminjaman',
                    'keterangan' => 'Petugas menyetujui peminjaman '
                        . $peminjaman->kode_peminjaman
                        . ' untuk '
                        . ($peminjaman->user->name ?? 'Pengguna')
                        . ', alat: '
                        . ($alat->nama_alat ?? 'Alat')
                        . ', jumlah: '
                        . $peminjaman->jumlah
                        . ' unit.',
                ]);

            });

            return redirect()
                ->route('petugas.persetujuan')
                ->with('success', 'Pengajuan berhasil disetujui.');
        } catch (\RuntimeException $e) {
            return redirect()
                ->route('petugas.persetujuan')
                ->with('error', $e->getMessage());
        }
    }

    // Menolak pengajuan peminjaman
    public function tolak($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        if ($peminjaman->status !== 'Menunggu') {
            return redirect()
                ->route('petugas.persetujuan')
                ->with('error', 'Pengajuan ini sudah diproses.');
        }

        $peminjaman->status = 'Ditolak';
        $peminjaman->save();

        
        // Mencatat aktivitas penolakan peminjaman.
        LogAktivitas::create([
            'user_id' => auth()->id(),
            'aktivitas' => 'Tolak Peminjaman',
            'keterangan' => 'Petugas menolak peminjaman '
                . $peminjaman->kode_peminjaman
                . ' untuk '
                . ($peminjaman->user->name ?? 'Pengguna')
                . '.',
        ]);


        return redirect()
            ->route('petugas.persetujuan')
            ->with('success', 'Pengajuan berhasil ditolak.');
    }
}


