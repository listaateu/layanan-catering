<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CekPelanggan
{
    public function handle(Request $request, Closure $next): Response
    {
        // belum login, suruh login dulu
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silahkan login terlebih dahulu');
        }

        // sudah login tapi bukan pelanggan
        if (Auth::user()->role !== 'pelanggan') {
            abort(403, 'Anda tidak memiliki akses ke halaman ini!');
        }

        return $next($request);
    }
}
