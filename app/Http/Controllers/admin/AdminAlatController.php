<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Alat;
use App\Models\Kategori;
use App\Models\LogAktivitas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminAlatController extends Controller
{
    // Menampilkan daftar alat dan kategori dari database.
    public function index()
    {
        // Mengambil data alat beserta kategori masing-masing.
        // Mengurutkan alat berdasarkan ID terkecil ke terbesar.
        $alats = Alat::with('kategori')
       ->orderBy('id', 'asc')
       ->get();

        // Mengambil kategori untuk pilihan pada form.
        $kategoris = Kategori::orderBy('nama_kategori')->get();

        // Mengirim data ke halaman Manajemen Alat.
        return view('admin.alat', compact('alats', 'kategoris'));
    }

    // Menyimpan alat baru ke database.
    public function store(Request $request)
    {
        // Memvalidasi data dari formulir.
        $validated = $request->validate([
            'nama_alat' => 'required|string|max:255',
            'kategori_id' => 'required|exists:kategoris,id',
            'jumlah' => 'required|integer|min:0',
            'kondisi' => 'required|in:Baik,Cukup Baik,Rusak Ringan,Rusak Berat',
        ], [
            'nama_alat.required' => 'Nama alat wajib diisi.',
            'kategori_id.required' => 'Kategori wajib dipilih.',
            'kategori_id.exists' => 'Kategori yang dipilih tidak ditemukan.',
            'jumlah.required' => 'Jumlah alat wajib diisi.',
            'jumlah.integer' => 'Jumlah harus berupa angka bulat.',
            'jumlah.min' => 'Jumlah alat tidak boleh negatif.',
            'kondisi.required' => 'Kondisi alat wajib dipilih.',
            'kondisi.in' => 'Pilihan kondisi alat tidak valid.',
        ]);

        // Membuat kode alat otomatis dan menyimpan data alat.
        
        // Membuat kode alat baru tanpa menggunakan ulang nomor lama.
        $alatBaru = DB::transaction(function () use ($validated) {
            // Mengunci penghitung agar nomor tidak digunakan bersamaan.
            $penghitung = DB::table('penghitung_kode_alat')
                ->where('id', 1)
                ->lockForUpdate()
                ->first();

            // Memastikan data penghitung tersedia.
            if (!$penghitung) {
                throw new \RuntimeException(
                    'Penghitung kode alat belum tersedia.'
                );
            }

            // Menambah nomor terakhir yang pernah digunakan.
            $nomorBaru = $penghitung->nomor_terakhir + 1;

            // Menyimpan nomor terbaru agar tidak digunakan ulang.
            DB::table('penghitung_kode_alat')
                ->where('id', 1)
                ->update([
                    'nomor_terakhir' => $nomorBaru,
                ]);

            // Membuat kode dengan format ALT-001, ALT-002, dan seterusnya.
            $kodeAlat = 'ALT-' . str_pad(
                $nomorBaru,
                3,
                '0',
                STR_PAD_LEFT
            );

            // Menyimpan alat baru. ID database tetap otomatis.
            return Alat::create([
                'kode_alat' => $kodeAlat,
                'nama_alat' => $validated['nama_alat'],
                'kategori_id' => $validated['kategori_id'],
                'jumlah' => $validated['jumlah'],
                'kondisi' => $validated['kondisi'],
            ]);
        });


        // Mencatat aktivitas setelah alat berhasil disimpan.
        LogAktivitas::create([
            'user_id' => auth()->id(),
            'aktivitas' => 'Tambah Alat',
            'keterangan' => 'Menambahkan alat '
                . $alatBaru->nama_alat
                . ' (' . $alatBaru->kode_alat . ')'
                . ' sebanyak ' . $alatBaru->jumlah . ' unit.',
        ]);

        // Kembali ke halaman alat dengan pesan sukses.
        return redirect()
            ->route('admin.alat')
            ->with('success', 'Alat berhasil ditambahkan.');
    }

    // Memperbarui data alat yang dipilih.
    public function update(Request $request, $id)
    {
        // Mencari alat berdasarkan ID database.
        $alat = Alat::findOrFail($id);

        // Memvalidasi data dari formulir edit.
        $validated = $request->validate([
            'nama_alat' => 'required|string|max:255',
            'kategori_id' => 'required|exists:kategoris,id',
            'jumlah' => 'required|integer|min:0',
            'kondisi' => 'required|in:Baik,Cukup Baik,Rusak Ringan,Rusak Berat',
        ]);

        // Memperbarui data alat di database.
        $alat->update([
            'nama_alat' => $validated['nama_alat'],
            'kategori_id' => $validated['kategori_id'],
            'jumlah' => $validated['jumlah'],
            'kondisi' => $validated['kondisi'],
        ]);

        // Mencatat aktivitas perubahan data alat.
        LogAktivitas::create([
            'user_id' => auth()->id(),
            'aktivitas' => 'Ubah Alat',
            'keterangan' => 'Memperbarui alat '
                . $alat->nama_alat
                . ' (' . $alat->kode_alat . '). '
                . 'Jumlah: ' . $alat->jumlah . ' unit, '
                . 'kondisi: ' . $alat->kondisi . '.',
        ]);

        // Kembali ke halaman alat dengan pesan sukses.
        return redirect()
            ->route('admin.alat')
            ->with('success', 'Data alat berhasil diperbarui.');
    }

    // Menghapus alat dan mencatat aktivitasnya.
    public function destroy($id)
    {
        // Mencari alat berdasarkan ID database.
        $alat = Alat::findOrFail($id);

        // Menyimpan informasi sebelum alat dihapus.
        $namaAlat = $alat->nama_alat;
        $kodeAlat = $alat->kode_alat;

        // Menghapus alat terlebih dahulu.
        $alat->delete();

        // Mencatat aktivitas setelah penghapusan berhasil.
        LogAktivitas::create([
            'user_id' => auth()->id(),
            'aktivitas' => 'Hapus Alat',
            'keterangan' => 'Menghapus alat '
                . $namaAlat . ' (' . $kodeAlat . ').',
        ]);

        // Kembali ke halaman alat dengan pesan sukses.
        return redirect()
            ->route('admin.alat')
            ->with('success', 'Alat berhasil dihapus.');
    }
}
