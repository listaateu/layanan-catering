{{-- pesan sukses / error dari controller (->with('success', ...)) dan daftar error validasi --}}
{{-- posisinya melayang di bawah menu atas (karena menu atas Foody fixed), bisa ditutup dengan tombol X --}}
<div class="container position-fixed start-50 translate-middle-x" style="top: 135px; z-index: 1050; max-width: 720px;">
    @if (session('success'))
    <div class="alert alert-success alert-dismissible fade show shadow" role="alert">
        {{session('success')}}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif
    @if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show shadow" role="alert">
        {{session('error')}}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif
    @if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show shadow" role="alert">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif
</div>
