<?php

namespace App\Http\Controllers;

use App\Support\Progres;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MisiController extends Controller
{
    private function kasus(string $no): array
    {
        $kasus = config('kasus')[$no] ?? null;
        abort_if(! $kasus, 404);

        return $kasus;
    }

    // Pengecekan "sudah masuk atau belum" tidak ditulis di sini lagi,
    // karena sudah ditangani middleware EnsureDetektif di routes/web.php
    public function show(string $no)
    {
        $kasus = $this->kasus($no);
        $solved = in_array($no, Progres::daftar());   // status KHUSUS pemain ini

        return view('cases.show', compact('kasus', 'solved'));
    }

    public function tebak(Request $request, string $no)
    {
        $kasus = $this->kasus($no);

        $request->validate([
            'pelaku' => ['required', Rule::in($kasus['tersangka'])],
        ]);

        if ($request->pelaku === $kasus['pelaku']) {
            Progres::catat($no);   // benar: simpan ke database (atau session untuk tamu)

            return redirect()->route('misi.show', $no)->with('hasil', 'benar');
        }

        return redirect()->route('misi.show', $no)->with('hasil', 'salah');
    }
}
