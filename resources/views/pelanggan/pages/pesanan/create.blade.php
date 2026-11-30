@extends('pelanggan.index')

@section('content')
<!-- Judul Halaman -->
<div class="container-fluid page-header mb-5 wow fadeIn" data-wow-delay="0.1s">
    <div class="container">
        <h1 class="display-3 mb-3 animated slideInDown">Pesan Sekarang</h1>
        <p class="fs-5 mb-3">Isi data pesananmu di bawah ini.</p>
        <nav aria-label="breadcrumb animated slideInDown">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a class="text-body" href="{{route('pelanggan.beranda')}}">Beranda</a></li>
                <li class="breadcrumb-item"><a class="text-body" href="{{route('pelanggan.menu')}}">Menu</a></li>
                <li class="breadcrumb-item text-dark active" aria-current="page">Pesan Sekarang</li>
            </ol>
        </nav>
    </div>
</div>
<!-- Judul Halaman -->

<div class="container-xxl py-5">
    <div class="container">
        <div class="row g-5">
            <!-- Ringkasan paket yang dipilih (hanya dibaca, tidak bisa diganti di sini) -->
            <div class="col-lg-5">
                <div class="product-item">
                    <div class="bg-light overflow-hidden">
                        <img class="img-fluid w-100" src="{{ $paket->gambar_paket ? asset('storage/' . $paket->gambar_paket) : asset('foody/img/product-1.jpg') }}"
                            alt="{{$paket->nama_paket}}" style="max-height: 300px; object-fit: cover;">
                    </div>
                    <div class="p-4">
                        <h4 class="mb-2">{{$paket->nama_paket}}</h4>
                        <p class="mb-1 text-primary">Rp {{number_format($paket->harga_porsi, 0, ',', '.')}} / porsi</p>
                        <p class="mb-2">Minimal pesan {{$paket->min_porsi}} porsi</p>
                        <ul class="isi-paket">
                            {{-- ?? '' artinya kalo deskripsinya kosong dianggap teks kosong, biar ga error --}}
                            @foreach (explode(',', $paket->deskripsi ?? '') as $isi)
                            <li>{{trim($isi)}}</li>
                            @endforeach
                        </ul>
                        <a href="{{route('pelanggan.menu')}}">Pilih paket lain</a>
                    </div>
                </div>
            </div>

            <!-- Form pesan -->
            <div class="col-lg-7">
                <div class="bg-light p-4 p-lg-5">
                    <form action="{{route('pelanggan.pesanan.store')}}" method="post">
                        @csrf

                        {{-- paket dikirim lewat input tersembunyi (hidden), jadi pelanggan tidak perlu memilih lagi --}}
                        <input type="hidden" name="id_paket" value="{{$paket->id_paket}}">

                        <div class="mb-3">
                            <label class="form-label" for="jumlah_porsi">Jumlah Porsi <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" name="jumlah_porsi" id="jumlah_porsi" value="{{old('jumlah_porsi', $paket->min_porsi)}}" min="{{$paket->min_porsi}}" max="1000" required>
                            <small class="text-muted">Minimal {{$paket->min_porsi}} porsi, maksimal 1000 porsi sekali pesan.</small>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label" for="tanggal_acara">Tanggal Acara <span class="text-danger">*</span></label>
                                    {{-- min = tanggal paling cepet yang bisa dipilih, max = tanggal paling jauh, angkanya ngikutin yang di model Order --}}
                                    {{-- contoh: hari ini 28 November, berarti yang bisa diklik cuma 30 November sampai 2 Desember --}}
                                    <input type="date" class="form-control" name="tanggal_acara" id="tanggal_acara" value="{{old('tanggal_acara')}}" min="{{date('Y-m-d', strtotime('+' . \App\Models\Order::MIN_HARI_PESAN . ' days'))}}" max="{{date('Y-m-d', strtotime('+' . \App\Models\Order::MAX_HARI_PESAN . ' days'))}}" required>
                                    {{-- daftar sisa kuota tiap tgl, datanya dari $kuota di controller (kunci = tgl, isi = sisa porsi) --}}
                                    <small class="text-muted d-block">Sisa kuota per tanggal:</small>
                                    @foreach ($kuota as $tgl => $sisa)
                                    <small class="text-muted d-block">- {{date('d-m-Y', strtotime($tgl))}} : {{$sisa > 0 ? $sisa . ' porsi' : 'PENUH'}}</small>
                                    @endforeach
                                    <small class="text-muted">Pesan paling awal {{\App\Models\Order::MAX_HARI_PESAN}} hari dan paling lambat {{\App\Models\Order::MIN_HARI_PESAN}} hari sebelum acara.</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label" for="jam_kirim">Jam Kirim <span class="text-danger">*</span></label>
                                    <input type="time" class="form-control" name="jam_kirim" id="jam_kirim" value="{{old('jam_kirim')}}" min="{{\App\Models\Order::JAM_KIRIM_MULAI}}" max="{{\App\Models\Order::JAM_KIRIM_SELESAI}}" required>
                                    <small class="text-muted">Jam kirim {{\App\Models\Order::JAM_KIRIM_MULAI}} sampai {{\App\Models\Order::JAM_KIRIM_SELESAI}}.</small>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="alamat_kirim">Alamat Kirim <span class="text-danger">*</span></label>
                            {{-- alamat otomatis diisi dari alamat akunmu, boleh diganti --}}
                            <textarea class="form-control" name="alamat_kirim" id="alamat_kirim" rows="3" required>{{old('alamat_kirim', auth()->user()->alamat)}}</textarea>
                        </div>

                        <p class="text-muted mb-1">Total bayar dihitung otomatis: harga per porsi x jumlah porsi.</p>
                        <p class="text-muted">Pembayaran lewat transfer bank / QRIS. Setelah pesan, upload bukti transfer di halaman detail pesanan (paling lambat {{\App\Models\Order::BATAS_BAYAR_HARI}} hari sebelum tanggal acara), kalau tidak pesanan otomatis dibatalkan.</p>

                        <button type="submit" class="btn btn-primary rounded-pill py-3 px-5 me-2 mb-2">Buat Pesanan</button>
                        <a href="{{route('pelanggan.menu')}}" class="btn btn-outline-primary rounded-pill py-3 px-5 mb-2">Batal</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
