<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Models\PaymentMethod;
use App\Models\ProductionSchedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PembayaranController extends Controller
{
    //index -> tampilin 2 tabel: yang belum bayar dan yang sudah bayar
    //bisa dicari pakai kode order, kasir tinggal ketik kode yang disebutin pelanggan
    public function index(Request $request)
    {
        // batalin dulu yang telat bayar, biar tidak muncul di tabel belum bayar
        Order::batalkanKadaluarsa();

        $cari = $request->cari;

        $queryBelumBayar = Order::where('status_pesanan', 'menunggu_pembayaran')->orderBy('tanggal_acara');
        $queryPembayaran = Payment::latest();

        if ($cari) {
            $queryBelumBayar->where('kode_order', 'like', '%' . $cari . '%');

            // kode order adanya di tabel orders, jadi cari dulu id order yang kodenya cocok
            // lalu ambil pembayaran yang id_order-nya ada di daftar itu
            $idOrder = Order::where('kode_order', 'like', '%' . $cari . '%')->pluck('id_order');
            $queryPembayaran->whereIn('id_order', $idOrder);
        }

        $belumBayar = $queryBelumBayar->get();
        $pembayaran = $queryPembayaran->get();

        return view('admin.pages.pembayaran.pembayaran', compact('belumBayar', 'pembayaran', 'cari'));
    }

    //create -> tampilin halaman periksa pembayaran (bukti transfer dari pelanggan)
    public function create($id)
    {
        Order::batalkanKadaluarsa();

        $pesanan = Order::findOrFail($id);

        if ($pesanan->status_pesanan != 'menunggu_pembayaran') {
            return redirect()->route('admin.pembayaran.table')->with('error', 'Pesanan ini tidak sedang menunggu pembayaran');
        }

        return view('admin.pages.pembayaran.create', compact('pesanan'));
    }

    //store -> setujui pembayaran, pesanan langsung masuk antrean dapur
    public function store(Order $pesanan)
    {
        // cek ulang, bisa saja statusnya baru berubah
        Order::batalkanKadaluarsa();
        $pesanan->refresh();

        if ($pesanan->status_pesanan != 'menunggu_pembayaran') {
            return redirect()->route('admin.pembayaran.table')->with('error', 'Pesanan ini tidak sedang menunggu pembayaran');
        }

        // hanya bukti yang sedang menunggu yang boleh disetujui
        if ($pesanan->status_bukti != 'menunggu') {
            return redirect()->route('admin.pembayaran.table')->with('error', 'Belum ada bukti transfer yang perlu diperiksa');
        }

        // jumlah bayar otomatis sama dengan total pesanan, metode ikut pilihan pelanggan
        Payment::create([
            'id_order'      => $pesanan->id_order,
            'verified_by'   => Auth::user()->id_user,
            'id_metode'     => $pesanan->id_metode,
            'jumlah_bayar'  => $pesanan->total_bayar,
            'tanggal_bayar' => date('Y-m-d'),
        ]);

        $pesanan->update([
            'status_pesanan' => 'terkonfirmasi',
            'status_bukti'   => 'diterima',
        ]);

        // bikin jadwal produksi supaya muncul di antrean dapur
        ProductionSchedule::create([
            'id_order'        => $pesanan->id_order,
            'status_produksi' => 'antrean_dapur',
        ]);

        return redirect()->route('admin.pembayaran.table')->with('success', 'Pembayaran ' . $pesanan->kode_order . ' disetujui, pesanan masuk antrean dapur');
    }

    //tolak -> bukti transfer salah / tidak sesuai, wajib kasih alasan
    public function tolak(Request $request, Order $pesanan)
    {
        $request->validate([
            'alasan_tolak' => 'required|string|max:255',
        ], [
            'alasan_tolak.required' => 'Alasan penolakan wajib diisi',
        ]);

        if ($pesanan->status_pesanan != 'menunggu_pembayaran' || $pesanan->status_bukti != 'menunggu') {
            return redirect()->route('admin.pembayaran.table')->with('error', 'Pesanan ini tidak ada bukti yang perlu diperiksa');
        }

        // pelanggan akan melihat alasan ini dan bisa upload bukti yang baru
        $pesanan->update([
            'status_bukti' => 'ditolak',
            'alasan_tolak' => $request->alasan_tolak,
        ]);

        return redirect()->route('admin.pembayaran.table')->with('success', 'Bukti ' . $pesanan->kode_order . ' ditolak, pelanggan bisa upload ulang');
    }

    //show -> tampilin detail pembayaran
    public function show($id)
    {
        $pembayaran = Payment::findOrFail($id);

        return view('admin.pages.pembayaran.show', compact('pembayaran'));
    }
}
