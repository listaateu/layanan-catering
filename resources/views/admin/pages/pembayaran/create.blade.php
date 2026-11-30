@extends('admin.index')

@section('content')
<div>
    <div class="page-header">
        <div>
            <h1 class="page-title">Periksa Pembayaran</h1>
            <p class="page-subtitle">{{$pesanan->kode_order}}</p>
        </div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{route('admin.dashboard')}}" class="text-decoration-none text-muted-green">Home</a></li>
                <li class="breadcrumb-item"><a href="{{route('admin.pembayaran.table')}}" class="text-decoration-none text-muted-green">Pembayaran</a></li>
                <li class="breadcrumb-item active text-main" aria-current="page">Periksa</li>
            </ol>
        </nav>
    </div>

    <div class="row g-4 mb-4">
        <!-- Ringkasan pesanan -->
        <div class="col-12 col-lg-6">
            <div class="card border-light shadow-sm p-4 h-100">
                <h5 class="card-title mb-4">Ringkasan Pesanan</h5>
                <div class="mb-3">
                    <label class="form-label-custom">Pelanggan</label>
                    <input type="text" class="form-control-custom" value="{{$pesanan->customer->nama}} ({{$pesanan->customer->nomor_telepon}})" readonly>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label-custom">Tanggal Acara</label>
                        <input type="text" class="form-control-custom" value="{{$pesanan->tanggal_acara->format('d-m-Y')}}" readonly>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label-custom">Batas Bayar</label>
                        <input type="text" class="form-control-custom" value="{{$pesanan->batas_bayar->format('d-m-Y')}}" readonly>
                    </div>
                </div>

                <h6 class="mt-2 mb-2">Isi Pesanan</h6>
                <div class="table-responsive">
                    <table class="table-custom">
                        <thead>
                            <tr>
                                <th>Paket</th>
                                <th>Porsi</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($pesanan->items as $item)
                            <tr>
                                <td>{{$item->package->nama_paket}}</td>
                                <td>{{$item->jumlah_porsi}}</td>
                                <td>Rp {{number_format($item->subtotal, 0, ',', '.')}}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Periksa bukti transfer -->
        <div class="col-12 col-lg-6">
            <div class="card border-light shadow-sm p-4 h-100">
                <h5 class="card-title mb-4">Periksa Pembayaran</h5>

                @if ($pesanan->status_bukti == 'menunggu')
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label-custom">Dibayar Lewat</label>
                        <input type="text" class="form-control-custom" value="{{$pesanan->metode->nama_metode ?? '-'}} {{$pesanan->metode->nomor_rekening ?? ''}}" readonly>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label-custom">Nominal Harus Masuk</label>
                        <input type="text" class="form-control-custom" value="Rp {{number_format($pesanan->total_bayar, 0, ',', '.')}}" readonly>
                    </div>
                </div>

                {{-- bukti transfer dari pelanggan, klik gambar untuk buka ukuran penuh --}}
                <label class="form-label-custom">Bukti Transfer</label>
                <div class="mb-3">
                    <a href="{{asset('storage/' . $pesanan->bukti_transfer)}}" target="_blank">
                        <img src="{{asset('storage/' . $pesanan->bukti_transfer)}}" alt="Bukti transfer" class="img-fluid rounded border" style="max-height: 280px;">
                    </a>
                </div>

                <div class="alert alert-warning">
                    Cocokkan dengan mutasi rekening / QRIS. Kalau cocok klik <strong>Setujui</strong>, pesanan langsung masuk antrean dapur.
                </div>

                <form action="{{route('admin.pembayaran.store', $pesanan->id_order)}}" method="post" onsubmit="return confirm('Setujui pembayaran ini?')" class="mb-4">
                    @csrf
                    <button type="submit" class="btn-custom btn-custom-primary">
                        <i class="bi bi-check-lg"></i> Setujui Pembayaran
                    </button>
                </form>

                <hr>

                {{-- kalau bukti salah / nominal tidak cocok, tolak dengan alasan. Pelanggan bisa upload ulang --}}
                <form action="{{route('admin.pembayaran.tolak', $pesanan->id_order)}}" method="post">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="alasan_tolak" class="form-label-custom">Alasan Penolakan</label>
                        <textarea class="form-control-custom" name="alasan_tolak" id="alasan_tolak" rows="2"
                            placeholder="Contoh: Nominal transfer tidak sesuai" required>{{old('alasan_tolak')}}</textarea>
                    </div>
                    <button type="submit" class="btn-custom btn-custom-danger">
                        <i class="bi bi-x-lg"></i> Tolak Bukti
                    </button>
                </form>

                @elseif ($pesanan->status_bukti == 'ditolak')
                <div class="alert alert-danger">
                    Bukti sebelumnya sudah ditolak dengan alasan: <strong>{{$pesanan->alasan_tolak}}</strong>.<br>
                    Menunggu pelanggan upload bukti yang baru.
                </div>
                <a href="{{route('admin.pembayaran.table')}}" class="btn-custom btn-custom-light">Kembali</a>

                @else
                <div class="alert alert-secondary">
                    Pelanggan belum upload bukti transfer.
                </div>
                <a href="{{route('admin.pembayaran.table')}}" class="btn-custom btn-custom-light">Kembali</a>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
