@extends('pelanggan.index')

@section('content')
<!-- Judul Halaman -->
<div class="container-fluid page-header mb-5 wow fadeIn" data-wow-delay="0.1s">
    <div class="container">
        <h1 class="display-3 mb-3 animated slideInDown">Kontak</h1>
        <p class="fs-5 mb-3">Ada pertanyaan? Hubungi kami.</p>
        <nav aria-label="breadcrumb animated slideInDown">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a class="text-body" href="{{route('pelanggan.beranda')}}">Beranda</a></li>
                <li class="breadcrumb-item text-dark active" aria-current="page">Kontak</li>
            </ol>
        </nav>
    </div>
</div>
<!-- Judul Halaman -->

<div class="container-xxl py-5">
    <div class="container">
        <div class="section-header text-center mx-auto mb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 500px;">
            <h1 class="display-5 mb-3">Hubungi Kami</h1>
        </div>
        <div class="row g-4">
            <div class="col-lg-4 wow fadeInUp" data-wow-delay="0.1s">
                <div class="bg-light text-center h-100 p-4 p-xl-5">
                    <div class="btn-lg-square bg-primary text-white rounded-circle mx-auto mb-4">
                        <i class="fa fa-map-marker-alt"></i>
                    </div>
                    <h5 class="mb-2">Jl. Contoh No. 1, Surakarta</h5>
                    <p class="mb-0">Jawa Tengah</p>
                </div>
            </div>
            <div class="col-lg-4 wow fadeInUp" data-wow-delay="0.3s">
                <div class="bg-light text-center h-100 p-4 p-xl-5">
                    <div class="btn-lg-square bg-primary text-white rounded-circle mx-auto mb-4">
                        <i class="fa fa-phone-alt"></i>
                    </div>
                    <h5 class="mb-2">0812-3456-7890</h5>
                    <p class="mb-0">Senin - Jumat, 08.00 - 17.00</p>
                </div>
            </div>
            <div class="col-lg-4 wow fadeInUp" data-wow-delay="0.5s">
                <div class="bg-light text-center h-100 p-4 p-xl-5">
                    <div class="btn-lg-square bg-primary text-white rounded-circle mx-auto mb-4">
                        <i class="fa fa-envelope"></i>
                    </div>
                    <h5 class="mb-2">catering@contoh.com</h5>
                    <p class="mb-0">Kirim pertanyaanmu kapan saja</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
