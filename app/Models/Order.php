<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Order extends Model
{
    use HasFactory;

    protected $table = 'orders';
    protected $primaryKey = 'id_order';

    // Aturan toko. Mau ganti aturan? Cukup ubah angkanya di sini
    const BATAS_BAYAR_HARI = 1;          // bayar (transfer) paling lambat H-2 sebelum acara
    const MIN_HARI_PESAN = 1;            // pesan paling lambat H-2
    const MAX_HARI_PESAN = 4;            // pesan paling awal H-4
    const MULAI_MASAK_HARI = 1;          // dapur baru boleh masak H-1
    const KAPASITAS_PORSI_HARIAN = 500;  // total porsi maksimal per tanggal acara
    const JAM_KIRIM_MULAI = '07:00';     // jam kirim paling pagi
    const JAM_KIRIM_SELESAI = '20:00';   // jam kirim paling malam

    protected $fillable = [
        'id_customer',
        'kode_order',
        'tanggal_acara',
        'jam_kirim',
        'alamat_kirim',
        'total_bayar',
        'status_pesanan',
        'bukti_transfer',
        'id_metode',
        'status_bukti',
        'alasan_tolak',
    ];

    // biar tanggal_acara bisa langsung di-format('d-m-Y') di view
    protected $casts = [
        'tanggal_acara' => 'date',
    ];

    // Function berawalan get...Attribute bisa dipanggil seperti kolom
    // contoh: $order->status_label

    // "menunggu_pembayaran" jadi "Menunggu Pembayaran"
    public function getStatusLabelAttribute()
    {
        return ucwords(str_replace('_', ' ', $this->status_pesanan));
    }

    // sama seperti status_label, tapi status pertama dibuat lebih jelas untuk pelanggan
    public function getStatusLabelPelangganAttribute()
    {
        if ($this->status_pesanan == 'menunggu_pembayaran') {
            // kalau bukti sudah dikirim, tinggal menunggu admin mengecek
            return $this->status_bukti == 'menunggu' ? 'Menunggu Verifikasi Admin' : 'Menunggu Pembayaran';
        }

        return $this->status_label;
    }

    // warna label status: pending = kuning, failed = merah, success = hijau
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

    // batas bayar = tanggal acara dikurangi 2 hari
    // copy() supaya tanggal_acara aslinya tidak ikut berubah
    public function getBatasBayarAttribute()
    {
        return $this->tanggal_acara->copy()->subDays(self::BATAS_BAYAR_HARI);
    }

    // tanggal paling cepat dapur boleh mulai masak = tanggal acara dikurangi 1 hari
    public function getMulaiMasakAttribute()
    {
        return $this->tanggal_acara->copy()->subDays(self::MULAI_MASAK_HARI);
    }

    // Dipanggil lewat Order::batalkanKadaluarsa() (static, jadi tidak perlu ambil satu pesanan dulu)
    // Membatalkan pesanan yang belum dibayar padahal sudah lewat batas bayar
    // Dipanggil setiap halaman pesanan dibuka, jadi pembatalannya otomatis
    public static function batalkanKadaluarsa()
    {
        // contoh: hari ini 28 Nov, batas = 30 Nov
        // pesanan belum bayar dengan acara sebelum 30 Nov akan dibatalkan
        $batas = date('Y-m-d', strtotime('+' . self::BATAS_BAYAR_HARI . ' days'));

        // pesanan yang buktinya sudah dikirim (menunggu dicek admin) tidak ikut dibatalkan,
        // supaya pelanggan tidak rugi hanya karena admin belum sempat memeriksa
        $kadaluarsa = self::where('status_pesanan', 'menunggu_pembayaran')
            ->where('status_bukti', '!=', 'menunggu')
            ->where('tanggal_acara', '<', $batas)
            ->get();

        foreach ($kadaluarsa as $order) {
            // foto bukti yang pernah ditolak ikut dihapus supaya storage tidak menumpuk
            if ($order->bukti_transfer) {
                Storage::disk('public')->delete($order->bukti_transfer);
            }

            $order->update([
                'status_pesanan' => 'dibatalkan',
                'bukti_transfer' => null,
                'status_bukti'   => 'belum',
            ]);
        }
    }

    // Jumlah porsi yang sudah dipesan di satu tanggal acara
    // Pesanan yang dibatalkan tidak dihitung, jadi kuotanya kembali
    public static function porsiTerpakai($tanggal)
    {
        $pesanan = self::whereDate('tanggal_acara', $tanggal)
            ->where('status_pesanan', '!=', 'dibatalkan')
            ->get();

        // jumlahkan porsi dari semua item di setiap pesanan
        $total = 0;
        foreach ($pesanan as $order) {
            $total += $order->items->sum('jumlah_porsi');
        }

        return $total;
    }

    // sisa porsi = kapasitas per hari dikurangi yang sudah dipesan (paling kecil 0)
    public static function sisaPorsi($tanggal)
    {
        return max(0, self::KAPASITAS_PORSI_HARIAN - self::porsiTerpakai($tanggal));
    }

    // Bikin kode pesanan, contoh ORD-20261127-001
    // nomor urut mulai dari 001 lagi tiap ganti hari
    // str_pad = menambah angka 0 di depan, jadi 1 menjadi 001
    public static function buatKode()
    {
        $awal = 'ORD-' . date('Ymd') . '-';

        $urut = self::where('kode_order', 'like', $awal . '%')->count() + 1;

        return $awal . str_pad($urut, 3, '0', STR_PAD_LEFT);
    }

    // Relasi antar tabel
    public function customer()
    {
        return $this->belongsTo(User::class, 'id_customer', 'id_user');
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class, 'id_order', 'id_order');
    }

    public function metode()
    {
        return $this->belongsTo(PaymentMethod::class, 'id_metode', 'id_metode');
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
