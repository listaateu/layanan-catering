<?php

namespace Database\Seeders;

use App\Models\PaymentMethod;
use Illuminate\Database\Seeder;

class PaymentMethodSeeder extends Seeder
{
    public function run(): void
    {
        // data contoh saja, nomor aslinya diisi lewat halaman admin
        PaymentMethod::create([
            'jenis' => 'bank', 'nama_metode' => 'BCA', 'nomor_rekening' => '1234567890',
            'atas_nama' => 'Foody Catering', 'kode_bank' => '014',
        ]);

        PaymentMethod::create([
            'jenis' => 'bank', 'nama_metode' => 'BNI', 'nomor_rekening' => '0987654321',
            'atas_nama' => 'Foody Catering', 'kode_bank' => '009',
        ]);
    }
}
