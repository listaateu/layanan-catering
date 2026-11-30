@extends('pelanggan.index')

@section('content')
<!-- Banner -->
<div class="container-fluid p-0 mb-5 wow fadeIn" data-wow-delay="0.1s">
    <div id="header-carousel" class="carousel slide">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img class="w-100" src="{{asset('foody/img/banner.jpg')}}" alt="Layanan Catering">
                <div class="carousel-caption">
                    <div class="container">
                        <div class="row justify-content-start">
                            <div class="col-lg-7">
                                {{-- tulisan putih tebal + bayangan gelap, supaya terbaca di atas foto tanpa perlu menutup foto --}}
                                <h1 class="display-3 mb-3 animated slideInDown"
                                    style="font-family: 'Poppins', sans-serif; font-weight: 800; color: #fff; text-shadow: 0 2px 4px rgba(0,0,0,0.6), 0 4px 18px rgba(0,0,0,0.55);">
                                    Catering Lezat untuk Setiap Acara
                                </h1>
                                <p class="fs-5 mb-4"
                                    style="font-family: 'Poppins', sans-serif; font-weight: 500; color: #fff; text-shadow: 0 2px 4px rgba(0,0,0,0.6), 0 3px 12px rgba(0,0,0,0.5);">
                                    Pilih paket menu favoritmu, kami yang menyiapkan dan mengantar.
                                </p>
                                <a href="{{route('pelanggan.menu')}}" class="btn btn-primary rounded-pill py-sm-3 px-sm-5">Lihat Menu</a>
                                <a href="#cara-pesan" class="btn btn-secondary rounded-pill py-sm-3 px-sm-5 ms-3">Cara Memesan</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Banner -->

<!-- Paket Terbaru -->
<div class="container-xxl py-5">
    <div class="container">
        <div class="section-header text-center mx-auto mb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 500px;">
            <h1 class="display-5 mb-3">Paket Menu Terbaru</h1>
            <p>Beberapa pilihan paket yang bisa kamu pesan.</p>
        </div>
        <div class="row g-4">
            {{-- loop paket, tiap paket ditampilkan lewat potongan kartu-paket --}}
            @forelse ($paket as $item)
            @include('pelanggan.components.kartu-paket', ['item' => $item])
            @empty
            <div class="col-12 text-center">Belum ada paket menu</div>
            @endforelse
        </div>
        <div class="row mt-5">
            <div class="col-12 text-center">
                <a href="{{route('pelanggan.menu')}}" class="btn btn-primary rounded-pill py-3 px-5">Lihat Semua Menu</a>
            </div>
        </div>
    </div>
</div>
<!-- Paket Terbaru -->

<!-- Cara Pesan -->
<div id="cara-pesan" class="container-fluid bg-light bg-icon my-5 py-6">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6 wow fadeIn" data-wow-delay="0.1s">
                <div class="about-img position-relative overflow-hidden p-5 pe-0">
                    <img class="img-fluid w-100" src="{{asset('foody/img/about.jpg')}}" alt="Cara Memesan">
                </div>
            </div>
            <div class="col-lg-6 wow fadeIn" data-wow-delay="0.5s">
                <h1 class="display-5 mb-4">Cara Memesan</h1>
                <div class="d-flex mb-3">
                    <span class="btn-sm-square bg-primary text-white rounded-circle me-3 flex-shrink-0">1</span>
                    <p class="mb-0">Pilih paket menu lalu klik Pesan Sekarang (login atau daftar dulu kalau belum punya akun).</p>
                </div>
                <div class="d-flex mb-3">
                    <span class="btn-sm-square bg-primary text-white rounded-circle me-3 flex-shrink-0">2</span>
                    <p class="mb-0">Isi jumlah porsi, tanggal, jam, dan alamat pengiriman.</p>
                </div>
                <div class="d-flex mb-3">
                    <span class="btn-sm-square bg-primary text-white rounded-circle me-3 flex-shrink-0">3</span>
                    <p class="mb-0">Bayar lewat transfer bank atau QRIS, lalu upload bukti transfer paling lambat {{\App\Models\Order::BATAS_BAYAR_HARI}} hari sebelum acara. Setelah dikonfirmasi admin, pesananmu masuk antrean dapur.</p>
                </div>
                <a href="{{route('pelanggan.menu')}}" class="btn btn-primary rounded-pill py-3 px-5 mt-3">Mulai Pesan</a>
            </div>
        </div>
    </div>
</div>
<!-- Cara Pesan -->
@endsection
