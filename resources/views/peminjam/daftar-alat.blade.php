<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Alat - SIPEMAL</title>

    <style>
        
/* Latar belakang area daftar alat */
.content {
    background-color: #F8FAFC;
    min-height: calc(100vh - 70px);
}

/* Pencarian, filter, dan jumlah data */
.toolbar {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 18px;
}

/* Kotak pencarian */
.search-box {
    width: 218px;
    height: 36px;
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 0 10px;
    background-color: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 6px;
}

.search-icon {
    color: #94A3B8;
    font-size: 20px;
}

.search-box input {
    width: 100%;
    border: none;
    outline: none;
    font-size: 11px;
    color: #1E293B;
}

.search-box input::placeholder {
    color: #94A3B8;
}

/* Tombol ikon pencarian */
.search-button {
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 0;
    border: none;
    background: transparent;
    cursor: pointer;
    flex-shrink: 0;
}

/* Ukuran logo pencarian */
.search-button img {
    width: 16px;
    height: 16px;
    object-fit: contain;
}

/* Filter kategori */
.filter-box select {
    height: 36px;
    padding: 0 10px;
    border: 1px solid #E2E8F0;
    border-radius: 6px;
    background-color: #FFFFFF;
    color: #475569;
    font-size: 11px;
    outline: none;
}

/* Informasi jumlah data */
.total-data {
    margin-left: auto;
    font-size: 11px;
    color: #64748B;
}

/* Pembungkus tabel */
.table-container {
    width: 100%;
    overflow-x: auto;
    background-color: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 10px;
}

/* Tabel daftar alat */
.alat-table {
    width: 100%;
    border-collapse: collapse;
    text-align: left;
    font-size: 11px;
    white-space: nowrap;
}

/* Judul kolom */
.alat-table thead {
    background-color: #F8FAFC;
}

.alat-table th {
    padding: 13px 18px;
    color: #475569;
    font-size: 10px;
    font-weight: 600;
}

/* Isi tabel */
.alat-table td {
    padding: 12px 18px;
    border-top: 1px solid #E2E8F0;
    color: #475569;
}

/* Nama alat */
.alat-table .nama-alat {
    color: #1E293B;
    font-weight: 600;
}

/* Gambar alat pada tabel peminjam */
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
    background-color: #F1F5F9;
    color: #94A3B8;
    border-radius: 6px;
    font-size: 10px;
}

/* Jumlah alat */
.alat-table .jumlah-alat {
    color: #1E293B;
    font-weight: 600;
}

/* Label kondisi alat */
.kondisi {
    display: inline-block;
    padding: 3px 7px;
    border-radius: 4px;
    font-size: 9px;
}

/* Kondisi alat: Baik */
.kondisi.baik {
    background-color: #D1FAE5;
    color: #047857;
}

/* Kondisi alat: Cukup Baik */
.kondisi.cukup {
    background-color: #DBEAFE;
    color: #1D4ED8;
}

/* Kondisi alat: Rusak Ringan */
.kondisi.rusak-ringan {
    background-color: #FEF3C7;
    color: #B45309;
}

/* Kondisi alat: Rusak Berat */
.kondisi.rusak-berat {
    background-color: #FEE2E2;
    color: #B91C1C;
}


/* Tombol pinjam */
.btn-pinjam {
    padding: 5px 12px;
    border: none;
    border-radius: 5px;
    background-color: #2860ED;
    color: #FFFFFF;
    font-size: 10px;
    cursor: pointer;
}

.btn-pinjam:hover {
    background-color: #1D4ED8;
}

.btn-sedang-pinjam{
    padding: 5px 12px;
    border: none;
    border-radius: 5px;
    background-color: #B91C1C;
    color: #FFFFFF;
    font-size: 10px;
    cursor: pointer;
}

/* Tampilan layar kecil */
@media (max-width: 600px) {
    .toolbar {
        flex-wrap: wrap;
    }

    .search-box {
        width: 100%;
    }

    .total-data {
        width: 100%;
        margin-left: 0;
    }

    .table-container {
        overflow-x: auto;
    }
}

/* Mengatur ulang tampilan dasar */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    background-color: #F8FAFC;
    color: #1E293B;
}

/* Tata letak sidebar dan konten */
.dashboard-container {
    display: flex;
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

/* Menu navigasi */
.sidebar-menu,
.menu {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.sidebar-menu .menu-item,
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
    transition: background-color 0.2s;
}

.sidebar-menu .menu-item img,
.menu a img {
    width: 16px;
    height: 16px;
    object-fit: contain;
    flex-shrink: 0;
}

/* Efek hover dan menu aktif */
.sidebar-menu .menu-item:not(.active):hover,
.menu a:not(.active):hover {
    background-color: #EAF0FF;
    color: #475569;
}

.sidebar-menu .menu-item.active,
.menu a.active {
    background-color: #2860ED;
    color: #FFFFFF;
}

.sidebar-menu .menu-item.active img,
.menu a.active img {
    filter: brightness(0) invert(1);
}

/* Logout */
.sidebar-footer {
    margin-top: auto;
    padding-top: 12px;
    border-top: 1px solid #E2E8F0;
}

.sidebar-footer a,
.sidebar .logout {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 12px;
    color: #EF4444;
    font-size: 14px;
    text-decoration: none;
}


.sidebar-footer .logout-form {
    margin: 0;
    padding: 0;
    width: 100%;
}

.sidebar-footer button.logout {
    width: 100%;
    background: transparent;
    border: none;
    font-family: Arial, sans-serif;
    text-align: left;
    cursor: pointer;
}

.sidebar-footer button.logout img {
    width: 16px;
    height: 16px;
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
    margin-bottom: 0;
    background-color: #FFFFFF;
    position: sticky;
    top: 0;
    z-index: 99;
}

.navbar h1,
.navbar h2 {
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

/* Garis pemisah */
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

/* Menyusun nama dan role secara vertikal. */
.profile-info {
    display: flex;
    flex-direction: column;
    align-items: flex-end;
    gap: 3px;
}


/* Konten daftar alat */
.content {
    padding: 24px;
    min-height: calc(100vh - 54px);
}

/* Tombol pengaturan di navbar */
.settings-button {
    width: 38px;
    height: 38px;
    border: 1px solid #E2E8F0;
    background-color: #FFFFFF;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 0;
    cursor: pointer;
}

/* Ukuran ikon pengaturan */
.settings-button img {
    width: 16px;
    height: 16px;
    object-fit: contain;
}

/* Garis pemisah antara pengaturan dan profil */
.navbar-divider {
    width: 1px;
    height: 38px;
    background-color: #E2E8F0;
}

.btn-status-menunggu {
    background-color: #FEF3C7;
    color: #92400E;
    cursor: default;
}


.gambar-alat {
    transition: transform 0.2s ease;
}

.gambar-alat:hover {
    transform: scale(1.08);
}

/* Tombol untuk membuka preview gambar */
.preview-trigger {
    border: none;
    background: transparent;
    padding: 0;
    cursor: pointer;
}

.preview-trigger .gambar-alat {
    transition: transform 0.2s ease;
}

.preview-trigger:hover .gambar-alat {
    transform: scale(1.08);
}

/* Latar belakang popup */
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

/* Gambar besar di popup */
.lightbox img {
    max-width: 90%;
    max-height: 85vh;
    object-fit: contain;
    border-radius: 8px;
}

/* Tombol tutup */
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

            <a href="{{ route('peminjam.daftar-alat') }}" class="menu-item active">
             <img src="{{ asset('images/logo-daftaralat.svg') }}" alt="">
             Daftar Alat
            </a>

            <a href="/peminjam/pengajuan" class="menu-item">
                <img src="{{ asset('images/logo-plus.svg') }}" alt="">
                Ajukan Peminjaman
            </a>

            <a href="/peminjam/pengembalian" class="menu-item">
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


        <!-- Isi halaman daftar alat -->
        <section class="content">

        
<!-- Bagian pencarian, filter kategori, dan jumlah data -->
<form action="{{ route('peminjam.daftar-alat') }}" method="GET" class="toolbar">

    <!-- Kolom pencarian berdasarkan nama alat -->
   
<div class="search-box">
    <!-- Ikon pencarian yang bisa diklik -->
    <button type="submit" class="search-button" aria-label="Cari alat">
        <img src="{{ asset('images/logo-search.svg') }}" alt="">
    </button>

    <!-- Input pencarian nama alat -->
    <input
        type="text"
        name="cari"
        placeholder="Cari nama alat..."
        value="{{ request('cari') }}"
    >
</div>


    <!-- Filter kategori dari database -->
    <div class="filter-box">
        <select name="kategori" onchange="this.form.submit()">
            <option value="semua" {{ request('kategori', 'semua') === 'semua' ? 'selected' : '' }}>
                Kategori: Semua
            </option>

            @foreach ($kategoris as $kategori)
                <option
                    value="{{ $kategori->id }}"
                    {{ (string) request('kategori') === (string) $kategori->id ? 'selected' : '' }}
                >
                    {{ $kategori->nama_kategori }}
                </option>
            @endforeach
        </select>
    </div>

    <!-- Jumlah data sesuai hasil filter -->
    <p class="total-data">Total: {{ $alats->count() }} entri alat</p>

</form>


<!-- Tabel daftar alat -->
 
<!-- Tabel daftar alat dari database -->
<div class="table-container">
    <table class="alat-table">

        <!-- Judul kolom -->
        <thead>
            <tr>
                <th>ID ALAT</th>
                <th>GAMBAR</th>
                <th>NAMA ALAT</th>
                <th>KATEGORI</th>
                <th>JUMLAH</th>
                <th>KONDISI</th>
                <th>AKSI</th>
            </tr>
        </thead>

        <!-- Isi tabel diambil dari database -->
        <tbody>
            @forelse ($alats as $alat)
                <tr>
                    <!-- Kode alat -->
                    <td>{{ $alat->kode_alat }}</td>

                    <!-- Gambar alat -->
                   <td>
                    
                    @if ($alat->gambar)
    <button
        type="button"
        class="preview-trigger"
        onclick="bukaPreview(
            '{{ asset('storage/' . $alat->gambar) }}',
            '{{ addslashes($alat->nama_alat) }}'
        )"
        title="Lihat gambar {{ $alat->nama_alat }}"
    >
        <img
            src="{{ asset('storage/' . $alat->gambar) }}"
            alt="{{ $alat->nama_alat }}"
            class="gambar-alat"
        >
    </button>
@else
    <div class="gambar-kosong">
        Belum ada
    </div>
@endif
</td>

                    <!-- Nama alat -->
                    <td class="nama-alat">
                        {{ $alat->nama_alat }}
                    </td>

                    <!-- Nama kategori dari relasi Kategori -->
                    <td>
                        {{ $alat->kategori->nama_kategori ?? '-' }}
                    </td>

                    <!-- Jumlah stok alat -->
                    <td class="jumlah-alat">
                        {{ $alat->jumlah }} Unit
                    </td>

                    
                    
<!-- Kondisi alat dengan warna berbeda -->
<td>
    @if (strtolower($alat->kondisi) === 'baik')
        <span class="kondisi baik">
            {{ $alat->kondisi }}
        </span>
    @elseif (strtolower($alat->kondisi) === 'cukup baik')
        <span class="kondisi cukup">
            {{ $alat->kondisi }}
        </span>
    @elseif (strtolower($alat->kondisi) === 'rusak ringan')
        <span class="kondisi rusak-ringan">
            {{ $alat->kondisi }}
        </span>
    @elseif (strtolower($alat->kondisi) === 'rusak berat')
        <span class="kondisi rusak-berat">
            {{ $alat->kondisi }}
        </span>
    @else
        <span class="kondisi">
            {{ $alat->kondisi }}
        </span>
    @endif
</td>


                    <!-- Tombol pinjam -->
                    
{{-- Tombol dan status peminjaman --}}
<td>
    @php
        $pengajuanAlat = $statusPeminjaman->get($alat->id, collect());

        $menunggu = $pengajuanAlat->contains(
            fn ($peminjaman) => $peminjaman->status === 'Menunggu'
        );

        $disetujui = $pengajuanAlat->contains(
            fn ($peminjaman) => $peminjaman->status === 'Disetujui'
        );
    @endphp

    @if ($menunggu)
       <button type="button" class="btn-pinjam btn-status-menunggu" disabled>
    Menunggu Persetujuan
</button>
    @elseif ($disetujui)
        <button type="button" class="btn-sedang-pinjam" disabled>
            Sedang Dipinjam 
        </button>
    @elseif ($alat->jumlah > 0)
        <button
            type="button"
            class="btn-pinjam"
            onclick="pilihAlat('{{ $alat->id }}')"
        >
            Pinjam
        </button>
    @else
        <button type="button" class="btn-pinjam" disabled>
            Stok Habis
        </button>
    @endif
</td>

                </tr>
            @empty
                <!-- Ditampilkan jika database belum memiliki data alat -->
                <tr>
                    <td colspan="7" style="text-align: center; padding: 24px;">
                        Belum ada data alat.
                    </td>
                </tr>
            @endforelse
        </tbody>

    </table>
</div>



        </section>

    </main>
</div>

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
    // Mengingat alat yang dipilih untuk form pengajuan
    function pilihAlat(idAlat) {
        localStorage.setItem('alatDipilih', String(idAlat));
        window.location.href = "{{ route('peminjam.pengajuan') }}";
    }

    // Mengirim pencarian ketika pengguna selesai mengetik.
document.querySelector('input[name="cari"]').addEventListener('keydown', function (event) {
    if (event.key === 'Enter') {
        event.preventDefault();
        this.form.submit();
    }
});

// Membuka popup preview gambar alat.
function bukaPreview(url, nama) {
    const lightbox = document.getElementById('lightboxGambar');
    const gambar = document.getElementById('gambarPreviewBesar');

    gambar.src = url;
    gambar.alt = nama;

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

