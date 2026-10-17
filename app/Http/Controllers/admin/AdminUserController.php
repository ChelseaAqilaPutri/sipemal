<?php

namespace App\Http\Controllers\admin;

// Mengimpor controller utama Laravel
use App\Http\Controllers\Controller;

// Mengimpor model User untuk mengakses tabel pengguna
use App\Models\User;

// Mengelola permintaan HTTP dan validasi data
use Illuminate\Http\Request;

// Mengamankan password sebelum disimpan
use Illuminate\Support\Facades\Hash;

// Mengimpor model Peminjaman untuk memeriksa riwayat transaksi user
use App\Models\Peminjaman;

// Mengimpor model Pengembalian untuk memeriksa riwayat pengembalian
use App\Models\Pengembalian;

// Mengimpor model LogAktivitas untuk mencatat aktivitas admin
use App\Models\LogAktivitas;



class AdminUserController extends Controller
{
    // Menampilkan seluruh data pengguna dari database
    public function index()
    {
        // Menampilkan user berdasarkan ID dari terkecil ke terbesar.
        $users = User::orderBy('id', 'asc')->get();

        // Mengirim data pengguna ke halaman Manajemen User
        return view('admin.user', compact('users'));
    }

    
    // Menyimpan user baru ke database
    public function store(Request $request)
    {
        // Memeriksa apakah semua data yang dikirim sudah valid
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8',
            'role' => 'required|in:admin,petugas,peminjam',
        ], [
            // Pesan jika validasi gagal
            'name.required' => 'Nama lengkap wajib diisi',
            'email.required' => 'Email wajib diisi',
            'email.email' => 'Format email tidak valid',
            'email.unique' => 'Email tersebut sudah terdaftar',
            'password.required' => 'Password wajib diisi',
            'password.min' => 'Password minimal 8 karakter',
            'role.in' => 'Role yang dipilih tidak valid',
        ]);

       
        // Membuat user baru dan menyimpan datanya ke database.
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],

            // Password tetap di-hash demi keamanan.
            'password' => Hash::make($validated['password']),

            // Menyimpan role sesuai pilihan.
            'role' => $validated['role'],
        ]);

        // Mencatat aktivitas penambahan user.
        LogAktivitas::create([
            'user_id' => auth()->id(),
            'aktivitas' => 'Tambah User',
            'keterangan' => 'Menambahkan pengguna '
                . $user->name
                . ' (' . $user->email . ')'
                . ' dengan role ' . $user->role . '.',
        ]);

        // Kembali ke halaman daftar user setelah berhasil menyimpan.
     return redirect()
    ->route('admin.user')
    ->with('success', 'User berhasil ditambahkan');
    }


    
    // Memperbarui data user yang dipilih Admin
    public function update(Request $request, $id)
    {
        // Mencari user berdasarkan ID; jika tidak ditemukan, Laravel memberi error 404
        $user = User::findOrFail($id);

        // Memvalidasi nama, email, dan role yang dikirim dari form edit
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'role' => 'required|in:admin,petugas,peminjam',
        ], [
            'name.required' => 'Nama lengkap wajib diisi',
            'email.required' => 'Email wajib diisi',
            'email.email' => 'Format email tidak valid',
            'email.unique' => 'Email sudah digunakan oleh pengguna lain',
            'role.in' => 'Role yang dipilih tidak valid',
        ]);

        // Memperbarui data user menggunakan hasil validasi
        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
        ]);

        
        // Mencatat perubahan data user.
        LogAktivitas::create([
            'user_id' => auth()->id(),
            'aktivitas' => 'Ubah User',
            'keterangan' => 'Memperbarui data pengguna '
                . $user->name
                . ' (' . $user->email . ')'
                . '. Role terbaru: ' . $user->role . '.',
        ]);


        // Kembali ke halaman Manajemen User dengan pesan sukses
        return redirect()
            ->route('admin.user')
            ->with('success', 'Data user berhasil diperbarui');
    }



    
    // Menghapus user dari database dengan pemeriksaan keamanan
    public function destroy($id)
    {
        // Mencari user berdasarkan ID
        $user = User::findOrFail($id);

        // Mencegah Admin menghapus akun yang sedang digunakannya
        if ($user->id === auth()->id()) {
            return redirect()
                ->route('admin.user')
                ->with('error', 'Akun yang sedang digunakan tidak dapat dihapus');
        }

        // Memeriksa apakah user masih memiliki riwayat peminjaman
        $memilikiPeminjaman = Peminjaman::where('user_id', $user->id)
            ->exists();

        // Jika memiliki transaksi, batalkan penghapusan agar riwayat tetap aman
        if ($memilikiPeminjaman) {
            return redirect()
                ->route('admin.user')
                ->with('error', 'User tidak dapat dihapus karena memiliki riwayat peminjaman');
        }

        
        // Simpan informasi sebelum akun dihapus.
        $namaUser = $user->name;
        $emailUser = $user->email;

        // Hapus user jika tidak memiliki transaksi terkait.
        $user->delete();

        // Catat aktivitas hanya setelah penghapusan berhasil.
        LogAktivitas::create([
            'user_id' => auth()->id(),
            'aktivitas' => 'Hapus User',
            'keterangan' => 'Menghapus pengguna '
                . $namaUser . ' (' . $emailUser . ').',
        ]);


        // Kembali ke halaman Manajemen User dengan pesan sukses
        return redirect()
            ->route('admin.user')
            ->with('success', 'User berhasil dihapus');
    }
}

