{{-- Satu kartu paket menu (potongan "product-item" dari template Foody) --}}
{{-- Dipakai di beranda dan halaman menu lewat @include, variabelnya $item = 1 paket --}}
{{-- $kolom = lebar kartu (boleh tidak diisi, kalau kosong otomatis 3 kartu per baris seperti di beranda) --}}
<div class="{{ $kolom ?? 'col-xl-4 col-md-6' }} wow fadeInUp" data-wow-delay="0.1s">
    <div class="product-item h-100 d-flex flex-column">
        <div class="position-relative bg-light overflow-hidden">
            {{-- kalau paket punya gambar tampilkan gambarnya, kalau tidak pakai gambar bawaan template --}}
            <img class="img-fluid w-100" src="{{ $item->gambar_paket ? asset('storage/' . $item->gambar_paket) : asset('foody/img/product-1.jpg') }}"
                alt="{{$item->nama_paket}}" style="height: 220px; object-fit: cover;">
            <div class="bg-secondary rounded text-white position-absolute start-0 top-0 m-4 py-1 px-3">Min. {{$item->min_porsi}} porsi</div>
        </div>
        <div class="text-center p-4">
            {{-- klik nama paket untuk melihat detail isi paketnya --}}
            <a class="d-block h5 mb-2" href="{{route('pelanggan.menu.show', $item->id_paket)}}">{{$item->nama_paket}}</a>
            <span class="text-primary me-1">Rp {{number_format($item->harga_porsi, 0, ',', '.')}}</span>
            <p class="mt-2 mb-0">{{ Str::limit($item->deskripsi, 80) }}</p>
        </div>
        <div class="d-flex border-top mt-auto">
            <small class="w-50 text-center border-end py-2">
                <a class="text-body" href="{{route('pelanggan.menu.show', $item->id_paket)}}"><i class="fa fa-eye text-primary me-2"></i>Lihat detail</a>
            </small>
            <small class="w-50 text-center py-2">
                {{-- kalau belum login, route ini otomatis mengarahkan ke halaman login (dijaga middleware CekPelanggan) --}}
                <a class="text-body" href="{{route('pelanggan.pesanan.create', $item->id_paket)}}"><i class="fa fa-shopping-bag text-primary me-2"></i>Pesan Sekarang!</a>
            </small>
        </div>
    </div>
</div>
