@extends('pelanggan.index')

@section('content')
<!-- Judul Halaman -->
<div class="container-fluid page-header mb-5 wow fadeIn" data-wow-delay="0.1s">
    <div class="container">
        <h1 class="display-3 mb-3 animated slideInDown">Detail Paket</h1>
        <p class="fs-5 mb-3">{{$paket->nama_paket}}</p>
        <nav aria-label="breadcrumb animated slideInDown">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a class="text-body" href="{{route('pelanggan.beranda')}}">Beranda</a></li>
                <li class="breadcrumb-item"><a class="text-body" href="{{route('pelanggan.menu')}}">Menu</a></li>
                <li class="breadcrumb-item text-dark active" aria-current="page">Detail Paket</li>
            </ol>
        </nav>
    </div>
</div>
<!-- Judul Halaman -->

<div class="container-xxl py-5">
    <div class="container">
        <div class="row g-5">
            <!-- Gambar -->
            <div class="col-lg-6 wow fadeIn" data-wow-delay="0.1s">
                <div class="product-item bg-light overflow-hidden">
                    <img class="img-fluid w-100" src="{{ $paket->gambar_paket ? asset('storage/' . $paket->gambar_paket) : asset('foody/img/product-1.jpg') }}"
                        alt="{{$paket->nama_paket}}" style="max-height: 420px; object-fit: cover;">
                </div>
            </div>

            <!-- Keterangan -->
            <div class="col-lg-6 wow fadeIn" data-wow-delay="0.3s">
                <h1 class="display-6">{{$paket->nama_paket}}</h1>
                <h4 class="text-primary my-3">Rp {{number_format($paket->harga_porsi, 0, ',', '.')}} <small class="text-muted">/ porsi</small></h4>
                <p>Minimal pesan: <strong>{{$paket->min_porsi}} porsi</strong></p>

                <h5 class="mt-4">Isi Paket</h5>
                {{-- deskripsi paket diisi admin dipisah koma, explode() = memecah teks jadi potongan per koma --}}
                <ul class="isi-paket">
                    {{-- ?? '' artinya kalo deskripsinya kosong dianggap teks kosong, biar ga error --}}
                    @foreach (explode(',', $paket->deskripsi ?? '') as $isi)
                    <li>{{trim($isi)}}</li>
                    @endforeach
                </ul>

                <div class="mt-4">
                    <a href="{{route('pelanggan.pesanan.create', $paket->id_paket)}}" class="btn btn-primary rounded-pill py-3 px-5 me-2 mb-2">Pesan Sekarang!</a>
                    <a href="{{route('pelanggan.menu')}}" class="btn btn-outline-primary rounded-pill py-3 px-5 mb-2">Kembali ke menu</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
