@extends('dapur.index')

@section('content')
<div>
    <div class="page-header">
        <div>
            <h1 class="page-title">Riwayat</h1>
            <p class="page-subtitle">Pesanan yang sudah selesai dikirim.</p>
        </div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{route('dapur.dashboard')}}" class="text-decoration-none text-muted-green">Home</a></li>
                <li class="breadcrumb-item active text-main" aria-current="page">Riwayat</li>
            </ol>
        </nav>
    </div>

    <div class="table-card-custom">
        <div class="table-header-control">
            <h5 class="mb-0">Riwayat Produksi</h5>
        </div>

        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode Order</th>
                        <th>Pelanggan</th>
                        <th>Menu</th>
                        <th>Tanggal Acara</th>
                        <th>Status</th>
                        <th>Penanggung Jawab</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($riwayat as $item)
                    <tr>
                        <td>{{$loop->iteration}}</td>
                        <td class="table-order-id">{{$item->order->kode_order}}</td>
                        {{-- nama pelanggan, diambil dari relasi order lalu customer --}}
                        <td>{{$item->order->customer->nama}}</td>
                        <td>
                            @foreach ($item->order->items as $detail)
                            <div>{{$detail->package->nama_paket}} <span class="table-user-sub">({{$detail->jumlah_porsi}} porsi)</span></div>
                            @endforeach
                        </td>
                        <td>{{$item->order->tanggal_acara->format('d-m-Y')}}</td>
                        <td><span class="badge-table {{$item->status_badge}}">{{$item->status_label}}</span></td>
                        <td>{{$item->handler->nama ?? '-'}}</td>
                        <td>
                            <div class="d-flex justify-content-center gap-1">
                                <a href="{{route('dapur.riwayat.show', $item->id_produksi)}}" class="table-btn-action" title="Lihat detail">
                                    <i class="bi bi-eye"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-4">Belum ada riwayat pesanan</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="table-footer-control">
            <span class="table-pagination-info">Total {{$riwayat->count()}} riwayat</span>
        </div>
    </div>
</div>
@endsection
