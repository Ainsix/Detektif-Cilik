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
        $levels = [
            2 => $this->levelSandal(),
        ];

        abort_unless(isset($levels[$id]), 404);

        return view('cases.play', ['level' => $levels[$id]]);
    }

    private function levelSandal(): array
    {
        return [
            'title' => 'Sendal Hilang di Lab 25, Cari dan Kembalikan ke Pemiliknya',
            'intro' => 'Ada sendal yang tertinggal di Lab 25 dan pemiliknya tidak diketahui. '
                    . 'Seret benda dari tas bukti ke area di lab untuk menyelidiki, '
                    . 'lalu kembalikan sendalnya ke pemilik yang benar. '
                    . 'Hati-hati, tebakan asal akan ditertawakan 😏',

            'zones' => [
                ['id' => 'kolong',     'icon' => '🪑', 'label' => 'Kolong Meja'],
                ['id' => 'rak',        'icon' => '👟', 'label' => 'Rak Sepatu'],
                ['id' => 'cctv',       'icon' => '📺', 'label' => 'Layar CCTV'],
                ['id' => 'meja_awi',   'icon' => '🧑‍🔬', 'label' => 'Meja Awi'],
                ['id' => 'meja_zikri', 'icon' => '🧑‍🔬', 'label' => 'Meja Zikri'],
                ['id' => 'meja_budi',  'icon' => '🧑‍🔬', 'label' => 'Meja Budi'],
            ],

            'items' => [
                ['id' => 'kaca',   'icon' => '🔍', 'label' => 'Kaca Pembesar'],
                ['id' => 'senter', 'icon' => '🔦', 'label' => 'Senter UV'],
                ['id' => 'piket',  'icon' => '📋', 'label' => 'Buku Piket'],
                ['id' => 'tisu',   'icon' => '🧻', 'label' => 'Tisu'],
                ['id' => 'sandal', 'icon' => '🩴', 'label' => 'Sendal', 'hidden' => true],
            ],

            'rules' => [
                [
                    'item'  => 'kaca',
                    'zone'  => 'kolong',
                    'say'   => 'Ketemu! Sendal jepit di kolong meja. Ukurannya 42 dan ada bekas cat biru di solnya.',
                    'spawn' => 'sandal',
                    'clue'  => [
                        'id'   => 'c1',
                        'text' => 'Sendalnya ukuran 42 dan ada bekas cat biru di sol.',
                    ],
                ],
                [
                    'item' => 'senter',
                    'zone' => 'rak',
                    'say'  => 'Tulisan UV muncul di rak: daftar ukuran sepatu. Awi 39, Zikri 40, Budi 42.',
                    'clue' => [
                        'id'   => 'c2',
                        'text' => 'Ukuran sepatu: Awi 39, Zikri 40, Budi 42.',
                    ],
                ],
                [
                    'item' => 'piket',
                    'zone' => 'cctv',
                    'say'  => 'Buku piket dan CCTV cocok: hari ini hanya Budi yang praktik mengecat di Lab 25.',
                    'clue' => [
                        'id'   => 'c3',
                        'text' => 'Hanya Budi yang praktik mengecat di Lab 25 hari ini.',
                    ],
                ],
                [
                    'item'     => 'sandal',
                    'zone'     => 'meja_awi',
                    'requires' => ['c2', 'c3'],
                    'need'     => 'Mengembalikan tanpa memeriksa itu ceroboh, Detektif 😏',
                    'say'      => 'Awi mencoba sendalnya: kebesaran. Ukuran Awi 39, bukan 42.',
                ],
                [
                    'item'     => 'sandal',
                    'zone'     => 'meja_zikri',
                    'requires' => ['c2', 'c3'],
                    'need'     => 'Kamu cuma menebak pemiliknya, ya? 😏',
                    'say'      => 'Zikri bilang itu bukan miliknya. Ukurannya 40 dan ia tidak pernah kena cat.',
                ],
                [
                    'item'     => 'sandal',
                    'zone'     => 'meja_budi',
                    'requires' => ['c1', 'c2', 'c3'],
                    'need'     => 'Kembalikan ke pemilik tanpa bukti? Kumpulkan dulu petunjuknya 😏',
                    'win'      => true,
                ],
            ],

            'fallback' => [
                'Serius, itu idemu? 😏',
                'Tidak terjadi apa-apa. Selamat, kamu membuang waktu 😏',
                'Hmm, menarik. Salah total, tapi menarik 😏',
                'Detektif macam apa yang melakukan itu? 😏',
                'Coba pikir lagi, benda ini cocoknya dipakai di mana?',
            ],

            'hints' => [
                'Sendalnya belum ketemu. Coba periksa tempat yang jarang dilirik.',
                'Ukuran sendal bisa dicocokkan dengan daftar ukuran sepatu milik tersangka.',
                'Ada lebih dari satu orang yang mungkin cocok ukurannya. Cari bukti yang membedakan.',
            ],

            'win' => [
                'title'  => 'Kasus Terpecahkan!',
                'text'   => 'Sendal itu milik Budi. Ukurannya 42, ada bekas cat biru, dan hanya dia yang mengecat di Lab 25 hari itu.',
                'lesson' => 'Satu petunjuk saja belum cukup untuk menyimpulkan. '
                        . 'Cocokkan beberapa bukti sekaligus, lalu pastikan hanya satu kandidat yang memenuhi semuanya.',
            ],
        ];
    }
}