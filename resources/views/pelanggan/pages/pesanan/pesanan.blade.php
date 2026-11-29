@extends('pelanggan.index')

@section('content')
<!-- Judul Halaman -->
<div class="container-fluid page-header mb-5 wow fadeIn" data-wow-delay="0.1s">
    <div class="container">
        <h1 class="display-3 mb-3 animated slideInDown">Pesanan Saya</h1>
        <p class="fs-5 mb-3">Semua pesanan yang pernah kamu buat.</p>
        <nav aria-label="breadcrumb animated slideInDown">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a class="text-body" href="{{route('pelanggan.beranda')}}">Beranda</a></li>
                <li class="breadcrumb-item text-dark active" aria-current="page">Pesanan Saya</li>
            </ol>
        </nav>
    </div>
</div>
<!-- Judul Halaman -->

<div class="container-xxl py-5">
    <div class="container">
        <div class="table-responsive product-item p-3">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode Order</th>
                        <th>Menu</th>
                        <th>Tanggal Acara</th>
                        <th>Total Bayar</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pesanan as $item)
                    <tr>
                        <td>{{$loop->iteration}}</td>
                        <td>{{$item->kode_order}}</td>
                        <td>
                            @foreach ($item->items as $detail)
                            <div>{{$detail->package->nama_paket}} ({{$detail->jumlah_porsi}} porsi)</div>
                            @endforeach
                        </td>
                        <td>{{$item->tanggal_acara->format('d-m-Y')}}</td>
                        <td>Rp {{number_format($item->total_bayar, 0, ',', '.')}}</td>
                        <td><span class="badge rounded-pill status-{{$item->status_badge}}">{{$item->status_label_pelanggan}}</span></td>
                        <td><a href="{{route('pelanggan.pesanan.show', $item->id_order)}}" class="btn btn-sm btn-outline-primary rounded-pill px-3">Detail</a></td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center">Kamu belum punya pesanan. <a href="{{route('pelanggan.menu')}}">Lihat menu</a></td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
