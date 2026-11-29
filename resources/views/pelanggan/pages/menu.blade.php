@extends('pelanggan.index')

@section('content')
<!-- Judul Halaman -->
<div class="container-fluid page-header mb-5 wow fadeIn" data-wow-delay="0.1s">
    <div class="container">
        <h1 class="display-3 mb-3 animated slideInDown">Menu Kami</h1>
        <p class="fs-5 mb-3">Pilih paket yang kamu mau, lalu klik Pesan Sekarang.</p>
        <nav aria-label="breadcrumb animated slideInDown">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a class="text-body" href="{{route('pelanggan.beranda')}}">Beranda</a></li>
                <li class="breadcrumb-item text-dark active" aria-current="page">Menu</li>
            </ol>
        </nav>
    </div>
</div>
<!-- Judul Halaman -->

<!-- Daftar Paket -->
<div class="container-xxl py-5">
    <div class="container">
        <div class="row g-0 gx-5 align-items-end">
            <div class="col-lg-6">
                <div class="section-header text-start mb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 500px;">
                    <h1 class="display-5 mb-3">Paket Menu Kami</h1>
                    <p>Semua paket catering yang tersedia untuk acaramu.</p>
                </div>
            </div>
            <div class="col-lg-6 text-start text-lg-end wow slideInRight" data-wow-delay="0.1s">
                <p class="mb-5 text-muted">Menampilkan {{$paket->count()}} paket menu</p>
            </div>
        </div>
        <div class="row g-4">
            {{-- @forelse = perulangan, kalau datanya kosong tampilkan bagian @empty --}}
            {{-- 'kolom' = lebar kartu, di sini 4 kartu per baris di layar besar (seperti halaman Products di template) --}}
            @forelse ($paket as $item)
            @include('pelanggan.components.kartu-paket', ['item' => $item, 'kolom' => 'col-xl-3 col-lg-4 col-md-6'])
            @empty
            <div class="col-12 text-center">Belum ada paket menu</div>
            @endforelse
        </div>
    </div>
</div>
<!-- Daftar Paket -->
@endsection
