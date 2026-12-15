<?php

// Level 1 - Misteri Kue Cokelat Hilang (dipindah dari CaseController::misiSatu)
return [
    // Data kartu di halaman /misi. 'after' => nomor level yang harus selesai dulu (null = langsung terbuka).
    'meta' => [
        'number' => 1,
        'level' => 'mudah',
        'icon' => '🐾',
        'subject' => 'IPA • Ciri Hewan',
        'title' => 'Misteri Kue Cokelat Hilang',
        'description' => 'Sepiring kue cokelat di meja dapur berkurang satu potong. Ditemukan remah kue dan jejak kaki kecil menuju keranjang tidur.',
        'after' => null,
    ],

    'id' => 1,
    'bg_image' => 'images/kantin.jpg',
    'banner_top' => 'SELIDIKI',
    'banner_bottom' => 'MISI 01',
    'title' => 'Misteri Kue Cokelat Hilang',
    'intro' => 'Sepiring kue cokelat di meja kantin berkurang satu potong. Seret alat bantu dari Tas Bukti ke titik di kantin untuk memeriksa remah kue, jejak lantai, dan keranjang kucing!',
    'suspect_heading' => 'Siapa yang Mengambil Kue Cokelat?',
    'suspect_intro' => 'Cocokkan petunjuk di Buku Catatan Bukti sebelah kanan dengan profil masing-masing tersangka.',

    'props' => [
        ['image' => 'images/kue.jpg',         'alt' => 'Kue Cokelat',      'left' => 45.0, 'top' => 56.5, 'width' => 7.5],
        ['image' => 'images/jejakkucing.jpg', 'alt' => 'Jejak Kaki Kecil', 'left' => 23.5, 'top' => 66.0, 'width' => 16.5],
        ['image' => 'images/keranjang.jpg',   'alt' => 'Keranjang Kucing', 'left' => 4.5,  'top' => 76.0, 'width' => 13.0],
    ],

    'zones' => [
        ['id' => 'meja_kue',        'icon' => '🍪', 'label' => 'Meja Kue'],
        ['id' => 'jejak_lantai',    'icon' => '🐾', 'label' => 'Jejak Lantai'],
        ['id' => 'keranjang_tidur', 'icon' => '🧺', 'label' => 'Keranjang Tidur'],
    ],

    'items' => [
        ['id' => 'kaca',   'image' => 'images/kacapemebsar.jpg', 'icon' => '🔎', 'label' => 'Kaca Pembesar'],
        ['id' => 'senter', 'image' => 'images/senter.jpg',       'icon' => '🔦', 'label' => 'Senter UV'],
    ],

    'rules' => [
        [
            'item' => 'kaca',
            'zone' => 'meja_kue',
            'say' => 'Ditemukan remah kue cokelat di sekitar piring dan jejak telapak kecil berbantalan empat jari.',
            'clue' => [
                'id' => 'm1_c1',
                'text' => 'Terdapat remah kue cokelat dan jejak kaki kecil berjari empat di dekat meja.',
            ],
        ],
        [
            'item' => 'senter',
            'zone' => 'jejak_lantai',
            'say' => 'Di bawah sinar Senter UV, jejak telapak kaki berempat jari terlihat jelas mengarah ke sudut kiri kantin!',
            'clue' => [
                'id' => 'm1_c2',
                'text' => 'Jejak kaki kecil mengarah lurus dari meja kantin menuju keranjang di lantai kiri.',
            ],
        ],
        [
            'item' => 'kaca',
            'zone' => 'keranjang_tidur',
            'say' => 'Di keranjang tidur biru ada Kucing Mochi yang sedang tertidur pulas dengan sisa remah cokelat di kumisnya!',
            'clue' => [
                'id' => 'm1_c3',
                'text' => 'Kucing Mochi tertidur di keranjang biru tepat di ujung jejak kaki.',
            ],
        ],
    ],

    'suspects' => [
        [
            'id' => 'mochi',
            'name' => 'Kucing Mochi',
            'photo' => 'images/kucing.jpg',
            'role' => 'Kucing Peliharaan Sekolah',
            'note' => 'Tidur di keranjang biru di sudut kantin.',
            'win' => true,
        ],
        [
            'id' => 'haliq',
            'name' => 'Haliq',
            'photo' => 'images/haliq.jpg',
            'role' => 'Siswa Kelas 5A',
            'note' => 'Sedang membaca buku di meja belajar.',
            'wrong' => 'Jejak yang ditemukan adalah telapak kaki hewan kecil empat jari, bukan sepatu siswa.',
        ],
        [
            'id' => 'winda',
            'name' => 'Winda',
            'photo' => 'images/winda.jpg',
            'role' => 'Siswa Kelas 5A',
            'note' => 'Sedang merapikan tas di kursi kantin.',
            'wrong' => 'Ukuran sepatu Winda jauh lebih besar daripada jejak kecil menuju keranjang tidur.',
        ],
    ],

    'fallback' => [
        'Tidak ada petunjuk di titik itu dengan alat tersebut. Coba alat lain!',
    ],

    'hints' => [
        'Seret Kaca Pembesar ke titik Meja Kue untuk memeriksa remah cokelat.',
        'Seret Senter UV ke titik Jejak Lantai untuk melihat arah langkahnya.',
        'Periksa Keranjang Tidur memakai Kaca Pembesar untuk melihat siapa yang tidur di dalamnya.',
    ],

    'win' => [
        'title' => 'Kasus Terpecahkan!',
        'text' => 'Jejak kaki empat jari mengarah ke keranjang tidur Kucing Mochi!',
        'lesson' => 'Amati bentuk jejak dan arah langkah untuk mengenali pelakunya.',
    ],
];
