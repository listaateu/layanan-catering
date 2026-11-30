<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Masuk - Foody Catering</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <!-- CSS Foody & Bootstrap -->
    <link href="{{ asset('foody/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('foody/css/style.css') }}" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body, html {
            height: 100vh;
            overflow: hidden;
            font-family: 'Open Sans', sans-serif;
            background-color: #ffffff;
        }
        /* Sisi Kiri: Background Gambar Full Tinggi */
        .auth-bg-left {
            background: linear-gradient(rgba(0, 0, 0, 0.4), rgba(60, 184, 21, 0.6)), url("{{ asset('foody/img/carousel-1.jpg') }}") center center no-repeat;
            background-size: cover;
            height: 100vh;
            color: #ffffff;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            padding: 4rem;
        }
        /* Sisi Kanan: Form Masuk Full Screen */
        .auth-form-right {
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #ffffff;
            overflow-y: auto;
            padding: 2rem;
        }
        .form-container {
            width: 100%;
            max-width: 420px;
        }
        .btn-foody-main {
            background-color: #3CB815;
            border-color: #3CB815;
            color: #ffffff;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn-foody-main:hover {
            background-color: #329b11;
            border-color: #329b11;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(60, 184, 21, 0.3);
            color: #ffffff;
        }
        .text-foody-green { color: #3CB815 !important; }
        .text-foody-orange { color: #F65005 !important; }
        .form-control:focus {
            border-color: #3CB815;
            box-shadow: 0 0 0 0.25rem rgba(60, 184, 21, 0.15);
        }
    </style>
</head>
<body>

<div class="container-fluid p-0">
    <div class="row g-0">

        <!-- Bagian Kiri: Banner Visual Menarik (Desktop) -->
        <div class="col-lg-7 d-none d-lg-flex auth-bg-left position-relative">
            <div class="position-absolute top-0 start-0 p-5">
                <h3 class="fw-bold text-white mb-0">F<span style="color: #F65005;">oo</span>dy</h3>
            </div>
            <div class="mb-4">
                <span class="badge bg-warning text-dark px-3 py-2 rounded-pill fw-bold mb-3">100% Organik & Segar</span>
                <h1 class="display-5 fw-bold text-white mb-2">Nikmati Katering Sehat & Berkualitas</h1>
                <p class="text-white-50 lead">Pesan menu favoritmu untuk berbagai acara dengan mudah dan cepat langsung dari genggaman.</p>
            </div>
        </div>

        <!-- Bagian Kanan: Form Masuk Full Screen -->
        <div class="col-lg-5 auth-form-right">
            <div class="form-container">

                <div class="mb-4 text-center text-lg-start">
                    <h2 class="fw-bold text-foody-green mb-1">Selamat Datang! 👋</h2>
                    <p class="text-muted small">Silakan masuk untuk melanjutkan pesanan katering Anda.</p>
                </div>

                <!-- Bagian Error yang sudah disesuaikan -->
                @if ($errors->any())
                    <div class="mb-3 p-3 rounded bg-light border-start border-danger border-4 text-danger small">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ url('/login') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold small text-secondary">Alamat Email</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="bi bi-envelope text-muted"></i></span>
                            <input type="email" name="email" id="email" class="form-control bg-light border-start-0 py-2" placeholder="nama@email.com" value="{{ old('email') }}" required autofocus>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label fw-semibold small text-secondary">Kata Sandi</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="bi bi-lock text-muted"></i></span>
                            <input type="password" name="password" id="password" class="form-control bg-light border-start-0 py-2" placeholder="Masukkan kata sandi" required>
                        </div>
                    </div>

                    <div class="d-grid mb-3">
                        <button type="submit" class="btn btn-foody-main py-3 rounded-pill shadow-sm">
                            Masuk ke Akun
                        </button>
                    </div>
                </form>

                <div class="text-center mt-4">
                    <p class="small text-muted mb-2">
                        Belum punya akun?
                        <a href="{{ url('/register') }}" class="text-foody-orange fw-bold text-decoration-none">Daftar Sekarang</a>
                    </p>
                    <a href="{{ url('/') }}" class="small text-muted text-decoration-none">
                        <i class="bi bi-arrow-left"></i> Kembali ke Beranda Utama
                    </a>
                </div>

            </div>
        </div>

    </div>
</div>

</body>
</html>
