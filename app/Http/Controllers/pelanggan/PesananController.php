<?php

namespace App\Http\Controllers\pelanggan;

use App\Http\Controllers\Controller;
use App\Models\CateringPackage;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\PaymentMethod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PesananController extends Controller
{
    //index -> tampilin daftar pesanan milik pelanggan yang sedang login
    public function index()
    {
        // batalin dulu yang telat bayar, biar status yang tampil sudah terbaru
        Order::batalkanKadaluarsa();

        $pesanan = Order::where('id_customer', Auth::user()->id_user)->latest()->get();

        return view('pelanggan.pages.pesanan.pesanan', compact('pesanan'));
    }

    //create -> tampilin form pesan untuk paket yang dipilih
    public function create($id)
    {
        // batalin dulu yang telat bayar, biar kuota yang ditampilin benar
        Order::batalkanKadaluarsa();

        $paket = CateringPackage::find($id);

        // paket tidak ada atau nonaktif tidak boleh dipesan
        if (!$paket || $paket->status_aktif != 'aktif') {
            return redirect()->route('pelanggan.menu')->with('error', 'Paket tidak tersedia');
        }

        // sisa kuota tiap tanggal yang boleh dipilih (H-4 sampai H-2)
        // hasilnya seperti ['2026-12-01' => 460, '2026-12-02' => 500]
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
        // tanggal acara yang boleh dipilih: paling cepat H-2, paling jauh H-4 dari hari ini
        // contoh: hari ini 28 November, berarti 30 November sampai 2 Desember
        $tanggalMinimal = date('Y-m-d', strtotime('+' . Order::MIN_HARI_PESAN . ' days'));
        $tanggalMaksimal = date('Y-m-d', strtotime('+' . Order::MAX_HARI_PESAN . ' days'));

        $request->validate([
            'id_paket'      => 'required|exists:catering_packages,id_paket',
            // maksimal 1000 porsi sekali pesan (angka yang sama ada di form create.blade.php)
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

        // batalin dulu yang telat bayar, biar kuotanya yang terbaru
        Order::batalkanKadaluarsa();

        $paket = CateringPackage::find($request->id_paket);

        if ($paket->status_aktif != 'aktif') {
            return redirect()->back()->withInput()->with('error', 'Paket ini sedang tidak tersedia');
        }

        if ($request->jumlah_porsi < $paket->min_porsi) {
            return redirect()->back()->withInput()->with('error', 'Minimal pesan paket ini ' . $paket->min_porsi . ' porsi');
        }

        // cek kuota di tanggal acara, kalau porsinya kebanyakan ditolak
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

        // kode pesanan dibuat otomatis dari Order::buatKode(), contoh ORD-20261127-001
        $pesanan = Order::create([
            'id_customer'    => Auth::user()->id_user,
            'kode_order'     => Order::buatKode(),
            'tanggal_acara'  => $request->tanggal_acara,
            'jam_kirim'      => $request->jam_kirim,
            'alamat_kirim'   => $request->alamat_kirim,
            'total_bayar'    => $total,
            'status_pesanan' => 'menunggu_pembayaran',
        ]);

        // harga_satuan ikut disimpan, jadi kalau harga paket berubah pesanan lama tetap aman
        OrderItem::create([
            'id_order'     => $pesanan->id_order,
            'id_paket'     => $paket->id_paket,
            'jumlah_porsi' => $request->jumlah_porsi,
            'harga_satuan' => $paket->harga_porsi,
            'subtotal'     => $total,
        ]);

        return redirect()->route('pelanggan.pesanan.show', $pesanan->id_order)
            ->with('success', 'Pesanan berhasil dibuat. Silakan transfer dan upload bukti paling lambat ' . $pesanan->batas_bayar->format('d-m-Y'));
    }

    //show -> tampilin detail satu pesanan + cara bayar
    public function show($id)
    {
        Order::batalKanKadaluarsa();

        $pesanan = Order::where('id_order', $id)->where('id_customer', Auth::user()->id_user)->firstOrFail();

        // mengambil data metode pembayaran yang aktif
        $metodes = PaymentMethod::where('status_aktif', 'aktif')->orderByDesc('jenis')->get();

        return view('pelanggan.pages.pesanan.show', compact('pesanan', 'metodes'));
    }

    //uploadBukti -> pelanggan pilih metode lalu upload foto bukti transfer
    public function uploadBukti(Request $request, Order $pesanan)
    {
        // pesanan orang lain tidak boleh diubah
        if ($pesanan->id_customer != Auth::user()->id_user) {
            abort(403);
        }

        // exists:...,status_aktif,aktif = metode harus ada dan masih aktif
        $request->validate([
            'id_metode'      => 'required|exists:payment_methods,id_metode,status_aktif,aktif',
            'bukti_transfer' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'id_metode.required'      => 'Pilih metode pembayaran dulu',
            'id_metode.exists'        => 'Metode pembayaran tidak tersedia',
            'bukti_transfer.required' => 'Pilih foto bukti transfer dulu',
            'bukti_transfer.image'    => 'File harus berupa gambar',
            'bukti_transfer.max'      => 'Ukuran foto maksimal 2 MB',
        ]);

        Order::batalkanKadaluarsa();
        $pesanan->refresh();

        // bukti cuma boleh diupload selama masih menunggu pembayaran
        if ($pesanan->status_pesanan != 'menunggu_pembayaran') {
            return redirect()->route('pelanggan.pesanan.show', $pesanan->id_order)->with('error', 'Pesanan ini tidak sedang menunggu pembayaran');
        }

        // bukti yang sedang dicek admin tidak boleh dikirim ulang
        if ($pesanan->status_bukti == 'menunggu') {
            return redirect()->route('pelanggan.pesanan.show', $pesanan->id_order)->with('error', 'Bukti kamu sedang dicek admin');
        }

        // kalau sebelumnya ditolak lalu upload ulang, file bukti yang lama dihapus
        if ($pesanan->bukti_transfer) {
            Storage::disk('public')->delete($pesanan->bukti_transfer);
        }

        $filename = Str::lower($pesanan->kode_order) . '-' . time() . '.' . $request->file('bukti_transfer')->getClientOriginalExtension();
        $path = $request->file('bukti_transfer')->storeAs('bukti', $filename, 'public');

        $pesanan->update([
            'bukti_transfer' => $path,
            'id_metode'      => $request->id_metode,
            'status_bukti'   => 'menunggu',
            'alasan_tolak'   => null,
        ]);

        return redirect()->route('pelanggan.pesanan.show', $pesanan->id_order)->with('success', 'Bukti transfer terkirim, tunggu admin mengecek ya');
    }

    //batal -> batalin pesanan, cuma boleh kalau belum bayar
    //kalau sudah bayar, batalinnya lewat admin di toko karena uangnya harus dikembalikan langsung
    public function batal(Order $pesanan)
    {
        // pesanan orang lain tidak boleh dibatalkan
        if ($pesanan->id_customer != Auth::user()->id_user) {
            abort(403);
        }

        if ($pesanan->status_pesanan != 'menunggu_pembayaran') {
            if ($pesanan->status_pesanan == 'dibatalkan') {
                $pesan = 'Pesanan ini sudah dibatalkan';
            } else {
                $pesan = 'Pesanan yang sudah dibayar hanya bisa dibatalkan lewat admin di toko';
            }

            return redirect()->route('pelanggan.pesanan.show', $pesanan->id_order)->with('error', $pesan);
        }

        // bukti sudah dikirim berarti uang kemungkinan sudah ditransfer, pengembaliannya lewat kasir di toko
        if ($pesanan->status_bukti == 'menunggu') {
            return redirect()->route('pelanggan.pesanan.show', $pesanan->id_order)
                ->with('error', 'Bukti transfer kamu sedang dicek admin, jadi pesanan tidak bisa dibatalkan sendiri. Hubungi toko kalau ingin membatalkan dan meminta uang dikembalikan');
        }

        // pesanan batal sebelum dibayar, jadi foto bukti yang sudah diupload ikut dihapus
        if ($pesanan->bukti_transfer) {
            Storage::disk('public')->delete($pesanan->bukti_transfer);
        }

        $pesanan->update([
            'status_pesanan' => 'dibatalkan',
            'bukti_transfer' => null,
            'status_bukti'   => 'belum',
        ]);

        return redirect()->route('pelanggan.pesanan.table')->with('success', 'Pesanan ' . $pesanan->kode_order . ' berhasil dibatalkan');
    }
}
