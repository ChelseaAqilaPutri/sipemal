
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Petugas - SIPEMAL</title>

    <style>
        /* Mengatur tampilan dasar halaman */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #ffffff;
            color: #1e293b;
        }

        /* Membagi halaman menjadi sidebar dan konten */
.dashboard-container {
    display: flex;
    width: 100%;
    min-height: 100vh;
}

/* Mengatur area konten utama */
.main-content {
    flex: 1;
    min-width: 0;
    width: calc(100% - 240px);
}
      
/* Sidebar */
.sidebar {
    width: 240px;
    background-color: #f8fafc;
    border-right: 1px solid #e2e8f0;
    display: flex;
    flex-direction: column;
    padding: 20px 16px;
}

/* Logo aplikasi */
.logo {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 48px;
    padding: 4px 8px;
}

.logo img {
    width: 32px;
    height: 32px;
    object-fit: contain;
}

.logo-text h3 {
    font-size: 15px;
    font-weight: bold;
}

.logo-text p {
    font-size: 10px;
    color: #94a3b8;
    margin-top: 3px;
}

/* Menu navigasi */
.menu {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.menu a {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 13px 12px;
    border-radius: 7px;
    text-decoration: none;
    color: #475569;
    font-size: 14px;
    line-height: 1.2;
}

.menu a img {
    width: 16px;
    height: 16px;
    object-fit: contain;
    flex-shrink: 0;
}

.menu a:not(.active):hover {
    background: #eaf0ff;
    color: #475569;
}

.menu a.active {
    background: #2860ed;
    color: white;
}

.menu a.active img {
    filter: brightness(0) invert(1);
}

/* Navbar */
.navbar {
    height: 70px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 32px;
    background-color: #FFFFFF;
    border-bottom: 1px solid #e2e8f0;
    position: sticky;
    top: 0;
    z-index: 99;
}

.navbar h2 {
    font-size: 20px;
    font-weight: 600;
}

/* Profil petugas */
.user-info {
    display: flex;
    align-items: center;
    gap: 12px;
    text-align: right;
}

.user-info h4 {
    font-size: 12px;
}

.user-info p {
    font-size: 11px;
    color: #64748b;
    margin-top: 3px;
}

.avatar {
    width: 38px;
    height: 38px;
    background-color: #DBEAFE;
    color: #1D4ED8;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
    font-weight: 700;
    flex-shrink: 0;
}

/* Konten utama */
.content {
    padding: 28px 32px;
 padding: 30px;
}
        

        .welcome h2 {
            font-size: 20px;
            margin-bottom: 8px;
        }

        .welcome p {
            font-size: 13px;
            color: #64748b;
        }

        /* Mengatur tiga kartu ringkasan */
        .summary {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-top: 25px;
        }

        .card {
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 20px;
        }

        .card h4 {
            font-size: 13px;
            font-weight: normal;
            margin-bottom: 15px;
        }

        .card h2 {
            font-size: 25px;
            margin-bottom: 10px;
        }

        .card p {
            font-size: 11px;
            color: #94a3b8;
        }

        /* Mengatur catatan petugas */
        .note {
            margin-top: 25px;
            padding: 18px;
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
        }

        .note h4 {
            font-size: 13px;
            margin-bottom: 8px;
        }

        .note p {
            font-size: 12px;
            color: #64748b;
            line-height: 1.5;
        }

       
/* Area tombol Logout */
.sidebar-footer {
    margin-top: auto;
    padding-top: 12px;
    border-top: 1px solid #e2e8f0;
}

.logout-form {
    margin: 0;
    padding: 0;
    width: 100%;
}

/* Tombol Logout */
.sidebar-footer button.logout {
    width: 100%;
    padding: 12px;
    background: transparent;
    border: none;
    color: #ef4444;
    font-family: Arial, sans-serif;
    font-size: 14px;
    font-weight: normal;
    text-align: left;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 8px;
}

.sidebar-footer button.logout img {
    width: 16px;
    height: 16px;
    object-fit: contain;
    flex-shrink: 0;
}

.sidebar-footer button.logout:hover {
    color: #ef4444;
    background: transparent;
}

    </style>
</head>
<body>

    <div class="dashboard-container">

        <!-- Sidebar untuk menu petugas -->
        <aside class="sidebar">

            <div class="logo">
                <img src="{{ asset('images/logo-sipemal.svg') }}" alt="Logo SIPEMAL">

                <div class="logo-text">
                    <h3>SIPEMAL</h3>
                    <p>SISTEM PEMINJAMAN ALAT</p>
                </div>
            </div>

            <nav class="menu">
    <a href="/dashboard" class="active">
        <img src="{{ asset('images/logo-dashboard.svg') }}" alt="">
        Dashboard
    </a>

    <a href="/persetujuan">
        <img src="{{ asset('images/logo-persetujuan.svg') }}" alt="">
        Persetujuan Peminjaman
    </a>

    <a href="/pengembalian">
        <img src="{{ asset('images/logo-pengembalian.svg') }}" alt="">
        Pengembalian
    </a>

    <a href="/laporan">
        <img src="{{ asset('images/logo-laporan.svg') }}" alt="">
        Laporan
    </a>
</nav>

           
{{-- Tombol Logout Petugas --}}
<div class="sidebar-footer">
    
<form action="{{ route('logout') }}" method="POST" class="logout-form">
    @csrf

    <button type="submit" class="logout">
        <img src="{{ asset('images/logo-logout.svg') }}" alt="">
        Logout
    </button>
</form>

</div>


        </aside>

        <!-- Bagian utama dashboard -->
        <main class="main-content">

           <!-- Navbar bagian atas -->
<header class="navbar">
    <h2>Dashboard Petugas</h2>

    <div class="user-info">
        <div>
            <!-- Nama pengguna yang sedang login. -->
            <h4>{{ auth()->user()->name }}</h4>

            <!-- Role pengguna. -->
            <p>{{ ucfirst(auth()->user()->role) }}</p>
        </div>

        <!-- Inisial nama pengguna. -->
        <div class="avatar">
            {{ collect(explode(' ', trim(auth()->user()->name)))
                ->filter()
                ->map(fn($kata) => strtoupper(substr($kata, 0, 1)))
                ->take(2)
                ->implode('') }}
        </div>
    </div>
</header>

            <!-- Isi dashboard -->
            <section class="content">

                
<!-- Sambutan menggunakan nama petugas yang sedang login. -->
<div class="welcome">
    <h2>Selamat Datang, {{ auth()->user()->name }}</h2>
    <p>Berikut adalah ringkasan aktivitas peminjaman alat hari ini.</p>
</div>


                <!-- Kartu ringkasan aktivitas -->
                
<div class="summary">

    <div class="card">
        <h4>Menunggu Persetujuan</h4>
        <h2>{{ $menungguPersetujuan }}</h2>
        <p>Permintaan butuh tindakan</p>
    </div>

    <div class="card">
        <h4>Sedang Dipinjam</h4>
        <h2>{{ $sedangDipinjam }}</h2>
        <p>Alat aktif di luar lab</p>
    </div>

    <div class="card">
        <h4>Pengembalian Hari Ini</h4>
        <h2>{{ $pengembalianHariIni }}</h2>
        <p>Pengembalian yang telah diverifikasi hari ini</p>
    </div>

</div>


                <!-- Catatan untuk petugas -->
                <div class="note">
                    <h4>Catatan Petugas:</h4>
                    <p>
                        Harap lakukan verifikasi kondisi fisik alat secara langsung
                        saat menerima pengembalian dari siswa sebelum mengubah
                        status peminjaman di sistem.
                    </p>
                </div>

            </section>

        </main>
    </div>

</body>
</html>

