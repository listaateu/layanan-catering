<?php

namespace App\Http\Controllers\pelanggan;

use App\Http\Controllers\Controller;
use App\Models\CateringPackage;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PesananController extends Controller
{
    //index -> tampilin daftar pesanan milik pelanggan yang lagi login
    public function index()
    {
        // batalin dulu yang telat bayar, biar statusnya yang tampil udah paling baru
        Order::batalkanKadaluarsa();

        $pesanan = Order::where('id_customer', Auth::user()->id_user)->latest()->get();

        return view('pelanggan.pages.pesanan.pesanan', compact('pesanan'));
    }

    //create -> tampilin form pesan untuk paket yang dipilih
    public function create($id)
    {
        // batalin dlu yg telat bayar, biar kuota yg ditampilin bener
        Order::batalkanKadaluarsa();

        $paket = CateringPackage::find($id);

        // paket ga ada atau nonaktif ga boleh dipesan
        if (!$paket || $paket->status_aktif != 'aktif') {
            return redirect()->route('pelanggan.menu')->with('error', 'Paket tidak tersedia');
        }

        // sisa kuota buat tiap tgl yg bisa dipilih (dari H-4 sampe H-2)
        // hasilnya kayak ['2026-12-01' => 460, '2026-12-02' => 500, ...]
        $kuota = [];
        for ($i = Order::MIN_HARI_PESAN; $i <= Order::MAX_HARI_PESAN; $i++) {
            $tanggal = date('Y-m-d', strtotime('+' . $i . ' days'));
            $kuota[$tanggal] = Order::sisaPorsi($tanggal);
        }

        return view('pelanggan.pages.pesanan.create', compact('paket', 'kuota'));
    }

    //store -> simpan pesanan baru
    public function store(Request $request)
    {
        // pelanggan cuma boleh pesan dari H-4 sampai H-2
        // strtotime('+2 days') = tanggal 2 hari dari sekarang
        // contoh: hari ini 28 November, berarti tanggal acara paling cepet 30 November (H-2) dan paling jauh 2 Desember (H-4)
        // pesan error di bawah dibikin sendiri biar pelanggan tau tanggal berapa aja yang boleh dipilih
        $tanggalMinimal = date('Y-m-d', strtotime('+' . Order::MIN_HARI_PESAN . ' days'));
        $tanggalMaksimal = date('Y-m-d', strtotime('+' . Order::MAX_HARI_PESAN . ' days'));

        $request->validate([
            'id_paket'      => 'required|exists:catering_packages,id_paket',
            // max:1000 = paling banyak 1000 porsi sekali pesan, kalo mau ganti angka ganti di sini sama di input form (create.blade.php)
            'jumlah_porsi'  => 'required|integer|min:1|max:1000',
            'tanggal_acara' => 'required|date|after_or_equal:' . $tanggalMinimal . '|before_or_equal:' . $tanggalMaksimal,
            'jam_kirim'     => 'required|date_format:H:i|after_or_equal:' . Order::JAM_KIRIM_MULAI . '|before_or_equal:' . Order::JAM_KIRIM_SELESAI,
            'alamat_kirim'  => 'required|string',
        ], [
            'jumlah_porsi.max' => 'Maksimal pesan 1000 porsi sekali pesan. Kalau butuh lebih banyak, hubungi toko ya',
            'jam_kirim.date_format' => 'Format jam kirim tidak benar',
            'jam_kirim.after_or_equal' => 'Jam kirim paling cepat ' . Order::JAM_KIRIM_MULAI,
            'jam_kirim.before_or_equal' => 'Jam kirim paling lambat ' . Order::JAM_KIRIM_SELESAI,
            'tanggal_acara.after_or_equal' => 'Pesan paling lambat ' . Order::MIN_HARI_PESAN . ' hari sebelum acara, jadi tanggal acara paling cepat ' . date('d-m-Y', strtotime($tanggalMinimal)),
            'tanggal_acara.before_or_equal' => 'Pesan paling awal ' . Order::MAX_HARI_PESAN . ' hari sebelum acara, jadi tanggal acara paling jauh ' . date('d-m-Y', strtotime($tanggalMaksimal)),
        ]);

        // batalin dlu yg telat bayar, biar kuotanya yg paling baru
        Order::batalkanKadaluarsa();

        $paket = CateringPackage::find($request->id_paket);

        if ($paket->status_aktif != 'aktif') {
            return redirect()->back()->withInput()->with('error', 'Paket ini sedang tidak tersedia');
        }

        if ($request->jumlah_porsi < $paket->min_porsi) {
            return redirect()->back()->withInput()->with('error', 'Minimal pesan paket ini ' . $paket->min_porsi . ' porsi');
        }

        // cek kuota tgl acara, klo porsinya kebanyakan ya ditolak
        // sisa 0 berarti tgl itu udh penuh bgt, klo cm kurang berarti kasih tau sisanya berapa
        $sisa = Order::sisaPorsi($request->tanggal_acara);

        if ($request->jumlah_porsi > $sisa) {
            $tgl = date('d-m-Y', strtotime($request->tanggal_acara));

            if ($sisa == 0) {
                $pesan = 'Tanggal ' . $tgl . ' sudah penuh, silakan pilih tanggal lain';
            } else {
                $pesan = 'Tanggal ' . $tgl . ' tinggal sisa ' . $sisa . ' porsi, kurangi jumlah porsi atau pilih tanggal lain';
            }

            return redirect()->back()->withInput()->with('error', $pesan);
        }

        // total = harga per porsi x jumlah porsi
        $total = $paket->harga_porsi * $request->jumlah_porsi;

        // kode pesanan dibikin otomatis dari function buatKode di model Order, contoh ORD-20261127-001
        $pesanan = Order::create([
            'id_customer'    => Auth::user()->id_user,
            'kode_order'     => Order::buatKode(),
            'tanggal_acara'  => $request->tanggal_acara,
            'jam_kirim'      => $request->jam_kirim,
            'alamat_kirim'   => $request->alamat_kirim,
            'total_bayar'    => $total,
            'status_pesanan' => 'menunggu_pembayaran',
        ]);

        // harga_satuan ikut disimpan, biar kalau harga paket berubah pesanan lama tetap aman
        OrderItem::create([
            'id_order'     => $pesanan->id_order,
            'id_paket'     => $paket->id_paket,
            'jumlah_porsi' => $request->jumlah_porsi,
            'harga_satuan' => $paket->harga_porsi,
            'subtotal'     => $total,
        ]);

        return redirect()->route('pelanggan.pesanan.show', $pesanan->id_order)
            ->with('success', 'Pesanan berhasil dibuat. Datang ke toko dan bayar tunai paling lambat ' . $pesanan->batas_bayar->format('d-m-Y') . ', sebutkan kode ' . $pesanan->kode_order);
    }

    //show -> tampilin detail satu pesanan
    public function show($id)
    {
        Order::batalkanKadaluarsa();

        // harus pesanan milik sendiri
        $pesanan = Order::where('id_order', $id)->where('id_customer', Auth::user()->id_user)->first();

        if (!$pesanan) {
            abort(404);
        }

        return view('pelanggan.pages.pesanan.show', compact('pesanan'));
    }

    //batal -> batalin pesanan, cuma boleh kalo belum bayar
    //kalo udah bayar tunai, batalinnya lewat admin di toko, soalnya uangnya harus dibalikin langsung
    public function batal(Order $pesanan)
    {
        // pesanan orang lain ga boleh dibatalin
        if ($pesanan->id_customer != Auth::user()->id_user) {
            abort(403);
        }

        if ($pesanan->status_pesanan != 'menunggu_pembayaran') {
            $pesan = $pesanan->status_pesanan == 'dibatalkan'
                ? 'Pesanan ini sudah dibatalkan'
                : 'Pesanan yang sudah dibayar hanya bisa dibatalkan lewat admin di toko';

            return redirect()->route('pelanggan.pesanan.show', $pesanan->id_order)->with('error', $pesan);
        }

        $pesanan->update([
            'status_pesanan' => 'dibatalkan',
        ]);

        return redirect()->route('pelanggan.pesanan.table')->with('success', 'Pesanan ' . $pesanan->kode_order . ' berhasil dibatalkan');
    }
}
