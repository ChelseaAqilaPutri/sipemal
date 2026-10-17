
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Manajemen Peminjaman - SIPEMAL</title>

    <style>
        /* Pengaturan dasar */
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

       
/* Tampilan label status peminjaman */
.status {
    display: inline-block;
    padding: 4px 8px;
    border-radius: 4px;
    font-size: 11px;
    font-weight: 600;
}

/* Status disetujui: hijau */
.status-disetujui {
    color: #059669;
    background: #D1FAE5;
}

/* Status ditolak: merah */
.status-ditolak {
    color: #DC2626;
    background: #FEE2E2;
}

/* Status dikembalikan: biru */
.status-dikembalikan {
    color: #2563EB;
    background: #DBEAFE;
}

/* Status menunggu: oranye */
.status-menunggu {
    color: #B45309;
    background: #FEF3C7;
}

/* Status lain, jika ada */
.status-lainnya {
    color: #334155;
    background: #E2E8F0;
}


        /* Tombol aksi */
        .action-buttons {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn-edit,
        .btn-hapus {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 6px 10px;
            border-radius: 5px;
            font-size: 12px;
            cursor: pointer;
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

        .form-group input,
        .form-group select {
            width: 100%;
            height: 42px;
            padding: 0 11px;
            border: 1px solid #CBD5E1;
            border-radius: 6px;
            background: #FFFFFF;
            color: #334155;
            font-size: 13px;
            outline: none;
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

        <!-- Menu navigasi -->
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

                <a href="{{ route('admin.peminjaman') }}" class="menu-item active">
                 <img src="{{ asset('images/logo-peminjaman.svg') }}" alt="">
                 Peminjaman
                </a> 

            <a href="{{ route('admin.pengembalian') }}" class="menu-item">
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
    <h1>Peminjaman Alat</h1>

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
            
@if (session('success'))
    <div style="padding: 14px; margin-bottom: 18px; background: #dcfce7; color: #166534; border-radius: 7px;">
        {{ session('success') }}
    </div>
@endif

@if ($errors->any())
    <div style="padding: 14px; margin-bottom: 18px; background: #fee2e2; color: #991b1b; border-radius: 7px;">
        <ul style="padding-left: 20px;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif


            <div class="page-header">
                <p>Kelola semua transaksi peminjaman alat sekolah</p>

                <button type="button" class="btn-tambah" id="btnTambahPeminjaman">
                    + Tambah Peminjaman
                </button>
            </div>

            <!-- Tabel peminjaman -->
            <div class="table-container">
                <table class="user-table">

                    <thead>
                        <tr>
                            <th>ID Pinjam</th>
                            <th>Peminjam</th>
                            <th>Alat</th>
                            <th>Tanggal Pinjam</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                  
<tbody id="tabelPeminjaman">
    @forelse ($peminjamans as $peminjaman)

<tr
    data-id="{{ $peminjaman->id }}"
    data-user-id="{{ $peminjaman->user_id }}"
    data-alat-id="{{ $peminjaman->alat_id }}"
    data-tanggal="{{ $peminjaman->tanggal_pinjam }}"
    data-status="{{ $peminjaman->status }}"
>
            <!-- Kode transaksi peminjaman -->
            <td>{{ $peminjaman->kode_peminjaman }}</td>

            <!-- Nama pengguna yang meminjam -->
            <td>{{ $peminjaman->user->name ?? '-' }}</td>

            <!-- Nama alat yang dipinjam -->
            <td>{{ $peminjaman->alat->nama_alat ?? '-' }}</td>

            <!-- Tanggal peminjaman -->
            <td>
                {{ \Carbon\Carbon::parse($peminjaman->tanggal_pinjam)->format('d M Y') }}
            </td>

            
<!-- Status peminjaman dengan warna berbeda -->
<td>
    @php
        // Menentukan kelas warna berdasarkan status.
        $kelasStatus = match ($peminjaman->status) {
            'Disetujui' => 'disetujui',
            'Ditolak' => 'ditolak',
            'Dikembalikan' => 'dikembalikan',
            'Menunggu' => 'menunggu',
            default => 'lainnya',
        };
    @endphp

    <span class="status status-{{ $kelasStatus }}">
        {{ $peminjaman->status }}
    </span>
</td>


            <!-- Tombol aksi -->
            <td>
                <div class="action-buttons">
                    <button type="button" class="btn-edit">Edit</button>
                    <button type="button" class="btn-hapus">Hapus</button>
                </div>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="6" style="text-align: center;">
                Belum ada data peminjaman.
            </td>
        </tr>
    @endforelse
</tbody>

                </table>
            </div>

        </section>

    </main>
</div>

<!-- Modal Tambah Peminjaman -->
<div class="modal-overlay" id="modalTambah">
    <div class="modal">

        <div class="modal-header">
            <h2>Tambah Peminjaman</h2>
            <button type="button" class="modal-close" id="btnTutupTambah">
                &times;
            </button>
        </div>

       
<form id="formTambah"
      action="{{ route('admin.peminjaman.store') }}"
      method="POST">
    @csrf

    <!-- Memilih pengguna dari database -->
    <div class="form-group">
        <label for="namaPeminjam">Peminjam</label>
        <select id="namaPeminjam" name="user_id" required>
            <option value="">Pilih peminjam</option>
            @foreach ($users as $user)
                <option value="{{ $user->id }}">
                    {{ $user->name }}
                </option>
            @endforeach
        </select>
    </div>

    <!-- Memilih alat dari database -->
    <div class="form-group">
        <label for="alatDipinjam">Alat yang Dipinjam</label>
        <select id="alatDipinjam" name="alat_id" required>
            <option value="">Pilih alat</option>
            @foreach ($alats as $alat)
                <option value="{{ $alat->id }}">
                    {{ $alat->nama_alat }}
                </option>
            @endforeach
        </select>
    </div>

    <!-- Jumlah alat yang dipinjam -->
    <div class="form-group">
        <label for="jumlahPinjam">Jumlah</label>
        <input
            type="number"
            id="jumlahPinjam"
            name="jumlah"
            min="1"
            value="1"
            required
        >
    </div>

    <!-- Tujuan peminjaman -->
    <div class="form-group">
        <label for="tujuanPinjam">Tujuan Peminjaman</label>
        <input
            type="text"
            id="tujuanPinjam"
            name="tujuan"
            placeholder="Masukkan tujuan peminjaman"
            required
        >
    </div>

    <!-- Tanggal mulai peminjaman -->
    <div class="form-group">
        <label for="tanggalPinjam">Tanggal Pinjam</label>
        <input
            type="date"
            id="tanggalPinjam"
            name="tanggal_pinjam"
            required
        >
    </div>

    <!-- Batas tanggal pengembalian -->
    <div class="form-group">
        <label for="tanggalKembali">Tanggal Kembali</label>
        <input
            type="date"
            id="tanggalKembali"
            name="tanggal_kembali"
            required
        >
    </div>

    <!-- Tombol aksi -->
    <div class="modal-actions">
        <button type="button" class="btn-batal" id="btnBatalTambah">
            Batal
        </button>

        <button type="submit" class="btn-simpan">
            Simpan Peminjaman
        </button>
    </div>
</form>

    </div>
</div>

<!-- Modal Edit Peminjaman -->
<div class="modal-overlay" id="modalEdit">
    <div class="modal">

        <div class="modal-header">
            <h2>Edit Peminjaman</h2>
            <button type="button" class="modal-close" id="btnTutupEdit">
                &times;
            </button>
        </div>

<form id="formEdit" action="" method="POST">
    @csrf
    @method('PUT')

    {{-- ID peminjaman yang sedang diedit --}}
    <input type="hidden" id="editId" name="id">

    {{-- Pilih peminjam dari database --}}
    <div class="form-group">
        <label for="editPeminjam">Peminjam</label>
        <select id="editPeminjam" name="user_id" required>
            <option value="">Pilih peminjam</option>
            @foreach ($users as $user)
                <option value="{{ $user->id }}">
                    {{ $user->name }}
                </option>
            @endforeach
        </select>
    </div>

    {{-- Pilih alat dari database --}}
    <div class="form-group">
        <label for="editAlat">Alat yang Dipinjam</label>
        <select id="editAlat" name="alat_id" required>
            <option value="">Pilih alat</option>
            @foreach ($alats as $alat)
                <option value="{{ $alat->id }}">
                    {{ $alat->nama_alat }}
                </option>
            @endforeach
        </select>
    </div>

    {{-- Tanggal peminjaman --}}
    <div class="form-group">
        <label for="editTanggal">Tanggal Pinjam</label>
        <input
            type="date"
            id="editTanggal"
            name="tanggal_pinjam"
            required
        >
    </div>

    {{-- Status peminjaman --}}
    <div class="form-group">
        <label for="editStatus">Status</label>
        <select id="editStatus" name="status" required>
            <option value="Menunggu">Menunggu</option>
            <option value="Disetujui">Disetujui</option>
            <option value="Ditolak">Ditolak</option>
            <option value="Dikembalikan">Dikembalikan</option>
        </select>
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


<script>
    // Mengambil elemen tabel dan modal.
    const tabelPeminjaman = document.getElementById('tabelPeminjaman');
    const modalTambah = document.getElementById('modalTambah');
    const modalEdit = document.getElementById('modalEdit');

    // Mengambil form.
    const formTambah = document.getElementById('formTambah');
    const formEdit = document.getElementById('formEdit');

    // Fungsi membuka modal.
    function bukaModal(modal) {
        modal.classList.add('active');
    }

    // Fungsi menutup modal.
    function tutupModal(modal) {
        modal.classList.remove('active');
    }

    // Menampilkan tanggal dengan format Indonesia.
    function formatTanggal(tanggal) {
        const [tahun, bulan, hari] = tanggal.split('-');
        const namaBulan = [
            'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun',
            'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'
        ];

        return `${hari} ${namaBulan[parseInt(bulan, 10) - 1]} ${tahun}`;
    }


    
 // Membuat label status dengan warna sesuai status peminjaman.
function buatLabelStatus(status) {
    const label = document.createElement('span');

    const kelasStatus = {
        'Disetujui': 'status-disetujui',
        'Ditolak': 'status-ditolak',
        'Dikembalikan': 'status-dikembalikan',
        'Menunggu': 'status-menunggu'
    };

    label.className = 'status ' + (kelasStatus[status] || 'status-lainnya');
    label.textContent = status;

    return label;
}


    // Membuat tombol aksi untuk baris baru.
    function buatTombolAksi() {
        const wadah = document.createElement('div');
        wadah.className = 'action-buttons';

        const tombolEdit = document.createElement('button');
        tombolEdit.type = 'button';
        tombolEdit.className = 'btn-edit';
        tombolEdit.textContent = 'Edit';

        const tombolHapus = document.createElement('button');
        tombolHapus.type = 'button';
        tombolHapus.className = 'btn-hapus';
        tombolHapus.textContent = 'Hapus';

        wadah.append(tombolEdit, tombolHapus);
        return wadah;
    }

    // Membuat baris tabel jika diperlukan.
    function buatBaris(id, peminjam, alat, tanggal, status) {
        const baris = document.createElement('tr');

        baris.dataset.id = id;
        baris.dataset.tanggal = tanggal;
        baris.dataset.status = status;

        const kolomId = document.createElement('td');
        kolomId.textContent = id;

        const kolomPeminjam = document.createElement('td');
        kolomPeminjam.textContent = peminjam;

        const kolomAlat = document.createElement('td');
        kolomAlat.textContent = alat;

        const kolomTanggal = document.createElement('td');
        kolomTanggal.textContent = formatTanggal(tanggal);

        const kolomStatus = document.createElement('td');
        kolomStatus.appendChild(buatLabelStatus(status));

        const kolomAksi = document.createElement('td');
        kolomAksi.appendChild(buatTombolAksi());

        baris.append(
            kolomId,
            kolomPeminjam,
            kolomAlat,
            kolomTanggal,
            kolomStatus,
            kolomAksi
        );

        return baris;
    }

    // Membuka modal Tambah.
    document.getElementById('btnTambahPeminjaman')
        .addEventListener('click', function () {
            formTambah.reset();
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

    // Menangani tombol Edit dan Hapus pada tabel.
    tabelPeminjaman.addEventListener('click', function (event) {
        const tombolEdit = event.target.closest('.btn-edit');
        const tombolHapus = event.target.closest('.btn-hapus');
        const baris = event.target.closest('tr');

        // Abaikan klik di luar baris data.
        if (!baris || !baris.dataset.id) return;

        // Proses Edit.
        if (tombolEdit) {
            // Mengisi ID peminjaman.
            document.getElementById('editId').value =
                baris.dataset.id;

            // Menentukan URL untuk memperbarui data.
            formEdit.action =
                `/admin/peminjaman/${baris.dataset.id}`;

            // Memilih peminjam dan alat berdasarkan ID database.
            document.getElementById('editPeminjam').value =
                baris.dataset.userId;

            document.getElementById('editAlat').value =
                baris.dataset.alatId;

            // Mengisi tanggal dan status.
            document.getElementById('editTanggal').value =
                baris.dataset.tanggal;

            document.getElementById('editStatus').value =
                baris.dataset.status;

            // Menampilkan modal Edit.
            bukaModal(modalEdit);
        }

        // Proses Hapus dari database.
        if (tombolHapus) {
            const konfirmasi = confirm(
                'Apakah Anda yakin ingin menghapus data peminjaman ini?'
            );

            if (konfirmasi) {
                // Membuat form untuk mengirim permintaan DELETE.
                const formHapus = document.createElement('form');
                formHapus.method = 'POST';
                formHapus.action =
                    `/admin/peminjaman/${baris.dataset.id}`;

                // Mengambil token CSRF dari halaman.
                const metaCsrf = document.querySelector(
                    'meta[name="csrf-token"]'
                );

                if (!metaCsrf) {
                    alert('Token keamanan tidak ditemukan. Muat ulang halaman.');
                    return;
                }

                const token = document.createElement('input');
                token.type = 'hidden';
                token.name = '_token';
                token.value = metaCsrf.content;

                // Mengubah metode POST menjadi DELETE.
                const method = document.createElement('input');
                method.type = 'hidden';
                method.name = '_method';
                method.value = 'DELETE';

                formHapus.append(token, method);
                document.body.appendChild(formHapus);

                // Mengirim permintaan ke controller Laravel.
                formHapus.submit();
            }
        }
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

    // Mengirim perubahan Edit ke Laravel.
    // Form harus memiliki method POST, @csrf, dan @method('PUT').
    formEdit.addEventListener('submit', function (event) {
        // Pastikan ID peminjaman sudah dipilih.
        const id = document.getElementById('editId').value;

        if (!id) {
            event.preventDefault();
            alert('Pilih data peminjaman yang akan diedit.');
        }
    });

    // Menutup modal ketika area luar diklik.
    [modalTambah, modalEdit].forEach(function (modal) {
        modal.addEventListener('click', function (event) {
            if (event.target === modal) {
                tutupModal(modal);
            }
        });
    });
</script>

</body>
</html>

