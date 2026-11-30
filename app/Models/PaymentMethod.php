<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentMethod extends Model
{
    use HasFactory;

    protected $table = 'payment_methods';
    protected $primaryKey = 'id_metode';

    protected $fillable = [
        'jenis',
        'nama_metode',
        'nomor_rekening',
        'atas_nama',
        'kode_bank',
        'gambar_qris',
        'status_aktif',
    ];

    public function payments()
    {
        return $this->hasMany(Payment::class, 'id_metode', 'id_metode');
    }
}
