<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // metode yang dipilih pelanggan waktu upload bukti (QRIS / rekening mana)
            $table->foreignId('id_metode')->nullable()->after('bukti_transfer')
                ->constrained('payment_methods', 'id_metode')->nullOnDelete();

            // belum = belum upload, menunggu = menunggu dicek admin, ditolak = bukti salah, diterima = sudah disetujui
            $table->enum('status_bukti', ['belum', 'menunggu', 'ditolak', 'diterima'])->default('belum')->after('id_metode');

            // alasan kalau bukti ditolak, ditampilkan ke pelanggan
            $table->string('alasan_tolak')->nullable()->after('status_bukti');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropConstrainedForeignId('id_metode');
            $table->dropColumn(['status_bukti', 'alasan_tolak']);
        });
    }
};
