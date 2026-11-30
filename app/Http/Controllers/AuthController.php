<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    //index -> tampilin halaman login
    public function index()
    {
        return view('login');
    }

    //authenticate -> proses login
    public function authenticate(Request $request)
    {
        // validasi email dan password
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required'
        ], [
            'email.required' => 'Email wajib diisi',
            'email.email' => 'Format email tidak benar',
            'password.required' => 'Password wajib diisi'
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withInput()->withErrors($validator->errors());
        }

        if (Auth::attempt($request->only(['email', 'password']))) {
            $request->session()->regenerate();

            $pesan = 'Login berhasil. Selamat Datang, ' . Auth::user()->nama;

            // cek role, tiap role punya halaman sendiri
            if (Auth::user()->role === 'admin_kasir') {
                return redirect()->route('admin.dashboard')->with('success', $pesan);
            }

            if (Auth::user()->role === 'kepala_dapur') {
                return redirect()->route('dapur.dashboard')->with('success', $pesan);
            }

            // sisanya pelanggan
            return redirect()->route('pelanggan.beranda')->with('success', $pesan);
        }

        // email atau password salah
        return redirect()->back()->with('error', 'Email / Password yang anda masukkan salah. Silahkan coba lagi!');
    }

    //register -> tampilin halaman daftar
    public function register()
    {
        return view('register');
    }

    //registerStore -> simpan akun baru
    public function registerStore(Request $request)
    {
        $request->validate([
            'nama'          => 'required|string|max:255',
            'email'         => 'required|email|unique:users,email',
            'password'      => 'required|min:8|confirmed',
            'nomor_telepon' => 'required|numeric|digits_between:8,20',
            'jenis_kelamin' => 'required|in:L,P',
            'alamat'        => 'required|string',
        ]);

        // role langsung diisi pelanggan, jadi lewat form ini tidak bisa daftar jadi admin
        User::create([
            'nama'          => $request->nama,
            'email'         => $request->email,
            'password'      => Hash::make($request->password),
            'nomor_telepon' => $request->nomor_telepon,
            'jenis_kelamin' => $request->jenis_kelamin,
            'alamat'        => $request->alamat,
            'role'          => 'pelanggan',
        ]);

        return redirect()->route('login')->with('success', 'Akun berhasil dibuat, silakan login');
    }

    //logout -> keluar dari akun
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
