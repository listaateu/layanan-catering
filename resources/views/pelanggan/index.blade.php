{{-- Ini layout utama untuk halaman pelanggan (potongan dari template Foody) --}}
{{-- Semua halaman pelanggan memakai @extends('pelanggan.index') --}}
{{-- @include = menyisipkan potongan template (partials/components) ke sini --}}
{{-- @yield('content') = tempat isi halaman yang berbeda-beda (diisi lewat @section('content') di tiap halaman) --}}
<!doctype html>
<html lang="id">
<!-- Head Section -->
@include('pelanggan.partials.head')
<!-- Head Section -->

<body>
    <!-- Spinner -->
    <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-border text-primary" role="status"></div>
    </div>
    <!-- Spinner -->

    <!-- Navbar -->
    @include('pelanggan.components.navbar')
    <!-- Navbar -->

    <!-- Alert -->
    @include('pelanggan.components.alert')
    <!-- Alert -->

    <!-- Main Content -->
    @yield('content')
    <!-- Main Content -->

    <!-- Footer Section -->
    @include('pelanggan.components.footer')
    <!-- Footer Section -->

    <!-- Tombol kembali ke atas -->
    <a href="#" class="btn btn-lg btn-primary btn-lg-square rounded-circle back-to-top"><i class="bi bi-arrow-up"></i></a>
    <!-- Tombol kembali ke atas -->

    <!-- Script Section -->
    @include('pelanggan.partials.script')
    <!-- Script Section -->
</body>

</html>
