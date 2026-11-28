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

    // batas pesan = pesan paling lambat 3 hari sebelum acara
    // sengaja lebih awal 1 hari dari batas bayar, biar yang pesan di hari terakhir masih sempet dateng ke toko
    // contoh: acara tanggal 10, berarti paling lambat pesan tanggal 7, terus masih ada sisa waktu sampe tanggal 8 buat bayar
    // contoh lain: hari ini 28 November, berarti tanggal acara paling cepet yang bisa dipilih 1 Desember
    const MIN_HARI_PESAN = 3;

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
