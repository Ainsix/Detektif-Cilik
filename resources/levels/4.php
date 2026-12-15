<?php

// Level 4 - Misteri Kue Ulang Tahun (dipindah dari CaseController::misiEmpat)
return [
    'meta' => [
        'number' => 4,
        'level' => 'sulit',
        'icon' => '🎂',
        'subject' => 'Logika • Alibi Waktu & Jejak',
        'title' => 'Misteri Kue Ulang Tahun di Ruang Tamu',
        'description' => 'Sepotong kue stroberi pesta ulang tahun di meja ruang tamu dimakan diam-diam sebelum acara potong kue dimulai, dan sebuah jam tangan pintar tertinggal di dekatnya.',
        'after' => null,
    ],

    'id' => 4,
    'bg_image' => 'images/ruangtamu.jpg',
    'banner_top' => 'SELIDIKI',
    'banner_bottom' => 'MISI 04',
    'title' => 'Misteri Kue Ulang Tahun',
    'intro' => 'Pesta ulang tahun malam ini baru saja dimulai, namun sepotong kue stroberi di meja ruang tamu sudah hilang dimakan dan sebuah jam tangan pintar oranye tertinggal di sebelah piring! Gunakan Kaca Pembesar, Senter UV, dan Buku Catatan untuk membongkar pelakunya.',
    'suspect_heading' => 'Siapa yang Diam-Diam Memakan Kue Ulang Tahun?',
    'suspect_intro' => 'Level Sulit: Cocokkan waktu kejadian di jam tangan, jejak di piring kue, dan catatan tamu pesta di Buku Catatan Bukti sebelah kanan!',

    'props' => [
        ['image' => 'images/kuebesar.jpg', 'alt' => 'Kue Ulang Tahun Stroberi', 'left' => 45.5, 'top' => 54.0, 'width' => 11.5],
        ['image' => 'images/jam.jpg',      'alt' => 'Jam Tangan Tertinggal',    'left' => 36.0, 'top' => 57.5, 'width' => 5.5],
    ],

    'zones' => [
        ['id' => 'kue_tamu', 'icon' => '🍰', 'label' => 'Piring Kue'],
        ['id' => 'jam_tamu', 'icon' => '⌚', 'label' => 'Jam Tangan'],
    ],

    'items' => [
        ['id' => 'kaca',    'image' => 'images/kacapemebsar.jpg', 'icon' => '🔎', 'label' => 'Kaca Pembesar'],
        ['id' => 'senter',  'image' => 'images/senter.jpg',       'icon' => '🔦', 'label' => 'Senter UV'],
        ['id' => 'catatan', 'image' => 'images/bukupiket.jpg',    'icon' => '📓', 'label' => 'Buku Catatan'],
    ],

    'rules' => [
        [
            'item' => 'kaca',
            'zone' => 'kue_tamu',
            'say' => 'Potongan kue diambil rapi memakai sendok kecil, dan di tepi piring tersangkut jepit rambut motif kotak-kotak hitam-putih!',
            'clue' => [
                'id' => 'm4_c1',
                'text' => 'Di tepi piring kue ditemukan jepit rambut kecil bermotif kotak-kotak hitam-putih.',
            ],
        ],
        [
            'item' => 'senter',
            'zone' => 'kue_tamu',
            'say' => 'Di bawah sinar Senter UV, terlihat sidik jari di tepi meja mengarah ke posisi duduk bantal biru sebelah kiri.',
            'clue' => [
                'id' => 'm4_c2',
                'text' => 'Jejak sinar UV menunjukkan pelaku duduk di sisi kiri meja sebelum kue dipotong.',
            ],
        ],
        [
            'item' => 'senter',
            'zone' => 'jam_tamu',
            'say' => 'Layar jam tangan oranye menyala di bawah Senter UV: tercatat pengingat "Minum Obat Flu" pukul 19:45 tepat saat kue dimakan!',
            'clue' => [
                'id' => 'm4_c3',
                'text' => 'Jam tangan oranye berbunyi alarm pukul 19:45 dengan catatan tali jam longgar milik pemakai kardigan hijau.',
            ],
        ],
        [
            'item' => 'catatan',
            'zone' => 'jam_tamu',
            'say' => 'Buku Catatan tamu mencatat: Naima tiba pukul 20:05, Lika membawa kado di teras pukul 19:45, sedangkan Cyntia sudah berada di ruang tamu sejak 19:30.',
            'clue' => [
                'id' => 'm4_c4',
                'text' => 'Catatan waktu tamu: Naima datang 20:05 (terlambat), Lika di teras pukul 19:45, hanya Cyntia yang ada di ruang tamu pukul 19:45.',
            ],
        ],
    ],

    'suspects' => [
        [
            'id' => 'naima',
            'name' => 'Naima',
            'photo' => 'images/naima.jpg',
            'role' => 'Tamu Pesta • Baju Ungu',
            'note' => 'Memakai kacamata dan tali ID warna-warni, baru tiba pukul 20:05.',
            'wrong' => 'Menurut Buku Catatan, Naima baru tiba di pesta pukul 20:05, sedangkan kue dimakan pukul 19:45.',
        ],
        [
            'id' => 'cyntia',
            'name' => 'Cyntia',
            'photo' => 'images/cyntia.jpg',
            'role' => 'Tamu Pesta • Kardigan Hijau',
            'note' => 'Memakai kacamata bulat dan jepit rambut kotak-kotak di sisi kiri.',
            'win' => true,
        ],
        [
            'id' => 'lika',
            'name' => 'Lika',
            'photo' => 'images/lika.jpg',
            'role' => 'Tamu Pesta • Sweter Biru Tua',
            'note' => 'Rambut dikuncir samping, sedang membantu menata kado di teras saat pukul 19:45.',
            'wrong' => 'Lika sedang di teras pukul 19:45 dan rambutnya tidak memakai jepit kotak-kotak hitam-putih.',
        ],
    ],

    'fallback' => [
        'Belum ada petunjuk dengan alat itu di titik tersebut. Coba alat lain dari Tas Bukti!',
    ],

    'hints' => [
        'Seret Kaca Pembesar dan Senter UV ke titik Piring Kue di meja ruang tamu.',
        'Periksa Jam Tangan oranye di meja memakai Senter UV untuk melihat waktu kejadian.',
        'Gunakan Buku Catatan pada Jam Tangan untuk mencocokkan jam kehadiran tiap tamu pesta!',
    ],

    'win' => [
        'title' => 'Kasus Terpecahkan!',
        'text' => 'Pelakunya adalah Cyntia! Jepit rambut motif kotak-kotak di dekat piring kue cocok dengan milik Cyntia, dan hanya ia yang berada di ruang tamu pada pukul 19:45.',
        'lesson' => 'Pada kasus sulit, satu ciri fisik saja (seperti sama-sama berkacamata) bisa mengecoh. Gabungkan bukti fisik dengan alibi waktu agar kesimpulanmu akurat!',
    ],
];
