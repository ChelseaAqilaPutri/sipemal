
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pengajuan Peminjaman - SIPEMAL</title>

    <style>
        /* Mengatur tampilan dasar halaman */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 14px;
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

        .menu-item {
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
            width: 18px;
            height: 18px;
            object-fit: contain;
        }

        .menu-item:hover {
            background-color: #EAF2FF;
            color: #2860ED;
        }

        .menu-item.active {
            background-color: #2860ED;
            color: #FFFFFF;
        }

        .menu-item.active img {
            filter: brightness(0) invert(1);
        }

        /* Tombol logout di bagian bawah sidebar */
        .sidebar-footer {
            margin-top: auto;
            padding-top: 20px;
            border-top: 1px solid #E2E8F0;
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



        /* Navbar */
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

        /* Tombol pengaturan */
        .settings-button {
            width: 40px;
            height: 40px;
            border: 1px solid #E2E8F0;
            border-radius: 50%;
            background-color: #FFFFFF;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .settings-button img {
            width: 18px;
            height: 18px;
        }

        .navbar-divider {
            width: 1px;
            height: 38px;
            background-color: #E2E8F0;
        }

        /* Profil pengguna */
        .profile {
            display: flex;
            align-items: center;
            gap: 10px;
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
            margin-bottom: 3px;
        }

        .profile-info p {
            font-size: 10px;
            color: #94A3B8;
        }

        /* Nama pengguna dibuat tebal. */
.profile-info span {
    font-size: 14px;
    font-weight: 700;
    color: #334155;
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


        /* Area formulir */
        .content {
            padding: 25px 32px;
        }

        /* Kotak utama form */
        .form-container {
            max-width: 496px;
            margin: 0 auto;
            padding: 24px;
            background-color: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-radius: 14px;
        }

        /* Judul dan deskripsi */
        .form-header {
            margin-bottom: 18px;
        }

        .form-header h2 {
            font-size: 19px;
            margin-bottom: 6px;
        }

        .form-header p {
            font-size: 13px;
            color: #64748B;
            line-height: 1.5;
        }

        /* Garis pemisah */
        .form-container hr {
            border: none;
            border-top: 1px solid #E2E8F0;
            margin: 18px 0;
        }

        /* Label dan kolom input */
        .form-group {
            display: flex;
            flex-direction: column;
            flex: 1;
            min-width: 0;
            margin-bottom: 14px;
        }

        .form-group label {
            font-size: 12px;
            font-weight: 600;
            color: #475569;
            margin-bottom: 6px;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            height: 40px;
            padding: 0 12px;
            border: 1px solid #E2E8F0;
            border-radius: 7px;
            background-color: #F8FAFC;
            color: #1E293B;
            font-size: 13px;
            outline: none;
        }

        /* Menyusun dua kolom input */
        .form-row {
            display: grid;
              grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        /* Tombol aksi form */
        .form-actions {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 10px;
        }

        /* Jarak antar elemen form */
.form-group {
    margin-bottom: 15px;
}

/* Tombol aksi */
.form-actions button {
    font-size: 12px;
    padding: 9px 16px;
}

        /* Memperbesar area form */
       .form-card {
     width: 100%;
    max-width: 700px;
    padding: 30px;
    margin: 25px auto;
    background-color: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 16px;
}

        .btn-batal,
        .btn-ajukan {
            border: none;
            border-radius: 6px;
            padding: 7px 13px;
            font-size: 11px;
            text-decoration: none;
            cursor: pointer;
        }

        .btn-batal {
            background-color: #F1F5F9;
            color: #1E293B;
        }

        .btn-ajukan {
            background-color: #2860ED;
            color: #FFFFFF;
        }

        /* Menyesuaikan tampilan layar kecil */
        @media (max-width: 700px) {
            .dashboard-container {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
            }

            .main-content {
                width: 100%;
            }

            .navbar {
                padding: 0 16px;
                gap: 10px;
            }

            .navbar h1 {
                font-size: 16px;
            }

            .content {
                padding: 20px 16px;
            }

            .form-row {
                flex-direction: column;
                gap: 0;
            }
        }

        /* Merapatkan jarak khusus menu pengajuan dan pengembalian */
.sidebar-menu .menu-item:nth-child(3),
.sidebar-menu .menu-item:nth-child(4) {
    margin-top: -4px;
}
    </style>
</head>

<body>

    <div class="dashboard-container">

        <!-- Sidebar navigasi peminjam -->
        <aside class="sidebar">

            <!-- Logo dan nama aplikasi -->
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

                <a href="{{ url('/peminjam/pengajuan') }}" class="menu-item active">
                    <img src="{{ asset('images/logo-plus.svg') }}" alt="">
                    Ajukan Peminjaman
                </a>

                <a href="{{ url('/peminjam/pengembalian') }}" class="menu-item">
                    <img src="{{ asset('images/logo-panah.svg') }}" alt="">
                    Pengembalian
                </a>
            </nav>

            <!-- Tombol logout -->
            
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

            <!-- Navbar halaman -->
           
<!-- Navbar -->
<header class="navbar">
    <h1>Form Pengajuan Peminjaman</h1>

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


            <!-- Isi halaman pengajuan -->
            <section class="content">

                <div class="form-container">

                    <!-- Judul dan deskripsi form -->
                    <div class="form-header">
                        <h2>Input Data Peminjaman</h2>
                        <p>Isi formulir di bawah ini dengan lengkap untuk memproses peminjaman alat.</p>
                    </div>

                    <hr>

                    <!-- Formulir pengajuan -->            
                   <form id="formPengajuan" action="{{ route('peminjam.pengajuan.store') }}" method="POST">
                   @csrf


                        <!-- Nama peminjam -->
                        <div class="form-group">
                            <label for="nama">Nama Lengkap Peminjam</label>
                            <input
                                type="text"
                                id="nama"
                                name="nama"
                                value="{{ auth()->user()->name }}"
                                readonly
                            >
                        </div>

                        <!-- Pilihan alat -->
                        <!-- Pilihan alat: value harus ID database -->
<div class="form-group">
    <label for="alat">Pilih Alat Yang Ingin Dipinjam</label>

    <select id="alat" name="alat_id" required>
        @foreach ($alats as $alat)
            <option value="{{ $alat->id }}"
                {{ old('alat_id') == $alat->id ? 'selected' : '' }}>
                {{ $alat->nama_alat }} — Stok: {{ $alat->jumlah }}
            </option>
        @endforeach
    </select>
</div>


                        <!-- Jumlah dan tujuan -->
                        <div class="form-row">

                            <div class="form-group">
                                <label for="jumlah">Jumlah Alat (Unit)</label>
                                <input 
                                type="number" 
                                id="jumlah" 
                                name="jumlah" 
                                value="1" 
                                min="1" 
                                required>
                            </div>

                            <div class="form-group">
                                <label for="tujuan">Tujuan Penggunaan</label>
                                <input 
                                type="text" 
                                id="tujuan" 
                                name="tujuan"
                                value="Praktek Dokumentasi Kelas" 
                                required>
                                </div>

                        </div>

                        <!-- Tanggal pinjam dan kembali -->
                        <div class="form-row">

                            <div class="form-group">
                                <label for="tanggal-pinjam">Tanggal Pinjam</label>
                                
                                <input
                                 type="date"
                                 id="tanggal-pinjam"
                                 name="tanggal_pinjam"
                                 value="{{ old('tanggal_pinjam', date('Y-m-d')) }}"
                                 required
                                >

                            </div>

                            <div class="form-group">
                                <label for="tanggal-kembali">Tanggal Kembali (Batas)</label>
                                
                            <input
                              type="date"
                              id="tanggal-kembali"
                              name="tanggal_kembali"
                             value="{{ old('tanggal_kembali', date('Y-m-d', strtotime('+3 days'))) }}"
                             required
                            >

                            </div>

                        </div>

                        <hr>

                        <!-- Tombol form -->
                        <div class="form-actions">
                            <a href="{{ route('peminjam.daftar-alat') }}" class="btn-batal">
                                Batal
                            </a>

                            <button type="submit" class="btn-ajukan">
                                Ajukan Peminjaman
                            </button>
                        </div>

                    </form>

                </div>

            </section>

        </main>

    </div>

    
<script> 
    // 1. Mengambil pilihan alat dari halaman Daftar Alat
    //    jika sebelumnya pengguna menekan tombol Pinjam.
    const idAlatDipilih = localStorage.getItem('alatDipilih');
    const dropdownAlat = document.getElementById('alat');

    if (idAlatDipilih && dropdownAlat) {
        dropdownAlat.value = idAlatDipilih;
        localStorage.removeItem('alatDipilih');
    }

    // 2. Mengambil form pengajuan.
    const formPengajuan = document.getElementById('formPengajuan');

    // 3. Meminta konfirmasi sebelum form dikirim ke Laravel.
    formPengajuan.addEventListener('submit', function (event) {
        const pilihanAlat = document.getElementById('alat');
        const namaAlat =
            pilihanAlat.options[pilihanAlat.selectedIndex].text;

        const jumlah = Number(
            document.getElementById('jumlah').value
        );

        const tujuan =
            document.getElementById('tujuan').value.trim();

        const tanggalPinjam =
            document.getElementById('tanggal-pinjam').value.trim();

        const tanggalKembali =
            document.getElementById('tanggal-kembali').value.trim();

        // 4. Validasi sederhana sebelum data dikirim.
        if (
            !pilihanAlat.value ||
            !tujuan ||
            !tanggalPinjam ||
            !tanggalKembali
        ) {
            event.preventDefault();
            alert('Mohon lengkapi semua data pengajuan.');
            return;
        }

        if (!Number.isInteger(jumlah) || jumlah < 1) {
            event.preventDefault();
            alert('Jumlah alat minimal 1 unit.');
            return;
        }

        // Memastikan tanggal kembali tidak lebih awal dari tanggal pinjam.
if (tanggalKembali < tanggalPinjam) {
    event.preventDefault();
    alert('Tanggal kembali tidak boleh lebih awal dari tanggal pinjam.');
    return;
}

        // 5. Jika pengguna membatalkan konfirmasi,
        //    pengiriman form dihentikan.
        const konfirmasi = confirm(
            'Ajukan peminjaman ' + namaAlat +
            ' sebanyak ' + jumlah + ' unit?'
        );

        if (!konfirmasi) {
            event.preventDefault();
        }

        // Jika dikonfirmasi, form dikirim dengan POST
        // ke route Laravel. Tidak menyimpan ke localStorage.
    });
</script>


</body>
</html>


