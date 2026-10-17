
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Pengembalian - SIPEMAL</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #FFFFFF;
            color: #172033;
            font-size: 14px;
        }

        /* Layout utama */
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
        }

        .brand-text p {
            font-size: 10px;
            color: #8793A8;
            white-space: nowrap;
        }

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
            background: #EAF2FF;
            color: #2860ED;
        }

        .menu-item.active {
            background: #2860ED;
            color: #FFFFFF;
            font-weight: 600;
        }

        .menu-item.active img {
            filter: brightness(0) invert(1);
        }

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
            background: #FFFFFF;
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
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 20px;
        }

        .page-header p {
            font-size: 14px;
            color: #64748B;
        }

        /* Tombol */
        .btn-tambah {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 11px 17px;
            border: none;
            border-radius: 7px;
            background: #2860ED;
            color: #FFFFFF;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-tambah:hover {
            background: #1D4ED8;
        }

        /* Tabel */
        .table-container {
            width: 100%;
            overflow-x: auto;
            border: 1px solid #E2E8F0;
            border-radius: 9px;
            background: #FFFFFF;
        }

        .user-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            white-space: nowrap;
        }

        .user-table th {
            padding: 13px 12px;
            background: #F8FAFC;
            color: #475569;
            font-size: 13px;
            font-weight: 600;
            border-bottom: 1px solid #E2E8F0;
        }

        .user-table td {
            padding: 14px 12px;
            font-size: 13px;
            color: #475569;
            border-bottom: 1px solid #E2E8F0;
        }

        .user-table tr:last-child td {
            border-bottom: none;
        }

        /* Label kondisi */
        .kondisi {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: 600;
        }

        .kondisi-baik {
            color: #15803D;
            background: #DCFCE7;
        }

        
         /* Label untuk kondisi alat yang cukup baik. */
         .kondisi-cukup {
         color: #92400E;
          background: #FEF3C7;
          }


        .kondisi-ringan {
            color: #DC2626;
            background: #FEE2E2;
        }

        .kondisi-berat {
            color: #FEE2E2;
            background: #B91C1C ;
        }

        /* Tombol aksi */
        .action-buttons {
            display: flex;
            align-items: center;
            gap: 8px;
        }

      
.btn-detail,
.btn-edit,
.btn-hapus {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 6px 10px;
    border-radius: 5px;
    font-size: 12px;
    cursor: pointer;
    background: #FFFFFF;
}

/* Tombol Detail */
.btn-detail {
    color: #2860ED;
    border: 1px solid #A5BFFA;
}

.btn-detail:hover {
    background: #EAF2FF;
}

/* Tombol Edit */
.btn-edit {
    color: #475569;
    border: 1px solid #CBD5E1;
}

.btn-edit:hover {
    background: #F1F5F9;
}

/* Tombol Hapus */
.btn-hapus {
    color: #EF4444;
    border: 1px solid #FCA5A5;
}

.btn-hapus:hover {
    background: #FEF2F2;
}


        .btn-edit {
            color: #475569;
            background: #FFFFFF;
            border: 1px solid #CBD5E1;
        }

        .btn-edit:hover {
            background: #F1F5F9;
        }

        .btn-hapus {
            color: #EF4444;
            background: #FFFFFF;
            border: 1px solid #FCA5A5;
        }

        .btn-hapus:hover {
            background: #FEF2F2;
        }

        /* Modal */
        .modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.3);
            justify-content: center;
            align-items: center;
            z-index: 1000;
            padding: 20px;
        }

        .modal-overlay.active {
            display: flex;
        }

        .modal {
            width: 100%;
            max-width: 480px;
            background: #FFFFFF;
            border-radius: 9px;
            padding: 22px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 18px;
        }

        .modal-header h2 {
            font-size: 18px;
            font-weight: 600;
            color: #172033;
        }

        .modal-close {
            border: none;
            background: none;
            font-size: 22px;
            color: #64748B;
            cursor: pointer;
        }

        /* Form */
        .form-group {
            display: flex;
            flex-direction: column;
            gap: 7px;
            margin-bottom: 14px;
        }

        .form-group label {
            font-size: 13px;
            font-weight: 600;
            color: #334155;
        }

        
        
/* Menyamakan gaya input, pilihan, dan kotak catatan. */
.form-group input,
.form-group select,
.form-group textarea {
    width: 100%;
    box-sizing: border-box;
    border: 1px solid #CBD5E1;
    border-radius: 6px;
    background: #FFFFFF;
    color: #334155;
    font-family: Arial, sans-serif;
    font-size: 13px;
    outline: none;
}

/* Ukuran input dan pilihan. */
.form-group input,
.form-group select {
    height: 42px;
    padding: 0 11px;
}

/* Ukuran khusus kotak Catatan. */
.form-group textarea {
    min-height: 62px;
    padding: 10px 11px;
    resize: vertical;
}

/* Efek ketika kolom dipilih. */
.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
    border-color: #2860ED;
    box-shadow: 0 0 0 3px rgba(40, 96, 237, 0.1);
}


        .form-group input:focus,
        .form-group select:focus {
            border-color: #2860ED;
            box-shadow: 0 0 0 3px rgba(40, 96, 237, 0.1);
        }

        /* Tombol modal */
        .modal-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 20px;
        }

        .btn-batal,
        .btn-simpan {
            padding: 10px 15px;
            border-radius: 6px;
            font-size: 13px;
            cursor: pointer;
        }

        .btn-batal {
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            color: #64748B;
        }

        .btn-batal:hover {
            background: #F8FAFC;
        }

        .btn-simpan {
            background: #2860ED;
            border: 1px solid #2860ED;
            color: #FFFFFF;
            font-weight: 600;
        }

        .btn-simpan:hover {
            background: #1D4ED8;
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

            .page-header {
                align-items: flex-start;
                flex-direction: column;
            }
        }

        
/* Notifikasi setelah proses pengembalian */
.notifikasi {
    padding: 13px 16px;
    margin-bottom: 20px;
    border-radius: 7px;
    font-size: 13px;
    line-height: 1.5;
}

.notifikasi-sukses {
    background-color: #dcfce7;
    color: #166534;
    border: 1px solid #bbf7d0;
}

.notifikasi-gagal {
    background-color: #fee2e2;
    color: #b91c1c;
    border: 1px solid #fecaca;
}

.notifikasi ul {
    padding-left: 18px;
}

    </style>
</head>

<body>

<div class="dashboard-container">

    <!-- Sidebar -->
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

            <a href="{{ route('admin.pengembalian') }}" class="menu-item active">
                <img src="{{ asset('images/logo-panahkembali.svg') }}" alt="">
                Pengembalian
            </a>

             <a href="{{ route('admin.log-aktivitas') }}" class="menu-item">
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
    <h1>Pengembalian Alat</h1>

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

        <!-- Isi halaman -->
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



            <div class="page-header">
                <p>Kelola pencatatan pengembalian alat sekolah yang telah selesai dipinjam</p>

                <button type="button" class="btn-tambah" id="btnTambahPengembalian">
                    + Tambah Pengembalian
                </button>
            </div>

            <!-- Tabel pengembalian -->
            <div class="table-container">
                <table class="user-table">

                    <thead>
                        <tr>
                            <th>ID Pinjam</th>
                            <th>Peminjam</th>
                            <th>Alat</th>
                            <th>Tanggal Kembali</th>
                            <th>Kondisi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

<tbody id="tabelPengembalian">
    {{-- Menampilkan catatan pengembalian dari database. --}}
    
@forelse ($pengembalians as $pengembalian)
    @php
        // Mengambil kondisi fisik yang diisi Petugas.
        // Fallback untuk data lama yang menyimpan kondisi di status.
        $kondisiAlat = $pengembalian->kondisi
            ?: (in_array($pengembalian->status, [
                'Baik',
                'Cukup Baik',
                'Rusak Ringan',
                'Rusak Berat'
            ], true) ? $pengembalian->status : '');
    @endphp

    <tr

            data-id="{{ $pengembalian->id }}"
            data-peminjaman-id="{{ $pengembalian->peminjaman_id }}"
            data-tanggal="{{ $pengembalian->tanggal_pengembalian }}"
            data-kondisi="{{ $kondisiAlat }}"
            data-catatan="{{ $pengembalian->catatan }}"
        >
            {{-- Kode transaksi peminjaman. --}}
            <td>
                {{ $pengembalian->peminjaman->kode_peminjaman ?? '-' }}
            </td>

            {{-- Nama pengguna yang meminjam. --}}
            <td>
                {{ $pengembalian->peminjaman->user->name ?? '-' }}
            </td>

            {{-- Nama alat yang dipinjam. --}}
            <td>
                {{ $pengembalian->peminjaman->alat->nama_alat ?? '-' }}
            </td>

            {{-- Tanggal pengembalian. --}}
            <td>
                @if ($pengembalian->tanggal_pengembalian)
                    {{ \Carbon\Carbon::parse($pengembalian->tanggal_pengembalian)->format('d M Y') }}
                @else
                    Belum dikembalikan
                @endif
            </td>

           
{{-- Menampilkan kondisi fisik alat --}}
<td>
    @php
        $kelasKondisi = match ($kondisiAlat) {
            'Baik' => 'kondisi-baik',
            'Cukup Baik' => 'kondisi-cukup',
            'Rusak Ringan' => 'kondisi-ringan',
            'Rusak Berat' => 'kondisi-berat',
            default => '',
        };
    @endphp

    @if ($kondisiAlat !== '')
        <span class="kondisi {{ $kelasKondisi }}">
            {{ $kondisiAlat }}
        </span>
    @else
        <span>-</span>
    @endif
</td>



            {{-- Tombol aksi. --}}
            <td>
                <div class="action-buttons">
                    <button type="button" class="btn-detail">Detail</button>
                    <button type="button" class="btn-edit">Edit</button>
                    <button type="button" class="btn-hapus">Hapus</button>
                </div>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="6" style="text-align: center;">
                Belum ada data pengembalian.
            </td>
        </tr>
    @endforelse
</tbody>

                </table>
            </div>

        </section>
    </main>
</div>

<!-- Modal Tambah Pengembalian -->
<div class="modal-overlay" id="modalTambah">
    <div class="modal">

        <div class="modal-header">
            <h2>Tambah Pengembalian</h2>
            <button type="button" class="modal-close" id="btnTutupTambah">
                &times;
            </button>
        </div>

       
<form id="formTambah"
      action="{{ route('admin.pengembalian.store') }}"
      method="POST">

    @csrf

    {{-- Memilih transaksi peminjaman yang akan dikembalikan. --}}
    <div class="form-group">
        <label for="alatKembali">Transaksi / Alat yang Dikembalikan</label>

        <select id="alatKembali" name="peminjaman_id" required>
            <option value="">Pilih transaksi peminjaman</option>

            @foreach ($peminjamans as $peminjaman)
                <option
                    value="{{ $peminjaman->id }}"
                    data-peminjam="{{ $peminjaman->user->name ?? '-' }}"
                >
                    {{ $peminjaman->kode_peminjaman }}
                    — {{ $peminjaman->alat->nama_alat ?? '-' }}
                </option>
            @endforeach
        </select>
    </div>

    {{-- Nama peminjam terisi otomatis berdasarkan transaksi. --}}
    <div class="form-group">
        <label for="namaPeminjam">Peminjam</label>

        <input
            type="text"
            id="namaPeminjam"
            placeholder="Terisi otomatis"
            readonly
        >
    </div>

    {{-- Tanggal alat dikembalikan. --}}
    <div class="form-group">
        <label for="tanggalKembali">Tanggal Kembali</label>

        <input
            type="date"
            id="tanggalKembali"
            name="tanggal_pengembalian"
            required
        >
    </div>

    {{-- Kondisi alat ketika dikembalikan. --}}
    <div class="form-group">
        <label for="kondisiAlat">Kondisi Alat Saat Kembali</label>

        <select id="kondisiAlat" name="status" required>
            <option value="Baik">Baik</option>
            <option value="Cukup Baik">Cukup Baik</option>
            <option value="Rusak Ringan">Rusak Ringan</option>
            <option value="Rusak Berat">Rusak Berat</option>
        </select>
    </div>

    {{-- Catatan tambahan bersifat opsional. --}}
    <div class="form-group">
        <label for="catatanKembali">Catatan</label>

        <textarea
            id="catatanKembali"
            name="catatan"
            placeholder="Catatan kondisi alat (opsional)"
            rows="3"
        ></textarea>
    </div>

    <div class="modal-actions">
        <button
            type="button"
            class="btn-batal"
            id="btnBatalTambah"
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

<!-- Modal Edit Pengembalian -->
<div class="modal-overlay" id="modalEdit">
    <div class="modal">

        <div class="modal-header">
            <h2>Edit Pengembalian</h2>
            <button type="button" class="modal-close" id="btnTutupEdit">
                &times;
            </button>
        </div>

        
<form id="formEdit"
      action="{{ route('admin.pengembalian.update', ['id' => '__ID__']) }}"
      method="POST">
    @csrf
    @method('PUT')

    <input type="hidden" id="editIdLama">

    <div class="form-group">
        <label for="editIdPinjam">ID Pinjam</label>
        <input type="text" id="editIdPinjam" readonly>
    </div>

    <div class="form-group">
        <label for="editPeminjam">Peminjam</label>
        <input type="text" id="editPeminjam" readonly>
    </div>

    <div class="form-group">
        <label for="editAlat">Alat</label>
        <input type="text" id="editAlat" readonly>
    </div>

    <div class="form-group">
        <label for="editTanggal">Tanggal Kembali</label>
        <input type="date"
               id="editTanggal"
               name="tanggal_pengembalian"
               required>
    </div>

    <div class="form-group">
        <label for="editKondisi">Kondisi Alat Saat Kembali</label>
        <select id="editKondisi" name="status" required>
            <option value="Baik">Baik</option>
            <option value="Cukup Baik">Cukup Baik</option>
            <option value="Rusak Ringan">Rusak Ringan</option>
            <option value="Rusak Berat">Rusak Berat</option>
        </select>
    </div>

    <div class="form-group">
        <label for="editCatatan">Catatan</label>
        <textarea id="editCatatan"
                  name="catatan"
                  rows="3"
                  placeholder="Catatan kondisi alat (opsional)"></textarea>
    </div>

    <div class="modal-actions">
        <button type="button" class="btn-batal" id="btnBatalEdit">
            Batal
        </button>

        <button type="submit" class="btn-simpan">
            Simpan Perubahan
        </button>
    </div>
</form>

    </div>
</div>


<!-- Modal Detail Pengembalian -->
<div class="modal-overlay" id="modalDetail">
    <div class="modal">
        <div class="modal-header">
            <h2>Detail Pengembalian</h2>
            <button type="button" class="modal-close" id="btnTutupDetail">
                &times;
            </button>
        </div>

        <div class="form-group">
            <label>ID Pinjam</label>
            <input type="text" id="detailIdPinjam" readonly>
        </div>

        <div class="form-group">
            <label>Peminjam</label>
            <input type="text" id="detailPeminjam" readonly>
        </div>

        <div class="form-group">
            <label>Alat</label>
            <input type="text" id="detailAlat" readonly>
        </div>

        <div class="form-group">
            <label>Tanggal Kembali</label>
            <input type="text" id="detailTanggal" readonly>
        </div>

        <div class="form-group">
            <label>Kondisi Alat</label>
            <input type="text" id="detailKondisi" readonly>
        </div>

        <div class="form-group">
            <label>Catatan</label>
            <textarea id="detailCatatan" rows="3" readonly></textarea>
        </div>

        <div class="modal-actions">
            <button type="button" class="btn-batal" id="btnTutupDetailBawah">
                Tutup
            </button>
        </div>
    </div>
</div>


<script>
// Mengambil elemen halaman.
const tabelPengembalian = document.getElementById('tabelPengembalian');
const modalTambah = document.getElementById('modalTambah');
const modalEdit = document.getElementById('modalEdit');
const modalDetail = document.getElementById('modalDetail');
const formTambah = document.getElementById('formTambah');
const formEdit = document.getElementById('formEdit');
const alatKembali = document.getElementById('alatKembali');
const namaPeminjam = document.getElementById('namaPeminjam');

// Mengisi nama peminjam secara otomatis.
alatKembali.addEventListener('change', function () {
    const pilihan = this.options[this.selectedIndex];
    namaPeminjam.value = pilihan.dataset.peminjam || '';
});

// Membuka dan menutup modal.
function bukaModal(modal) {
    modal.classList.add('active');
}

function tutupModal(modal) {
    modal.classList.remove('active');
}

// Format tanggal untuk tampilan tabel.
function formatTanggal(tanggal) {
    if (!tanggal) return '';

    const [tahun, bulan, hari] = tanggal.split('-');
    const namaBulan = [
        'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun',
        'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'
    ];

    return `${hari} ${namaBulan[parseInt(bulan, 10) - 1]} ${tahun}`;
}

// Membuat label kondisi alat.
function buatLabelKondisi(kondisi) {
    const label = document.createElement('span');
    label.classList.add('kondisi');

    if (kondisi === 'Baik') {
        label.classList.add('kondisi-baik');
    } else if (kondisi === 'Cukup Baik') {
        label.classList.add('kondisi-cukup');
    } else if (kondisi === 'Rusak Ringan') {
        label.classList.add('kondisi-ringan');
    } else {
        label.classList.add('kondisi-berat');
    }

    label.textContent = kondisi;
    return label;
}

// Membuka modal Tambah Pengembalian.
document.getElementById('btnTambahPengembalian')
    .addEventListener('click', function () {
        bukaModal(modalTambah);
    });

// Menutup modal Tambah.
document.getElementById('btnTutupTambah')
    .addEventListener('click', function () {
        tutupModal(modalTambah);
    });

document.getElementById('btnBatalTambah')
    .addEventListener('click', function () {
        tutupModal(modalTambah);
    });

// Menutup modal Detail.
document.getElementById('btnTutupDetail')
    .addEventListener('click', function () {
        tutupModal(modalDetail);
    });

document.getElementById('btnTutupDetailBawah')
    .addEventListener('click', function () {
        tutupModal(modalDetail);
    });

// Menutup modal Edit.
document.getElementById('btnTutupEdit')
    .addEventListener('click', function () {
        tutupModal(modalEdit);
    });

document.getElementById('btnBatalEdit')
    .addEventListener('click', function () {
        tutupModal(modalEdit);
    });

// Menangani tombol Detail, Edit, dan Hapus.
tabelPengembalian.addEventListener('click', function (event) {
    const tombolDetail = event.target.closest('.btn-detail');
    const tombolEdit = event.target.closest('.btn-edit');
    const tombolHapus = event.target.closest('.btn-hapus');
    const baris = event.target.closest('tr');

    if (!baris || !baris.closest('#tabelPengembalian')) return;

    const kolom = baris.querySelectorAll('td');

    // Menampilkan detail pengembalian.
    if (tombolDetail) {
        document.getElementById('detailIdPinjam').value =
            kolom[0].textContent.trim();

        document.getElementById('detailPeminjam').value =
            kolom[1].textContent.trim();

        document.getElementById('detailAlat').value =
            kolom[2].textContent.trim();

        document.getElementById('detailTanggal').value =
            kolom[3].textContent.trim();

        document.getElementById('detailKondisi').value =
            baris.dataset.kondisi || '';

        document.getElementById('detailCatatan').value =
            baris.dataset.catatan || 'Tidak ada catatan.';

        bukaModal(modalDetail);
        return;
    }

    // Membuka modal Edit.
    
    // Membuka modal Edit.
    if (tombolEdit) {
        const idPengembalian = baris.dataset.id;

        document.getElementById('editIdLama').value =
            idPengembalian;

        document.getElementById('editIdPinjam').value =
            kolom[0].textContent.trim();

        document.getElementById('editPeminjam').value =
            kolom[1].textContent.trim();

        document.getElementById('editAlat').value =
            kolom[2].textContent.trim();

        document.getElementById('editTanggal').value =
            baris.dataset.tanggal || '';

        document.getElementById('editKondisi').value =
            baris.dataset.kondisi || 'Baik';

        document.getElementById('editCatatan').value =
            baris.dataset.catatan || '';

        // Mengarahkan form ke data pengembalian yang dipilih.
        formEdit.action = formEdit.action.replace(
            '__ID__',
            encodeURIComponent(idPengembalian)
        );

        bukaModal(modalEdit);
        return;
    }


  
    // Menghapus data pengembalian dari database.
    if (tombolHapus) {
        const idPengembalian = baris.dataset.id;

        const konfirmasi = confirm(
            'Apakah kamu yakin ingin menghapus data pengembalian ini?'
        );

        if (!konfirmasi) return;

        // Membuat form DELETE untuk dikirim ke Laravel.
        const formHapus = document.createElement('form');
        formHapus.method = 'POST';
        formHapus.action =
            `/admin/pengembalian/${encodeURIComponent(idPengembalian)}`;

        // Menambahkan token CSRF.
        const token = document.querySelector(
            'meta[name="csrf-token"]'
        );

        if (!token) {
            alert('Token keamanan tidak ditemukan. Periksa tag meta CSRF.');
            return;
        }

        const inputToken = document.createElement('input');
        inputToken.type = 'hidden';
        inputToken.name = '_token';
        inputToken.value = token.content;

        // Mengubah method POST menjadi DELETE.
        const inputMethod = document.createElement('input');
        inputMethod.type = 'hidden';
        inputMethod.name = '_method';
        inputMethod.value = 'DELETE';

        formHapus.append(inputToken, inputMethod);
        document.body.appendChild(formHapus);
        formHapus.submit();
    }

});


// Menutup modal saat area luar diklik.
[modalTambah, modalEdit, modalDetail].forEach(function (modal) {
    modal.addEventListener('click', function (event) {
        if (event.target === modal) {
            tutupModal(modal);
        }
    });
});
</script>

</body>
</html>


