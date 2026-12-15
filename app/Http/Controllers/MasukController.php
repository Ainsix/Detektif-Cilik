<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MasukController extends Controller
{
    // Menampilkan formulir (terisi otomatis kalau kartu sudah ada)
    public function form()
    {
        return view('auth.masuk', [
            'kartu' => Auth::check() ? Auth::user()->card : null,
        ]);
    }

    // Menyimpan kartu
    public function simpan(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:60',
            'foto' => 'nullable|image|max:2048',   // maks 2 MB
        ]);

        $kartuLama = Auth::check() ? Auth::user()->card : null;

        // Foto lama dipertahankan kalau tidak ada foto baru
        $foto = $kartuLama->foto ?? session('profil.foto');

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $namaFile = $file->hashName();
            $file->move(public_path('uploads'), $namaFile);

            // Hapus foto lama supaya folder tidak menumpuk
            if ($foto && file_exists(public_path($foto))) {
                @unlink(public_path($foto));
            }

            $foto = 'uploads/'.$namaFile;
        }

        if (Auth::check()) {
            // Pemain yang login Google: kartu disimpan di database
            $kartu = Auth::user()->card()->updateOrCreate([], [
                'nama' => $data['nama'],
                'foto' => $foto,
            ]);
            $kartu->toSession();
        } else {
            // Tanpa login Google: hanya tersimpan di session
            session([
                'profil' => [
                    'nama' => $data['nama'],
                    'foto' => $foto,
                    'id' => 'KDC-'.date('Y').'-'.str_pad(random_int(1, 999), 3, '0', STR_PAD_LEFT),
                ],
                'detektif_nama' => $data['nama'],
            ]);
        }

        return redirect('/');
    }

    // Menampilkan kartu detektif
    public function kartu()
    {
        $kartu = Auth::check() ? Auth::user()->card : null;

        if ($kartu) {
            $nama = $kartu->nama;
            $foto = $kartu->foto;
            $id   = 'KDC-'.date('Y').'-'.str_pad($kartu->id, 3, '0', STR_PAD_LEFT);
        } elseif (session()->has('profil')) {
            $nama = session('profil.nama');
            $foto = session('profil.foto');
            $id   = session('profil.id', '-');
        } else {
            return redirect()->route('masuk.form');
        }

        $fotoUrl = $foto ? asset($foto) : null;

        return view('kartu.show', compact('nama', 'fotoUrl', 'id'));
    }

    // Log out: kartu tetap aman di database
    public function keluar(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}