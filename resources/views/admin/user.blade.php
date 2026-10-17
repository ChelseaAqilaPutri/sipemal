
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen User - SIPEMAL</title>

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



/* Membungkus input password dan ikon mata */
.password-wrapper {
    position: relative;
    width: 100%;
}

/* Menyamakan ukuran input password dengan input lainnya */
.password-wrapper input {
    display: block;
    width: 100%;
    height: 42px;
    padding: 0 42px 0 12px;
    border: 1px solid #CBD5E1;
    border-radius: 6px;
    background-color: #FFFFFF;
    color: #334155;
    font-size: 13px;
    outline: none;
}

/* Efek saat input password dipilih */
.password-wrapper input:focus {
    border-color: #2860ED;
    box-shadow: 0 0 0 3px rgba(40, 96, 237, 0.1);
}

/* Memposisikan tombol mata di dalam input */
.password-wrapper .toggle-password {
    position: absolute;
    top: 50%;
    right: 12px;
    transform: translateY(-50%);
    display: flex;
    align-items: center;
    justify-content: center;
    width: 24px;
    height: 24px;
    padding: 0;
    border: none;
    background: transparent;
    cursor: pointer;
}

/* Mengatur ukuran ikon mata */
.password-wrapper .toggle-password img {
    display: block;
    width: 20px;
    height: 20px;
    object-fit: contain;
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

                <a href="{{ route('admin.user') }}" class="menu-item active">
                    <img src="{{ asset('images/logo-user.svg') }}" alt="">
                    User
                </a>

                
             <a href="{{ route('admin.alat') }}" class="menu-item">
              <img src="{{ asset('images/logo-alat.svg') }}" alt="">
              Alat
             </a>

                <a href="{{ route('admin.kategori') }}" class="menu-item">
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
    <h1>Daftar User</h1>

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
            <section class="content">

             
{{-- Menampilkan pesan jika user berhasil ditambahkan --}}
@if (session('success'))
    <div style="padding: 12px; margin-bottom: 16px; background: #dcfce7; color: #166534; border-radius: 6px;">
        {{ session('success') }}
    </div>
@endif

{{-- Menampilkan pesan kesalahan saat penghapusan tidak diizinkan --}}
@if (session('error'))
    <div style="padding: 12px; margin-bottom: 16px; background: #fee2e2; color: #991b1b; border-radius: 6px;">
        {{ session('error') }}
    </div>
@endif

{{-- Menampilkan pesan kesalahan validasi form --}}
@if ($errors->any())
    <div style="padding: 12px; margin-bottom: 16px; background: #fee2e2; color: #991b1b; border-radius: 6px;">
        <ul style="padding-left: 20px; margin: 0;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif


                <!-- Bagian judul dan tombol tambah -->
                <div class="page-header">
                    <p>Daftar semua pengguna dalam sistem</p>

                    <button type="button" class="btn-tambah" id="btnTambah">
                        + Tambah User
                    </button>
                </div>

                <!-- Tabel data user -->
                <div class="table-container">
                    <table class="user-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nama Lengkap</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        
<tbody>
    {{-- Mengulang seluruh data pengguna dari database --}}
    @forelse ($users as $user)
        <tr>
            {{-- Menampilkan ID pengguna dari database --}}
            <td>{{ $user->id }}</td>

            {{-- Menampilkan nama lengkap pengguna --}}
            <td>{{ $user->name }}</td>

            {{-- Menampilkan email pengguna sebagai identitas akun --}}
            <td>{{ $user->email }}</td>

            {{-- Menampilkan role pengguna --}}
            <td>{{ ucfirst($user->role) }}</td>

            {{-- Tombol aksi akan kita hubungkan ke database pada langkah berikutnya --}}
            <td>
                <div class="action-buttons">
                    <button
                        type="button"
                        class="btn-edit"
                        data-id="{{ $user->id }}"
                    >
                        Edit
                    </button>

                    
{{-- Form untuk menghapus user melalui Laravel --}}
<form
    action="{{ route('admin.user.destroy', $user->id) }}"
    method="POST"
    style="display: inline;"
    onsubmit="return confirm('Apakah kamu yakin ingin menghapus user ini?');"
>
    @csrf

    {{-- Mengubah metode POST menjadi DELETE --}}
    @method('DELETE')

    <button type="submit" class="btn-hapus">
        Hapus
    </button>
</form>

                </div>
            </td>
        </tr>
    @empty
        {{-- Pesan jika belum ada pengguna di database --}}
        <tr>
            <td colspan="5" style="text-align: center; padding: 20px;">
                Belum ada data pengguna.
            </td>
        </tr>
    @endforelse
</tbody>

                    </table>
                </div>

            </section>

            
<!-- Modal untuk mengedit data pengguna -->
<div class="modal-overlay" id="modalEditUser">

    <div class="modal">

        <!-- Judul dan tombol tutup modal -->
        <div class="modal-header">
            <h3>Edit Data User</h3>

            <button type="button" class="modal-close" id="btnTutupEdit">
                &times;
            </button>
        </div>

        <!-- Form edit pengguna -->
        {{-- Form untuk memperbarui data user di database --}}
        <form id="formEditUser" method="POST">
         @csrf
         @method('PUT')

            <!-- Menyimpan ID pengguna yang sedang diedit -->
            <input type="hidden" id="editIdUser">

            <!-- Input nama lengkap -->
            <div class="form-group">
                <label for="editNama">Nama Lengkap</label>
                <input
                    type="text"
                    id="editNama"
                    name="name"
                    placeholder="Masukkan nama lengkap"
                    required
                >
            </div>

            <!-- Input username -->
            <div class="form-group">
                <label for="editUsername">Username</label>
                <input
                    type="email"
                    id="editUsername"
                    name="email"
                    placeholder="Masukkan email"
                    required
                >
            </div>

            <!-- Pilihan role pengguna -->
           
<!-- Pilihan role pengguna sesuai nilai di database -->
<div class="form-group">
    <label for="editRole">Role</label>

    <select id="editRole" name="role" required>
        <option value="">Pilih role</option>
        <option value="peminjam">Peminjam</option>
        <option value="admin">Admin</option>
        <option value="petugas">Petugas</option>
    </select>
</div>


            <!-- Tombol aksi modal -->
            <div class="modal-actions">
                <button
                    type="button"
                    class="btn-batal"
                    id="btnBatalEdit"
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
            {{-- Form untuk mengirim data user baru ke Laravel --}}
            <form id="formUser" action="{{ route('admin.user.store') }}" method="POST">
             @csrf

                <div class="form-group">
                    <label for="nama">Nama Lengkap</label>
                    <input
                    type="text"
                    id="nama"
                    name="name"
                    placeholder="Masukkan nama lengkap..."
                    required
                    >
                </div>

                <div class="form-group">
                    <label for="username">Username</label>
                    {{-- Email digunakan sebagai identitas akun untuk login --}}
                   <input
                     type="email"
                     id="editUsername"
                     name="email"
                     placeholder="Masukkan email..."
                     required
                    >
                </div>

                
<!-- Input password dengan tombol tampil/sembunyikan -->
<div class="form-group">
    <label for="password-user">Password</label>

    <div class="password-wrapper">
        <input
            type="password"
            name="password"
            id="password-user"
            placeholder="Masukkan password..."
            required
        >

        <button
            type="button"
            class="toggle-password"
            onclick="togglePasswordUser()"
            aria-label="Tampilkan password"
        >
            <img
                src="{{ asset('images/logo-eye.svg') }}"
                alt=""
                id="icon-password-user"
            >
        </button>
    </div>
</div>



                <div class="form-group">
                    <label for="role">Role</label>
                   {{-- Pilihan role yang tersedia di sistem SIPEMAL --}}
                   <select id="role" name="role" required>
                    <option value="peminjam">Peminjam</option>
                    <option value="petugas">Petugas</option>
                    <option value="admin">Admin</option>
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

    <script>
        
// ========================================
// 1. TAMBAH USER
// ========================================

// Mengambil elemen modal dan tombol
const modalTambah = document.getElementById('modalTambah');
const btnTambah = document.getElementById('btnTambah');
const btnTutup = document.getElementById('btnTutup');
const btnBatal = document.getElementById('btnBatal');
const formUser = document.getElementById('formUser');

// Mengambil input form
const namaInput = document.getElementById('nama');
const usernameInput = document.getElementById('username');
const passwordInput = document.getElementById('password');
const roleInput = document.getElementById('role');

// Mengambil isi tabel pengguna
const tbody = document.querySelector('.user-table tbody');

// Membuka modal tambah
btnTambah.addEventListener('click', function () {
    modalTambah.classList.add('active');
});

// Menutup modal tambah
function tutupModalTambah() {
    modalTambah.classList.remove('active');
}

btnTutup.addEventListener('click', tutupModalTambah);
btnBatal.addEventListener('click', tutupModalTambah);



// Mengatur tampil/sembunyikan password pada modal User Admin.
function togglePasswordUser() {
    const password = document.getElementById('password-user');
    const icon = document.getElementById('icon-password-user');

    if (!password || !icon) return;

    if (password.type === 'password') {
        password.type = 'text';
        icon.src = "{{ asset('images/logo-eye-off.svg') }}";
    } else {
        password.type = 'password';
        icon.src = "{{ asset('images/logo-eye.svg') }}";
    }
}





// ========================================
// 2. EDIT USER
// ========================================

// Mengambil elemen modal edit
const modalEditUser = document.getElementById('modalEditUser');
const formEditUser = document.getElementById('formEditUser');

// Mengambil tombol tutup dan batal
const btnTutupEdit = document.getElementById('btnTutupEdit');
const btnBatalEdit = document.getElementById('btnBatalEdit');

// Mengambil input form edit
const editIdUser = document.getElementById('editIdUser');
const editNama = document.getElementById('editNama');
const editUsername = document.getElementById('editUsername');
const editRole = document.getElementById('editRole');

// Menutup modal edit
function tutupModalEdit() {
    modalEditUser.classList.remove('active');
}

btnTutupEdit.addEventListener('click', tutupModalEdit);
btnBatalEdit.addEventListener('click', tutupModalEdit);

// Membuka modal edit menggunakan event delegation
tbody.addEventListener('click', function (event) {
    if (event.target.classList.contains('btn-edit')) {
        // Mengambil baris yang dipilih
        const baris = event.target.closest('tr');

        // Mengambil data dari tabel
        const id = baris.cells[0].textContent.trim();
        const nama = baris.cells[1].textContent.trim();
        const username = baris.cells[2].textContent.trim();
        const role = baris.cells[3].textContent.trim();

// Mengisi form edit dengan data dari baris tabel
editIdUser.value = id;
editNama.value = nama;
editUsername.value = username;

// Menyamakan format role database dengan value pilihan dropdown
editRole.value = role.toLowerCase();

// Mengatur alamat tujuan form sesuai ID user yang dipilih
formEditUser.action = `/admin/user/${id}`;


        // Menampilkan modal edit
        modalEditUser.classList.add('active');
    }
});

// Menutup modal edit jika area luar diklik
modalEditUser.addEventListener('click', function (event) {
    if (event.target === modalEditUser) {
        tutupModalEdit();
    }
});

</script>

</body>
</html>

