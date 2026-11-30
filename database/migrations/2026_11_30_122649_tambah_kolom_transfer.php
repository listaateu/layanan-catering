<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // nullable supaya data user lama tidak error
        Schema::table('users', function (Blueprint $table) {
            $table->enum('jenis_kelamin', ['L', 'P'])->nullable()->after('nomor_telepon');
        });

        // nama file bukti transfer yang diupload pelanggan
        Schema::table('orders', function (Blueprint $table) {
            $table->string('bukti_transfer')->nullable()->after('status_pesanan');
        });

        // pembayaran ini masuk lewat rekening / QRIS yang mana
        Schema::table('payments', function (Blueprint $table) {
            $table->foreignId('id_metode')->nullable()->after('verified_by')
                ->constrained('payment_methods', 'id_metode')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropConstrainedForeignId('id_metode');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('bukti_transfer');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('jenis_kelamin');
        });
    }
};
