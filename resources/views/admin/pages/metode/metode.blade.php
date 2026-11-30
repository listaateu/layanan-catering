@extends('admin.index')

@section('content')
<div>
    <div class="page-header">
        <div>
            <h1 class="page-title">Metode Pembayaran</h1>
            <p class="page-subtitle">Kelola rekening bank dan QRIS tujuan transfer pelanggan.</p>
        </div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{route('admin.dashboard')}}" class="text-decoration-none text-muted-green">Home</a></li>
                <li class="breadcrumb-item active text-main" aria-current="page">Metode Pembayaran</li>
            </ol>
        </nav>
    </div>

    <div class="table-card-custom">
        <div class="table-header-control">
            <h5 class="mb-0">Data Metode Pembayaran</h5>
            <a href="{{route('admin.metode.create')}}" class="btn-custom btn-custom-primary">
                <i class="bi bi-plus-lg"></i> Tambah Metode
            </a>
        </div>

        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Jenis</th>
                        <th>Nama Metode</th>
                        <th>Nomor Rekening</th>
                        <th>Atas Nama</th>
                        <th>Gambar QRIS</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($metode as $item)
                    <tr>
                        <td class="table-order-id">{{$loop->iteration}}</td>
                        <td>{{strtoupper($item->jenis)}}</td>
                        <td>{{$item->nama_metode}}</td>
                        <td>{{$item->nomor_rekening ?? '-'}}</td>
                        <td>{{$item->atas_nama}}</td>
                        <td>
                            @if ($item->gambar_qris)
                            <img src="{{asset('storage/' . $item->gambar_qris)}}" alt="QRIS" width="60" class="rounded border">
                            @else
                            -
                            @endif
                        </td>
                        <td>
                            <span class="badge-table {{$item->status_aktif == 'aktif' ? 'success' : 'failed'}}">
                                {{$item->status_aktif == 'aktif' ? 'Aktif' : 'Non-Aktif'}}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex justify-content-center gap-1">
                                <a href="{{route('admin.metode.edit', $item->id_metode)}}" class="table-btn-action" title="Ubah data">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{route('admin.metode.destroy', $item->id_metode)}}" method="post" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus metode ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="table-btn-action" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-4">Belum ada metode pembayaran</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="table-footer-control">
            <span class="table-pagination-info">Total {{$metode->count()}} metode</span>
        </div>
    </div>
</div>
@endsection
