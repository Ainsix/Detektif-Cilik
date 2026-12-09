<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CaseController extends Controller
{
    public function showLogin()
    {
        return view('login');
    }

    public function processLogin(Request $request)
    {
        $request->validate([
            'nama_detektif' => 'required|string|max:30',
            'lencana' => 'required|string',
        ]);

        session([
            'detektif_nama' => $request->nama_detektif,
            'detektif_kelas' => $request->kelas ?? 'Kelas 4 SD',
            'detektif_lencana' => $request->lencana,
        ]);

        // Setelah login, langsung arahkan ke /misi (Peta Level)
        return redirect()->route('cases.index');
    }

    public function logout()
    {
        session()->forget(['detektif_nama', 'detektif_kelas', 'detektif_lencana']);
        return redirect()->route('login');
    }

    public function index()
    {
        // Pertahankan format collection & object yang sudah dipakai tim
        $cases = collect([
            (object) [
                'id' => 1,
                'number' => 1,
                'level' => 'mudah',
                'is_solved' => true,
                'is_locked' => false,
                'icon' => '🐾',
                'subject' => 'IPA • Ciri Hewan',
                'title' => 'Misteri Kue Cokelat Hilang',
                'description' => 'Sepiring kue cokelat di meja dapur berkurang satu potong. Ditemukan remah kue dan jejak kaki kecil menuju keranjang tidur.',
            ],
            (object) [
                'id' => 2,
                'number' => 2,
                'level' => 'sedang',
                'is_solved' => false,
                'is_locked' => false,
                'icon' => '👟',
                'subject' => 'Matematika • Ukuran cm',
                'title' => 'Sepatu Olahraga Budi Tertukar',
                'description' => 'Setelah pelajaran olahraga selesai, sepatu kiri Budi tertukar di rak kelas dengan sepatu serupa namun berukuran lebih kecil.',
            ],
            (object) [
                'id' => 3,
                'number' => 3,
                'level' => 'sedang',
                'is_solved' => false,
                'is_locked' => true,
                'icon' => '🐿️',
                'subject' => 'IPA • Ekosistem & Gigi',
                'title' => 'Jejak Kaki Misterius di Taman Sekolah',
                'description' => 'Tanah gembur di pot bunga matahari taman sekolah berantakan pagi ini, disertai kulit kacang kenari yang terbelah rapi.',
            ],
            (object) [
                'id' => 4,
                'number' => 4,
                'level' => 'sulit',
                'is_solved' => false,
                'is_locked' => true,
                'icon' => '🔐',
                'subject' => 'Logika • Sandi A=1..Z=26',
                'title' => 'Sandi Rahasia Brankas Piala',
                'description' => 'Brankas ruang kepala sekolah terkunci dengan catatan angka aneh 16-9-1-12-1 yang hanya terlihat di bawah sinar Senter UV.',
            ],
        ]);

        return view('cases.index', compact('cases'));
    }

    public function show($id)
    {
        return 'Halaman detail kasus #' . $id;
    }
}