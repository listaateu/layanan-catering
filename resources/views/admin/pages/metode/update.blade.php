@extends('admin.index')

@section('content')
<div>
    <div class="page-header">
        <div>
            <h1 class="page-title">Ubah Rekening / QRIS</h1>
            <p class="page-subtitle">Ubah data tujuan transfer.</p>
        </div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{route('admin.dashboard')}}" class="text-decoration-none text-muted-green">Home</a></li>
                <li class="breadcrumb-item"><a href="{{route('admin.metode.table')}}" class="text-decoration-none text-muted-green">Rekening & QRIS</a></li>
                <li class="breadcrumb-item active text-main" aria-current="page">Ubah</li>
            </ol>
        </nav>
    </div>

    <div class="row mb-4">
        <div class="col-12 col-lg-8">
            <div class="card border-light shadow-sm p-4">
                <form action="{{route('admin.metode.update', $metode->id_metode)}}" method="post" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="jenis" class="form-label-custom">Jenis <span class="text-danger">*</span></label>
                        <select class="form-select-custom" name="jenis" id="jenis" onchange="gantiJenis()" required>
                            <option value="bank" {{old('jenis', $metode->jenis) == 'bank' ? 'selected' : ''}}>Transfer Bank</option>
                            <option value="qris" {{old('jenis', $metode->jenis) == 'qris' ? 'selected' : ''}}>QRIS</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="nama_metode" class="form-label-custom">Nama <span class="text-danger">*</span></label>
                        <input type="text" class="form-control-custom" name="nama_metode" id="nama_metode"
                            value="{{old('nama_metode', $metode->nama_metode)}}" placeholder="Contoh: BCA atau QRIS Foody" required>
                    </div>

                    <div class="mb-3">
                        <label for="atas_nama" class="form-label-custom">Atas Nama <span class="text-danger">*</span></label>
                        <input type="text" class="form-control-custom" name="atas_nama" id="atas_nama"
                            value="{{old('atas_nama', $metode->atas_nama)}}" required>
                    </div>

                    {{-- kolom ini cuma muncul kalau jenisnya Transfer Bank --}}
                    <div id="kolom-bank">
                        <div class="row">
                            <div class="col-md-8 mb-3">
                                <label for="nomor_rekening" class="form-label-custom">Nomor Rekening <span class="text-danger">*</span></label>
                                <input type="text" class="form-control-custom" name="nomor_rekening" id="nomor_rekening"
                                    value="{{old('nomor_rekening', $metode->nomor_rekening)}}" placeholder="Hanya angka">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="kode_bank" class="form-label-custom">Kode Bank</label>
                                <input type="text" class="form-control-custom" name="kode_bank" id="kode_bank"
                                    value="{{old('kode_bank', $metode->kode_bank)}}" placeholder="Contoh: 014">
                            </div>
                        </div>
                    </div>

                    {{-- kolom ini cuma muncul kalau jenisnya QRIS --}}
                    <div id="kolom-qris" class="mb-3">
                        <label for="gambar_qris" class="form-label-custom">Gambar QRIS</label>
                        <input type="file" class="form-control-custom" name="gambar_qris" id="gambar_qris" accept="image/*">
                        <span class="text-muted">Format JPG, PNG, atau WEBP. Maksimal 2 MB.</span>
                        @if ($metode->gambar_qris)
                        <img src="{{asset('storage/' . $metode->gambar_qris)}}" alt="QRIS" class="mt-2 d-block" style="max-height: 150px;">
                        <span class="text-muted">Kosongkan kalau tidak ingin mengganti gambar.</span>
                        @endif
                    </div>

                    <div class="mb-4">
                        <label for="status_aktif" class="form-label-custom">Status <span class="text-danger">*</span></label>
                        <select class="form-select-custom" name="status_aktif" id="status_aktif" required>
                            <option value="aktif" {{old('status_aktif', $metode->status_aktif) == 'aktif' ? 'selected' : ''}}>Aktif</option>
                            <option value="nonaktif" {{old('status_aktif', $metode->status_aktif) == 'nonaktif' ? 'selected' : ''}}>Non-Aktif</option>
                        </select>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn-custom btn-custom-primary">
                            <i class="bi bi-check-lg"></i> Simpan Perubahan
                        </button>
                        <a href="{{route('admin.metode.table')}}" class="btn-custom btn-custom-light">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    // tampilkan kolom sesuai jenis yang dipilih
    function gantiJenis() {
        var qris = document.getElementById('jenis').value == 'qris';
        document.getElementById('kolom-bank').style.display = qris ? 'none' : 'block';
        document.getElementById('kolom-qris').style.display = qris ? 'block' : 'none';
    }

    // jalankan sekali waktu halaman dibuka (penting kalau balik dari error validasi)
    gantiJenis();
</script>
@endsection
