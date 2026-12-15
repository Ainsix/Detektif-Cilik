<?php

// Level 3 - Barang Tertinggal di Lorong (dipindah dari CaseController::misiTiga)
return [
    'meta' => [
        'number' => 3,
        'level' => 'sedang',
        'icon' => '🎒',
        'subject' => 'Logika • Observasi Benda',
        'title' => 'Barang Tertinggal di Lorong Sekolah',
        'description' => 'Sebuah tas ransel biru, buku catatan berkacamata, dan ponsel tertinggal di lorong sekolah setelah bel pulang berbunyi.',
        'after' => null,
    ],

    'id' => 3,
    'bg_image' => 'images/lorong.jpg',
    'banner_top' => 'SELIDIKI',
    'banner_bottom' => 'MISI 03',
    'title' => 'Barang Tertinggal di Lorong',
    'intro' => 'Ada tiga barang tertinggal di lantai lorong sekolah: tas ransel biru, buku catatan dengan kacamata, dan ponsel pintar. Seret Kaca Pembesar dan Senter UV dari Tas Bukti untuk mencari tahu siapa pemiliknya!',
    'suspect_heading' => 'Punya Siapa Barang-Barang Ini?',
    'suspect_intro' => 'Cocokkan ciri-ciri tas, buku catatan, kacamata, dan ponsel di Buku Catatan Bukti dengan profil masing-masing siswa.',

    'props' => [
        ['image' => 'images/tas.jpg',     'alt' => 'Tas Ransel Biru',   'left' => 27.0, 'top' => 74.0, 'width' => 13.5],
        ['image' => 'images/catatan.jpg', 'alt' => 'Buku & Kacamata',   'left' => 54.0, 'top' => 70.0, 'width' => 11.5],
        ['image' => 'images/hp.jpg',      'alt' => 'Ponsel Tertinggal', 'left' => 73.0, 'top' => 78.0, 'width' => 6.2],
    ],

    'zones' => [
        ['id' => 'tas_lorong',     'icon' => '🎒', 'label' => 'Tas Ransel'],
        ['id' => 'catatan_lorong', 'icon' => '👓', 'label' => 'Buku & Kacamata'],
        ['id' => 'hp_lorong',      'icon' => '📱', 'label' => 'Ponsel Pintar'],
    ],

    'items' => [
        ['id' => 'kaca',   'image' => 'images/kacapemebsar.jpg', 'icon' => '🔎', 'label' => 'Kaca Pembesar'],
        ['id' => 'senter', 'image' => 'images/senter.jpg',       'icon' => '🔦', 'label' => 'Senter UV'],
    ],

    'rules' => [
        [
            'item' => 'kaca',
            'zone' => 'tas_lorong',
            'say' => 'Tas biru ini dihiasi pin bintang kuning, pin kucing pink, dan gantungan hati merah bertuliskan inisial C!',
            'clue' => [
                'id' => 'm3_c1',
                'text' => 'Tas ransel biru berpin kucing pink & gantungan hati bertuliskan inisial huruf C.',
            ],
        ],
        [
            'item' => 'kaca',
            'zone' => 'catatan_lorong',
            'say' => 'Di atas buku catatan oranye tergeletak kacamata minus bingkai bulat dan catatan jadwal klub musik.',
            'clue' => [
                'id' => 'm3_c2',
                'text' => 'Pemiliknya memakai kacamata minus dan mengikuti klub musik.',
            ],
        ],
        [
            'item' => 'senter',
            'zone' => 'hp_lorong',
            'say' => 'Di bawah sinar Senter UV, layar ponsel menampilkan wallpaper pink-biru dan daftar putar lagu favorit!',
            'clue' => [
                'id' => 'm3_c3',
                'text' => 'Ponsel berwallpaper pink-biru berisi daftar putar lagu (playlist musik).',
            ],
        ],
    ],

    'suspects' => [
        [
            'id' => 'calista',
            'name' => 'Calista',
            'photo' => 'images/calista.jpg',
            'role' => 'Siswi Kelas 5B • Klub Musik',
            'note' => 'Memakai kacamata dan selalu membawa headphone.',
            'win' => true,
        ],
        [
            'id' => 'rahman',
            'name' => 'Rahman',
            'photo' => 'images/rahman.jpg',
            'role' => 'Siswa Kelas 5B • Klub Pramuka',
            'note' => 'Tidak berkacamata dan memakai tas selempang cokelat.',
            'wrong' => 'Rahman tidak memakai kacamata dan tidak membawa tas ransel biru bergantungan hati.',
        ],
        [
            'id' => 'ali',
            'name' => 'Ali',
            'photo' => 'images/ali.jpg',
            'role' => 'Siswa Kelas 5B • Klub Basket',
            'note' => 'Sering memakai jaket varsity hitam-putih.',
            'wrong' => 'Ali tidak berkacamata dan tidak mengikuti klub musik seperti catatan di buku.',
        ],
    ],

    'fallback' => [
        'Tidak ada petunjuk tambahan dengan alat itu di titik ini. Coba alat bantu lain!',
    ],

    'hints' => [
        'Seret Kaca Pembesar ke titik Tas Ransel untuk memeriksa pin dan inisial gantungan.',
        'Seret Kaca Pembesar ke titik Buku & Kacamata untuk melihat ciri pemiliknya.',
        'Periksa Ponsel Pintar memakai Senter UV untuk melihat isi layar dan notifikasinya.',
    ],

    'win' => [
        'title' => 'Kasus Terpecahkan!',
        'text' => 'Semua barang itu milik Calista! Kacamata di atas buku catatan, inisial C di tas ransel biru, dan playlist musik cocok dengan Calista.',
        'lesson' => 'Perhatikan ciri khusus setiap barang pribadi seperti kacamata, hiasan tas, dan catatan hobi untuk menemukan pemilik yang tepat.',
    ],
];
