<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $table = 'orders';
    protected $primaryKey = 'id_order';

    // ini aturan waktunya, kalo mau ganti angka tinggal ganti di sini aja
    // batas bayar = pelanggan harus udah bayar ke toko paling lambat 2 hari sebelum acara
    // kalo lewat dari itu pesanannya otomatis dibatalin
    // contoh: acara tanggal 10, berarti paling lambat bayar tanggal 8
    const BATAS_BAYAR_HARI = 2;

    // pesan paling lambat H-2, artinya tanggal acara minimal 2 hari dari hari ini
    // contoh: acara tanggal 10, berarti paling lambat pesan tanggal 8
    // angkanya sama kayak batas bayar, jadi habis pesan pelanggan harus langsung dateng ke toko buat bayar
    // contoh lain: hari ini 28 November, berarti tanggal acara paling cepet yang bisa dipilih 30 November
    const MIN_HARI_PESAN = 2;

    // pesan paling awal H-4, artinya tanggal acara maksimal 4 hari dari hari ini
    // contoh: acara tanggal 10, berarti baru bisa pesan mulai tanggal 6
    // contoh lain: hari ini 28 November, berarti tanggal acara paling jauh yang bisa dipilih 2 Desember
    // jadi pelanggan bisa pesan dari H-4 sampai H-2 aja
    const MAX_HARI_PESAN = 4;

    // batas porsi per hari, ini total semua pesenan di tgl acara yg sama
    // soalnya dapur ga mungkin masak sebanyak2nya dlm 1 hari, jd klo udh penuh org lain ga bisa pesen di tgl itu
    // contoh: tgl 1 Desember udh kepesen 480 porsi, berarti sisa 20 porsi lagi
    // klo mau ganti angkanya tinggal ganti di sini aja
    const KAPASITAS_PORSI_HARIAN = 500;

    // jam kirim cuma boleh di jam buka toko, jd gk bisa minta anter jam 12 malem
    // formatnya jam:menit, klo mau ganti tinggal ganti di sini
    const JAM_KIRIM_MULAI = '07:00';
    const JAM_KIRIM_SELESAI = '20:00';

    // mulai masak = dapur baru boleh mulai masak 1 hari sebelum acara
    // jadi pesanan yang acaranya masih lama ga bisa langsung dimasak
    // contoh: acara tanggal 10, berarti dapur baru boleh mulai masak tanggal 9
    const MULAI_MASAK_HARI = 1;

    protected $fillable = [
        'id_customer',
        'kode_order',
        'tanggal_acara',
        'jam_kirim',
        'alamat_kirim',
        'total_bayar',
        'status_pesanan',
    ];

    protected $casts = [
        'tanggal_acara' => 'date',
    ];

    // ini accessor (function yang namanya get...Attribute), jadi di view bisa langsung tulis $order->status_label
    // isinya ngerapiin tulisan status, contoh "menunggu_pembayaran" jadi "Menunggu Pembayaran"
    // str_replace = ganti garis bawah (_) jadi spasi
    // ucwords = huruf depan tiap kata dibikin gede
    // dipake di halaman admin
    public function getStatusLabelAttribute()
    {
        return ucwords(str_replace('_', ' ', $this->status_pesanan));
    }

    // sama kayak status_label, tapi khusus buat halaman pelanggan
    // bedanya cuma di status pertama, biar pelanggan tau dia harus dateng ke toko
    public function getStatusLabelPelangganAttribute()
    {
        if ($this->status_pesanan == 'menunggu_pembayaran') {
            return 'Menunggu Konfirmasi di Toko';
        }

        return $this->status_label;
    }

    // di view tulis $order->batas_bayar
    // hasilnya tanggal terakhir pelanggan boleh bayar ke toko = tanggal acara dikurang 2 hari
    // contoh: tanggal acara 10 Desember, batas bayarnya 8 Desember
    // copy() dipake biar tanggal acara yang aslinya ga ikut berubah
    public function getBatasBayarAttribute()
    {
        return $this->tanggal_acara->copy()->subDays(self::BATAS_BAYAR_HARI);
    }

    // di view / controller tulis $order->mulai_masak
    // hasilnya tanggal paling cepet dapur boleh mulai masak = tanggal acara dikurang 1 hari
    // contoh: tanggal acara 10 Desember, mulai masaknya 9 Desember
    public function getMulaiMasakAttribute()
    {
        return $this->tanggal_acara->copy()->subDays(self::MULAI_MASAK_HARI);
    }

    // cara makenya Order::batalkanKadaluarsa(), ga perlu ambil satu pesanan dulu (makanya ada kata static)
    // tugasnya ngebatalin semua pesanan yang belum dibayar padahal udah lewat batas bayar
    // dipanggil tiap admin / pelanggan buka halaman pesanan, jadi batalnya otomatis tanpa perlu jadwal khusus
    // aman, soalnya pesanan ini belum bayar. jadi ga ada uang yang harus dibalikin dan belum masuk antrean dapur
    public static function batalkanKadaluarsa()
    {
        // lewat batas bayar = tanggal acaranya kurang dari (hari ini + 2 hari)
        // strtotime('+2 days') = tanggal 2 hari dari sekarang
        // contoh: hari ini 28 November, berarti $batas = 30 November
        // pesanan belum bayar yang acaranya sebelum 30 November (28 atau 29) dibatalin, yang acaranya 30 November masih aman
        $batas = date('Y-m-d', strtotime('+' . self::BATAS_BAYAR_HARI . ' days'));

        self::where('status_pesanan', 'menunggu_pembayaran')
            ->where('tanggal_acara', '<', $batas)
            ->update(['status_pesanan' => 'dibatalkan']);
    }

    // cara makenya Order::porsiTerpakai('2026-12-01'), hasilnya jumlah porsi yg udh kepesen di tgl itu
    // pesenan yg dibatalin ga diitung, jd kuotanya balik lagi
    // pesenan yg blm dibayar tetep diitung, soalnya kan udh "ngebooking" tempat dulu
    // whereHas = cari item yg pesenannya (tabel orders) tgl acaranya sama kayak yg dicari
    // whereDate = bandingin tanggalnya aja, jamnya ga ikut
    // sum('jumlah_porsi') = jumlahin semua angka di kolom jumlah_porsi
    public static function porsiTerpakai($tanggal)
    {
        return OrderItem::whereHas('order', function ($q) use ($tanggal) {
            $q->whereDate('tanggal_acara', $tanggal)->where('status_pesanan', '!=', 'dibatalkan');
        })->sum('jumlah_porsi');
    }

    // sisa porsi di suatu tgl = batas per hari dikurang yg udh kepesen
    // max(0, ...) biar hasilnya ga pernah minus, paling kecil 0
    public static function sisaPorsi($tanggal)
    {
        return max(0, self::KAPASITAS_PORSI_HARIAN - self::porsiTerpakai($tanggal));
    }

    // bikin kode pesanan, contoh ORD-20261127-001
    // nomor urutnya mulai dari 001 lagi tiap ganti hari
    // caranya: itung dulu ada berapa pesanan hari ini, terus ditambah 1
    // str_pad itu buat nambahin angka 0 di depan, jadi 1 berubah jadi 001
    public static function buatKode()
    {
        $awal = 'ORD-' . date('Ymd') . '-';

        $urut = self::where('kode_order', 'like', $awal . '%')->count() + 1;

        return $awal . str_pad($urut, 3, '0', STR_PAD_LEFT);
    }

    // yang ini dipanggil pakai $order->status_badge
    // fungsinya nentuin warna label status: kuning (pending), merah (failed), hijau (success)
    public function getStatusBadgeAttribute()
    {
        if ($this->status_pesanan == 'menunggu_pembayaran') {
            return 'pending';
        }

        if ($this->status_pesanan == 'dibatalkan') {
            return 'failed';
        }

        return 'success';
    }

    public function customer()
    {
        return $this->belongsTo(User::class, 'id_customer', 'id_user');
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class, 'id_order', 'id_order');
    }

    public function payment()
    {
        return $this->hasOne(Payment::class, 'id_order', 'id_order');
    }

    public function productionSchedule()
    {
        return $this->hasOne(ProductionSchedule::class, 'id_order', 'id_order');
    }
}
