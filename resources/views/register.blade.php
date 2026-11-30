<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Daftar - Foody Catering</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <!-- Bootstrap CSS -->
    <link href="{{ asset('foody/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body, html {
            height: 100%;
            margin: 0;
            font-family: 'Open Sans', sans-serif;
            background-color: #ffffff;
        }
        .main-wrapper {
            display: flex;
            height: 100vh;
            width: 100vw;
            overflow: hidden;
        }
        /* Sisi Kiri: Gambar Background Full Tinggi */
        .left-image-side {
            flex: 1;
            background: linear-gradient(rgba(0, 0, 0, 0.4), rgba(246, 80, 5, 0.7)), url("{{ asset('foody/img/about.jpg') }}") center center no-repeat;
            background-size: cover;
            color: #ffffff;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            padding: 4rem;
        }
        /* Sisi Kanan: Form Pendaftaran dengan Scroll */
        .right-form-side {
            flex: 1;
            height: 100vh;
            overflow-y: auto;
            background: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 3rem;
        }
        .form-box {
            width: 100%;
            max-width: 480px;
        }
        .btn-foody-main {
            background-color: #3CB815;
            border-color: #3CB815;
            color: #ffffff;
            font-weight: 600;
        }
        .btn-foody-main:hover {
            background-color: #329b11;
            border-color: #329b11;
            color: #ffffff;
        }
        .text-foody-green { color: #3CB815 !important; }
        .text-foody-orange { color: #F65005 !important; }
    </style>
</head>
<body>

<div class="main-wrapper">

    <!-- Sisi Kiri (Gambar) -->
    <div class="left-image-side d-none d-lg-flex">
        <div>
            <span class="badge bg-success px-3 py-2 rounded-pill fw-bold mb-3">Gabung Sekarang</span>
            <h1 class="display-6 fw-bold text-white mb-2">Mulai Perjalanan Kuliner Sehatmu</h1>
            <p class="text-white-50 lead">Daftarkan akunmu sekarang dan nikmati kemudahan memesan menu katering terbaik.</p>
        </div>
    </div>

    <!-- Sisi Kanan (Form) -->
    <div class="right-form-side">
        <div class="form-box">

            <div class="mb-4">
                <h2 class="fw-bold text-foody-green mb-1">Buat Akun Baru ✨</h2>
                <p class="text-muted small">Lengkapi data diri kamu di bawah ini.</p>
            </div>

            @if ($errors->any())
                <div class="mb-3 p-3 rounded bg-light border-start border-danger border-4 text-danger small">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ url('/register') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="nama" class="form-label fw-semibold small text-secondary">Nama Lengkap</label>
                    <input type="text" name="nama" id="nama" class="form-control bg-light py-2" placeholder="Masukkan nama lengkap" value="{{ old('nama') }}" required>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="email" class="form-label fw-semibold small text-secondary">Alamat Email</label>
                        <input type="email" name="email" id="email" class="form-control bg-light py-2" placeholder="nama@email.com" value="{{ old('email') }}" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="nomor_telepon" class="form-label fw-semibold small text-secondary">Nomor Telepon / WA</label>
                        <input type="tel" name="nomor_telepon" id="nomor_telepon" class="form-control bg-light py-2" placeholder="0812xxxxxxxx" value="{{ old('nomor_telepon') }}" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="jenis_kelamin" class="form-label fw-semibold small text-secondary">Jenis Kelamin</label>
                    <select name="jenis_kelamin" id="jenis_kelamin" class="form-select bg-light py-2" required>
                        <option value="">Pilih jenis kelamin</option>
                        <option value="L" {{ old('jenis_kelamin') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="P" {{ old('jenis_kelamin') == 'P' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="alamat" class="form-label fw-semibold small text-secondary">Alamat Lengkap</label>
                    <textarea name="alamat" id="alamat" rows="2" class="form-control bg-light" placeholder="Masukkan alamat pengiriman" required>{{ old('alamat') }}</textarea>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="password" class="form-label fw-semibold small text-secondary">Kata Sandi</label>
                        <input type="password" name="password" id="password" class="form-control bg-light py-2" placeholder="Minimal 8 karakter" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="password_confirmation" class="form-label fw-semibold small text-secondary">Ulangi Kata Sandi</label>
                        <input type="password" name="password_confirmation" id="password_confirmation" class="form-control bg-light py-2" placeholder="Ketik ulang sandi" required>
                    </div>
                </div>

                <div class="d-grid mb-3 mt-2">
                    <button type="submit" class="btn btn-foody-main py-3 rounded-pill shadow-sm">
                        Daftar Sekarang
                    </button>
                </div>
            </form>

            <div class="text-center mt-3">
                <p class="small text-muted mb-2">
                    Sudah punya akun?
                    <a href="{{ url('/login') }}" class="text-foody-orange fw-bold text-decoration-none">Masuk di sini</a>
                </p>
                <a href="{{ url('/') }}" class="small text-muted text-decoration-none">
                    <i class="bi bi-arrow-left"></i> Kembali ke Beranda Utama
                </a>
            </div>

        </div>
    </div>

</div>

</body>
</html>
