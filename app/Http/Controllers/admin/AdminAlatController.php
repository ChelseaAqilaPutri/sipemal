<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Alat;
use App\Models\Kategori;
use App\Models\LogAktivitas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class AdminAlatController extends Controller
{
    // Menampilkan daftar alat dan kategori dari database.
    public function index()
    {
        // Mengambil data alat beserta kategori masing-masing.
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
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'nama_alat.required' => 'Nama alat wajib diisi.',
            'kategori_id.required' => 'Kategori wajib dipilih.',
            'kategori_id.exists' => 'Kategori yang dipilih tidak ditemukan.',
            'jumlah.required' => 'Jumlah alat wajib diisi.',
            'jumlah.integer' => 'Jumlah harus berupa angka bulat.',
            'jumlah.min' => 'Jumlah alat tidak boleh negatif.',
            'kondisi.required' => 'Kondisi alat wajib dipilih.',
            'kondisi.in' => 'Pilihan kondisi alat tidak valid.',
            'gambar.image' => 'File harus berupa gambar.',
            'gambar.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);

        // Menyimpan gambar ke storage jika ada gambar yang diunggah.
        $pathGambar = null;

        if ($request->hasFile('gambar')) {
            $pathGambar = $request->file('gambar')
                ->store('alats', 'public');
        }

        // Membuat kode alat baru tanpa menggunakan ulang nomor lama.
        $alatBaru = DB::transaction(function () use ($validated, $pathGambar) {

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

            // Menyimpan alat baru beserta path gambarnya.
            return Alat::create([
                'kode_alat' => $kodeAlat,
                'nama_alat' => $validated['nama_alat'],
                'kategori_id' => $validated['kategori_id'],
                'jumlah' => $validated['jumlah'],
                'kondisi' => $validated['kondisi'],
                'gambar' => $pathGambar,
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
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'gambar.image' => 'File harus berupa gambar.',
            'gambar.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);

        // Menyimpan path gambar lama.
        $gambarLama = $alat->gambar;

        // Memperbarui data alat.
        $alat->update([
            'nama_alat' => $validated['nama_alat'],
            'kategori_id' => $validated['kategori_id'],
            'jumlah' => $validated['jumlah'],
            'kondisi' => $validated['kondisi'],
        ]);

        // Jika ada gambar baru yang diunggah.
        if ($request->hasFile('gambar')) {

            // Menyimpan gambar baru.
            $pathGambar = $request->file('gambar')
                ->store('alats', 'public');

            // Memperbarui path gambar di database.
            $alat->update([
                'gambar' => $pathGambar,
            ]);

            // Menghapus gambar lama setelah gambar baru tersimpan.
            if ($gambarLama) {
                Storage::disk('public')->delete($gambarLama);
            }
        }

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
        $gambar = $alat->gambar;

        // Menghapus alat terlebih dahulu.
        $alat->delete();

        // Menghapus gambar yang tersimpan jika ada.
        if ($gambar) {
            Storage::disk('public')->delete($gambar);
        }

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
