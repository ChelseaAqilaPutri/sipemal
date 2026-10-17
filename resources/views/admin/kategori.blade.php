
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Manajemen Kategori - SIPEMAL</title>

    <style>
        

/* Mengatur tampilan dasar halaman */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    background-color: #FFFFFF;
    color: #172033;
    font-size: 15px;
}

/* Membagi halaman menjadi sidebar dan konten */
.dashboard-container {
    display: flex;
    min-height: 100vh;
}

/* Sidebar navigasi */
 .sidebar {
            background-color: #F8FAFC;
            border-right: 1px solid #E2E8F0;
            padding: 22px 14px;
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
            width: 230px;
            min-width: 230px;
            height: 100vh;
            position: sticky;
            top: 0;
            align-self: flex-start;
            overflow-y: auto;
        }

          /* Konten */
        .main-content {
            flex: 1;
            min-width: 0;
        }

/* Logo dan identitas aplikasi */
.sidebar-header {
    display: flex;
    align-items: center;
    gap: 11px;
    padding: 0 7px;
    margin-bottom: 32px;
}

.sidebar-header img {
    width: 34px;
    height: 34px;
    object-fit: contain;
}

.brand-text h2 {
    font-size: 15px;
    font-weight: 700;
    margin-bottom: 3px;
    line-height: 1.2;
}

.brand-text p {
    font-size: 10px;
    color: #8793A8;
    white-space: nowrap;
}

/* Menu navigasi */
.sidebar-menu {
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.menu-item {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 11px 10px;
    border-radius: 6px;
    color: #334155;
    text-decoration: none;
    font-size: 14px;
    line-height: 1.3;
}

.menu-item img {
    width: 17px;
    height: 17px;
    object-fit: contain;
    flex-shrink: 0;
}

.menu-item:hover {
    background-color: #EAF2FF;
    color: #2860ED;
}

.menu-item.active {
    background-color: #2860ED;
    color: #FFFFFF;
    font-weight: 600;
}

.menu-item.active img {
    filter: brightness(0) invert(1);
}

/* Logout di bagian bawah sidebar */
.sidebar-footer {
    margin-top: auto;
    padding: 18px 5px 6px;
}

.logout {
    display: flex;
    align-items: center;
    gap: 10px;
    color: #EF4444;
    text-decoration: none;
    font-size: 14px;
}

.logout img {
    width: 17px;
    height: 17px;
}

/* Mengatur tampilan tombol logout */
button.logout {
    width: 100%;
    display: flex;
    align-items: center;
    gap: 10px;
    background: none;
    border: none;
    color: #dc2626;
    font: inherit;
    text-align: left;
    cursor: pointer;
}


/* Navbar */
.navbar {
    height: 60px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 24px;
    background-color: #FFFFFF;
    border-bottom: 1px solid #E2E8F0;
    position: sticky;
    top: 0;
    z-index: 99;
}

.navbar h1 {
    font-size: 20px;
    font-weight: 600;
}

.navbar-right {
    display: flex;
    align-items: center;
    gap: 13px;
    color: #64748B;
    font-size: 12px;
}

.profile-avatar {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    background-color: #DBEAFE;
    color: #1D4ED8;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
    font-weight: 700;
}


/* Menyusun nama dan role pengguna secara vertikal. */
.profile-info {
    display: flex;
    flex-direction: column;
    align-items: flex-end;
    gap: 3px;
}

/* Mengatur teks role di bawah nama pengguna. */
.profile-info small {
    font-size: 12px;
    font-weight: 400;
    color: #64748b;
}

/* Nama pengguna dibuat tebal. */
.profile-info span {
    font-size: 14px;
    font-weight: 700;
    color: #334155;
} 

/* Area isi halaman user */
.content {
    padding: 26px 24px;
}

/* Bagian judul dan tombol tambah user */
.page-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    margin-bottom: 20px;
}

.page-header p {
    font-size: 14px;
    color: #64748B;
}

/* Tombol tambah user */
.btn-tambah {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 11px 17px;
    border: none;
    border-radius: 7px;
    background-color: #2860ED;
    color: #FFFFFF;
    font-size: 14px;
    font-weight: 600;
    text-decoration: none;
    cursor: pointer;
}

.btn-tambah:hover {
    background-color: #1D4ED8;
}

/* Kotak tabel user */
.table-container {
    width: 100%;
    overflow-x: auto;
    border: 1px solid #E2E8F0;
    border-radius: 9px;
    background-color: #FFFFFF;
}

/* Tabel user */
.user-table {
    width: 100%;
    border-collapse: collapse;
    text-align: left;
    white-space: nowrap;
}

.user-table th {
    padding: 13px 12px;
    background-color: #F8FAFC;
    color: #475569;
    font-size: 13px;
    font-weight: 600;
    border-bottom: 1px solid #E2E8F0;
}

.user-table td {
    padding: 14px 12px;
    font-size: 14px;
    color: #475569;
    border-bottom: 1px solid #E2E8F0;
}

.user-table tr:last-child td {
    border-bottom: none;
}

/* Tombol aksi pada tabel */
.action-buttons {
    display: flex;
    align-items: center;
    gap: 9px;
}

.btn-edit,
.btn-hapus {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 6px 12px;
    border-radius: 5px;
    font-size: 13px;
    text-decoration: none;
    cursor: pointer;
}

.btn-edit {
    color: #475569;
    background-color: #FFFFFF;
    border: 1px solid #CBD5E1;
}

.btn-edit:hover {
    background-color: #F1F5F9;
}

.btn-hapus {
    color: #EF4444;
    background-color: #FFFFFF;
    border: 1px solid #FCA5A5;
}

.btn-hapus:hover {
    background-color: #FEF2F2;
}

/* Latar belakang modal */
.modal-overlay {
    position: fixed;
    inset: 0;
    background-color: rgba(0, 0, 0, 0.3);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
    z-index: 1000;
}

/* Kotak form modal */
.modal-content {
    width: 100%;
    max-width: 470px;
    padding: 22px;
    background-color: #FFFFFF;
    border-radius: 9px;
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
}

/* Judul modal */
.modal-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 18px;
}

.modal-header h2 {
    font-size: 18px;
    font-weight: 600;
}

.modal-close {
    border: none;
    background: none;
    color: #64748B;
    font-size: 21px;
    cursor: pointer;
}

/* Form input */
.form-group {
    display: flex;
    flex-direction: column;
    gap: 7px;
    margin-bottom: 14px;
}

.form-group label {
    font-size: 13px;
    font-weight: 600;
    color: #334155;
}

.form-group input,
.form-group select {
    width: 100%;
    padding: 11px;
    border: 1px solid #CBD5E1;
    border-radius: 6px;
    outline: none;
    background-color: #FFFFFF;
    color: #334155;
    font-size: 13px;
}

.form-group input:focus,
.form-group select:focus {
    border-color: #2860ED;
}

/* Tombol bagian bawah modal */
.modal-actions {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    margin-top: 20px;
}

.btn-batal,
.btn-simpan {
    padding: 9px 15px;
    border-radius: 6px;
    font-size: 13px;
    cursor: pointer;
}

.btn-batal {
    background-color: #FFFFFF;
    color: #64748B;
    border: 1px solid #E2E8F0;
}

.btn-simpan {
    background-color: #2860ED;
    color: #FFFFFF;
    border: 1px solid #2860ED;
}

/* Penyesuaian layar sedang */
@media (max-width: 1000px) {
    .sidebar {
        width: 210px;
        min-width: 210px;
    }

    .content {
        padding: 22px 18px;
    }
}

/* Penyesuaian layar kecil */
@media (max-width: 550px) {
    .dashboard-container {
        flex-direction: column;
    }

    .sidebar {
        width: 100%;
        min-width: 0;
    }

    .sidebar-footer {
        margin-top: 20px;
    }

    .navbar {
        padding: 0 14px;
    }

    .navbar h1 {
        font-size: 17px;
    }

    .content {
        padding: 16px;
    }

    .page-header {
        align-items: flex-start;
        flex-direction: column;
    }

    .table-container {
        overflow-x: auto;
    }
}

/* Latar belakang gelap di belakang modal */
.modal-overlay {
    position: fixed;
    inset: 0;
    background-color: rgba(0, 0, 0, 0.3);
    display: none;
    align-items: center;
    justify-content: center;
    z-index: 1000;
    padding: 20px;
}

/* Modal tampil saat class active ditambahkan */
.modal-overlay.active {
    display: flex;
}

/* Kotak utama modal */
.modal {
    width: 100%;
    max-width: 480px;
    background-color: #FFFFFF;
    border-radius: 10px;
    padding: 24px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
}

/* Bagian judul modal */
.modal-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 20px;
}

.modal-header h2 {
    font-size: 20px;
    font-weight: 600;
    color: #172033;
}

.btn-tutup {
    border: none;
    background: none;
    font-size: 25px;
    color: #64748B;
    cursor: pointer;
}

/* Jarak setiap kolom form */
.form-group {
    display: flex;
    flex-direction: column;
    gap: 7px;
    margin-bottom: 16px;
}

.form-group label {
    font-size: 13px;
    font-weight: 600;
    color: #334155;
}

/* Input dan pilihan role */
.form-group input,
.form-group select {
    width: 100%;
    height: 42px;
    padding: 0 12px;
    border: 1px solid #CBD5E1;
    border-radius: 6px;
    background-color: #FFFFFF;
    color: #334155;
    font-size: 13px;
    outline: none;
}

.form-group input:focus,
.form-group select:focus {
    border-color: #2860ED;
    box-shadow: 0 0 0 3px rgba(40, 96, 237, 0.1);
}

/* Tombol di bagian bawah modal */
.modal-actions {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    margin-top: 22px;
}

.btn-batal,
.btn-simpan {
    padding: 10px 16px;
    border-radius: 6px;
    font-size: 13px;
    cursor: pointer;
}

.btn-batal {
    background-color: #FFFFFF;
    border: 1px solid #CBD5E1;
    color: #64748B;
}

.btn-simpan {
    background-color: #2860ED;
    border: 1px solid #2860ED;
    color: #FFFFFF;
    font-weight: 600;
}

.btn-batal:hover {
    background-color: #F8FAFC;
}

.btn-simpan:hover {
    background-color: #1D4ED8;
}

/* Penyesuaian modal di layar kecil */
@media (max-width: 550px) {
    .modal {
        max-width: 100%;
        padding: 20px;
    }
}


/* Lapisan latar belakang modal */
.modal-overlay {
    display: none;
    position: fixed;
    inset: 0;
    background-color: rgba(0, 0, 0, 0.25);
    justify-content: center;
    align-items: center;
    z-index: 1000;
    padding: 20px;
}

/* Modal ditampilkan ketika class active ditambahkan */
.modal-overlay.active {
    display: flex;
}

/* Kotak utama modal */
.modal {
    width: 100%;
    max-width: 480px;
    background-color: #ffffff;
    border-radius: 8px;
    padding: 20px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
}

/* Bagian judul dan tombol tutup modal */
.modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 18px;
}

/* Judul modal */
.modal-header h3 {
    font-size: 16px;
    color: #1e293b;
}

/* Tombol silang untuk menutup modal */
.modal-close {
    background: none;
    border: none;
    font-size: 22px;
    color: #64748b;
    cursor: pointer;
}

/* Jarak antar kolom formulir */
.form-group {
    display: flex;
    flex-direction: column;
    gap: 7px;
    margin-bottom: 14px;
}

/* Label input */
.form-group label {
    font-size: 12px;
    font-weight: 600;
    color: #334155;
}

/* Input dan dropdown */
.form-group input,
.form-group select {
    width: 100%;
    padding: 10px;
    border: 1px solid #e2e8f0;
    border-radius: 5px;
    font-size: 12px;
    color: #334155;
    outline: none;
    background-color: #ffffff;
}

/* Efek fokus pada input dan dropdown */
.form-group input:focus,
.form-group select:focus {
    border-color: #2860ed;
}

/* Posisi tombol Batal dan Simpan */
.modal-actions {
    display: flex;
    justify-content: flex-end;
    gap: 8px;
    margin-top: 20px;
}

/* Tampilan tombol Batal */
.btn-batal {
    background-color: #ffffff;
    color: #64748b;
    border: 1px solid #cbd5e1;
    padding: 9px 13px;
    border-radius: 5px;
    font-size: 12px;
    cursor: pointer;
}

/* Tampilan tombol Simpan */
.btn-simpan {
    background-color: #2860ed;
    color: #ffffff;
    border: none;
    padding: 9px 13px;
    border-radius: 5px;
    font-size: 12px;
    cursor: pointer;
}

/* Efek hover tombol */
.btn-batal:hover {
    background-color: #f8fafc;
}

.btn-simpan:hover {
    background-color: #1d4ed8;
}


    </style>
</head>
<body>

    <div class="dashboard-container">

        <!-- Sidebar navigasi admin -->
        <aside class="sidebar">

            <!-- Logo dan identitas aplikasi -->
            <div class="sidebar-header">
                <img src="{{ asset('images/logo-sipemal.svg') }}" alt="Logo SIPEMAL">

                <div class="brand-text">
                    <h2>SIPEMAL</h2>
                    <p>SISTEM PEMINJAMAN ALAT</p>
                </div>
            </div>

            <!-- Menu navigasi admin -->
            <nav class="sidebar-menu">
                <a href="{{ route('admin.dashboard') }}" class="menu-item">
                    <img src="{{ asset('images/logo-dashboard.svg') }}" alt="">
                    Dashboard
                </a>

                <a href="{{ route('admin.user') }}" class="menu-item">
                    <img src="{{ asset('images/logo-user.svg') }}" alt="">
                    User
                </a>

                <!-- Menu Alat aktif -->
                <a href="{{ route('admin.alat') }}" class="menu-item">
                <img src="{{ asset('images/logo-alat.svg') }}" alt="">
                 Alat
                </a>

                <a href="{{ route('admin.kategori') }}" class="menu-item active">
                <img src="{{ asset('images/logo-kategori.svg') }}" alt="">
                Kategori
               </a>

                <a href="{{ route('admin.peminjaman') }}" class="menu-item">
                 <img src="{{ asset('images/logo-peminjaman.svg') }}" alt="">
                 Peminjaman
                </a> 

                <a href="{{ route('admin.pengembalian') }}" class="menu-item">
                <img src="{{ asset('images/logo-panahkembali.svg') }}" alt="">
                Pengembalian
            </a>

                 <a href="{{ route('admin.log-aktivitas') }}" class="menu-item">
                <img src="{{ asset('images/logo-log.svg') }}" alt="">
                Log Aktivitas
            </a>
            </nav>

                  
<!-- Tombol logout -->
<div class="sidebar-footer">
    <form action="{{ route('logout') }}" method="POST">
        @csrf

        <button type="submit" class="logout">
            <img src="{{ asset('images/logo-logout.svg') }}" alt="">
            Logout
        </button>
    </form>
</div>

        </aside>

        <!-- Konten utama -->
        <main class="main-content">

            <!-- Navbar -->
            <header class="navbar">
    <h1>Kategori Alat</h1>

    <div class="navbar-right">
        @php
            // Mengambil data pengguna yang sedang login.
            $user = auth()->user();

            // Membuat inisial dari nama pengguna.
            $inisial = collect(explode(' ', trim($user->name ?? 'User')))
                ->filter()
                ->map(fn($kata) => strtoupper(substr($kata, 0, 1)))
                ->take(2)
                ->implode('');
        @endphp

        <div class="profile-info">
            <span>{{ $user->name ?? 'Pengguna' }}</span>
            <small>{{ ucfirst($user->role ?? 'Pengguna') }}</small>
        </div>

        <div class="profile-avatar">
            {{ $inisial }}
        </div>
    </div>
</header> 

            <!-- Isi halaman manajemen user -->
            
<!-- Isi halaman Manajemen Alat -->

<!-- Isi halaman Manajemen Kategori -->
<section class="content">


{{-- Notifikasi ketika operasi berhasil --}}
@if (session('success'))
    <div style="padding: 14px; margin-bottom: 20px; background: #DCFCE7; color: #166534; border-radius: 7px;">
        {{ session('success') }}
    </div>
@endif

{{-- Menampilkan pesan validasi --}}
@if ($errors->any())
    <div style="padding: 14px; margin-bottom: 20px; background: #FEE2E2; color: #991B1B; border-radius: 7px;">
        <ul style="padding-left: 20px; margin: 0;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif


    <!-- Judul halaman dan tombol tambah kategori -->
    <div class="page-header">
        <p>Klasifikasi alat inventaris</p>

        <button type="button" class="btn-tambah" id="btnTambahKategori">
            + Tambah Kategori
        </button>
    </div>

    <!-- Tabel data kategori -->
    <div class="table-container">
        <table class="user-table">

            <!-- Judul kolom tabel -->
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Kategori</th>
                    <th>Keterangan</th>
                    <th>Aksi</th>
                </tr>
            </thead>


           
{{-- Menampilkan data kategori dari database --}}
<tbody>
    @forelse ($kategoris as $kategori)
        <tr>
            {{-- ID kategori database --}}
            <td>{{ $kategori->id }}</td>

            {{-- Nama kategori --}}
            <td>{{ $kategori->nama_kategori }}</td>

            {{-- Deskripsi kategori --}}
            <td>{{ $kategori->deskripsi ?? '-' }}</td>

            {{-- Tombol aksi --}}
            <td>
                <div class="action-buttons">
                    <button type="button" class="btn-edit">
                        Edit
                    </button>

                    <button type="button" class="btn-hapus">
                        Hapus
                    </button>
                </div>
            </td>
        </tr>
    @empty
        {{-- Pesan jika belum ada kategori --}}
        <tr>
            <td colspan="4" style="text-align: center;">
                Belum ada data kategori.
            </td>
        </tr>
    @endforelse
</tbody>


        </table>
    </div>

</section>


        </main>

    </div>



    <!-- Modal tambah user -->
    <div class="modal-overlay" id="modalTambah">

        <div class="modal">

            <!-- Judul modal -->
            <div class="modal-header">
                <h2>Tambah User Baru</h2>
                <button type="button" class="btn-tutup" id="btnTutup">&times;</button>
            </div>

            <!-- Form tambah user -->
            <form id="formUser">

                <div class="form-group">
                    <label for="nama">Nama Lengkap</label>
                    <input
                        type="text"
                        id="nama"
                        placeholder="Masukkan nama lengkap..."
                    >
                </div>

                <div class="form-group">
                    <label for="username">Username</label>
                    <input
                        type="text"
                        id="username"
                        placeholder="Masukkan username..."
                    >
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input
                        type="password"
                        id="password"
                        placeholder="Masukkan password..."
                    >
                </div>

                <div class="form-group">
                    <label for="role">Role</label>
                    <select id="role">
                        <option value="Siswa">Siswa</option>
                        <option value="Petugas">Petugas</option>
                        <option value="Admin">Admin</option>
                    </select>
                </div>

                <!-- Tombol modal -->
                <div class="modal-actions">
                    <button type="button" class="btn-batal" id="btnBatal">
                        Batal
                    </button>

                    <button type="submit" class="btn-simpan">
                        Simpan User
                    </button>
                </div>

            </form>

        </div>

    </div>

    
<!-- Modal untuk mengedit data alat -->
<div class="modal-overlay" id="modalEditAlat">

    <div class="modal">

        <!-- Judul dan tombol tutup modal -->
        <div class="modal-header">
            <h3>Edit Data Alat</h3>

            <button type="button" class="modal-close" id="btnTutupEditAlat">
                &times;
            </button>
        </div>

        <!-- Form edit data alat -->
        <form id="formEditAlat">

            <!-- Menyimpan ID alat yang sedang diedit -->
            <input type="hidden" id="editIdAlat">

            <!-- Input nama alat -->
            <div class="form-group">
                <label for="editNamaAlat">Nama Alat</label>
                <input
                    type="text"
                    id="editNamaAlat"
                    name="nama"
                    placeholder="Masukkan nama alat"
                    required
                >
            </div>

            <!-- Pilihan kategori alat -->
            <div class="form-group">
                <label for="editKategoriAlat">Kategori</label>
                <select id="editKategoriAlat" name="kategori" required>
                    <option value="">Pilih kategori</option>
                    <option value="Elektronik">Elektronik</option>
                    <option value="Fotografi">Fotografi</option>
                    <option value="Olahraga">Olahraga</option>
                    <option value="Lainnya">Lainnya</option>
                </select>
            </div>

            <!-- Input jumlah alat -->
            <div class="form-group">
                <label for="editJumlahAlat">Jumlah (Qty)</label>
                <input
                    type="number"
                    id="editJumlahAlat"
                    name="jumlah"
                    min="1"
                    placeholder="Masukkan jumlah alat"
                    required
                >
            </div>

            <!-- Pilihan kondisi alat -->
            <div class="form-group">
                <label for="editKondisiAlat">Kondisi</label>
                <select id="editKondisiAlat" name="kondisi" required>
                    <option value="">Pilih kondisi</option>
                    <option value="Baik">Baik</option>
                    <option value="Rusak Ringan">Rusak Ringan</option>
                    <option value="Rusak Berat">Rusak Berat</option>
                </select>
            </div>

            <!-- Tombol aksi modal -->
            <div class="modal-actions">
                <button
                    type="button"
                    class="btn-batal"
                    id="btnBatalEditAlat"
                >
                    Batal
                </button>

                <button type="submit" class="btn-simpan">
                    Simpan Perubahan
                </button>
            </div>

        </form>
    </div>
</div>


<!-- Modal Tambah Kategori -->
<div class="modal-overlay" id="modalTambahKategori">
    <div class="modal">

        <!-- Header modal -->
        <div class="modal-header">
            <h3>Tambah Kategori Baru</h3>
            <button type="button" class="modal-close" id="btnTutupKategori">
                &times;
            </button>
        </div>

        <!-- Form Tambah Kategori -->
         
{{-- Form untuk menyimpan kategori baru ke database --}}
<form
    id="formKategori"
    action="{{ route('admin.kategori.store') }}"
    method="POST"
>
    @csrf

    <!-- Input nama kategori -->
    <div class="form-group">
        <label for="namaKategori">Nama Kategori</label>
        <input
            type="text"
            id="namaKategori"
            name="nama_kategori"
            placeholder="Masukkan nama kategori baru..."
            required
        >
    </div>

    <!-- Input keterangan kategori -->
    <div class="form-group">
        <label for="keteranganKategori">Keterangan</label>
        <input
            type="text"
            id="keteranganKategori"
            name="deskripsi"
            placeholder="Masukkan keterangan singkat..."
        >
    </div>

    <!-- Tombol aksi -->
    <div class="modal-actions">
        <button
            type="button"
            class="btn-batal"
            id="btnBatalKategori"
        >
            Batal
        </button>

        <button type="submit" class="btn-simpan">
            Simpan Kategori
        </button>
    </div>
</form>

    </div>
</div>


<!-- Modal Edit Kategori -->
<div class="modal-overlay" id="modalEditKategori">
    <div class="modal">

        <!-- Header modal -->
        <div class="modal-header">
            <h3>Edit Kategori</h3>
            <button type="button" class="modal-close" id="btnTutupEditKategori">
                &times;
            </button>
        </div>

        <!-- Form Edit Kategori -->
        
<!-- Form Edit Kategori yang terhubung ke database -->
<form id="formEditKategori" method="POST">
    @csrf
    @method('PUT')

    <!-- Menyimpan ID kategori yang sedang diedit -->
    <input type="hidden" id="editIdKategori">

    <!-- Input nama kategori -->
    <div class="form-group">
        <label for="editNamaKategori">Nama Kategori</label>
        <input
            type="text"
            id="editNamaKategori"
            name="nama_kategori"
            placeholder="Masukkan nama kategori"
            required
        >
    </div>

    <!-- Input keterangan kategori -->
    <div class="form-group">
        <label for="editKeteranganKategori">Keterangan</label>
        <input
            type="text"
            id="editKeteranganKategori"
            name="deskripsi"
            placeholder="Masukkan keterangan kategori"
        >
    </div>

    <!-- Tombol aksi -->
    <div class="modal-actions">
        <button type="button" class="btn-batal" id="btnBatalEditKategori">
            Batal
        </button>

        <button type="submit" class="btn-simpan">
            Simpan Perubahan
        </button>
    </div>
</form>

    </div>
</div>



    <script>
   // TAMBAH 
// Mengambil elemen modal Tambah Kategori.
const modalTambahKategori = document.getElementById('modalTambahKategori');

// Mengambil tombol-tombol pada halaman Kategori.
const btnTambahKategori = document.getElementById('btnTambahKategori');
const btnTutupKategori = document.getElementById('btnTutupKategori');
const btnBatalKategori = document.getElementById('btnBatalKategori');

// Membuka modal saat tombol Tambah Kategori diklik.
btnTambahKategori.addEventListener('click', function () {
    modalTambahKategori.classList.add('active');
});

// Menutup modal melalui tombol silang.
btnTutupKategori.addEventListener('click', function () {
    modalTambahKategori.classList.remove('active');
});

// Menutup modal melalui tombol Batal.
btnBatalKategori.addEventListener('click', function () {
    modalTambahKategori.classList.remove('active');
});

// Menutup modal saat area luar kotak diklik.
modalTambahKategori.addEventListener('click', function (event) {
    if (event.target === modalTambahKategori) {
        modalTambahKategori.classList.remove('active');
    }
});

// EDIT
// Mengambil elemen modal Edit Kategori.
const modalEditKategori = document.getElementById('modalEditKategori');

// Mengambil tombol untuk menutup modal Edit Kategori.
const btnTutupEditKategori = document.getElementById('btnTutupEditKategori');
const btnBatalEditKategori = document.getElementById('btnBatalEditKategori');

// Mengambil input pada form Edit Kategori.
const editIdKategori = document.getElementById('editIdKategori');
const editNamaKategori = document.getElementById('editNamaKategori');
const editKeteranganKategori = document.getElementById('editKeteranganKategori');

// Fungsi untuk menutup modal Edit Kategori.
function tutupModalEditKategori() {
    modalEditKategori.classList.remove('active');
}

// Menutup modal melalui tombol X dan Batal.
btnTutupEditKategori.addEventListener('click', tutupModalEditKategori);
btnBatalEditKategori.addEventListener('click', tutupModalEditKategori);

// Menangani klik tombol Edit pada tabel Kategori.
document.querySelector('.user-table tbody').addEventListener('click', function(event) {
    const tombolEdit = event.target.closest('.btn-edit');

    // Berhenti jika yang diklik bukan tombol Edit.
    if (!tombolEdit) return;

    // Mengambil baris kategori yang dipilih.
    const baris = tombolEdit.closest('tr');
    const kolom = baris.querySelectorAll('td');

    // Memasukkan data tabel ke dalam form Edit.
    editIdKategori.value = kolom[0].textContent.trim();
    editNamaKategori.value = kolom[1].textContent.trim();
    editKeteranganKategori.value = kolom[2].textContent.trim();

    // Membuka modal Edit Kategori.
    modalEditKategori.classList.add('active');
});



// HAPUS

 // Menangani klik tombol Edit pada tabel Kategori.
document.querySelector('.user-table tbody').addEventListener('click', function(event) {
    const tombolEdit = event.target.closest('.btn-edit');

    // Berhenti jika yang diklik bukan tombol Edit.
    if (!tombolEdit) return;

    // Mengambil baris kategori yang dipilih.
    const baris = tombolEdit.closest('tr');
    const kolom = baris.querySelectorAll('td');

    // Mengambil ID kategori dari kolom pertama.
    const idKategori = kolom[0].textContent.trim();

    // Mengisi form dengan data kategori yang dipilih.
    editIdKategori.value = idKategori;
    editNamaKategori.value = kolom[1].textContent.trim();

    // Mengubah tanda "-" menjadi kosong jika tidak ada deskripsi.
    editKeteranganKategori.value =
        kolom[2].textContent.trim() === '-'
            ? ''
            : kolom[2].textContent.trim();

    // Mengatur URL tujuan berdasarkan ID kategori.
    document.getElementById('formEditKategori').action =
        `/admin/kategori/${idKategori}`;

    // Membuka modal Edit Kategori.
    modalEditKategori.classList.add('active');
});


// HAPUS KATEGORI
// Menangani klik tombol Hapus pada tabel.
document.querySelector('.user-table tbody').addEventListener('click', function(event) {
    const tombolHapus = event.target.closest('.btn-hapus');

    // Berhenti jika bukan tombol Hapus yang diklik.
    if (!tombolHapus) return;

    // Mengambil ID kategori dari baris tabel.
    const baris = tombolHapus.closest('tr');
    const kolom = baris.querySelectorAll('td');
    const idKategori = kolom[0].textContent.trim();

    // Meminta konfirmasi sebelum menghapus.
    if (!confirm('Apakah Anda yakin ingin menghapus kategori ini?')) {
        return;
    }

    // Membuat form untuk mengirim permintaan DELETE ke Laravel.
    const formHapus = document.createElement('form');
    formHapus.method = 'POST';
    formHapus.action = `/admin/kategori/${idKategori}`;

    const token = document.querySelector('meta[name="csrf-token"]');

    // Menambahkan token keamanan CSRF.
    const inputToken = document.createElement('input');
    inputToken.type = 'hidden';
    inputToken.name = '_token';
    inputToken.value = token ? token.content : '';

    // Mengubah metode POST menjadi DELETE.
    const inputMethod = document.createElement('input');
    inputMethod.type = 'hidden';
    inputMethod.name = '_method';
    inputMethod.value = 'DELETE';

    formHapus.append(inputToken, inputMethod);
    document.body.appendChild(formHapus);
    formHapus.submit();
});



</script>

</body>
</html>


