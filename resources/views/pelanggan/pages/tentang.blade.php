@extends('pelanggan.index')

@section('content')
<!-- Judul Halaman -->
<div class="container-fluid page-header mb-5 wow fadeIn" data-wow-delay="0.1s">
    <div class="container">
        <h1 class="display-3 mb-3 animated slideInDown">Tentang Kami</h1>
        <p class="fs-5 mb-3">Kenali layanan catering kami.</p>
        <nav aria-label="breadcrumb animated slideInDown">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a class="text-body" href="{{route('pelanggan.beranda')}}">Beranda</a></li>
                <li class="breadcrumb-item text-dark active" aria-current="page">Tentang Kami</li>
            </ol>
        </nav>
    </div>
</div>
<!-- Judul Halaman -->

<div class="container-xxl py-5">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6 wow fadeIn" data-wow-delay="0.1s">
                <div class="about-img position-relative overflow-hidden p-5 pe-0">
                    <img class="img-fluid w-100" src="{{asset('foody/img/about.jpg')}}" alt="Tentang Kami">
                </div>
            </div>
            <div class="col-lg-6 wow fadeIn" data-wow-delay="0.5s">
                <h1 class="display-5 mb-4">Hidangan untuk Setiap Acara</h1>
                <p class="mb-4">
                    Layanan Catering menyediakan berbagai paket menu untuk acara keluarga, kantor, arisan, dan kegiatan lainnya.
                </p>
                <p class="mb-4">
                    Semua pesanan dimasak oleh dapur kami sesuai jadwal, lalu diantar tepat waktu ke alamat acaramu.
                </p>
                <a href="{{route('pelanggan.menu')}}" class="btn btn-primary rounded-pill py-3 px-5 mt-3">Lihat Menu</a>
            </div>
        </div>
    </div>
</div>
@endsection
