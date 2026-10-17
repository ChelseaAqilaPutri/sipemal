
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <!-- Mengatur karakter agar teks tampil dengan benar -->

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Membuat tampilan menyesuaikan ukuran layar -->

    <title>Pengembalian - SIPEMAL</title>
    <!-- Judul halaman pada tab browser -->

    <style>
        /* Mengatur tampilan dasar seluruh halaman */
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
            min-height: 100vh;
        }

        /* Mengatur sidebar di sebelah kiri */
         .sidebar {
            background-color: #F8FAFC;
            border-right: 1px solid #E2E8F0;
            padding: 22px 14px;
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
            width: 240px;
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
            gap: 10px;
            margin-bottom: 35px;
        }

        .logo img {
            width: 40px;
            height: 40px;
            object-fit: contain;
        }

        .logo-text h3 {
            font-size: 15px;
        }

        .logo-text p {
            font-size: 10px;
            color: #94a3b8;
            margin-top: 4px;
        }

        /* Mengatur menu navigasi */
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

        /* Menandai menu Pengembalian yang sedang dibuka */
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


        /* Mengatur navbar bagian atas */
        .navbar {
            height: 65px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 30px;
            background-color: #FFFFFF;
            border-bottom: 1px solid #e2e8f0;
            position: sticky;
            top: 0;
            z-index: 99;
        }

        .navbar h2 {
            font-size: 18px;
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
            padding: 30px;
        }

        /* Mengatur deskripsi halaman */
        .description {
            font-size: 13px;
            color: #64748b;
            margin-bottom: 20px;
        }

        /* Membuat tabel memiliki bingkai */
        .table-container {
            width: 100%;
            overflow-x: auto;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
        }

        /* Mengatur ukuran dan garis tabel */
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
            min-width: 750px;
        }

        /* Mengatur bagian judul kolom tabel */
        thead {
            background-color: #f8fafc;
        }

        th {
            text-align: left;
            font-weight: 600;
            color: #475569;
            padding: 15px 12px;
        }

        /* Mengatur isi setiap baris tabel */
        td {
            padding: 18px 12px;
            border-top: 1px solid #e2e8f0;
        }

        /* Mengatur label status peminjaman */
        .status {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 5px;
            font-size: 11px;
        }

        /* Status untuk alat yang masih dipinjam */
        .dipinjam {
            background-color: #dbeafe;
            color: #1d4ed8;
        }

        /* Status untuk alat yang terlambat dikembalikan */
        .terlambat {
            background-color: #fee2e2;
            color: #b91c1c;
        }

        /* Mengatur tombol pengembalian */
        .btn-kembalikan {
            background-color: #2864ed;
            color: white;
            border: none;
            padding: 9px 13px;
            border-radius: 6px;
            font-size: 11px;
            cursor: pointer;
        }

        /* Memberikan efek saat tombol diarahkan kursor */
        .btn-kembalikan:hover {
            background-color: #1d50c9;
        }


        
/* Latar belakang modal verifikasi */
.modal-overlay {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(15, 23, 42, 0.45);
    z-index: 1000;
    align-items: center;
    justify-content: center;
    padding: 20px;
}

/* Modal ditampilkan ketika aktif */
.modal-overlay.active {
    display: flex;
}

/* Kotak modal */
.modal-box {
    background: #ffffff;
    width: 100%;
    max-width: 450px;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
}

/* Judul dan deskripsi modal */
.modal-box h3 {
    font-size: 18px;
    color: #1e293b;
    margin-bottom: 8px;
}

.modal-description {
    font-size: 13px;
    color: #64748b;
    margin-bottom: 22px;
    line-height: 1.5;
}

/* Label dan input modal */
.modal-form-group {
    margin-bottom: 17px;
}

.modal-form-group label {
    display: block;
    font-size: 13px;
    font-weight: 600;
    color: #334155;
    margin-bottom: 8px;
}

.modal-form-group select,
.modal-form-group textarea {
    width: 100%;
    padding: 11px 12px;
    border: 1px solid #cbd5e1;
    border-radius: 6px;
    font-family: Arial, sans-serif;
    font-size: 13px;
    outline: none;
}

.modal-form-group select:focus,
.modal-form-group textarea:focus {
    border-color: #2864ed;
}

.modal-form-group textarea {
    min-height: 90px;
    resize: vertical;
}

/* Tombol modal */
.modal-actions {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    margin-top: 22px;
}

.btn-batal,
.btn-simpan {
    padding: 10px 15px;
    border-radius: 6px;
    font-size: 12px;
    cursor: pointer;
}

.btn-batal {
    background: #ffffff;
    border: 1px solid #cbd5e1;
    color: #475569;
}

.btn-simpan {
    background: #2864ed;
    border: 1px solid #2864ed;
    color: #ffffff;
}

.btn-simpan:hover {
    background: #1d50c9;
}


/* Notifikasi proses pengembalian */
.notifikasi {
    padding: 13px 15px;
    margin-bottom: 20px;
    border-radius: 7px;
    font-size: 14px;
    line-height: 1.5;
}

.notifikasi-sukses {
    background-color: #DCFCE7;
    color: #166534;
    border: 1px solid #DCFCE7;
}

.notifikasi-gagal {
    background-color: #FEE2E2;
    color: #B91C1C;
    border: 1px solid #FEE2E2;
}

.notifikasi ul {
    padding-left: 18px;
}


    </style>
</head>

<body>

    <!-- Pembungkus utama halaman -->
    <div class="dashboard-container">

        <!-- Sidebar berisi logo dan menu navigasi -->
        <aside class="sidebar">

            <!-- Bagian logo aplikasi -->
            <div class="logo">
                <img src="{{ asset('images/logo-sipemal.svg') }}"
                     alt="Logo SIPEMAL">

                <div class="logo-text">
                    <h3>SIPEMAL</h3>
                    <p>SISTEM PEMINJAMAN ALAT</p>
                </div>
            </div>

            <!-- Menu navigasi petugas -->
           <nav class="menu">
    <a href="/dashboard">
        <img src="{{ asset('images/logo-dashboard.svg') }}" alt="">
        Dashboard
    </a>

    <a href="/persetujuan">
        <img src="{{ asset('images/logo-persetujuan.svg') }}" alt="">
        Persetujuan Peminjaman
    </a>

    <a href="/pengembalian" class="active">
        <img src="{{ asset('images/logo-pengembalian.svg') }}" alt="">
        Pengembalian
    </a>

    <a href="/laporan">
        <img src="{{ asset('images/logo-laporan.svg') }}" alt="">
        Laporan
    </a>
</nav>

            <!-- Tombol keluar -->
            
            <form action="{{ route('logout') }}" method="POST" class="logout-form">
             @csrf

              <button type="submit" class="logout">
               <img src="{{ asset('images/logo-logout.svg') }}" alt="">
               Logout
             </button>
            </form>
        </aside>

        <!-- Bagian utama halaman -->
        <main class="main-content">

           
<!-- Navbar bagian atas -->
<header class="navbar">
    <h2>Pengembalian</h2>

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


            <!-- Isi halaman pengembalian -->
            <section class="content">
                
{{-- Notifikasi berhasil --}}
@if (session('success'))
    <div class="notifikasi notifikasi-sukses">
        {{ session('success') }}
    </div>
@endif

{{-- Notifikasi gagal --}}
@if (session('error'))
    <div class="notifikasi notifikasi-gagal">
        {{ session('error') }}
    </div>
@endif

{{-- Notifikasi validasi --}}
@if ($errors->any())
    <div class="notifikasi notifikasi-gagal">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

    
                <!-- Penjelasan singkat halaman -->
                <p class="description">
                    Pantau alat yang sedang dipinjam dan batas waktu pengembaliannya.
                </p>

                <!-- Tabel pemantauan pengembalian -->
                <div class="table-container">
                    <table>

                        <!-- Judul kolom tabel -->
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Peminjam</th>
                                <th>Alat</th>
                                <th>Batas Kembali</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <!-- Data contoh pengembalian -->
                       
<tbody>
    {{-- Menampilkan permintaan pengembalian dari database --}}
    @forelse ($pengembalians as $pengembalian)
        <tr>
            {{-- Kode peminjaman --}}
            <td>
                <strong>
                    {{ $pengembalian->peminjaman->kode_peminjaman ?? '-' }}
                </strong>
            </td>

            {{-- Nama peminjam --}}
            <td>
                {{ $pengembalian->peminjaman->user->name ?? '-' }}
            </td>

            {{-- Nama alat --}}
            <td>
                {{ $pengembalian->peminjaman->alat->nama_alat ?? '-' }}
            </td>

            {{-- Batas waktu pengembalian --}}
            <td>
                {{ \Carbon\Carbon::parse($pengembalian->peminjaman->tanggal_kembali)->format('d M Y') }}
            </td>

            {{-- Status pengembalian --}}
            <td>
                <span class="status dipinjam">
                    {{ $pengembalian->status }}
                </span>
            </td>

           
{{-- Tombol untuk membuka modal verifikasi --}}
<td>
    <button
        type="button"
        class="btn-kembalikan"
        onclick="bukaModalPengembalian(
            '{{ route('petugas.pengembalian.verifikasi', $pengembalian->id) }}'
        )"
    >
        Verifikasi
    </button>
</td>

        </tr>
    @empty
        {{-- Ditampilkan jika belum ada permintaan pengembalian --}}
        <tr>
            <td colspan="6" style="text-align: center; padding: 24px;">
                Belum ada permintaan pengembalian yang menunggu verifikasi.
            </td>
        </tr>
    @endforelse
</tbody>

                    </table>
                </div>

            </section>
        </main>
    </div>

    
<!-- Modal verifikasi pengembalian -->
<div class="modal-overlay" id="modalPengembalian">
    <div class="modal-box">
        <h3>Verifikasi Pengembalian</h3>

        <p class="modal-description">
            Periksa kondisi alat yang dikembalikan sebelum menyimpan verifikasi.
        </p>

        <form id="formPengembalian" method="POST">
            @csrf

            <div class="modal-form-group">
                <label for="kondisi">Kondisi Alat</label>
                <select id="kondisi" name="kondisi" required>
                    <option value="">Pilih kondisi alat</option>
                    <option value="Baik">Baik</option>
                    <option value="Cukup Baik">Cukup Baik</option>
                    <option value="Rusak Ringan">Rusak Ringan</option>
                    <option value="Rusak Berat">Rusak Berat</option>
                </select>
            </div>

            <div class="modal-form-group">
                <label for="catatan">Catatan</label>
                <textarea
                    id="catatan"
                    name="catatan"
                    maxlength="1000"
                    placeholder="Tambahkan catatan kondisi alat (opsional)"
                ></textarea>
            </div>

            <div class="modal-actions">
                <button
                    type="button"
                    class="btn-batal"
                    onclick="tutupModalPengembalian()"
                >
                    Batal
                </button>

                <button type="submit" class="btn-simpan">
                    Simpan Pengembalian
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    // Membuka modal dan menentukan tujuan formulir
    function bukaModalPengembalian(url) {
        document.getElementById('formPengembalian').action = url;
        document.getElementById('modalPengembalian').classList.add('active');
        document.getElementById('kondisi').value = '';
        document.getElementById('catatan').value = '';
    }

    // Menutup modal tanpa menyimpan
    function tutupModalPengembalian() {
        document.getElementById('modalPengembalian').classList.remove('active');
    }

    // Menutup modal jika pengguna mengeklik area luar kotak
    document.getElementById('modalPengembalian').addEventListener('click', function (event) {
        if (event.target === this) {
            tutupModalPengembalian();
        }
    });
</script>

</body>
</html>

