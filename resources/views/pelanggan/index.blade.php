{{-- Layout utama pelanggan (dari template Foody). Semua halaman pelanggan pakai @extends('pelanggan.index') --}}
<!doctype html>
<html lang="id">

@include('pelanggan.partials.head')

<body>
    {{-- Spinner loading (disembunyikan otomatis oleh main.js) --}}
    <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-border text-primary" role="status"></div>
    </div>

    @include('pelanggan.components.navbar')

    {{-- pesan sukses / error --}}
    @include('pelanggan.components.alert')

    {{-- isi halaman, diisi dari @section('content') di tiap halaman --}}
    @yield('content')

    @include('pelanggan.components.footer')

    {{-- Tombol kembali ke atas --}}
    <a href="#" class="btn btn-lg btn-primary btn-lg-square rounded-circle back-to-top"><i class="bi bi-arrow-up"></i></a>

    @include('pelanggan.partials.script')
</body>

</html>
