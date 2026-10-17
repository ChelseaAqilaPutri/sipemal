
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Peminjam - SIPEMAL</title>


    
<style>
    /* Mengatur tampilan dasar seluruh halaman */
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: Arial, sans-serif;
    }

    body {
        background-color: #FFFFFF;
        color: #1E293B;
    }

    /* Membagi halaman menjadi sidebar dan konten */
    .dashboard-container {
        display: flex;
        width: 100%;
        min-height: 100vh;
    }

    /* Sidebar navigasi */
     /* Sidebar */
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
        gap: 12px;
        margin-bottom: 48px;
        padding: 4px 8px;
    }

    .sidebar-header img {
        width: 32px;
        height: 32px;
        object-fit: contain;
        flex-shrink: 0;
    }

    .brand-text h2 {
        font-size: 15px;
        font-weight: bold;
        color: #1E293B;
    }

    .brand-text p {
        font-size: 10px;
        color: #94A3B8;
        margin-top: 3px;
    }

    /* Menu navigasi sidebar */
    .sidebar-menu {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .sidebar-menu .menu-item {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 13px 12px;
        border-radius: 7px;
        text-decoration: none;
        color: #475569;
        font-size: 14px;
        line-height: 1.2;
        transition: background-color 0.2s;
    }

    .sidebar-menu .menu-item img {
        width: 16px;
        height: 16px;
        object-fit: contain;
        flex-shrink: 0;
    }

    /* Efek saat menu diarahkan kursor */
    .sidebar-menu .menu-item:not(.active):hover {
        background-color: #EAF0FF;
        color: #475569;
    }

    /* Menu yang sedang aktif */
    .sidebar-menu .menu-item.active {
        background-color: #2860ED;
        color: #FFFFFF;
    }

    .sidebar-menu .menu-item.active img {
        filter: brightness(0) invert(1);
    }

    /* Tombol logout di bawah sidebar */
    .sidebar-footer {
        margin-top: auto;
        padding-top: 12px;
        border-top: 1px solid #E2E8F0;
    }

    
.sidebar-footer a,
.sidebar-footer button.logout {
    display: flex;
    align-items: center;
    gap: 8px;
    width: 100%;
    padding: 12px;
    color: #EF4444;
    font-family: Arial, sans-serif;
    font-size: 14px;
    text-decoration: none;
    text-align: left;
    background: transparent;
    border: none;
    cursor: pointer;
}

.sidebar-footer a:hover,
.sidebar-footer button.logout:hover {
    color: #DC2626;
}

    /* Navbar bagian atas */
    .navbar {
        height: 70px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 32px;
        background-color: #FFFFFF;
        border-bottom: 1px solid #E2E8F0;
        margin-bottom: 0;
        position: sticky;
        top: 0;
        z-index: 99;
    }

    .navbar h1 {
        font-size: 20px;
        font-weight: 600;
        color: #1E293B;
    }

    /* Bagian kanan navbar */
    .navbar-right {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    /* Tombol pengaturan */
    .settings-button {
        width: 38px;
        height: 38px;
        border: 1px solid #E2E8F0;
        background-color: #FFFFFF;
        border-radius: 10px;
        cursor: pointer;
        color: #475569;
    }

    /* Garis pemisah navbar */
    .navbar-divider {
        width: 1px;
        height: 38px;
        background-color: #E2E8F0;
    }

    /* Profil pengguna */
    .profile {
        display: flex;
        align-items: center;
        gap: 12px;
    }

   /* Profil pengguna */
.profile-avatar {
    width: 38px;
    height: 38px;
    background-color: #DBEAFE;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
    color: #1D4ED8;
    font-weight: 700;
    flex-shrink: 0;
}


    .profile-info h3 {
        font-size: 12px;
        font-weight: bold;
        color: #1E293B;
    }

    .profile-info p {
        font-size: 11px;
        color: #64748B;
        margin-top: 3px;
    }

    
/* Menyusun nama dan role pengguna secara vertikal. */
.profile-info {
    display: flex;
    flex-direction: column;
    align-items: flex-end;
    gap: 3px;
}


/* Nama pengguna dibuat tebal. */
.profile-info span {
    font-size: 14px;
    font-weight: 700;
    color: #334155;
}

/* Mengatur teks role di bawah nama pengguna. */
.profile-info small {
    font-size: 12px;
    font-weight: 400;
    color: #64748B;
}


    /* Konten dashboard */
    .content {
        width: 100%;
        padding: 28px 32px;
    }

    /* Notifikasi sambutan */
    .welcome-alert {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 16px 18px;
        background-color: #EFF6FF;
        border: 1px solid #93C5FD;
        border-radius: 8px;
        margin-bottom: 24px;
        font-size: 13px;
        line-height: 1.5;
        color: #1E293B;
    }

    /* Ikon informasi pada notifikasi sambutan */
.alert-icon {
    width: 20px;
    height: 20px;
    object-fit: contain;
    flex-shrink: 0;
}

    /* Kumpulan kartu statistik */
    .stats-container {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 14px;
        margin-bottom: 25px;
    }

    /* Kartu statistik */
    .stats-container .stat-card {
        background-color: #FFFFFF;
        border: 1px solid #E2E8F0;
        border-radius: 8px;
        padding: 20px;
        display: flex;
        flex-direction: column;
        gap: 12px;
        min-width: 0;
    }

    .stat-title {
        color: #475569;
        font-size: 13px;
    }

    /* Ikon kartu statistik */
    .stat-icon {
        display: flex;
        align-items: center;
        justify-content: flex-end;
    }

    .stat-icon img {
        width: 24px;
        height: 24px;
        object-fit: contain;
    }

    /* Angka dan informasi statistik */
    .stat-info h2 {
        font-size: 23px;
        color: #1E293B;
        margin-bottom: 8px;
    }

    /* Label status */
    .status {
        display: inline-block;
        width: fit-content;
        padding: 4px 8px;
        border-radius: 5px;
        font-size: 10px;
        white-space: nowrap;
    }

    .status.available {
        background-color: #ECFDF5;
        color: #059669;
    }

    .status.active {
        background-color: #EFF6FF;
        color: #2563EB;
    }

    .status.pending {
        background-color: #FEF3C7;
        color: #B45309;
    }

    /* Bagian riwayat aktivitas */
    .activity-section {
        background-color: #FFFFFF;
        border: 1px solid #E2E8F0;
        border-radius: 8px;
        padding: 20px;
    }

    /* Judul dan tombol lihat semua */
    .activity-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-bottom: 15px;
    }

    .activity-header h2 {
        font-size: 14px;
        font-weight: 600;
        color: #1E293B;
    }

    .activity-header a {
        color: #2563EB;
        text-decoration: none;
        font-size: 11px;
        white-space: nowrap;
    }

    .activity-header a:hover {
        text-decoration: underline;
    }

    /* Setiap baris aktivitas */
    .activity-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 0;
        border: 1px solid #E2E8F0;
        border-radius: 7px;
        margin: 8px 0;
    }

    /* Titik penanda aktivitas */
    .activity-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        flex-shrink: 0;
        margin-left: 10px;
    }

    .activity-dot.success {
        background-color: #10B981;
    }

    .activity-dot.warning {
        background-color: #F59E0B;
    }

    
/* Titik aktivitas untuk pengajuan yang ditolak */
.activity-dot.danger {
    background-color: #dc2626;
}

/* Bulatan untuk status alat yang sudah dikembalikan */
.activity-dot.returned {
    background-color: #0d6dfd;
}


    /* Informasi aktivitas */
    .activity-info {
        flex: 1;
        min-width: 0;
    }

    .activity-info h3 {
        font-size: 11px;
        font-weight: 600;
        color: #1E293B;
        margin-bottom: 4px;
    }

    .activity-info p {
        font-size: 10px;
        color: #64748B;
    }

    /* Waktu aktivitas */
    .activity-time {
        font-size: 10px;
        color: #94A3B8;
        white-space: nowrap;
        margin-right: 10px;
    }

    /* Penyesuaian untuk layar tablet */
    @media (max-width: 900px) {
        .stats-container {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .content {
            padding: 24px;
        }

        .navbar {
            padding: 0 24px;
        }
    }

    /* Penyesuaian untuk layar ponsel */
    @media (max-width: 600px) {
        .dashboard-container {
            flex-direction: column;
        }

        .sidebar {
            width: 100%;
        }

        .main-content {
            width: 100%;
        }

        .sidebar-header {
            margin-bottom: 24px;
        }

        .sidebar-footer {
            margin-top: 20px;
        }

        .navbar {
            height: auto;
            min-height: 70px;
            padding: 16px 20px;
            flex-wrap: wrap;
            gap: 12px;
        }

        .content {
            padding: 20px;
        }

        .stats-container {
            grid-template-columns: 1fr;
        }

        .activity-item {
            flex-wrap: wrap;
        }

        .activity-time {
            margin-left: 29px;
        }
    }

    /* Ikon pengaturan pada navbar */
.settings-button {
    width: 42px;
    height: 42px;
    border: 1px solid #E2E8F0;
    background-color: #FFFFFF;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
}

.settings-button img {
    width: 16px;
    height: 16px;
    object-fit: contain;
}



</style>


</head>
    
<body>

    <!-- Pembungkus utama seluruh halaman dashboard -->
    <div class="dashboard-container">

        <!-- Sidebar untuk navigasi menu peminjam -->
        <aside class="sidebar">

            <!-- Bagian logo dan nama aplikasi -->
            <div class="sidebar-header">
                <img src="{{ asset('images/logo-sipemal.svg') }}" alt="Logo SIPEMAL">

                <div class="brand-text">
                    <h2>SIPEMAL</h2>
                    <p>SISTEM PEMINJAMAN ALAT</p>
                </div>
            </div>

            <!-- Daftar menu navigasi -->
            <nav class="sidebar-menu">
    <a href="{{ route('peminjam.dashboard') }}" class="menu-item active">
        <img src="{{ asset('images/logo-dashboard.svg') }}" alt="">
        Dashboard
    </a>

    <a href="{{ route('peminjam.daftar-alat') }}" class="menu-item">
        <img src="{{ asset('images/logo-daftaralat.svg') }}" alt="">
        Daftar Alat
    </a>

    <a href="{{ route('peminjam.pengajuan') }}" class="menu-item">
        <img src="{{ asset('images/logo-plus.svg') }}" alt="">
        Ajukan Peminjaman
    </a>

    <a href="{{ route('peminjam.pengembalian') }}" class="menu-item">
        <img src="{{ asset('images/logo-panah.svg') }}" alt="">
        Pengembalian
    </a>
</nav>

           
<div class="sidebar-footer">
    <form action="{{ route('logout') }}" method="POST" class="logout-form">
        @csrf
        <button type="submit" class="logout">
            <img
                src="{{ asset('images/logo-logout.svg') }}"
                alt=""
            >
            Logout
        </button>
    </form>
</div>


    </aside>


<!-- Area utama yang menampung navbar dan isi dashboard -->
<main class="main-content">

    <!-- Navbar bagian atas halaman -->
    
<!-- Navbar -->
<header class="navbar">
    <h1>Dashboard Peminjam</h1>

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


    <!-- Pembungkus seluruh konten dashboard -->
    <div class="content">

        <!-- Notifikasi sambutan -->
        <div class="welcome-alert">

            <img
                src="{{ asset('images/logo-tandatanya.svg') }}"
                alt="Informasi"
                class="alert-icon"
            >

            <p>
                Selamat datang kembali,
                <strong>{{ $user->name }}.</strong>
                Harap kembalikan alat tepat waktu sesuai dengan batas pengembalian.
            </p>

        </div>

        <!-- Kartu statistik peminjaman -->
        <div class="stats-container">

            <!-- Kartu alat tersedia -->
            <div class="stat-card">

                <p class="stat-title">Alat Tersedia</p>

                <div class="stat-icon">
                    <img src="{{ asset('images/logo-kardus.svg') }}" alt="">
                </div>

                <div class="stat-info">
                    <h2>{{ $alatTersedia }} Unit</h2>
                    <span class="status available">Siap Dipinjam</span>
                </div>

            </div>

            <!-- Kartu peminjaman aktif -->
            <div class="stat-card">

                <p class="stat-title">Peminjaman Aktif</p>

                <div class="stat-icon">
                    <img src="{{ asset('images/logo-kalender.svg') }}" alt="">
                </div>

                <div class="stat-info">
                    <h2>{{ $aktif }} Transaksi</h2>
                    <span class="status active">Sedang Digunakan</span>
                </div>

            </div>

            <!-- Kartu menunggu persetujuan -->
            <div class="stat-card">

                <p class="stat-title">Menunggu Persetujuan</p>

                <div class="stat-icon">
                    <img src="{{ asset('images/logo-jam.svg') }}" alt="">
                </div>

                <div class="stat-info">
                    <h2>{{ $menunggu }} Pengajuan</h2>
                    <span class="status pending">Proses Review</span>
                </div>

            </div>

        </div>

        <!-- Riwayat aktivitas terbaru -->
        <section class="activity-section">

            <div class="activity-header">
                <h2>Riwayat Aktivitas Terakhir</h2>
                <a href="{{ route('peminjam.pengajuan') }}">Ajukan Lagi</a>
            </div>

            @forelse ($riwayat as $item)

                <div class="activity-item">

                   
                <!-- Warna bulatan disesuaikan dengan status peminjaman -->
                <span class="activity-dot {{ $item->status === 'Disetujui' ? 'success' : ($item->status === 'Ditolak' ? 'danger' : ($item->status === 'Dikembalikan' ? 'returned' : 'warning')) }}"></span>





                    <div class="activity-info">

                        <h3>
                            Pengajuan:
                            {{ $item->alat->nama_alat ?? 'Alat tidak ditemukan' }}
                        </h3>

                        <p>
                            Jumlah: {{ $item->jumlah }} Unit
                            | Tanggal Pinjam:
                            {{ \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d M Y') }}
                        </p>


                      
                       
                        <p>
                            Status:
                            <span style="color: {{ $item->status === 'Dikembalikan' ? '#0d6dfd' : ($item->status === 'Ditolak' ? '#dc2626' : ($item->status === 'Disetujui' ? '#059669' : '#d97706')) }}; font-weight: 600;">
                              {{ $item->status }}
                           </span>
                        </p>



                    </div>

                    <span class="activity-time">
                        {{ $item->created_at->format('d M Y, H:i') }}
                    </span>

                </div>

            @empty

                <p>Belum ada riwayat pengajuan peminjaman.</p>

            @endforelse

        </section>

    </div>

</main>



    </div>

</body>
</html>

