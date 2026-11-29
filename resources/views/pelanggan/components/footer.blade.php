<!-- Footer Start -->
<div class="container-fluid bg-dark footer mt-5 pt-5 wow fadeIn" data-wow-delay="0.1s">
    <div class="container py-5">
        <div class="row g-5">
            <div class="col-lg-4 col-md-6">
                <h3 class="fw-bold text-primary mb-4">Layanan <span class="text-secondary">Catering</span></h3>
                <p>Pesan catering untuk acara keluarga, kantor, dan kegiatan lainnya dengan mudah.</p>
            </div>
            <div class="col-lg-4 col-md-6">
                <h4 class="text-light mb-4">Menu</h4>
                <a class="btn btn-link" href="{{route('pelanggan.beranda')}}">Beranda</a>
                <a class="btn btn-link" href="{{route('pelanggan.menu')}}">Menu</a>
                <a class="btn btn-link" href="{{route('pelanggan.tentang')}}">Tentang</a>
                <a class="btn btn-link" href="{{route('pelanggan.kontak')}}">Kontak</a>
            </div>
            <div class="col-lg-4 col-md-12">
                <h4 class="text-light mb-4">Hubungi Kami</h4>
                <p><i class="fa fa-map-marker-alt me-3"></i>Jl. Contoh No. 1, Surakarta</p>
                <p><i class="fa fa-phone-alt me-3"></i>0812-3456-7890</p>
                <p><i class="fa fa-envelope me-3"></i>catering@contoh.com</p>
            </div>
        </div>
    </div>
    <div class="container-fluid copyright">
        <div class="container">
            <div class="row">
                <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                    &copy; {{ date('Y') }} <a href="{{route('pelanggan.beranda')}}">Layanan Catering</a>, All Right Reserved.
                </div>
                <div class="col-md-6 text-center text-md-end">
                    {{-- kredit template (HTML Codex) jangan dihapus karena syarat lisensi template --}}
                    Designed By <a href="https://htmlcodex.com" target="_blank">HTML Codex</a>
                    <br>Distributed By: <a href="https://themewagon.com" target="_blank">ThemeWagon</a>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Footer End -->
