<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureDetektif
{
    public function handle(Request $request, Closure $next): Response
    {
        // Jika session detektif sudah tersedia,
        // izinkan pengguna membuka halaman game.
        if (session()->has('detektif_nama')) {
            return $next($request);
        }

        // Jika belum memiliki session dan sudah login Google,
        // arahkan untuk membuat kartu detektif.
        if (Auth::check()) {
            return redirect()->route('masuk.form');
        }

        // Jika belum login, arahkan ke halaman login.
        return redirect()->route('login');
    }
}
