<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\PaymentMethod;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class MetodeBayarController extends Controller
{
    //index -> tampilin daftar rekening & QRIS
    public function index()
    {
        $metode = PaymentMethod::orderBy('jenis')->latest()->get();

        return view('admin.pages.metode.metode', compact('metode'));
    }

    //create -> tampilin form tambah rekening / QRIS
    public function create()
    {
        return view('admin.pages.metode.create');
    }

    //store -> simpan rekening / QRIS baru
    public function store(Request $request)
    {
        // required_if = wajib diisi kalau jenis-nya sesuai
        // rekening wajib kalau jenis bank, gambar wajib kalau jenis qris
        $request->validate([
            'jenis'          => 'required|in:bank,qris',
            'nama_metode'    => 'required|string|max:255',
            'nomor_rekening' => 'required_if:jenis,bank|nullable|numeric|digits_between:5,30',
            'atas_nama'      => 'required|string|max:255',
            'kode_bank'      => 'nullable|string|max:10',
            'gambar_qris'    => 'required_if:jenis,qris|nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status_aktif'   => 'required|in:aktif,nonaktif',
        ]);

        $gambar = null;

        if ($request->jenis == 'qris' && $request->hasFile('gambar_qris')) {
            $filename = 'qris-' . Str::slug($request->nama_metode, '-') . '-' . time() . '.' . $request->file('gambar_qris')->getClientOriginalExtension();
            $gambar = $request->file('gambar_qris')->storeAs('qris', $filename, 'public');
        }

        // kalau jenisnya qris, kolom rekening & kode bank dikosongin
        $bank = $request->jenis == 'bank';

        PaymentMethod::create([
            'jenis'          => $request->jenis,
            'nama_metode'    => $request->nama_metode,
            'nomor_rekening' => $bank ? $request->nomor_rekening : null,
            'atas_nama'      => $request->atas_nama,
            'kode_bank'      => $bank ? $request->kode_bank : null,
            'gambar_qris'    => $gambar,
            'status_aktif'   => $request->status_aktif,
        ]);

        return redirect()->route('admin.metode.table')->with('success', 'Metode pembayaran berhasil ditambahkan');
    }

    //edit -> tampilin form ubah
    public function edit($id)
    {
        $metode = PaymentMethod::findOrFail($id);

        return view('admin.pages.metode.update', compact('metode'));
    }

    //update -> simpan perubahan
    public function update(Request $request, PaymentMethod $metode)
    {
        $request->validate([
            'jenis'          => 'required|in:bank,qris',
            'nama_metode'    => 'required|string|max:255',
            'nomor_rekening' => 'required_if:jenis,bank|nullable|numeric|digits_between:5,30',
            'atas_nama'      => 'required|string|max:255',
            'kode_bank'      => 'nullable|string|max:10',
            'gambar_qris'    => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status_aktif'   => 'required|in:aktif,nonaktif',
        ]);

        $bank = $request->jenis == 'bank';

        // kalau tidak upload gambar baru, pakai gambar lama (rekening bank tidak punya gambar)
        $gambar = $bank ? null : $metode->gambar_qris;

        if (!$bank && $request->hasFile('gambar_qris')) {
            $filename = 'qris-' . Str::slug($request->nama_metode, '-') . '-' . time() . '.' . $request->file('gambar_qris')->getClientOriginalExtension();
            $gambar = $request->file('gambar_qris')->storeAs('qris', $filename, 'public');
        }

        // di form edit gambar boleh kosong, tapi QRIS tanpa gambar tidak ada gunanya
        if (!$bank && !$gambar) {
            return redirect()->back()->withInput()->with('error', 'Gambar QRIS wajib diupload');
        }

        $metode->update([
            'jenis'          => $request->jenis,
            'nama_metode'    => $request->nama_metode,
            'nomor_rekening' => $bank ? $request->nomor_rekening : null,
            'atas_nama'      => $request->atas_nama,
            'kode_bank'      => $bank ? $request->kode_bank : null,
            'gambar_qris'    => $gambar,
            'status_aktif'   => $request->status_aktif,
        ]);

        return redirect()->route('admin.metode.table')->with('success', 'Metode pembayaran berhasil diubah');
    }

    //destroy -> hapus
    public function destroy(PaymentMethod $metode)
    {
        // yang sudah pernah dipakai pembayaran tidak boleh dihapus, cukup dinonaktifkan
        if ($metode->payments->count() > 0) {
            return redirect()->route('admin.metode.table')->with('error', 'Tidak bisa dihapus karena sudah dipakai pembayaran. Nonaktifkan saja');
        }

        $metode->delete();

        return redirect()->route('admin.metode.table')->with('success', 'Metode pembayaran berhasil dihapus');
    }
}
