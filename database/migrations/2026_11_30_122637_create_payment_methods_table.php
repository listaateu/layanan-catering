<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_methods', function (Blueprint $table) {
            $table->id('id_metode');
            $table->enum('jenis', ['bank', 'qris']);
            $table->string('nama_metode');                      // contoh: BCA, BNI, atau QRIS
            $table->string('nomor_rekening', 30)->nullable();   // kosong kalau QRIS
            $table->string('atas_nama');
            $table->string('kode_bank', 10)->nullable();        // contoh: 014, kosong kalau QRIS
            $table->string('gambar_qris')->nullable();          // kosong kalau rekening bank
            $table->enum('status_aktif', ['aktif', 'nonaktif'])->default('aktif');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_methods');
    }
};
