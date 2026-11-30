{{-- Layout utama admin. Semua halaman admin pakai @extends('admin.index') --}}
<!doctype html>
<html lang="id">

{{-- @include = menyisipkan potongan template ke sini --}}
@include('admin.partials.head')

<body>
    @include('admin.components.sidebar')

    <div class="main-wrapper">
        @include('admin.components.navbar')

        {{-- pesan sukses / error --}}
        @include('admin.components.alert')

        {{-- isi halaman, diisi dari @section('content') di tiap halaman --}}
        @yield('content')

        @include('admin.components.footer')
    </div>

    @include('admin.partials.script')
</body>

</html>
