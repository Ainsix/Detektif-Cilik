<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MasukController extends Controller
{
    // Menampilkan formulir
    public function form()
    {
        return view('auth.masuk');
    }

    // Menyimpan isian formulir ke session
    public function simpan(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:60',
            'telepon' => 'required|string|max:20',
            'sekolah' => 'required|string|max:80',
            'peran' => 'required|in:siswa,guru',
            'foto' => 'nullable|image|max:2048',   // maks 2 MB
        ]);

        // Foto (opsional) dipindah ke public/uploads dengan nama acak
        $foto = null;
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $namaFile = $file->hashName();
            $file->move(public_path('uploads'), $namaFile);
            $foto = 'uploads/'.$namaFile;
        }

        session(['profil' => [
            'nama' => $data['nama'],
            'foto' => $foto,
            'telepon' => $data['telepon'],
            // ID dibuat otomatis (dummy), misalnya KDC-2026-042
            'id' => 'KDC-'.date('Y').'-'.str_pad(random_int(1, 999), 3, '0', STR_PAD_LEFT),
            'sekolah' => $data['sekolah'],
            'peran' => $data['peran'],
        ]]);

        // Supaya halaman peta level (file yang Kakak kirim) ikut terisi
        session([
            'detektif_nama' => $data['nama'],
            'detektif_kelas' => $data['sekolah'],
        ]);

        return redirect('/');
    }

    // Log out: hapus data session
    public function keluar()
    {
        session()->forget(['profil', 'detektif_nama', 'detektif_kelas']);

        return redirect('/');
    }
}
