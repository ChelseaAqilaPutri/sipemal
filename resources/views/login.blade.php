<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <!-- Mengatur karakter agar teks tampil dengan benar -->

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Membuat halaman menyesuaikan ukuran layar -->

    <title>Login - SIPEMAL</title>
    <!-- Judul yang muncul di tab browser -->

    <style>
        /* Mengatur tampilan dasar seluruh halaman */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        
/* Mengatur halaman agar memenuhi seluruh layar */
body {
    font-family: Arial, sans-serif;
    width: 100%;
    min-height: 100vh;
    margin: 0;
    background-color: white;
}

/* Membuat kontainer login memenuhi layar */
.login-container {
    display: flex;
    width: 100%;
    min-height: 100vh;
    background-color: white;
    overflow: hidden;
}
        

        /* Mengatur panel kiri yang berisi gambar */
.login-left {
    width: 42%;
    min-height: 100vh;
    background-image: url('/images/login-bg.png');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    padding: 50px;
}

/* Mengatur panel kanan untuk formulir */
.login-right {
    width: 58%;
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 50px;
}

        /* Mengatur lebar seluruh bagian formulir */
.login-form {
    width: 320px;
    max-width: 100%;
}



/* Mengatur jarak judul dan isi formulir */
.login-form h1 {
    color: #2864ed;
    font-size: 26px;
    text-align: center;
    margin-bottom: 30px;
}

/* Memberi jarak setelah judul LOGIN */
.login-form h2 {
    font-size: 18px;
    text-align: center;
    margin-bottom: 14px;
}

/* Mengatur jarak teks petunjuk */
.subtitle {
    font-size: 14px;
    text-align: center;
    margin-bottom: 45px;
}

/* Memberi jarak antar kolom */
.form-group {
    margin-bottom: 22px;
}

/* Mengatur jarak label dengan kolom input */
.form-group label {
    display: block;
    font-size: 13px;
    margin-bottom: 12px;
}

/* Mengatur tinggi dan ukuran teks kolom */
.form-group input {
    width: 100%;
    height: 50px;
    padding: 0 15px;
    border: 1px solid #dddddd;
    border-radius: 6px;
    font-size: 14px;
    outline: none;
}

/* Mengatur tombol masuk */
.login-form button {
    width: 100%;
    height: 50px;
    background-color: #2864ed;
    color: white;
    border: none;
    border-radius: 6px;
    font-size: 14px;
    cursor: pointer;
    margin-top: 4px;
}

/* Memberi jarak pada teks bagian bawah */
.footer-text {
    font-size: 12px;
    color: #999999;
    text-align: center;
    margin-top: 38px;
}



/* Membungkus label, input, dan ikon password. */
.password-wrapper {
    position: relative;
    width: 100%;
}

/* Menyamakan ukuran input password dengan input email. */
.password-wrapper input {
    display: block;
    width: 100%;
    height: 50px;
    padding: 0 45px 0 15px;
    border: 1px solid #dddddd;
    border-radius: 6px;
    font-size: 14px;
    outline: none;
}

/* Mengatur tombol ikon mata tanpa memengaruhi tombol Masuk. */
.login-form .password-wrapper .toggle-password {
    position: absolute;
    right: 8px;
    top: 50%;
    transform: translateY(-50%);
    display: flex;
    align-items: center;
    justify-content: center;
    width: 32px;
    height: 32px;
    margin: 0;
    padding: 5px;
    background: transparent;
    border: none;
    border-radius: 4px;
    cursor: pointer;
}

/* Mengatur ukuran ikon mata. */
.login-form .password-wrapper .toggle-password img {
    display: block;
    width: 20px;
    height: 20px;
}





/* Pembungkus form menjadi acuan posisi dekorasi */
.login-right {
    position: relative;
    overflow: hidden;
}

/* Agar form tetap berada di atas dekorasi */
.login-right > *:not(.circle-decoration) {
    position: relative;
    z-index: 1;
}

/* Bentuk dasar lingkaran dekorasi */
.circle-decoration {
    position: absolute;
    width: 280px;
    height: 280px;
    border-radius: 50%;
    background-color: #EDF3FF;
    z-index: 0;
    pointer-events: none;
}

/* Lingkaran di pojok kanan atas */
.circle-top {
    top: -220px;
    right: -350px;
}

/* Lingkaran di bagian bawah */
.circle-bottom {
    bottom: -220px;
    left: -390px;
}


    </style>
</head>

<body>
    <!-- Pembungkus utama halaman login -->
    <div class="login-container">

        <!-- Bagian kiri yang berisi identitas SIPEMAL -->
        <div class="login-left">

            <!-- Nanti kita isi dengan logo, nama, dan deskripsi aplikasi -->

        </div>

        
<!-- Bagian kanan yang berisi formulir login -->
<div class="login-right">

    <!-- Pembungkus seluruh isi formulir -->
    <div class="login-form">

    <!-- Dekorasi lingkaran di pinggir halaman login -->
    <div class="circle-decoration circle-top"></div>
    <div class="circle-decoration circle-bottom"></div>

        <!-- Judul utama halaman login -->
        <h1>Selamat Datang!</h1>

        <!-- Subjudul formulir -->
        <h2>LOGIN</h2>
        <p class="subtitle">Silakan Login terlebih dahulu</p>

        <!-- Form untuk memasukkan username dan password -->
    
<form action="{{ url('/login') }}" method="POST">
    @csrf

    <!-- Pesan error login -->
    @if ($errors->any())
        <div style="color: #dc2626; font-size: 13px; margin-bottom: 15px;">
            {{ $errors->first() }}
        </div>
    @endif

    @if (session('error'))
        <div style="color: #dc2626; font-size: 13px; margin-bottom: 15px;">
            {{ session('error') }}
        </div>
    @endif

    <!-- Email -->
    <div class="form-group">
        <label for="email">Email</label>
        <input
            type="email"
            id="email"
            name="email"
            placeholder="Masukkan email"
            value="{{ old('email') }}"
            required
        >
    </div>

    <!-- Password -->

<!-- Password -->
<div class="form-group">
    <label for="password">Password</label>

    <div class="password-wrapper">
        <input
            type="password"
            name="password"
            id="password"
            placeholder="Masukkan password"
            required
        >

        <button
            type="button"
            class="toggle-password"
            onclick="togglePassword()"
            aria-label="Tampilkan password"
        >
            <img
                src="{{ asset('images/logo-eye.svg') }}"
                alt=""
                id="eyeIcon"
            >
        </button>
    </div>
</div>



    <!-- Tombol masuk -->
    <button type="submit">Masuk</button>
</form>

        <!-- Keterangan di bagian bawah formulir -->
        <p class="footer-text">Aplikasi untuk memudahkan peminjaman alat</p>

    </div>

</div>

            <!-- Nanti kita isi dengan judul dan formulir login -->

        </div>

    </div>
 
<script>
    // Menampilkan atau menyembunyikan password.
    function togglePassword() {
        const password = document.getElementById('password');
        const eyeIcon = document.getElementById('eyeIcon');
        const toggleButton = document.querySelector('.toggle-password');

        if (password.type === 'password') {
            password.type = 'text';
            toggleButton.setAttribute('aria-label', 'Sembunyikan password');
        } else {
            password.type = 'password';
            toggleButton.setAttribute('aria-label', 'Tampilkan password');
        }
    }
</script>

</body>
</html>

