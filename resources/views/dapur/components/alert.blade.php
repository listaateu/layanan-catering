{{-- (misalnya abis klik tombol "Simpan" atau "Berhasil Tambah Data"),
sistem bakal nampilin kotak berwarna hijau yang tulisannya sesuai pesan dari database/controller tadi
(contoh: "Data berhasil disimpan" --}}
@if (session('success'))
<div class="alert alert-success fade show m-3" role="alert">
    {{session('success')}}
</div>
@endif

{{-- Kalau ada masalah atau gagal (misalnya gagal upload foto atau password salah),
sistem bakal nampilin kotak berwarna merah yang isinya pesan error --}}
@if (session('error'))
<div class="alert alert-danger fade show m-3" role="alert">
    {{session('error')}}
</div>
@endif

{{-- Kalau kamu ngisi form (misalnya bikin paket makanan baru)
tapi ada kolom penting yang kosong atau salah format, bagian ini bakal
nampilin daftar poin-poin error merah yang harus diperbaiki  --}}
@if ($errors->any())
<div class="alert alert-danger fade show m-3" role="alert">
    <ul class="mb-0">
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif
