<!-- Navbar Start -->
<div class="container-fluid fixed-top px-0 wow fadeIn" data-wow-delay="0.1s">
    <div class="top-bar row gx-0 align-items-center d-none d-lg-flex">
        <div class="col-lg-6 px-5 text-start">
            <small><i class="fa fa-map-marker-alt me-2"></i>Jl. Contoh No. 1, Surakarta</small>
            <small class="ms-4"><i class="fa fa-envelope me-2"></i>catering@contoh.com</small>
        </div>
        <div class="col-lg-6 px-5 text-end">
            <small><i class="fa fa-phone-alt me-2"></i>0812-3456-7890</small>
        </div>
    </div>

    <nav class="navbar navbar-expand-lg navbar-light py-lg-0 px-lg-5 wow fadeIn" data-wow-delay="0.1s">
        <a href="{{route('pelanggan.beranda')}}" class="navbar-brand ms-4 ms-lg-0">
            <h1 class="fw-bold text-primary m-0 fs-3">Layanan <span class="text-secondary">Catering</span></h1>
        </a>
        <button type="button" class="navbar-toggler me-4" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarCollapse">
            <div class="navbar-nav ms-auto p-4 p-lg-0">
                <a href="{{route('pelanggan.beranda')}}" class="nav-item nav-link {{ request()->routeIs('pelanggan.beranda') ? 'active' : '' }}">Beranda</a>
                <a href="{{route('pelanggan.menu')}}" class="nav-item nav-link {{ request()->routeIs('pelanggan.menu*') ? 'active' : '' }}">Menu</a>
                <a href="{{route('pelanggan.tentang')}}" class="nav-item nav-link {{ request()->routeIs('pelanggan.tentang') ? 'active' : '' }}">Tentang</a>
                <a href="{{route('pelanggan.kontak')}}" class="nav-item nav-link {{ request()->routeIs('pelanggan.kontak') ? 'active' : '' }}">Kontak</a>
                {{-- menu Pesanan Saya hanya muncul kalau sudah login --}}
                @if (auth()->check())
                <a href="{{route('pelanggan.pesanan.table')}}" class="nav-item nav-link {{ request()->routeIs('pelanggan.pesanan*') ? 'active' : '' }}">Pesanan Saya</a>
                @endif
                {{-- Login / Logout untuk layar HP (di layar besar tombolnya ada di kanan) --}}
                @if (auth()->check())
                <form action="{{route('logout')}}" method="post" class="m-0 d-lg-none" onsubmit="return confirm('Yakin ingin logout?')">
                    @csrf
                    <button type="submit" class="nav-item nav-link logout-btn w-100 text-start">Logout</button>
                </form>
                @else
                <a href="{{route('login')}}" class="nav-item nav-link d-lg-none">Login</a>
                @endif
            </div>
            <div class="d-none d-lg-flex align-items-center ms-2">
                {{-- belum login: tombol Login | sudah login: tombol Logout (harus form POST + @csrf) --}}
                @if (auth()->check())
                {{-- confirm() = kotak tanya "yakin?" bawaan browser, kalau pilih Cancel form tidak dikirim (tidak jadi logout) --}}
                <form action="{{route('logout')}}" method="post" class="m-0" onsubmit="return confirm('Yakin ingin logout?')">
                    @csrf
                    <button type="submit" class="btn btn-outline-primary rounded-pill px-4 py-2">Logout</button>
                </form>
                @else
                <a href="{{route('login')}}" class="btn btn-primary rounded-pill px-4 py-2">Login</a>
                @endif
            </div>
        </div>
    </nav>
</div>
<!-- Navbar End -->
