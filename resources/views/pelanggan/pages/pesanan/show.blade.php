@extends('pelanggan.index')

@section('content')
<!-- Judul Halaman -->
<div class="container-fluid page-header mb-5 wow fadeIn" data-wow-delay="0.1s">
    <div class="container">
        <h1 class="display-3 mb-3 animated slideInDown">Detail Pesanan</h1>
        <p class="fs-5 mb-3">{{$pesanan->kode_order}}</p>
        <nav aria-label="breadcrumb animated slideInDown">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a class="text-body" href="{{route('pelanggan.beranda')}}">Beranda</a></li>
                <li class="breadcrumb-item"><a class="text-body" href="{{route('pelanggan.pesanan.table')}}">Pesanan Saya</a></li>
                <li class="breadcrumb-item text-dark active" aria-current="page">Detail Pesanan</li>
            </ol>
        </nav>
    </div>
</div>
<!-- Judul Halaman -->

<div class="container-xxl py-5">
    <div class="container">
        <div class="row g-5">
            <!-- Info Pesanan -->
            <div class="col-lg-7">
                {{-- kode order dibikin gede, biar pelanggan tinggal nyebutin ke kasir di toko --}}
                <p class="mb-0 text-muted">Kode Pesanan</p>
                <h2 class="mb-4 text-primary" style="letter-spacing: 2px;">{{$pesanan->kode_order}}</h2>

                <h4>Informasi Pesanan <span class="badge rounded-pill status-{{$pesanan->status_badge}}">{{$pesanan->status_label_pelanggan}}</span></h4>
                <table class="table mt-3">
                    <tr><th style="width: 35%;">Tanggal Acara</th><td>{{$pesanan->tanggal_acara->format('d-m-Y')}}</td></tr>
                    <tr><th>Jam Kirim</th><td>{{substr($pesanan->jam_kirim, 0, 5)}}</td></tr>
                    <tr><th>Alamat Kirim</th><td>{{$pesanan->alamat_kirim}}</td></tr>
                    <tr><th>Total Bayar</th><td>Rp {{number_format($pesanan->total_bayar, 0, ',', '.')}}</td></tr>
                </table>

                <h5 class="mt-4">Isi Pesanan</h5>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr><th>Paket</th><th>Porsi</th><th>Harga</th><th>Subtotal</th></tr>
                        </thead>
                        <tbody>
                            @foreach ($pesanan->items as $detail)
                            <tr>
                                <td>{{$detail->package->nama_paket}}</td>
                                <td>{{$detail->jumlah_porsi}}</td>
                                <td>Rp {{number_format($detail->harga_satuan, 0, ',', '.')}}</td>
                                <td>Rp {{number_format($detail->subtotal, 0, ',', '.')}}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- tombol batal cuma muncul kalo belum bayar. kalo udah bayar, batalinnya lewat admin di toko --}}
                @if ($pesanan->status_pesanan == 'menunggu_pembayaran')
                {{-- confirm() = kotak tanya "yakin?" bawaan browser, kalau pilih Batal form tidak dikirim --}}
                <form action="{{route('pelanggan.pesanan.batal', $pesanan->id_order)}}" method="post" onsubmit="return confirm('Yakin ingin membatalkan pesanan ini?')">
                    @csrf
                    @method('PUT')
                    <button type="submit" class="btn btn-danger rounded-pill px-4">Batalkan Pesanan</button>
                </form>
                @elseif ($pesanan->status_pesanan == 'terkonfirmasi')
                <p class="text-muted">Pesanan sudah dibayar. Kalau ingin membatalkan, silakan datang ke toko dan hubungi admin.</p>
                @endif
            </div>

            <!-- Pembayaran -->
            <div class="col-lg-5">
                <div class="bg-light p-4 p-lg-5">
                    <h4>Pembayaran</h4>

                    {{-- ada 4 kemungkinan: dibatalin tapi udah bayar, udah bayar, belum bayar, atau dibatalin sebelum bayar --}}
                    @if ($pesanan->payment && $pesanan->status_pesanan == 'dibatalkan')
                    <div class="alert alert-secondary mt-3">
                        Pesanan dibatalkan. Uang tunai yang sudah kamu bayarkan dikembalikan langsung oleh admin di toko.
                    </div>
                    @elseif ($pesanan->payment)
                    <div class="alert alert-success mt-3">
                        Pembayaran tunai sebesar Rp {{number_format($pesanan->payment->jumlah_bayar, 0, ',', '.')}}
                        sudah diterima pada {{$pesanan->payment->tanggal_bayar->format('d-m-Y')}}.
                    </div>
                    @elseif ($pesanan->status_pesanan == 'menunggu_pembayaran')
                    <div class="alert alert-warning mt-3">
                        <strong>Silakan datang ke toko untuk bayar tunai.</strong><br>
                        Sebutkan kode pesanan <strong>{{$pesanan->kode_order}}</strong> ke kasir.<br>
                        Batas bayar paling lambat <strong>{{$pesanan->batas_bayar->format('d-m-Y')}}</strong>.
                        Kalau lewat dari tanggal itu, pesanan otomatis dibatalkan.
                    </div>
                    @elseif ($pesanan->status_pesanan == 'dibatalkan')
                    <p class="mt-3">Pesanan ini sudah dibatalkan.</p>
                    @endif

                    {{-- info kerja dapur, diambil dari status produksi --}}
                    @if ($pesanan->productionSchedule)
                    <h4 class="mt-4">Proses Dapur</h4>
                    <p class="mt-2 mb-0">Status: <span class="badge rounded-pill status-{{$pesanan->productionSchedule->status_badge}}">{{$pesanan->productionSchedule->status_label}}</span></p>
                    @endif
                </div>
            </div>
        </div>

        <div class="mt-5">
            <a href="{{route('pelanggan.pesanan.table')}}" class="btn btn-outline-primary rounded-pill py-2 px-4">Kembali</a>
        </div>
    </div>
</div>
@endsection
