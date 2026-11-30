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
                <li class="breadcrumb-item text-dark active" aria-current="page">Detail</li>
            </ol>
        </nav>
    </div>
</div>
<!-- Judul Halaman -->

<div class="container-xxl py-5">
    <div class="container">
        <div class="row g-5">
            <!-- Info pesanan -->
            <div class="col-lg-6">
                <div class="bg-light p-4 p-lg-5 h-100">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4 class="mb-0">Informasi Pesanan</h4>
                        <span class="badge rounded-pill status-{{$pesanan->status_badge}}">{{$pesanan->status_label_pelanggan}}</span>
                    </div>

                    <p class="mb-1">Kode Order: <strong>{{$pesanan->kode_order}}</strong></p>
                    <p class="mb-1">Tanggal Acara: <strong>{{$pesanan->tanggal_acara->format('d-m-Y')}}</strong></p>
                    <p class="mb-1">Jam Kirim: <strong>{{substr($pesanan->jam_kirim, 0, 5)}}</strong></p>
                    <p class="mb-3">Alamat Kirim: <strong>{{$pesanan->alamat_kirim}}</strong></p>

                    <table class="table table-sm align-middle mb-3">
                        <thead>
                            <tr>
                                <th>Paket</th>
                                <th>Porsi</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($pesanan->items as $item)
                            <tr>
                                <td>{{$item->package->nama_paket}}</td>
                                <td>{{$item->jumlah_porsi}}</td>
                                <td class="text-end">Rp {{number_format($item->subtotal, 0, ',', '.')}}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <h5 class="mb-3">Total Bayar: <span class="text-primary">Rp {{number_format($pesanan->total_bayar, 0, ',', '.')}}</span></h5>

                    @if ($pesanan->status_pesanan == 'menunggu_pembayaran' && $pesanan->status_bukti == 'menunggu')
                    <p class="small text-muted mb-0">Bukti transfer sedang dicek. Kalau ingin membatalkan atau meminta uang dikembalikan, hubungi toko ya.</p>
                    @elseif ($pesanan->status_pesanan == 'menunggu_pembayaran')
                    <form action="{{route('pelanggan.pesanan.batal', $pesanan->id_order)}}" method="post" onsubmit="return confirm('Pesanan akan dibatalkan. Apakah kamu yakin?')">
                        @csrf
                        @method('PUT')
                        <button type="submit" class="btn btn-outline-danger rounded-pill px-4">Batalkan Pesanan</button>
                    </form>
                    @endif
                </div>
            </div>

            <!-- Pembayaran -->
            <div class="col-lg-6">
                <div class="bg-light p-4 p-lg-5 h-100">
                    <h4 class="mb-4">Pembayaran</h4>

                    @if ($pesanan->status_pesanan == 'menunggu_pembayaran')

                        @if ($pesanan->status_bukti == 'menunggu')
                            {{-- bukti sudah dikirim, tinggal tunggu admin --}}
                            <div class="alert alert-warning">
                                Bukti transfer kamu sudah terkirim dan sedang dicek admin. Mohon ditunggu ya.
                            </div>
                            <p class="mb-1">Dibayar lewat: <strong>{{$pesanan->metode->nama_metode ?? '-'}}</strong></p>
                            @if ($pesanan->bukti_transfer)
                            <a href="{{asset('storage/' . $pesanan->bukti_transfer)}}" target="_blank">
                                <img src="{{asset('storage/' . $pesanan->bukti_transfer)}}" alt="Bukti transfer" class="img-fluid rounded border mt-2" style="max-height: 280px;">
                            </a>
                            @endif
                        @else
                            @if ($pesanan->status_bukti == 'ditolak')
                            <div class="alert alert-danger">
                                Bukti sebelumnya ditolak: <strong>{{$pesanan->alasan_tolak}}</strong>.<br>
                                Silakan upload bukti yang benar.
                            </div>
                            @endif

                            <p class="text-muted">Transfer sebesar <strong>Rp {{number_format($pesanan->total_bayar, 0, ',', '.')}}</strong> paling lambat <strong>{{$pesanan->batas_bayar->format('d-m-Y')}}</strong>, lalu upload bukti transfernya di bawah ini.</p>

                            <form action="{{route('pelanggan.pesanan.bukti', $pesanan->id_order)}}" method="post" enctype="multipart/form-data">
                                @csrf

                                <label class="form-label">Pilih Metode Pembayaran <span class="text-danger">*</span></label>
                                @forelse ($metodes as $metode)
                                <div class="form-check border rounded bg-white p-3 ps-5 mb-2">
                                    <input class="form-check-input" type="radio" name="id_metode" id="metode_{{$metode->id_metode}}" value="{{$metode->id_metode}}" {{old('id_metode') == $metode->id_metode ? 'checked' : ''}} required>
                                    <label class="form-check-label w-100" for="metode_{{$metode->id_metode}}">
                                        <strong>{{$metode->nama_metode}}</strong>
                                        @if ($metode->jenis == 'bank')
                                        <div class="small text-muted">No. Rek: <strong>{{$metode->nomor_rekening}}</strong> a/n {{$metode->atas_nama}}</div>
                                        @else
                                        <div class="small text-muted">a/n {{$metode->atas_nama}}</div>
                                        @if ($metode->gambar_qris)
                                        <img src="{{asset('storage/' . $metode->gambar_qris)}}" alt="QRIS" class="img-fluid rounded border mt-2" style="max-height: 180px;">
                                        @endif
                                        @endif
                                    </label>
                                </div>
                                @empty
                                <div class="alert alert-secondary">Belum ada metode pembayaran yang tersedia, hubungi toko ya.</div>
                                @endforelse

                                <div class="mb-3 mt-3">
                                    <label class="form-label" for="bukti_transfer">Foto Bukti Transfer <span class="text-danger">*</span></label>
                                    <input type="file" class="form-control" name="bukti_transfer" id="bukti_transfer" accept="image/png,image/jpeg,image/webp" required>
                                    <small class="text-muted">Format JPG, PNG, atau WEBP. Maksimal 2 MB.</small>
                                </div>

                                <button type="submit" class="btn btn-primary rounded-pill py-3 px-5">Kirim Bukti Transfer</button>
                            </form>
                        @endif

                    @elseif ($pesanan->status_pesanan == 'dibatalkan')
                        <div class="alert alert-danger mb-0">Pesanan ini sudah dibatalkan.</div>
                    @else
                        <div class="alert alert-success">Pembayaran sudah diterima. Terima kasih!</div>
                        <p class="mb-1">Dibayar lewat: <strong>{{$pesanan->metode->nama_metode ?? '-'}}</strong></p>
                        @if ($pesanan->bukti_transfer)
                        <a href="{{asset('storage/' . $pesanan->bukti_transfer)}}" target="_blank">
                            <img src="{{asset('storage/' . $pesanan->bukti_transfer)}}" alt="Bukti transfer" class="img-fluid rounded border mt-2" style="max-height: 280px;">
                        </a>
                        @endif
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
