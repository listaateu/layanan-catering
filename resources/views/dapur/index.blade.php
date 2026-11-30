{{-- Layout utama kepala dapur. Semua halaman dapur pakai @extends('dapur.index') --}}
<!doctype html>
<html lang="id">

@include('dapur.partials.head')

<body>
    @include('dapur.components.sidebar')

    <div class="main-wrapper">
        @include('dapur.components.navbar')

        {{-- pesan sukses / error --}}
        @include('dapur.components.alert')

        {{-- isi halaman, diisi dari @section('content') di tiap halaman --}}
        @yield('content')

        @include('dapur.components.footer')
    </div>

    @include('dapur.partials.script')
</body>

</html>
