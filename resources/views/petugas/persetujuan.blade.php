
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Persetujuan Peminjaman - SIPEMAL</title>

    <style>
        /* Mengatur tampilan dasar seluruh halaman */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #f8fafc;
            color: #1e293b;
        }

        /* Membuat sidebar di sebelah kiri */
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

        /* Mengatur logo dan nama aplikasi */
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

.logo h3 {
    font-size: 15px;
    font-weight: bold;
}

.logo p {
    font-size: 10px;
    color: #94a3b8;
    margin-top: 3px;
}

        /* Mengatur daftar menu sidebar */
        .menu {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .menu a {
            text-decoration: none;
            color: #475569;
            font-size: 9px;
            padding: 9px 8px;
            border-radius: 5px;
            display: flex;
            align-items: center;
            gap: 7px;
        }

        /* Memberi warna biru pada menu yang sedang dibuka */
        .menu a.active {
            background-color: #2864ed;
            color: white;
        }

        /* Efek hover untuk menu yang tidak aktif */
.menu a:not(.active):hover {
    background: #eaf0ff;
    color: #475569;
}

        /* Membuat ikon menu aktif menjadi putih */
.menu a.active img {
    filter: brightness(0) invert(1);
}



        /* Mengatur area utama agar tidak tertutup sidebar */
        .main {
            margin-left: 160px;
            min-height: 100vh;
            background-color: white;
        }

      

       
/* Profil pengguna Petugas */
.user-info {
    display: flex;
    align-items: center;
    gap: 12px;
    text-align: right;
}

/* Nama pengguna dibuat tebal. */
.user-info h4 {
    font-size: 14px;
    font-weight: 700;
    color: #334155;
    margin-bottom: 3px;
}

/* Role pengguna di bawah nama. */
.user-info p {
    font-size: 12px;
    font-weight: 400;
    color: #64748B;
    margin-top: 0;
}

/* Avatar dengan warna yang sama seperti Admin. */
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


        /* Mengatur isi halaman */
        .content {
            padding: 22px 20px;
        }

        .description {
    font-size: 13px;
    color: #64748b;
    margin-bottom: 12px;
}

/* Membuat tabel dengan garis dan sudut membulat */
.table-container {
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    overflow: hidden;
}

table {
    width: 100%;
    border-collapse: collapse;
    font-size: 13px;
}

/* Mengatur bagian kepala tabel */
thead {
    background-color: #f8fafc;
}

th, td {
    padding: 14px 12px;
    border-bottom: 1px solid #e2e8f0;
}

th {
    font-weight: 600;
    color: #475569;
}

td {
    color: #172033;
}
        

        /* Membuat label status menunggu */
       .status {
    display: inline-block;
    padding: 5px 8px;
    border-radius: 5px;
    font-size: 12px;
}

.btn {
    font-size: 12px;
}

        /* Mengatur tombol Setujui dan Tolak */
        .aksi {
            display: flex;
            gap: 5px;
        }

        .aksi button {
            border: none;
            padding: 6px 10px;
            border-radius: 5px;
            color: white;
            font-size: 8px;
            cursor: pointer;
        }

        .setujui {
            background-color: #2864ed;
        }

        .tolak {
            background-color: #dc2626;
        }

        /* Mengubah warna tombol saat diarahkan kursor */
        .setujui:hover {
            background-color: #1d50c9;
        }

        .tolak:hover {
            background-color: #b91c1c;
        }

        
/* Sidebar */
.sidebar {
    width: 240px;
    height: 100vh;
    position: fixed;
    top: 0;
    left: 0;
    background: #f8fafc;
    border-right: 1px solid #e2e8f0;
    padding: 20px 16px;
    display: flex;
    flex-direction: column;
    overflow-y: auto;
    overflow-x: hidden;
    z-index: 100;
}


/* Logo aplikasi */
.brand {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 48px;
    padding: 4px 8px;
}

.brand img {
    width: 32px;
    height: 32px;
    object-fit: contain;
}

.brand-name {
    font-size: 15px;
    font-weight: bold;
    color: #172033;
}

.brand-subtitle {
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

/* Logout */
/* Mengatur tampilan tombol Logout */
.logout {
    margin-top: auto;
    padding: 12px;
    color: #ef4444;
    font-family: Arial, sans-serif;
    font-size: 14px;
    font-weight: normal;
    text-decoration: none;
    display: flex;
    align-items: center;
    gap: 8px;
}

/* Menjaga tampilan Logout saat kursor diarahkan */
.logout:hover {
    color: #ef4444;
    text-decoration: none;
}

/* Area utama */
.main {
    margin-left: 240px;
    min-height: 100vh;
    width: calc(100% - 240px);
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

.navbar h1 {
    font-size: 20px;
    font-weight: 600;
}

.navbar h2 {
    font-size: 20px;
    font-weight: 600;
    margin: 0;
}


/* Profil pengguna Petugas */
.user-info {
    display: flex;
    align-items: center;
    gap: 12px;
    text-align: right;
}

/* Nama pengguna dibuat tebal. */
.user-info h4 {
    font-size: 14px;
    font-weight: 700;
    color: #334155;
    margin-bottom: 3px;
}

/* Role pengguna di bawah nama. */
.user-info p {
    font-size: 12px;
    font-weight: 400;
    color: #64748B;
    margin-top: 0;
}

/* Avatar dengan warna yang sama seperti Admin. */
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
}

.description {
    font-size: 13px;
    margin-bottom: 20px;
}

/* Memperbesar tulisan pada tabel */
table {
    font-size: 12px;
}

th {
    padding: 15px 12px;
}

td {
    padding: 18px 12px;
}

/* Memperbesar label status */
.status {
    padding: 5px 9px;
    font-size: 11px;
}

/* Memperbesar tombol aksi */
.aksi {
    gap: 8px;
}

.aksi button {
    padding: 9px 13px;
    font-size: 11px;
}

/* Memperbesar tulisan logout */
.logout {
    font-size: 12px;
    padding: 12px 10px;
}


/* Form Logout */
.logout-form {
    margin-top: auto;
    padding-top: 12px;
    border-top: 1px solid #e2e8f0;
    width: 100%;
}

/* Tombol Logout */
button.logout {
    width: 100%;
    margin-top: 0;
    padding: 12px 10px;
    background: transparent;
    border: none;
    border-radius: 0;
    color: #ef4444;
    font-family: Arial, sans-serif;
    font-size: 14px;
    font-weight: normal;
    text-decoration: none;
    text-align: left;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 8px;
}

/* Ikon Logout */
button.logout img {
    width: 16px;
    height: 16px;
    object-fit: contain;
    flex-shrink: 0;
}

/* Efek hover */
button.logout:hover {
    color: #ef4444;
    background: transparent;
}

    </style>
</head>

<body>

    <!-- Sidebar berisi logo dan menu navigasi -->
    <aside class="sidebar">

        <div class="logo">
            <!-- Mengambil logo SIPemal dari folder public -->
            <img src="{{ asset('images/logo-sipemal.svg') }}" alt="Logo SIPemal">

            <div>
                <h3>SIPEMAL</h3>
                <p>SISTEM PEMINJAMAN ALAT</p>
            </div>
        </div>

        <!-- Menu untuk berpindah halaman -->
        <nav class="menu">
    <a href="/dashboard">
        <img src="{{ asset('images/logo-dashboard.svg') }}" alt="">
        Dashboard
    </a>

    <a href="/persetujuan" class="active">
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

        <form action="{{ route('logout') }}" method="POST" class="logout-form">
         @csrf

           <button type="submit" class="logout">
            <img src="{{ asset('images/logo-logout.svg') }}" alt="">
            Logout
             </button>
          </form>
    </aside>

    <!-- Bagian utama halaman -->
    <main class="main">

       
<!-- Navbar bagian atas -->
<header class="navbar">
    <h2>Persetujuan Peminjaman</h2>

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


        <!-- Bagian konten persetujuan -->
        <section class="content">

            <p class="description">
                Daftar pengajuan peminjaman alat dari siswa/guru yang memerlukan persetujuan petugas.
            </p>

            <!-- Tabel berisi data contoh pengajuan peminjaman -->
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Peminjam</th>
                            <th>Alat</th>
                            <th>Tanggal Pinjam</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>


<tbody>
    {{-- Menampilkan pengajuan dari database --}}
    @forelse ($peminjamans as $peminjaman)
        <tr>
            {{-- Kode pengajuan --}}
            <td>
                <strong>{{ $peminjaman->kode_peminjaman }}</strong>
            </td>

            {{-- Nama peminjam --}}
            <td>{{ $peminjaman->user->name ?? '-' }}</td>

            {{-- Nama alat --}}
            <td>{{ $peminjaman->alat->nama_alat ?? '-' }}</td>

            {{-- Tanggal pinjam --}}
            <td>
                {{ \Carbon\Carbon::parse($peminjaman->tanggal_pinjam)->format('d M Y') }}
            </td>

            {{-- Status pengajuan --}}
            <td>
                <span class="status">
                    {{ $peminjaman->status }}
                </span>
            </td>

            {{-- Tombol aksi Petugas --}}
            <td>
                <div class="aksi">
                    {{-- Tombol Setujui --}}
                    <form
                        action="{{ route('petugas.persetujuan.setujui', $peminjaman->id) }}"
                        method="POST"
                    >
                        @csrf
                        <button type="submit" class="setujui">
                            Setujui
                        </button>
                    </form>

                    {{-- Tombol Tolak --}}
                    <form
                        action="{{ route('petugas.persetujuan.tolak', $peminjaman->id) }}"
                        method="POST"
                    >
                        @csrf
                        <button type="submit" class="tolak">
                            Tolak
                        </button>
                    </form>
                </div>
            </td>
        </tr>
    @empty
        {{-- Ditampilkan jika belum ada pengajuan --}}
        <tr>
            <td colspan="6" style="text-align: center; padding: 24px;">
                Belum ada pengajuan peminjaman yang menunggu persetujuan.
            </td>
        </tr>
    @endforelse
</tbody>

                </table>
            </div>

        </section>
    </main>


</body>
</html>

