
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Peminjaman Alat - SIPEMAL</title>

    <style>
        /* Mengatur tampilan dasar halaman */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #ffffff;
            color: #172033;
        }

        /* Sidebar di sebelah kiri */
        
/* Sidebar tetap di sisi kiri dan setinggi layar. */
.sidebar {
    width: 240px;
    height: 100vh;
    position: fixed;
    top: 0;
    left: 0;
    background: #f8fafc;
    border-right: 1px solid #e2e8f0;
    padding: 22px 14px;
    display: flex;
    flex-direction: column;
    overflow-y: auto;
    overflow-x: hidden;
    z-index: 100;
}


        /* Logo dan nama aplikasi */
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

        /* Menu navigasi sidebar */
        
/* Mengatur susunan menu navigasi */
.menu {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

/* Mengatur tampilan setiap menu */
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

/* Mengatur ukuran ikon */
.menu a img {
    width: 16px;
    height: 16px;
    object-fit: contain;
    flex-shrink: 0;
}

/* Efek saat kursor diarahkan ke menu yang tidak aktif */
.menu a:not(.active):hover {
    background: #eaf0ff;
    color: #475569;
}

/* Tampilan menu yang sedang aktif */
.menu a.active {
    background: #2860ed;
    color: white;
}

/* Mengubah ikon pada menu aktif menjadi putih */
.menu a.active img {
    filter: brightness(0) invert(1);
}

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


/* Form Logout */
.logout-form {
    margin-top: auto;
    padding: 0;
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


        /* Bagian utama di sebelah kanan sidebar */
        .main {
            margin-left: 240px;
            min-height: 100vh;
        }

        /* Navbar bagian atas */
        .navbar {
            height: 70px;
            padding: 0 32px;
            background-color: #FFFFFF;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid #e2e8f0;
            position: sticky;
            top: 0;
            z-index: 99;
        }

        .navbar h1 {
            font-size: 20px;
            font-weight: 600;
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


        /* Area konten halaman */
        .content {
            padding: 28px 32px;
        }

        /* Kotak filter tanggal */
        .filter-box {
            padding: 16px;
            border: 1px solid #e2e8f0;
            background: #f8fafc;
            border-radius: 8px;
            display: flex;
            align-items: end;
            gap: 12px;
            margin-bottom: 16px;
        }

        .date-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .date-group label {
            font-size: 12px;
            font-weight: 600;
            color: #475569;
        }

        .date-group input {
            height: 36px;
            width: 180px;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            background: white;
            padding: 0 10px;
            font-size: 12px;
            color: #172033;
        }

        /* Tombol filter dan cetak */
        .btn {
    height: 36px;
    padding: 0 16px;
    border-radius: 6px;
    border: 1px solid #e2e8f0;
    font-family: Arial, sans-serif;
    font-size: 14px;
    font-weight: normal;
    color: #334155;
    cursor: pointer;
}

        .btn-primary {
            background: #2860ed;
            color: white;
            border-color: #2860ed;
        }

        .btn-secondary {
            background: white;
            color: #334155;
        }

        .btn:hover {
            opacity: 0.9;
        }

        /* Kotak tabel laporan */
        .table-container {
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            overflow: hidden;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        thead {
            background: #f8fafc;
        }

        th, td {
            padding: 14px 12px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 12px;
        }

        th {
            font-weight: 600;
            color: #475569;
        }

        td {
            color: #172033;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        /* Label status pada tabel */
        .status {
            display: inline-block;
            padding: 4px 7px;
            border-radius: 4px;
            font-size: 11px;
        }

        .status-selesai {
            background: #ecfdf3;
            color: #16a34a;
        }

        .status-ditolak {
            background: #fef2f2;
            color: #ef4444;
        }

        /* Penyesuaian tampilan untuk layar kecil */
        @media (max-width: 900px) {
            .sidebar {
                width: 200px;
            }

            .main {
                margin-left: 200px;
            }

            .content {
                padding: 20px;
            }

            .filter-box {
                flex-wrap: wrap;
            }

            .table-container {
                overflow-x: auto;
            }

            table {
                min-width: 650px;
            }
        }

        /* Mengatur tampilan saat laporan dicetak */
        @media print {
            .sidebar,
            .filter-box,
            .profile {
                display: none;
            }

            .main {
                margin-left: 0;
            }

            .navbar {
                border: none;
            }

            .content {
                padding: 10px;
            }
        }
    </style>
</head>

<body>

    <!-- Sidebar navigasi -->
    <aside class="sidebar">

        <!-- Logo SIPEMAL -->
        <div class="brand">
            <img src="{{ asset('images/logo-sipemal.svg') }}" alt="Logo SIPEMAL">

            <div>
                <div class="brand-name">SIPEMAL</div>
                <div class="brand-subtitle">SISTEM PEMINJAMAN ALAT</div>
            </div>
        </div>

        <!-- Daftar menu -->
        <nav class="menu">
    <a href="/dashboard">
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

    <a href="/laporan" class="active">
        <img src="{{ asset('images/logo-laporan.svg') }}" alt="">
        Laporan
    </a>
</nav>

        <!-- Logout -->
        <form action="{{ route('logout') }}" method="POST" class="logout-form">
          @csrf

            <button type="submit" class="logout">
         <img src="{{ asset('images/logo-logout.svg') }}" alt="">
         Logout
         </button>
      </form>
    </aside>


    <!-- Konten utama -->
    <main class="main">

        
           
<!-- Navbar bagian atas -->
<header class="navbar">
    <h2>Laporan</h2>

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



        <!-- Isi halaman laporan -->
        <section class="content">

            <!-- Filter tanggal laporan -->
            
<form class="filter-box" method="GET" action="{{ route('petugas.laporan') }}">

    <div class="date-group">
        <label for="tanggal_awal">Tanggal Awal</label>
        <input
            type="date"
            id="tanggal_awal"
            name="tanggal_awal"
            value="{{ $tanggalAwal ?? '' }}"
        >
    </div>

    <div class="date-group">
        <label for="tanggal_akhir">Tanggal Akhir</label>
        <input
            type="date"
            id="tanggal_akhir"
            name="tanggal_akhir"
            value="{{ $tanggalAkhir ?? '' }}"
        >
    </div>

    <button type="submit" class="btn btn-primary">
        Tampilkan
    </button>

   
<button
    type="button"
    class="btn btn-secondary"
    onclick="cetakLaporan()"
>
    <img
        src="{{ asset('images/logo-printer.svg') }}"
        alt=""
        class="printer-icon"
    >
    Cetak Laporan
</button>
</form>



            <!-- Tabel data laporan -->
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Peminjam</th>
                            <th>Alat</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    
<tbody>
    @forelse ($peminjamans as $peminjaman)
        <tr>
            <td>
                <strong>{{ $peminjaman->kode_peminjaman }}</strong>
            </td>

            <td>
                {{ $peminjaman->user->name ?? '-' }}
            </td>

            <td>
                {{ $peminjaman->alat->nama_alat ?? '-' }}
            </td>

            <td>
                {{ $peminjaman->tanggal_pinjam
                    ? \Carbon\Carbon::parse($peminjaman->tanggal_pinjam)->format('d M Y')
                    : '-' }}
            </td>

            <td>
                @if ($peminjaman->status === 'Dikembalikan')
                    <span class="status status-selesai">
                        Dikembalikan
                    </span>
                @elseif ($peminjaman->status === 'Ditolak')
                    <span class="status status-ditolak">
                        Ditolak
                    </span>
                @else
                    <span class="status">
                        {{ $peminjaman->status }}
                    </span>
                @endif
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="5" style="text-align: center; padding: 24px;">
                Tidak ada data peminjaman pada periode ini.
            </td>
        </tr>
    @endforelse
</tbody>

                </table>
            </div>

        </section>
    </main>

    
<script>
    // Catat permintaan cetak sebelum membuka dialog cetak.
    function cetakLaporan() {
        const formData = new FormData();

        formData.append(
            '_token',
            '{{ csrf_token() }}'
        );

        formData.append(
            'tanggal_awal',
            document.getElementById('tanggal_awal').value
        );

        formData.append(
            'tanggal_akhir',
            document.getElementById('tanggal_akhir').value
        );

        fetch('{{ route("petugas.laporan.cetak") }}', {
            method: 'POST',
            body: formData,
            headers: {
                'Accept': 'application/json'
            }
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Gagal mencatat aktivitas cetak.');
            }

            window.print();
        })
        .catch(error => {
            alert('Aktivitas cetak gagal dicatat. Silakan coba lagi.');
            console.error(error);
        });
    }
</script>


</body>
</html>

