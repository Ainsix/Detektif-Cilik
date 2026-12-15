<?php

// Level 2 - Hilangnya Sepatu (dipindah dari CaseController::misiDua)
return [
    'meta' => [
        'number' => 2,
        'level' => 'sedang',
        'icon' => '👟',
        'subject' => 'Matematika • Ukuran cm',
        'title' => 'Sepatu Olahraga Rama Tertukar',
        'description' => 'Setelah pelajaran olahraga selesai, sepatu kiri Rama tertukar di rak kelas dengan sepatu serupa namun berukuran lebih kecil.',
        'after' => null,
    ],

    'id' => 2,
    'bg_image' => 'images/kelas.jpg',
    'banner_top' => 'SELIDIKI',
    'banner_bottom' => 'MISI 02',
    'title' => 'Hilangnya Sepatu',
    'intro' => 'Sepatu ukuran besar tertinggal di kelas dan pemiliknya belum diketahui. '
                       .'Seret alat bantuan dari Tas Bukti ke titik di dalam kelas untuk menyelidiki, '
                       .'lalu kembalikan sepatunya ke pemilik yang benar!',
    'suspect_heading' => 'Siapa Pemilik Sepatu Ini?',
    'suspect_intro' => 'Cocokkan seluruh bukti di Buku Catatan Bukti sebelah kanan dengan profil masing-masing tersangka, lalu tentukan pemiliknya.',

    'props' => [
        ['image' => 'images/alatlukis.jpg',    'alt' => 'Alat Lukis Zikri',  'left' => 45.5, 'top' => 71.5, 'width' => 10.5],
        ['image' => 'images/buku.jpg',         'alt' => 'Buku Rama',         'left' => 80.5, 'top' => 63.5, 'width' => 20.5],
        ['image' => 'images/botol ramuan.jpg', 'alt' => 'Botol Eksperimen',  'left' => 56.5, 'top' => 55.5, 'width' => 5.7],
        ['image' => 'images/sepatu.jpg',       'alt' => 'Sepatu Tertinggal', 'left' => 30.5, 'top' => 62,   'width' => 7.5, 'id' => 'prop-sepatu'],
    ],

    'zones' => [
        ['id' => 'cctv',      'icon' => '📋', 'label' => 'Papan Mading'],
        ['id' => 'rak',       'icon' => '🗄️', 'label' => 'Lemari Kelas'],
        ['id' => 'meja_guru', 'icon' => '🧪', 'label' => 'Meja Guru'],
        ['id' => 'meja_awi',  'icon' => '🎒', 'label' => 'Meja Awi'],
        ['id' => 'kolong',    'icon' => '🎨', 'label' => 'Meja Zikri'],
        ['id' => 'meja_budi', 'icon' => '📚', 'label' => 'Meja Rama'],
    ],

    'items' => [
        ['id' => 'kaca',   'image' => 'images/kacapemebsar.jpg', 'icon' => '🔍', 'label' => 'Kaca Pembesar'],
        ['id' => 'senter', 'image' => 'images/senter.jpg',       'icon' => '🔦', 'label' => 'Senter UV'],
        ['id' => 'piket',  'image' => 'images/bukupiket.jpg',    'icon' => '📋', 'label' => 'Buku Piket'],
        ['id' => 'tisu',   'image' => 'images/tisu.jpg',         'icon' => '🧻', 'label' => 'Tisu'],
    ],

    'rules' => [
        [
            'item' => 'kaca',
            'zone' => 'rak',
            'say' => 'Sepatu ukuran 42 di dekat lemari diperiksa: ada bekas cat biru di solnya!',
            'clue' => [
                'id' => 'c1',
                'text' => 'Sepatu ukuran 42 dekat lemari memiliki bekas cat biru di sol.',
            ],
        ],
        [
            'item' => 'senter',
            'zone' => 'rak',
            'say' => 'Tulisan UV muncul di lemari: daftar ukuran sepatu. Awi 39, Zikri 40, Rama 42.',
            'clue' => [
                'id' => 'c2',
                'text' => 'Ukuran sepatu: Awi 39, Zikri 40, Rama 42.',
            ],
        ],
        [
            'item' => 'piket',
            'zone' => 'cctv',
            'say' => 'Buku piket di papan mading cocok: hari ini hanya Rama yang praktik mengecat di kelas.',
            'clue' => [
                'id' => 'c3',
                'text' => 'Hanya Rama yang praktik mengecat di kelas hari ini.',
            ],
        ],
        [
            'item' => 'tisu',
            'zone' => 'meja_guru',
            'say' => 'Meja guru sudah dilap bersih di dekat botol eksperimen.',
        ],
        [
            'item' => 'kaca',
            'zone' => 'meja_awi',
            'requires' => ['c1', 'c2', 'c3'],
            'need' => 'Periksa dulu sepatunya di Lemari Kelas dan kumpulkan semua petunjuk!',
            'say' => 'Awi memakai ukuran 39, bukan 42. Sepatu itu bukan milik Awi.',
        ],
        [
            'item' => 'kaca',
            'zone' => 'kolong',
            'requires' => ['c1', 'c2', 'c3'],
            'need' => 'Periksa dulu sepatunya di Lemari Kelas dan kumpulkan semua petunjuk!',
            'say' => 'Zikri memakai ukuran 40 dan tidak mengecat hari ini.',
        ],
        [
            'item' => 'kaca',
            'zone' => 'meja_budi',
            'requires' => ['c1', 'c2', 'c3'],
            'need' => 'Kumpulkan dulu ke-3 petunjuk (Kaca Pembesar & Senter UV di Lemari Kelas, Buku Piket di Papan Mading) sebelum memeriksa meja pemiliknya!',
            'say' => 'Semua bukti cocok dengan Rama! Sekarang klik tombol Periksa & Pilih Tersangka untuk menuntaskan kasus.',
        ],
    ],

    'suspects' => [
        [
            'id' => 'awi',
            'name' => 'Awi',
            'photo' => 'images/awi.jpg',
            'role' => 'Siswa Kelas 5A',
            'note' => 'Duduk di meja barisan kiri.',
            'wrong' => 'Ukuran sepatu Awi adalah 39, sedangkan sepatu yang tertinggal berukuran 42.',
        ],
        [
            'id' => 'zikri',
            'name' => 'Zikri',
            'photo' => 'images/zikri.jpg',
            'role' => 'Siswa Kelas 5A',
            'note' => 'Suka melukis di kelas.',
            'wrong' => 'Ukuran sepatu Zikri 40 dan menurut buku piket hari ini ia tidak praktik mengecat.',
        ],
        [
            'id' => 'rama',
            'name' => 'Rama',
            'photo' => 'images/rama.jpg',
            'role' => 'Siswa Kelas 5A',
            'note' => 'Duduk di meja barisan kanan.',
            'win' => true,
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
        'Sepatunya belum ketemu! Seret Kaca Pembesar ke titik Lemari Kelas untuk memeriksa sepatu.',
        'Ukuran sepatu bisa dicocokkan dengan daftar di Lemari Kelas memakai Senter UV.',
        'Periksa catatan di Papan Mading memakai Buku Piket untuk melihat siapa yang mengecat hari ini.',
    ],

    'win' => [
        'title' => 'Kasus Terpecahkan!',
        'text' => 'Sepatu itu milik Rama. Ukurannya 42, ada bekas cat biru, dan hanya dia yang mengecat di kelas hari itu.',
        'lesson' => 'Satu petunjuk saja belum cukup untuk menyimpulkan. '
                  .'Cocokkan beberapa bukti sekaligus, lalu pastikan hanya satu kandidat yang memenuhi semuanya.',
    ],
];
