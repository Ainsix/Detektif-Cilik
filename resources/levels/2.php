<?php

// Level 2 - Sendal Hilang di Lab 25
// rect = [kiri, atas, lebar, tinggi] dalam % panggung.
return [
    // Data kartu di halaman /misi. 'after' => id level yang harus selesai dulu (null = langsung terbuka).
    // Nanti kalau level 1 sudah jadi kasus asli, ganti 'after' => 1.
    'meta' => [
        'number' => 2,
        'level' => 'sedang',
        'icon' => '🩴',
        'subject' => 'Matematika • Ukuran cm',
        'title' => 'Sendal Hilang di Lab 25',
        'description' => 'Sebuah sendal tertinggal di Lab 25 dan pemiliknya tidak diketahui. Cocokkan ukuran dan bukti sebelum mengembalikannya.',
        'after' => null,
    ],

    'title' => 'Sendal Hilang di Lab 25, Cari dan Kembalikan ke Pemiliknya',
    'intro' => 'Ada sendal yang tertinggal di Lab 25 dan pemiliknya tidak diketahui. '
             .'Seret benda dari tas bukti ke area di lab untuk menyelidiki, '
             .'lalu kembalikan sendalnya ke pemilik yang benar. '
             .'Hati-hati, tebakan asal akan ditertawakan 😏',

    'decor' => require __DIR__.'/_scenes/lab.php',

    'zones' => [
        ['id' => 'rak',        'label' => 'Rak Sepatu',  'class' => 'rack', 'rect' => [2.8, 40.8, 17.4, 54], 'icon' => '👟'],
        ['id' => 'meja_awi',   'label' => 'Meja Awi',    'class' => 'desk', 'rect' => [23.8, 40.8, 17.4, 29.3], 'plate' => 'AWI',   'icon' => '🧪'],
        ['id' => 'meja_zikri', 'label' => 'Meja Zikri',  'class' => 'desk', 'rect' => [42.9, 40.8, 17.4, 29.3], 'plate' => 'ZIKRI', 'icon' => '🎨'],
        ['id' => 'meja_budi',  'label' => 'Meja Budi',   'class' => 'desk', 'rect' => [61.9, 40.8, 17.4, 29.3], 'plate' => 'BUDI',  'icon' => '📚'],
        ['id' => 'cctv',       'label' => 'Layar CCTV',  'class' => 'overlay', 'rect' => [36, 4, 22, 27]],
        ['id' => 'kolong',     'label' => 'Kolong Meja', 'class' => 'shadow',  'rect' => [24, 72, 55, 21.8]],
    ],

    'items' => [
        ['id' => 'kaca',   'icon' => '🔍', 'label' => 'Kaca Pembesar'],
        ['id' => 'senter', 'icon' => '🔦', 'label' => 'Senter UV'],
        ['id' => 'piket',  'icon' => '📋', 'label' => 'Buku Piket'],
        ['id' => 'tisu',   'icon' => '🧻', 'label' => 'Tisu'],
        ['id' => 'sandal', 'icon' => '🩴', 'label' => 'Sendal', 'hidden' => true],
    ],

    // Jenis rule:
    //  drop  : 'item' diseret ke 'zone'
    //  click : 'click' => id zone
    // Efek: say, clue, spawn (munculkan item), reveal/hide (zone), move [zone, dx, dy], flag, consume, win
    'rules' => [
        ['item' => 'kaca', 'zone' => 'kolong',
            'say' => 'Ketemu! Sendal jepit di kolong meja. Ukurannya 42 dan ada bekas cat biru di solnya.',
            'spawn' => 'sandal',
            'clue' => ['id' => 'c1', 'text' => 'Sendalnya ukuran 42 dan ada bekas cat biru di sol.']],

        ['item' => 'senter', 'zone' => 'rak',
            'say' => 'Tulisan UV muncul di rak: daftar ukuran sepatu. Awi 39, Zikri 40, Budi 42.',
            'clue' => ['id' => 'c2', 'text' => 'Ukuran sepatu: Awi 39, Zikri 40, Budi 42.']],

        ['item' => 'piket', 'zone' => 'cctv',
            'say' => 'Buku piket dan CCTV cocok: hari ini hanya Budi yang praktik mengecat di Lab 25.',
            'clue' => ['id' => 'c3', 'text' => 'Hanya Budi yang praktik mengecat di Lab 25 hari ini.']],

        ['item' => 'sandal', 'zone' => 'meja_awi', 'requires' => ['c2', 'c3'],
            'need' => 'Mengembalikan tanpa memeriksa itu ceroboh, Detektif 😏',
            'say' => 'Awi mencoba sendalnya: kebesaran. Ukuran Awi 39, bukan 42.'],

        ['item' => 'sandal', 'zone' => 'meja_zikri', 'requires' => ['c2', 'c3'],
            'need' => 'Kamu cuma menebak pemiliknya, ya? 😏',
            'say' => 'Zikri bilang itu bukan miliknya. Ukurannya 40 dan ia tidak pernah kena cat.'],

        ['item' => 'sandal', 'zone' => 'meja_budi', 'requires' => ['c1', 'c2', 'c3'],
            'need' => 'Kembalikan ke pemilik tanpa bukti? Kumpulkan dulu petunjuknya 😏',
            'win' => true],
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
        'title' => 'Kasus Terpecahkan!',
        'text' => 'Sendal itu milik Budi. Ukurannya 42, ada bekas cat biru, dan hanya dia yang mengecat di Lab 25 hari itu.',
        'lesson' => 'Satu petunjuk saja belum cukup untuk menyimpulkan. '
                  .'Cocokkan beberapa bukti sekaligus, lalu pastikan hanya satu kandidat yang memenuhi semuanya.',
    ],
];
