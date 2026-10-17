<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController; 

//peminjam
use App\Http\Controllers\peminjam\AlatController;
use App\Http\Controllers\peminjam\PeminjamanController;
use App\Http\Controllers\peminjam\PengembalianController;

//petugas  
use App\Http\Controllers\petugas\PetugasDashboardController;
use App\Http\Controllers\petugas\PersetujuanController;
use App\Http\Controllers\petugas\PetugasPengembalianController;
use App\Http\Controllers\petugas\LaporanController; 

//admin 
use App\Http\Controllers\admin\AdminDashboardController; 
use App\Http\Controllers\admin\AdminUserController;
use App\Http\Controllers\admin\AdminAlatController; 
use App\Http\Controllers\admin\AdminKategoriController;
use App\Http\Controllers\admin\AdminPeminjamanController; 
use App\Http\Controllers\admin\AdminPengembalianController;
use App\Http\Controllers\admin\AdminLogAktivitasController;
 


//LOGIN
// Menampilkan halaman login saat membuka aplikasi
Route::get('/', function () {
    return view('login');
});

// Memproses login
Route::post('/login', [AuthController::class, 'login'])
    ->name('login');

// Memproses logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');


    //PETUGAS
// Melindungi seluruh halaman Petugas agar hanya dapat diakses
// oleh pengguna yang sudah login dan memiliki role petugas
Route::middleware(['auth', 'role:petugas'])->group(function () {

    // Menampilkan halaman Dashboard Petugas
   Route::get('/dashboard', [
    PetugasDashboardController::class,
    'index'
    ])->name('petugas.dashboard');

   
    // Menampilkan halaman Persetujuan Peminjaman
    // Mengambil data pengajuan dari database melalui method index()
    Route::get('/persetujuan', [PersetujuanController::class, 'index'])
        ->name('petugas.persetujuan');

    // Memproses pengajuan peminjaman yang disetujui oleh Petugas
    // {id} adalah ID pengajuan yang akan disetujui
    Route::post('/persetujuan/{id}/setujui', [PersetujuanController::class, 'setujui'])
        ->name('petugas.persetujuan.setujui');

    // Memproses pengajuan peminjaman yang ditolak oleh Petugas
    // {id} adalah ID pengajuan yang akan ditolak
    Route::post('/persetujuan/{id}/tolak', [PersetujuanController::class, 'tolak'])
        ->name('petugas.persetujuan.tolak');


    
    // Menampilkan permintaan pengembalian dari database
    Route::get('/pengembalian', [
        PetugasPengembalianController::class,
        'index'
    ])->name('petugas.pengembalian');

    // Memverifikasi pengembalian alat dari Peminjam
    Route::post('/pengembalian/{id}/verifikasi', [
        PetugasPengembalianController::class,
        'verifikasi'
    ])->name('petugas.pengembalian.verifikasi');


    // Menampilkan halaman Laporan Peminjaman dan Pengembalian
    Route::get('/laporan', [LaporanController::class, 'index'])
    ->name('petugas.laporan'); 

    
    // Mencatat permintaan cetak laporan.
    Route::post('/laporan/cetak', [LaporanController::class, 'cetak'])
        ->name('petugas.laporan.cetak');

});



    // PEMINJAM
Route::middleware('auth')->group(function () {

    // Dashboard peminjam
    Route::get('/peminjam/dashboard', function () {
    $user = auth()->user();

    // Jumlah seluruh unit alat yang tersedia di database
    $alatTersedia = \App\Models\Alat::sum('jumlah');

    // Pengajuan yang masih menunggu persetujuan
    $menunggu = \App\Models\Peminjaman::where('user_id', $user->id)
        ->where('status', 'Menunggu')
        ->count();

      $aktif = \App\Models\Peminjaman::where('user_id', $user->id)
        ->where('status', 'Disetujui')
        ->count();


    // Riwayat peminjaman milik pengguna yang login
    $riwayat = \App\Models\Peminjaman::with('alat')
        ->where('user_id', $user->id)
        ->latest()
        ->take(5)
        ->get();

    return view('peminjam.dashboard', compact(
    'user',
    'alatTersedia',
    'menunggu',
    'aktif',
    'riwayat'
));
})->name('peminjam.dashboard');

    // Daftar alat
    Route::get('/peminjam/daftar-alat', [AlatController::class, 'index'])
        ->name('peminjam.daftar-alat');

    // Form pengajuan peminjaman
    Route::get('/peminjam/pengajuan', function () {
        $alats = \App\Models\Alat::orderBy('nama_alat')->get();

        return view('peminjam.pengajuan', compact('alats'));
    })->name('peminjam.pengajuan');

    // Memproses pengajuan peminjaman
    Route::post('/peminjam/pengajuan', [
        PeminjamanController::class,
        'store'
    ])->name('peminjam.pengajuan.store');

    // Halaman pengembalian
   // Menampilkan daftar pengembalian
Route::get('/peminjam/pengembalian', [
    PengembalianController::class,
    'index'
])->name('peminjam.pengembalian');

// Memproses pengajuan pengembalian
Route::post('/peminjam/pengembalian/{id}', [
    PengembalianController::class,
    'store'
])->name('peminjam.pengembalian.store');

});



    //ADMIN
    // Melindungi halaman Admin agar hanya dapat diakses
// oleh pengguna yang sudah login dan memiliki role admin.
Route::middleware(['auth', 'role:admin'])->group(function () {

// Halaman Dashboard Admin
Route::get('/admin/dashboard', [
    AdminDashboardController::class,
    'index'
])->name('admin.dashboard');

// Menampilkan halaman Manajemen User menggunakan data database
Route::get('/admin/user', [
    AdminUserController::class,
    'index'
])->name('admin.user');


    // Memproses form tambah user dan menyimpan data ke database
    Route::post('/admin/user', [
        AdminUserController::class,
        'store'
    ])->name('admin.user.store');

    
    // Memproses perubahan data user dari form edit
    Route::put('/admin/user/{id}', [
        AdminUserController::class,
        'update'
    ])->name('admin.user.update');

    
    // Memproses penghapusan user dari database
    Route::delete('/admin/user/{id}', [
        AdminUserController::class,
        'destroy'
    ])->name('admin.user.destroy');




// Halaman Manajemen Alat Admin
Route::get('/admin/alat', [AdminAlatController::class, 'index'])
    ->name('admin.alat');

// Route untuk menyimpan data alat baru ke database
Route::post('/admin/alat', [AdminAlatController::class, 'store'])
    ->name('admin.alat.store');


 // Route untuk memperbarui data alat berdasarkan ID
Route::put('/admin/alat/{id}', [AdminAlatController::class, 'update'])
    ->name('admin.alat.update');


// Route untuk menghapus data alat berdasarkan ID
Route::delete('/admin/alat/{id}', [AdminAlatController::class, 'destroy'])
    ->name('admin.alat.destroy');



// Halaman Manajemen Kategori
// Route untuk menampilkan halaman Manajemen Kategori
Route::get('/admin/kategori', [AdminKategoriController::class, 'index'])
    ->name('admin.kategori');

// Route untuk menyimpan kategori baru ke database
Route::post('/admin/kategori', [AdminKategoriController::class, 'store'])
    ->name('admin.kategori.store');

// Memperbarui kategori.
Route::put('/admin/kategori/{id}', [AdminKategoriController::class, 'update'])
    ->name('admin.kategori.update');

// Menghapus kategori.
Route::delete('/admin/kategori/{id}', [AdminKategoriController::class, 'destroy'])
    ->name('admin.kategori.destroy');




// Halaman Manajemen Peminjaman
// Menampilkan halaman Manajemen Peminjaman.
Route::get('/admin/peminjaman', [
    AdminPeminjamanController::class,
    'index'
])->name('admin.peminjaman');

// Menyimpan pengajuan peminjaman baru.
Route::post('/admin/peminjaman', [
    AdminPeminjamanController::class,
    'store'
])->name('admin.peminjaman.store');

// Memperbarui peminjaman.
Route::put('/admin/peminjaman/{id}', [
    AdminPeminjamanController::class,
    'update'
])->name('admin.peminjaman.update');

// Menghapus data peminjaman.
Route::delete('/admin/peminjaman/{id}', [
    AdminPeminjamanController::class,
    'destroy'
])->name('admin.peminjaman.destroy');



// Halaman Manajemen Pengembalian
// Menampilkan halaman Manajemen Pengembalian.
Route::get('/admin/pengembalian', [
    AdminPengembalianController::class,
    'index'
])->name('admin.pengembalian');

// Menyimpan catatan pengembalian.
Route::post('/admin/pengembalian', [
    AdminPengembalianController::class,
    'store'
])->name('admin.pengembalian.store');

// Memperbarui data pengembalian.
Route::put('/admin/pengembalian/{id}', [
    AdminPengembalianController::class,
    'update'
])->name('admin.pengembalian.update');

// Menghapus data pengembalian.
Route::delete('/admin/pengembalian/{id}', [
    AdminPengembalianController::class,
    'destroy'
])->name('admin.pengembalian.destroy');


 // Halaman Manajemen Log Aktivitas
Route::get('/admin/log-aktivitas', [AdminLogAktivitasController::class, 'index'])
    ->name('admin.log-aktivitas');

});

