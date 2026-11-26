
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Alat - SIPEMAL</title>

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
    color: #64748B;
}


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


/* Label kondisi alat */
.kondisi {
    display: inline-block;
    padding: 4px 10px;
    border-radius: 5px;
    font-size: 11px;
    font-weight: 500;
}

/* Baik: hijau */
.kondisi.baik {
    background-color: #D1FAE5;
    color: #047857;
}

/* Cukup Baik: biru */
.kondisi.cukup {
    background-color: #DBEAFE;
    color: #1D4ED8;
}

/* Rusak Ringan: kuning */
.kondisi.rusak-ringan {
    background-color: #FEF3C7;
    color: #B45309;
}

/* Rusak Berat: merah */
.kondisi.rusak-berat {
    background-color: #FEE2E2;
    color: #B91C1C;
}

/* Thumbnail gambar alat pada tabel */
.gambar-alat {
    width: 65px;
    height: 55px;
    object-fit: cover;
    border-radius: 6px;
    border: 1px solid #E2E8F0;
}

/* Tampilan jika alat belum memiliki gambar */
.gambar-kosong {
    width: 65px;
    height: 55px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #F1F5F9;
    color: #94A3B8;
    border-radius: 6px;
    font-size: 11px;
}

/* Preview gambar pada form */
.preview-gambar {
    width: 100px;
    height: 85px;
    object-fit: cover;
    border-radius: 7px;
    border: 1px solid #E2E8F0;
    margin-top: 8px;
}


/* Tombol preview gambar alat */
.preview-trigger {
    border: none;
    background: transparent;
    padding: 0;
    cursor: pointer;
}

.gambar-alat {
    width: 75px;
    height: 65px;
    object-fit: cover;
    border-radius: 6px;
    transition: transform 0.2s ease;
}

.preview-trigger:hover .gambar-alat {
    transform: scale(1.08);
}

/* Popup preview gambar */
.lightbox {
    display: none;
    position: fixed;
    inset: 0;
    z-index: 9999;
    background: rgba(0, 0, 0, 0.85);
    align-items: center;
    justify-content: center;
    padding: 25px;
}

.lightbox.aktif {
    display: flex;
}

.lightbox img {
    max-width: 90%;
    max-height: 85vh;
    object-fit: contain;
    border-radius: 8px;
}

.lightbox-tutup {
    position: absolute;
    top: 20px;
    right: 30px;
    background: transparent;
    border: none;
    color: white;
    font-size: 36px;
    cursor: pointer;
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
                <a href="{{ route('admin.alat') }}" class="menu-item active">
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
    <h1>Daftar Alat</h1>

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
<section class="content">
    {{-- Menampilkan pesan setelah data berhasil disimpan --}}
@if (session('success'))
    <div style="padding: 14px; margin-bottom: 20px; background: #DCFCE7; color: #166534; border-radius: 7px;">
        {{ session('success') }}
    </div>
@endif

{{-- Menampilkan pesan validasi jika input tidak sesuai --}}
@if ($errors->any())
    <div style="padding: 14px; margin-bottom: 20px; background: #FEE2E2; color: #991B1B; border-radius: 7px;">
        <ul style="padding-left: 20px;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

    <!-- Judul halaman dan tombol tambah alat -->
    <div class="page-header">
        <p>Daftar semua inventaris alat sekolah</p>

        <button type="button" class="btn-tambah" id="btnTambahAlat">
            + Tambah Alat
        </button>
    </div>

    <!-- Tabel data inventaris alat -->
    <div class="table-container">
        <table class="user-table">

            <!-- Judul kolom tabel -->
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Gambar</th>
                    <th>Nama Alat</th>
                    <th>Kategori</th>
                    <th>Jumlah</th>
                    <th>Kondisi</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <!-- Data alat sementara -->
            
{{-- Menampilkan data alat dari database --}}
<tbody>
    @forelse ($alats as $alat)
        <tr>
            {{-- Kode alat --}}
<td>{{ $alat->kode_alat }}</td>

{{-- Gambar alat yang bisa diklik untuk preview --}}
<td>
    @if ($alat->gambar)
        <button
            type="button"
            class="preview-trigger"
            onclick="bukaPreview('{{ asset('storage/' . $alat->gambar) }}')"
            title="Lihat gambar alat"
        >
            <img
                src="{{ asset('storage/' . $alat->gambar) }}"
                alt="{{ $alat->nama_alat }}"
                class="gambar-alat"
            >
        </button>
    @else
        <span style="color: #94A3B8; font-size: 12px;">
            Belum ada
        </span>
    @endif
</td>

{{-- Nama alat --}}
<td>{{ $alat->nama_alat }}</td>

            {{-- Nama kategori dari relasi kategori --}}
            <td>{{ $alat->kategori->nama_kategori ?? '-' }}</td>

            {{-- Jumlah stok alat --}}
            <td>{{ $alat->jumlah }} Unit</td>

           
{{-- Menampilkan kondisi alat dengan warna berbeda --}}
<td>
    @if (strtolower($alat->kondisi) === 'baik')
        <span class="kondisi baik">{{ $alat->kondisi }}</span>
    @elseif (strtolower($alat->kondisi) === 'cukup baik')
        <span class="kondisi cukup">{{ $alat->kondisi }}</span>
    @elseif (strtolower($alat->kondisi) === 'rusak ringan')
        <span class="kondisi rusak-ringan">{{ $alat->kondisi }}</span>
    @elseif (strtolower($alat->kondisi) === 'rusak berat')
        <span class="kondisi rusak-berat">{{ $alat->kondisi }}</span>
    @else
        <span class="kondisi">{{ $alat->kondisi }}</span>
    @endif
</td>


            {{-- Tombol aksi, akan kita hubungkan nanti --}}
            <td>
                <div class="action-buttons">
                    {{-- Tombol Edit membawa ID alat dan ID kategori dari database --}}
                  <button
                   type="button"
                   class="btn-edit"
                   data-id="{{ $alat->id }}"
                   data-kategori-id="{{ $alat->kategori_id }}"
                   data-gambar="{{ $alat->gambar ? asset('storage/' . $alat->gambar) : '' }}"
                >
                   Edit
                </button>

                    
{{-- Form untuk menghapus alat dari database --}}
<form
    action="{{ route('admin.alat.destroy', $alat->id) }}"
    method="POST"
    style="display: inline;"
    onsubmit="return confirm('Apakah kamu yakin ingin menghapus alat ini?');"
>
    @csrf
    @method('DELETE')

    <button type="submit" class="btn-hapus">
        Hapus
    </button>
</form>

                </div>
            </td>
        </tr>
    @empty
        {{-- Ditampilkan jika belum ada data alat --}}
        <tr>
            <td colspan="7" style="text-align: center; padding: 24px;">
                Belum ada data alat.
            </td>
        </tr>
    @endforelse
</tbody>


        </table>
    </div>

    
<!-- Modal untuk menambahkan data alat -->
<div class="modal-overlay" id="modalTambahAlat">

    <div class="modal">

        <!-- Header modal -->
        <div class="modal-header">
            <h3>Tambah Data Alat</h3>

            <!-- Tombol untuk menutup modal -->
            <button type="button" class="modal-close" id="btnTutupAlat">
                &times;
            </button>
        </div>

        <!-- Form input data alat -->
       {{-- Form untuk menyimpan data alat baru ke database --}}
         <form
    id="formAlat"
    action="{{ route('admin.alat.store') }}"
    method="POST"
    enctype="multipart/form-data"
>

{{-- Upload gambar alat --}}
<div class="form-group">
    <label for="gambarAlat">Gambar Alat</label>

    <input
        type="file"
        id="gambarAlat"
        name="gambar"
        accept="image/jpeg,image/png,image/webp"
    >

    <small style="color: #64748B;">
        Format JPG, PNG, atau WEBP. Maksimal 2 MB.
    </small>

    <img
        id="previewGambarAlat"
        class="preview-gambar"
        style="display: none;"
        alt="Preview gambar alat"
    >
</div>

       @csrf

            <!-- Input nama alat -->
            
            <div class="form-group">
             <label for="namaAlat">Nama Alat</label>
                <input
                 type="text"
                 id="namaAlat"
                 name="nama_alat"
                 placeholder="Masukkan nama alat"
                 required
                >
           </div>

            <!-- Pilihan kategori alat -->
            {{-- Pilihan kategori diambil dari database --}}
            <div class="form-group">
            <label for="kategoriAlat">Kategori</label>

             <select id="kategoriAlat" name="kategori_id" required>
             <option value="">Pilih kategori</option>

              @foreach ($kategoris as $kategori)
             <option value="{{ $kategori->id }}">
                {{ $kategori->nama_kategori }}
             </option>
                @endforeach
              </select>
            </div>

            <!-- Input jumlah stok alat -->
             <div class="form-group">
               <label for="jumlahAlat">Jumlah (Qty)</label>
               <input
               type="number"
               id="jumlahAlat"
               name="jumlah"
               placeholder="Masukkan jumlah alat"
               min="0"
               required
              >
           </div>


           <!-- Pilihan kondisi alat -->
<div class="form-group">
    <label for="kondisiAlat">Kondisi</label>

    <select id="kondisiAlat" name="kondisi" required>
        <option value="">Pilih kondisi</option>
        <option value="Baik">Baik</option>
        <option value="Cukup Baik">Cukup Baik</option>
        <option value="Rusak Ringan">Rusak Ringan</option>
        <option value="Rusak Berat">Rusak Berat</option>
    </select>
</div>

            <!-- Tombol aksi form -->
            <div class="modal-actions">
                <button type="button" class="btn-batal" id="btnBatalAlat">
                    Batal
                </button>

                <button type="submit" class="btn-simpan">
                    Simpan
                </button>
            </div>

        </form>
    </div>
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
         {{-- Form untuk memperbarui data alat --}}
        <form
    id="formEditAlat"
    method="POST"
    enctype="multipart/form-data"
>

{{-- Menampilkan gambar lama dan pilihan gambar baru --}}
<div class="form-group">
    <label for="editGambarAlat">Gambar Alat</label>

    <img
        id="previewEditGambar"
        class="preview-gambar"
        style="display: none;"
        alt="Gambar alat saat ini"
    >

    <input
        type="file"
        id="editGambarAlat"
        name="gambar"
        accept="image/jpeg,image/png,image/webp"
    >

    <small style="color: #64748B;">
        Kosongkan jika tidak ingin mengganti gambar.
        Maksimal 2 MB.
    </small>
</div>

        @csrf
        @method('PUT')


            <!-- Menyimpan ID alat yang sedang diedit -->
            <input type="hidden" id="editIdAlat">

            <!-- Input nama alat -->
            <div class="form-group">
                <label for="editNamaAlat">Nama Alat</label>
                <input
                    type="text"
                    id="editNamaAlat"
                    name="nama_alat"
                    placeholder="Masukkan nama alat"
                    required
                >
            </div>

            <!-- Pilihan kategori alat -->
            <div class="form-group">
                <label for="editKategoriAlat">Kategori</label>
                <select id="editKategoriAlat" name="kategori_id" required>
                 <option value="">Pilih kategori</option>

               @foreach ($kategoris as $kategori)
                <option value="{{ $kategori->id }}">
               {{ $kategori->nama_kategori }}
                </option>
               @endforeach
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
                <option value="Cukup Baik">Cukup Baik</option>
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


    <script>
   
// ========================================
// 1. TAMBAH ALAT
// ========================================

// Mengambil elemen modal dan tombol
const btnTambahAlat = document.getElementById('btnTambahAlat');
const modalTambahAlat = document.getElementById('modalTambahAlat');
const btnTutupAlat = document.getElementById('btnTutupAlat');
const btnBatalAlat = document.getElementById('btnBatalAlat');
const formAlat = document.getElementById('formAlat');

// Mengambil tabel alat
const tbodyAlat = document.querySelector('.user-table tbody');

// Membuka modal Tambah Alat
btnTambahAlat.addEventListener('click', function () {
    modalTambahAlat.classList.add('active');
});

// Menutup modal Tambah Alat
function tutupModalTambahAlat() {
    modalTambahAlat.classList.remove('active');
}

btnTutupAlat.addEventListener('click', tutupModalTambahAlat);
btnBatalAlat.addEventListener('click', tutupModalTambahAlat);

// Menutup modal jika area luar diklik
modalTambahAlat.addEventListener('click', function (event) {
    if (event.target === modalTambahAlat) {
        tutupModalTambahAlat();
    }
});




// ========================================
// 2. EDIT ALAT
// ========================================

// Mengambil elemen modal Edit Alat
const modalEditAlat = document.getElementById('modalEditAlat');
const formEditAlat = document.getElementById('formEditAlat');

// Mengambil tombol modal Edit
const btnTutupEditAlat = document.getElementById('btnTutupEditAlat');
const btnBatalEditAlat = document.getElementById('btnBatalEditAlat');

// Mengambil input form Edit
const editIdAlat = document.getElementById('editIdAlat');
const editNamaAlat = document.getElementById('editNamaAlat');
const editKategoriAlat = document.getElementById('editKategoriAlat');
const editJumlahAlat = document.getElementById('editJumlahAlat');
const editKondisiAlat = document.getElementById('editKondisiAlat');

// Mengambil input gambar dan preview gambar Edit.
const editGambarAlat = document.getElementById('editGambarAlat');
const previewEditGambar = document.getElementById('previewEditGambar');

// Menutup modal Edit Alat
function tutupModalEditAlat() {
    modalEditAlat.classList.remove('active');
}

btnTutupEditAlat.addEventListener('click', tutupModalEditAlat);
btnBatalEditAlat.addEventListener('click', tutupModalEditAlat);


 // Menangani tombol Edit pada tabel alat
tbodyAlat.addEventListener('click', function (event) {
    // Memastikan tombol Edit yang diklik.
    const tombolEdit = event.target.closest('.btn-edit');

    if (!tombolEdit) return;

    // Mengambil baris data alat yang dipilih.
    const baris = tombolEdit.closest('tr');

    // Mengambil ID database alat dari atribut data-id.
    const id = tombolEdit.dataset.id;

    // Mengambil data dari kolom tabel.
    const kolom = baris.querySelectorAll('td');

    // Mengisi form Edit dengan data yang ditampilkan.
    editIdAlat.value = id;
    // Mengisi form Edit sesuai posisi kolom tabel terbaru.
editNamaAlat.value = kolom[2].textContent.trim();
editKategoriAlat.value = tombolEdit.dataset.kategoriId;
editJumlahAlat.value = kolom[4].textContent.replace('Unit', '').trim();
editKondisiAlat.value = kolom[5].textContent.trim();

// Mengosongkan pilihan gambar baru setiap modal dibuka.
editGambarAlat.value = '';

// Menampilkan gambar lama jika tersedia.
const gambarLama = tombolEdit.dataset.gambar;

if (gambarLama) {
    previewEditGambar.src = gambarLama;
    previewEditGambar.style.display = 'block';
} else {
    previewEditGambar.style.display = 'none';
}

    // Menentukan alamat tujuan form berdasarkan ID alat.
    formEditAlat.action = `/admin/alat/${id}`;

    // Menampilkan modal Edit.
    modalEditAlat.classList.add('active');
});

// Mengirim perubahan data alat ke Laravel.
formEditAlat.addEventListener('submit', function (event) {
    // Tidak menggunakan preventDefault().
    // Form akan dikirim ke Laravel dengan method PUT.
});

// Menutup modal Edit jika area luar diklik.
modalEditAlat.addEventListener('click', function (event) {
    if (event.target === modalEditAlat) {
        tutupModalEditAlat();
    }
});

// Preview gambar ketika Admin memilih gambar baru.
const gambarAlat = document.getElementById('gambarAlat');
const previewGambarAlat = document.getElementById('previewGambarAlat');

gambarAlat.addEventListener('change', function () {
    const file = this.files[0];

    if (file) {
        previewGambarAlat.src = URL.createObjectURL(file);
        previewGambarAlat.style.display = 'block';
    } else {
        previewGambarAlat.style.display = 'none';
    }
});

// Preview gambar baru pada form Edit.
editGambarAlat.addEventListener('change', function () {
    const file = this.files[0];

    if (file) {
        previewEditGambar.src = URL.createObjectURL(file);
        previewEditGambar.style.display = 'block';
    }
});


</script>

<!-- Popup preview gambar alat -->
<div class="lightbox" id="lightboxGambar" onclick="tutupPreview()">

    <button
        type="button"
        class="lightbox-tutup"
        onclick="tutupPreview()"
        aria-label="Tutup preview"
    >
        &times;
    </button>

    <img
        id="gambarPreviewBesar"
        src=""
        alt="Preview gambar alat"
        onclick="event.stopPropagation()"
    >

</div>

<script>
// Membuka popup preview gambar alat.
function bukaPreview(url) {
    const lightbox = document.getElementById('lightboxGambar');
    const gambar = document.getElementById('gambarPreviewBesar');

    gambar.src = url;
    lightbox.classList.add('aktif');
}

// Menutup popup preview.
function tutupPreview() {
    const lightbox = document.getElementById('lightboxGambar');
    const gambar = document.getElementById('gambarPreviewBesar');

    lightbox.classList.remove('aktif');
    gambar.src = '';
}

// Menutup popup menggunakan tombol Escape.
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        tutupPreview();
    }
});
</script>

</body>
</html>


