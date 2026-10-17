<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - SIPEMAL</title>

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



/* Area isi dashboard */
.content {
    padding: 26px 24px;
}

/* Kartu statistik */
.stats-container {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 14px;
    margin-bottom: 22px;
}

.stat-card {
    padding: 18px;
    background-color: #F8FAFC;
    border: 1px solid #E2E8F0;
    border-radius: 8px;
}

.stat-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 9px;
}

.stat-header p {
    font-size: 13px;
    color: #64748B;
}

.stat-header img {
    width: 18px;
    height: 18px;
    object-fit: contain;
}

.stat-card h2 {
    font-size: 25px;
    font-weight: 700;
    margin-bottom: 4px;
}

.stat-card span {
    font-size: 11px;
    color: #94A3B8;
}

/* Kotak aktivitas terbaru */
.activity-container {
    padding: 18px;
    background-color: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 8px;
}

.activity-container h2 {
    font-size: 15px;
    font-weight: 600;
    margin-bottom: 12px;
}

/* Tabel aktivitas */
.table-container {
    width: 100%;
    overflow-x: auto;
}

.activity-table {
    width: 100%;
    border-collapse: collapse;
    text-align: left;
    white-space: nowrap;
}

.activity-table th {
    padding: 12px;
    background-color: #F8FAFC;
    color: #475569;
    font-size: 12px;
    font-weight: 600;
    border: 1px solid #E2E8F0;
}

.activity-table td {
    padding: 12px;
    font-size: 12px;
    color: #475569;
    border-bottom: 1px solid #E2E8F0;
}

/* Label status peminjaman */
.status {
    display: inline-block;
    padding: 4px 7px;
    border-radius: 4px;
    font-size: 10px;
}


/* Status peminjaman disetujui */
.status.dipinjam {
    background-color: #D1FAE5;
    color: #047857;
}

/* Status peminjaman ditolak */
.status.ditolak {
    background-color: #FEE2E2;
    color: #B91C1C;
}

/* Status pengembalian selesai */
.status.kembali {
    background-color: #F1F5F9;
    color: #172033;
}

/* Status yang masih menunggu */
.status.menunggu {
    background-color: #FEF3C7;
    color: #B45309;
}


/* Penyesuaian layar sedang */
@media (max-width: 1000px) {
    .stats-container {
        grid-template-columns: repeat(2, minmax(0, 1fr));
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

    .stats-container {
        grid-template-columns: 1fr;
    }
}


    </style>
</head>
<body>

    <div class="dashboard-container">

    <!-- Sidebar Admin -->
    <aside class="sidebar">

        <!-- Logo dan nama aplikasi -->
        <div class="sidebar-header">
            <img src="{{ asset('images/logo-sipemal.svg') }}" alt="Logo SIPEMAL">

            <div class="brand-text">
                <h2>SIPEMAL</h2>
                <p>SISTEM PEMINJAMAN ALAT</p>
            </div>
        </div>

        <!-- Menu navigasi admin -->
        <nav class="sidebar-menu">

            <a href="{{ route('admin.dashboard') }}" class="menu-item active">
                <img src="{{ asset('images/logo-dashboard.svg') }}" alt="">
                Dashboard
            </a>

            <a href="/admin/user" class="menu-item">
                <img src="{{ asset('images/logo-user.svg') }}" alt="">
                User
            </a>

            <a href="/admin/alat" class="menu-item">
                <img src="{{ asset('images/logo-alat.svg') }}" alt="">
                Alat
            </a>

            <a href="/admin/kategori" class="menu-item">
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

            <a href="/admin/log-aktivitas" class="menu-item">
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
    <h1>Dashboard Admin</h1>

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


        <!-- Isi dashboard -->
        <section class="content">

            <!-- Kartu statistik -->
            <div class="stats-container">

                <div class="stat-card">
                    <div class="stat-header">
                        <p>Total User</p>
                        <img src="{{ asset('images/logo-user2.svg') }}" alt="">
                    </div>

                   {{-- Menampilkan jumlah seluruh pengguna yang terdaftar --}}
                    <h2>{{ $totalUser }}</h2>
                    <span>User terdaftar</span>
                </div>

                <div class="stat-card">
                    <div class="stat-header">
                        <p>Total Alat</p>
                        <img src="{{ asset('images/logo-alat2.svg') }}" alt="">
                    </div>

                    {{-- Menampilkan total unit stok alat --}}
                    <h2>{{ $totalAlat }}</h2>
                    <span>Alat tersedia</span>
                </div>

                <div class="stat-card">
                    <div class="stat-header">
                        <p>Total Peminjaman</p>
                        <img src="{{ asset('images/logo-peminjaman2.svg') }}" alt="">
                    </div>

                    {{-- Menampilkan jumlah transaksi peminjaman aktif --}}
                    <h2>{{ $totalPeminjaman }}</h2>
                    <span>Sedang dipinjam</span>
                </div>

                <div class="stat-card">
                    <div class="stat-header">
                        <p>Total Pengembalian</p>
                        <img src="{{ asset('images/logo-panahkembali2.svg') }}" alt="">
                    </div>

                    {{-- Menampilkan jumlah pengembalian yang sudah diverifikasi --}}
                    <h2>{{ $totalPengembalian }}</h2>
                    <span>Transaksi selesai</span>
                </div>

            </div>

            <!-- Tabel aktivitas peminjaman terbaru -->
            <div class="activity-container">

                <h2>Aktivitas Peminjaman Terbaru</h2>

                <div class="table-container">
                    <table class="activity-table">

                        <thead>
                            <tr>
                                <th>ID Pinjam</th>
                                <th>Peminjam</th>
                                <th>Alat</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                       
<tbody>
    {{-- Memeriksa apakah ada data aktivitas peminjaman --}}
    @forelse ($aktivitasTerbaru as $peminjaman)
        <tr>
            {{-- Menampilkan kode peminjaman --}}
            <td>{{ $peminjaman->kode_peminjaman }}</td>

            {{-- Menampilkan nama pengguna yang meminjam --}}
            <td>{{ $peminjaman->user->name ?? '-' }}</td>

            {{-- Menampilkan nama alat yang dipinjam --}}
            <td>{{ $peminjaman->alat->nama_alat ?? '-' }}</td>

            {{-- Menampilkan tanggal peminjaman --}}
            <td>
                {{ $peminjaman->tanggal_pinjam
                    ? \Carbon\Carbon::parse($peminjaman->tanggal_pinjam)->format('d M Y')
                    : '-' }}
            </td>

           
{{-- Menampilkan status dengan warna yang berbeda --}}
<td>
    @if ($peminjaman->status === 'Disetujui')
        <span class="status dipinjam">
            Disetujui
        </span>
    @elseif ($peminjaman->status === 'Ditolak')
        <span class="status ditolak">
            Ditolak
        </span>
    @elseif ($peminjaman->status === 'Dikembalikan')
        <span class="status kembali">
            Dikembalikan
        </span>
    @else
        <span class="status menunggu">
            {{ $peminjaman->status }}
        </span>
    @endif
</td>

        </tr>
    @empty
        {{-- Ditampilkan jika belum ada data peminjaman --}}
        <tr>
            <td colspan="5" style="text-align: center; padding: 20px;">
                Belum ada aktivitas peminjaman.
            </td>
        </tr>
    @endforelse
</tbody>


                    </table>
                </div>

            </div>

        </section>

    </main>

</div>
</body>
</html>

