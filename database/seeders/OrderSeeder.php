<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\CateringPackage;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\ProductionSchedule;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $pelanggan = User::where('role', 'pelanggan')->first();
        $kasir = User::where('role', 'admin_kasir')->first();
        $dapur = User::where('role', 'kepala_dapur')->first();

        $nasiBox = CateringPackage::where('nama_paket', 'Paket Nasi Box Ayam')->first();
        $prasmanan = CateringPackage::where('nama_paket', 'Paket Prasmanan')->first();
        $snackBox = CateringPackage::where('nama_paket', 'Paket Snack Box')->first();

        // tanggalnya dihitung dari hari ini (strtotime('+5 days') = 5 hari lagi)
        // jadi data contoh ga langsung dibatalin otomatis gara-gara udah lewat batas bayar
        $hariIni = date('Ymd');

        $order1 = Order::create([
            'id_customer' => $pelanggan->id_user,
            'kode_order' => 'ORD-' . $hariIni . '-001',
            'tanggal_acara' => date('Y-m-d', strtotime('+5 days')),
            'jam_kirim' => '11:00',
            'alamat_kirim' => 'Jl. Contoh No. 1, Surakarta',
            'total_bayar' => 750000,
            'status_pesanan' => 'menunggu_pembayaran'
        ]);
        OrderItem::create([
            'id_order' => $order1->id_order,
            'id_paket' => $nasiBox->id_paket,
            'jumlah_porsi' => 30,
            'harga_satuan' => 25000,
            'subtotal' => 750000
        ]);

        $order2 = Order::create([
            'id_customer' => $pelanggan->id_user,
            'kode_order' => 'ORD-' . $hariIni . '-002',
            'tanggal_acara' => date('Y-m-d', strtotime('+6 days')),
            'jam_kirim' => '12:00',
            'alamat_kirim' => 'Jl. Contoh No. 2, Surakarta',
            'total_bayar' => 2700000,
            'status_pesanan' => 'menunggu_pembayaran'
        ]);
        OrderItem::create([
            'id_order' => $order2->id_order,
            'id_paket' => $prasmanan->id_paket,
            'jumlah_porsi' => 60,
            'harga_satuan' => 45000,
            'subtotal' => 2700000
        ]);

        $order3 = Order::create([
            'id_customer' => $pelanggan->id_user,
            'kode_order' => 'ORD-' . $hariIni . '-003',
            'tanggal_acara' => date('Y-m-d', strtotime('+7 days')),
            'jam_kirim' => '10:00',
            'alamat_kirim' => 'Jl. Contoh No. 3, Surakarta',
            'total_bayar' => 600000,
            'status_pesanan' => 'terkonfirmasi'
        ]);
        OrderItem::create([
            'id_order' => $order3->id_order,
            'id_paket' => $snackBox->id_paket,
            'jumlah_porsi' => 40,
            'harga_satuan' => 15000,
            'subtotal' => 600000
        ]);
        Payment::create([
            'id_order' => $order3->id_order,
            'verified_by' => $kasir->id_user,
            'jumlah_bayar' => 600000,
            'tanggal_bayar' => date('Y-m-d')
        ]);
        ProductionSchedule::create([
            'id_order' => $order3->id_order,
            'status_produksi' => 'antrean_dapur'
        ]);

        $order4 = Order::create([
            'id_customer' => $pelanggan->id_user,
            'kode_order' => 'ORD-' . $hariIni . '-004',
            // acaranya besok, jadi dapur udah boleh mulai masak (aturan mulai masak 1 hari sebelum acara)
            'tanggal_acara' => date('Y-m-d', strtotime('+1 days')),
            'jam_kirim' => '11:30',
            'alamat_kirim' => 'Jl. Contoh No. 4, Surakarta',
            'total_bayar' => 1250000,
            'status_pesanan' => 'diproses'
        ]);
        OrderItem::create([
            'id_order' => $order4->id_order,
            'id_paket' => $nasiBox->id_paket,
            'jumlah_porsi' => 50,
            'harga_satuan' => 25000,
            'subtotal' => 1250000
        ]);
        Payment::create([
            'id_order' => $order4->id_order,
            'verified_by' => $kasir->id_user,
            'jumlah_bayar' => 1250000,
            'tanggal_bayar' => date('Y-m-d')
        ]);
        ProductionSchedule::create([
            'id_order' => $order4->id_order,
            'handled_by' => $dapur->id_user,
            'status_produksi' => 'sedang_dimasak'
        ]);
    }
}
