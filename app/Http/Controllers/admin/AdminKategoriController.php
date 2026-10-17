<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use Illuminate\Http\Request;
use App\Models\LogAktivitas;

class AdminKategoriController extends Controller
{
    // Menampilkan halaman Manajemen Kategori.
    public function index()
    {
        // Mengambil semua data kategori dari database.
        // Mengurutkan kategori berdasarkan ID terkecil ke terbesar.
        $kategoris = Kategori::orderBy('id', 'asc')->get();

        // Mengirim data kategori ke halaman Blade.
        return view('admin.kategori', compact('kategoris'));
    }

    // Menyimpan kategori baru ke database.
    public function store(Request $request)
    {
        // Memvalidasi data dari form Tambah Kategori.
        $validated = $request->validate([
            'nama_kategori' => 'required|string|max:255|unique:kategoris,nama_kategori',
            'deskripsi' => 'nullable|string',
        ], [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
            'nama_kategori.unique' => 'Nama kategori tersebut sudah tersedia.',
        ]);

        
        // Menyimpan kategori baru.
        $kategori = Kategori::create([
            'nama_kategori' => $validated['nama_kategori'],
            'deskripsi' => $validated['deskripsi'] ?? null,
        ]);

        // Mencatat aktivitas penambahan kategori.
        LogAktivitas::create([
            'user_id' => auth()->id(),
            'aktivitas' => 'Tambah Kategori',
            'keterangan' => 'Menambahkan kategori baru: '
                . $kategori->nama_kategori . '.',
        ]);


        // Kembali ke halaman kategori dengan notifikasi sukses.
        return redirect()
            ->route('admin.kategori')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    // Memperbarui kategori yang dipilih.
    public function update(Request $request, $id)
    {
        // Mencari kategori berdasarkan ID.
        $kategori = Kategori::findOrFail($id);

        // Memvalidasi data kategori yang diedit.
        $validated = $request->validate([
            'nama_kategori' => 'required|string|max:255|unique:kategoris,nama_kategori,' . $kategori->id,
            'deskripsi' => 'nullable|string',
        ], [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
            'nama_kategori.unique' => 'Nama kategori tersebut sudah tersedia.',
        ]);

        // Memperbarui data kategori di database.
        $kategori->update([
            'nama_kategori' => $validated['nama_kategori'],
            'deskripsi' => $validated['deskripsi'] ?? null,
        ]);

        
        // Mencatat perubahan kategori.
        LogAktivitas::create([
            'user_id' => auth()->id(),
            'aktivitas' => 'Ubah Kategori',
            'keterangan' => 'Memperbarui kategori menjadi: '
                . $kategori->nama_kategori . '.',
        ]);


        // Kembali ke halaman kategori dengan notifikasi sukses.
        return redirect()
            ->route('admin.kategori')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    
   
    // Menghapus kategori dan mencatat aktivitasnya.
    public function destroy($id)
    {
        // Mencari kategori berdasarkan ID.
        $kategori = Kategori::findOrFail($id);

        // Simpan nama kategori sebelum dihapus.
        $namaKategori = $kategori->nama_kategori;

        // Hapus kategori dari database.
        // Jika gagal karena foreign key, log tidak dibuat.
        $kategori->delete();

        // Catat hanya jika penghapusan berhasil.
        LogAktivitas::create([
            'user_id' => auth()->id(),
            'aktivitas' => 'Hapus Kategori',
            'keterangan' => 'Menghapus kategori: '
                . $namaKategori . '.',
        ]);

        // Kembali ke halaman kategori dengan notifikasi sukses.
        return redirect()
            ->route('admin.kategori')
            ->with('success', 'Kategori berhasil dihapus.');
    }

}


