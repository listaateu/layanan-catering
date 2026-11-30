<?php

namespace App\Http\Controllers\dapur;

use App\Http\Controllers\Controller;
use App\Models\ProductionSchedule;

class DashboardController extends Controller
{
    //index -> tampilin dashboard kepala dapur
    public function index()
    {
        $antrean = ProductionSchedule::where('status_produksi', 'antrean_dapur')->count();
        $dimasak = ProductionSchedule::where('status_produksi', 'sedang_dimasak')->count();
        $siapKirim = ProductionSchedule::where('status_produksi', 'siap_kirim')->count();
        $terkirim = ProductionSchedule::where('status_produksi', 'terkirim')->count();

        // 5 pesanan yang belum terkirim, diurutkan dari tanggal acara terdekat
        // tanggal acara ada di tabel orders, makanya lewat $item->order
        $kerjaan = ProductionSchedule::where('status_produksi', '!=', 'terkirim')
            ->get()
            ->sortBy(function ($item) {
                return $item->order->tanggal_acara;
            })
            ->take(5);

        return view('dapur.pages.dashboard', compact('antrean', 'dimasak', 'siapKirim', 'terkirim', 'kerjaan'));
    }
}
