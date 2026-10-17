
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengembalian Alat - SIPEMAL</title>

    <style>
        

/* Mengatur tampilan dasar halaman */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    background-color: #f8fafc;
    color: #172033;
}

/* Membagi halaman menjadi sidebar dan konten */
.dashboard-container {
    display: flex;
    min-height: 100vh;
}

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

        /* Logo aplikasi */
        .sidebar-header {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 40px;
           
        }

        .sidebar-header img {
            width: 32px;
            height: 32px;
            object-fit: contain;
             margin-bottom: 0;
        }

        .brand-text h2 {
            font-size: 16px;
    font-weight: 600;
    margin-bottom: 3px;
    line-height: 1.2;
        }

        .brand-text p {
             font-size: 12px;
    line-height: 1.2;
    white-space: nowrap;
        }

/* Menu navigasi */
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
    margin-top: 0;
    border-radius: 9px;
    text-decoration: none;
    color: #475569;
    font-size: 14px;
}

.menu-item img {
    width: 20px;
    height: 20px;
    object-fit: contain;
}

.sidebar-menu .menu-item:hover {
    background-color: #eff6ff;
    color: #2563eb;
}

/* Menu yang sedang aktif */
.sidebar-menu .menu-item.active {
    background-color: #2563eb;
    color: white;
    font-weight: 600;
}

/* Tombol logout */
.sidebar-footer {
    margin-top: auto;
    border-top: 1px solid #e2e8f0;
    padding: 26px 14px 8px;
}

.logout {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px;
            color: #EF4444;
            text-decoration: none;
            font-size: 14px;
        }

        .logout img {
            width: 18px;
            height: 18px;
        }

        
.sidebar-footer .logout-form {
    width: 100%;
    margin: 0;
    padding: 0;
}

.sidebar-footer button.logout {
    width: 100%;
    border: none;
    background: transparent;
    font-family: Arial, sans-serif;
    text-align: left;
    cursor: pointer;
}

.sidebar-footer button.logout img {
    width: 18px;
    height: 18px;
    object-fit: contain;
    flex-shrink: 0;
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
            position: sticky;
            top: 0;
            z-index: 99;
        }

        .navbar h1 {
            font-size: 22px;
            font-weight: 600;
        }

        .navbar-right {
            display: flex;
            align-items: center;
            gap: 15px;
        }


.settings-button {
    width: 44px;
    height: 44px;
    border: 1px solid #e2e8f0;
    border-radius: 50%;
    background-color: white;
    display: flex;
    align-items: center;
    justify-content: center;
}

.settings-button img {
    width: 20px;
    height: 20px;
}

.navbar-divider {
    height: 40px;
    border-left: 1px solid #e2e8f0;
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

/* Nama pengguna dibuat tebal. */
.profile-info span {
    font-size: 14px;
    font-weight: 700;
    color: #334155;
}

.profile-info h3 {
    font-size: 14px;
    font-weight: 700;
    color: #172033;
}

.profile-info p {
    font-size: 12px;
    color: #94a3b8;
    margin-top: 3px;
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

/* Logo aplikasi */
.sidebar-header,
.logo {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 48px;
    padding: 4px 8px;
}

.sidebar-header img,
.logo img {
    width: 32px;
    height: 32px;
    object-fit: contain;
    flex-shrink: 0;
}

.brand-text h2,
.logo-text h3 {
    font-size: 15px;
    font-weight: bold;
    color: #1E293B;
}

.brand-text p,
.logo-text p {
    font-size: 10px;
    color: #94A3B8;
    margin-top: 3px;
}


/* Area isi halaman */
.content {
    padding: 28px;
}

/* Judul dan deskripsi */
.section-heading {
    margin-bottom: 20px;
}

.section-heading h2 {
    font-size: 17px;
    font-weight: 700;
    color: #172033;
    margin-bottom: 6px;
}

.section-heading p {
    font-size: 13px;
    color: #64748b;
    line-height: 1.5;
}

/* Pembungkus tabel */
.table-container {
    width: 100%;
    overflow-x: auto;
    background-color: white;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
}

/* Tabel pengembalian */
.pengembalian-table {
    width: 100%;
    border-collapse: collapse;
    text-align: left;
    white-space: nowrap;
}

.pengembalian-table th {
    background-color: #f8fafc;
    color: #475569;
    font-size: 12px;
    font-weight: 700;
    padding: 14px 16px;
    border-bottom: 1px solid #e2e8f0;
}

.pengembalian-table td {
    padding: 14px 16px;
    font-size: 13px;
    color: #475569;
    border-bottom: 1px solid #e2e8f0;
}

.pengembalian-table tbody tr:last-child td {
    border-bottom: none;
}

/* Nama alat dan tanggal */
.pengembalian-table .nama-alat {
    color: #172033;
    font-weight: 600;
}

.tanggal-batas {
    color: #172033 !important;
    font-weight: 600;
}

.tanggal-terlambat {
    color: #ef4444 !important;
    font-weight: 600;
}

/* Label status */
.status {
    display: inline-block;
    padding: 3px 8px;
    border-radius: 5px;
    font-size: 11px;
    font-weight: 500;
}

.status.dipinjam {
    background-color: #eff6ff;
    color: #2563eb;
}

.status.terlambat {
    background-color: #fee2e2;
    color: #ef4444;
}

/* Tombol pengembalian */
.btn-kembalikan {
    background-color: #2563eb;
    color: white;
    border: none;
    border-radius: 5px;
    padding: 8px 14px;
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
}

.btn-kembalikan:hover {
    background-color: #1d4ed8;
}

/* Penyesuaian untuk layar lebih kecil */
@media (max-width: 900px) {
    .sidebar {
        width: 230px;
        min-width: 230px;
    }

    .navbar {
        padding: 0 20px;
    }

    .navbar h1 {
        font-size: 20px;
    }

    .content {
        padding: 24px 18px;
    }
}

@media (max-width: 650px) {
    .sidebar {
        width: 190px;
        min-width: 190px;
        padding: 18px 10px;
    }

    .sidebar-header {
        gap: 8px;
        padding: 6px;
    }

    .brand-text h2 {
        font-size: 16px;
    }

    .brand-text p {
        font-size: 10px;
    }

    .sidebar-menu .menu-item {
        font-size: 13px;
        padding: 13px 8px;
    }

    .navbar {
        padding: 0 14px;
    }

    .navbar h1 {
        font-size: 16px;
    }

    .profile-info {
        display: none;
    }

    .settings-button {
        width: 36px;
        height: 36px;
    }

    .content {
        padding: 18px 12px;
    }
}

/* Mengubah warna ikon menu aktif menjadi putih */
.menu-item.active img {
    filter: brightness(0) invert(1);
}

/* Merapatkan jarak khusus menu pengajuan dan pengembalian */
.sidebar-menu .menu-item:nth-child(3),
.sidebar-menu .menu-item:nth-child(4) {
    margin-top: -4px;
}

.pengembalian-table td form {
    margin: 0;
}

.btn-kembalikan:disabled {
    background-color: #94A3B8;
    cursor: not-allowed;
}

.status.menunggu-verifikasi {
    background-color: #fef3c7;
    color: #b45309;
}

    </style>
</head>
<body>

    <div class="dashboard-container">

        <!-- Sidebar navigasi peminjam -->
        <aside class="sidebar">

            <!-- Logo dan identitas aplikasi -->
            <div class="sidebar-header">
                <img src="{{ asset('images/logo-sipemal.svg') }}" alt="Logo SIPEMAL">

                <div class="brand-text">
                    <h2>SIPEMAL</h2>
                    <p>SISTEM PEMINJAMAN ALAT</p>
                </div>
            </div>

            <!-- Menu navigasi -->
            <nav class="sidebar-menu">
                <a href="{{ route('peminjam.dashboard') }}" class="menu-item">
                    <img src="{{ asset('images/logo-dashboard.svg') }}" alt="">
                    Dashboard
                </a>

                <a href="{{ route('peminjam.daftar-alat') }}" class="menu-item">
                    <img src="{{ asset('images/logo-daftaralat.svg') }}" alt="">
                    Daftar Alat
                </a>

                <a href="/peminjam/pengajuan" class="menu-item">
                    <img src="{{ asset('images/logo-plus.svg') }}" alt="">
                    Ajukan Peminjaman
                </a>

                <a href="/peminjam/pengembalian" class="menu-item active">
                    <img src="{{ asset('images/logo-panah.svg') }}" alt="">
                    Pengembalian
                </a>
            </nav>

           
            
<!-- Tombol logout -->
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

        <!-- Konten utama -->
        <main class="main-content">

            <!-- Navbar -->
           
<!-- Navbar -->
<header class="navbar">
    <h1>Daftar Pengembalian Alat</h1>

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


            <!-- Isi halaman pengembalian -->
            <section class="content">

                <!-- Judul dan deskripsi tabel -->
                <div class="section-heading">
                    <h2>Daftar Alat Yang Sedang Anda Pinjam</h2>
                    <p>
                        Berikut adalah daftar alat laboratorium aktif yang wajib
                        Anda kembalikan sesuai batas tenggat waktu.
                    </p>
                </div>

                <!-- Tabel daftar pengembalian -->
                <div class="table-container">
                    <table class="pengembalian-table">

                        <!-- Judul kolom -->
                        <thead>
                            <tr>
                                <th>ID PINJAM</th>
                                <th>NAMA ALAT</th>
                                <th>TANGGAL PINJAM</th>
                                <th>BATAS KEMBALI</th>
                                <th>STATUS</th>
                                <th>AKSI</th>
                            </tr>
                        </thead>

                        <!-- Data peminjaman sementara -->
                       
<tbody>
    @forelse ($peminjamans as $peminjaman)
        @php
            $pengembalian = $peminjaman->pengembalian;
            $statusKembali = $pengembalian?->status;
            $terlambat = now()->startOfDay()->gt(
                \Carbon\Carbon::parse($peminjaman->tanggal_kembali)->startOfDay()
            );
        @endphp

        <tr>
            <td>{{ $peminjaman->kode_peminjaman }}</td>

            <td class="nama-alat">
                {{ $peminjaman->alat->nama_alat ?? 'Alat tidak ditemukan' }}
                @if ($peminjaman->jumlah > 1)
                    (x{{ $peminjaman->jumlah }})
                @endif
            </td>

            <td>
                {{ \Carbon\Carbon::parse($peminjaman->tanggal_pinjam)->format('d M Y') }}
            </td>

            <td class="{{ $terlambat ? 'tanggal-terlambat' : 'tanggal-batas' }}">
                {{ \Carbon\Carbon::parse($peminjaman->tanggal_kembali)->format('d M Y') }}
            </td>

            <td>
                @if ($statusKembali === 'Menunggu Verifikasi')
                    <span class="status menunggu-verifikasi">
                        Menunggu Verifikasi
                    </span>
                @elseif ($statusKembali === 'Dikembalikan')
                    <span class="status dipinjam">
                        Dikembalikan
                    </span>
                @elseif ($terlambat)
                    <span class="status terlambat">Terlambat</span>
                @else
                    <span class="status dipinjam">Dipinjam</span>
                @endif
            </td>

            <td>
                @if ($pengembalian)
                    <button class="btn-kembalikan" type="button" disabled>
                        {{ $statusKembali === 'Dikembalikan' ? 'Sudah Dikembalikan' : 'Menunggu Verifikasi' }}
                    </button>
                @else
                    <form
                        action="{{ route('peminjam.pengembalian.store', $peminjaman->id) }}"
                        method="POST"
                        onsubmit="return confirm('Apakah kamu yakin ingin mengajukan pengembalian alat ini?')"
                    >
                        @csrf
                        <button type="submit" class="btn-kembalikan">
                            Kembalikan
                        </button>
                    </form>
                @endif
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="6" style="text-align: center; padding: 24px;">
                Belum ada peminjaman yang disetujui dan dapat dikembalikan.
            </td>
        </tr>
    @endforelse
</tbody>


                    </table>
                </div>

            </section>

        </main>

    </div>



</body>
</html>

