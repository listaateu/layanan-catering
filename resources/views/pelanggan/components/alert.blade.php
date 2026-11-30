{{-- (misalnya abis klik tombol "Simpan" atau "Berhasil Tambah Data"),
sistem bakal nampilin kotak berwarna hijau yang tulisannya sesuai pesan dari database/controller tadi
(contoh: "Data berhasil disimpan" --}}
<div class="container position-fixed start-50 translate-middle-x" style="top: 100px; z-index: 1050; max-width: 720px;">
    @if (session('success'))
        <div class="alert alert-success shadow" role="alert">
            {{ session('success') }}
        </div>
    @endif

    {{-- Kalau ada masalah atau gagal (misalnya gagal upload foto atau password salah),
sistem bakal nampilin kotak berwarna merah yang isinya pesan error --}}
    @if (session('error'))
        <div class="alert alert-danger shadow" role="alert">
            {{ session('error') }}
        </div>
    @endif

    {{-- Kalau kamu ngisi form (misalnya bikin paket makanan baru)
tapi ada kolom penting yang kosong atau salah format, bagian ini bakal
nampilin daftar poin-poin error merah yang harus diperbaiki  --}}
    @if ($errors->any())
        <div class="alert alert-danger shadow" role="alert">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
</div>
