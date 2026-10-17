
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log Aktivitas - SIPEMAL</title>

    <style>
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

        /* Layout utama */
        .dashboard-container {
        display: flex;
        align-items: stretch;
        min-height: 100vh;
        width: 100%;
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

        /* Navigasi */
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

        .menu-icon {
            width: 17px;
            height: 17px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
            flex-shrink: 0;
        }

        /* Logout */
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
    font-size: 14px;
    font-weight: 400;
    color: #64748b;
}

/* Nama pengguna dibuat tebal. */
.profile-info span {
    font-size: 14px;
    font-weight: 700;
    color: #334155;
}



        /* Isi halaman */
        .content {
            padding: 26px 24px;
        }

        .page-header {
            margin-bottom: 20px;
        }

        .page-header p {
            font-size: 14px;
            color: #64748B;
        }

        /* Tabel aktivitas */
        .table-container {
            width: 100%;
            overflow-x: auto;
            border: 1px solid #E2E8F0;
            border-radius: 9px;
            background-color: #FFFFFF;
        }

        .activity-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            white-space: nowrap;
        }

        .activity-table th {
            padding: 13px 12px;
            background-color: #F8FAFC;
            color: #475569;
            font-size: 13px;
            font-weight: 600;
            border-bottom: 1px solid #E2E8F0;
        }

        .activity-table td {
            padding: 14px 12px;
            font-size: 14px;
            color: #475569;
            border-bottom: 1px solid #E2E8F0;
            white-space: normal;
            line-height: 1.5;
        }

        .activity-table tr:last-child td {
            border-bottom: none;
        }

        .activity-name {
            color: #2860ED !important;
            font-weight: 600;
        }

        .empty-state {
            text-align: center;
            color: #8793A8 !important;
            padding: 25px !important;
        }

        /* Responsif */
        @media (max-width: 1000px) {
            .sidebar {
                width: 210px;
                min-width: 210px;
            }

            .content {
                padding: 22px 18px;
            }
        }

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
        }
    </style>
</head>

<body>
<div class="dashboard-container">

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="sidebar-header">
            <img src="{{ asset('images/logo-sipemal.svg') }}" alt="Logo SIPEMAL">

            <div class="brand-text">
                <h2>SIPEMAL</h2>
                <p>SISTEM PEMINJAMAN ALAT</p>
            </div>
        </div>

         <nav class="sidebar-menu">
                <a href="{{ route('admin.dashboard') }}" class="menu-item">
                    <img src="{{ asset('images/logo-dashboard.svg') }}" alt="">
                    Dashboard
                </a>

                <a href="{{ route('admin.user') }}" class="menu-item">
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

                 <a href="{{ route('admin.log-aktivitas') }}" class="menu-item active">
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

    <!-- KONTEN UTAMA -->
    <main class="main-content">

        <!-- NAVBAR -->
       <header class="navbar">
    <h1>Log Aktivitas</h1>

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

        <!-- ISI LOG AKTIVITAS -->
        <section class="content">

            <div class="page-header">
                <p>
                    Histori aktivitas dan log transaksi peminjaman alat secara real-time
                </p>
            </div>

            <div class="table-container">
                <table class="activity-table">
                    <thead>
                        <tr>
                            <th style="width: 18%;">Waktu</th>
                            <th style="width: 15%;">User</th>
                            <th style="width: 20%;">Aktivitas</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>

                    
<tbody id="tabelAktivitas">
    @forelse ($aktivitas as $item)
        <tr>
            {{-- Waktu aktivitas dicatat --}}
            <td>
                {{ $item->created_at
                    ? $item->created_at->format('d M Y - H:i')
                    : '-' }}
            </td>

            {{-- Nama pengguna yang melakukan aktivitas --}}
            <td>{{ $item->user->name ?? 'Sistem' }}</td>

            {{-- Jenis aktivitas --}}
            <td class="activity-name">
                {{ $item->aktivitas }}
            </td>

            {{-- Keterangan aktivitas --}}
            <td>{{ $item->keterangan ?? '-' }}</td>
        </tr>
    @empty
        <tr>
            <td colspan="4" class="empty-state">
                Belum ada aktivitas.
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

