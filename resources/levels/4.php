<?php

// Level 4 - Misteri Kue Ulang Tahun (Level Sulit - Deduksi Bertahap Anak SD Kelas 3-6)
return [
    'meta' => [
        'number' => 4,
        'level' => 'sulit',
        'icon' => '🎂',
        'subject' => 'Logika • Alibi Waktu & Jejak',
        'title' => 'Misteri Kue Ulang Tahun di Ruang Tamu',
        'description' => 'Sepotong kue stroberi pesta ulang tahun di meja ruang tamu dimakan diam-diam sebelum acara potong kue dimulai, dan sebuah jam tangan pintar tertinggal di atas lemari buku.',
        'after' => null,
    ],

    'id' => 4,
    'bg_image' => 'images/ruangtamu.jpg',
    'banner_top' => 'SELIDIKI',
    'banner_bottom' => 'MISI 04',
    'title' => 'Misteri Kue Ulang Tahun',
    'intro' => 'Waduh! Pesta ulang tahun baru saja dimulai, tapi sepotong kue stroberi di meja ruang tamu sudah dimakan diam-diam! Pelakunya juga meletakkan jam tangan oranye di atas lemari buku kanan. Gunakan Kaca Pembesar, Senter UV, dan Buku Catatan untuk menggabungkan semua bukti!',
    'suspect_heading' => 'Siapa yang Diam-Diam Memakan Kue Ulang Tahun?',
    'suspect_intro' => 'Level Sulit: Jangan tertipu oleh satu ciri saja! Gabungkan bukti benda di piring kue, jam di layar jam tangan, dan catatan waktu tamu di Buku Catatan Bukti.',

    'props' => [
        ['image' => 'images/kuebesar.jpg', 'alt' => 'Kue Ulang Tahun Stroberi', 'left' => 32.5, 'top' => 48, 'width' => 20.5],
        ['image' => 'images/jam.jpg',      'alt' => 'Jam Tangan Tertinggal',    'left' => 79.5, 'top' => 21.5, 'width' => 5],
    ],

    'zones' => [
        ['id' => 'kue_tamu', 'icon' => ' ', 'label' => 'Piring Kue'],
        ['id' => 'jam_tamu', 'icon' => ' ', 'label' => 'Jam Tangan'],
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
            'say'  => 'Aha! Potongan kue diambil rapi pakai sendok kecil, dan di tepi piring tersangkut jepit rambut motif kotak-kotak hitam-putih!',
            'clue' => [
                'id'   => 'm4_c1',
                'text' => 'Bukti 1 (Piring Kue): Ditemukan jepit rambut kecil motif kotak-kotak hitam-putih di tepi piring.',
            ],
        ],
        [
            'item' => 'senter',
            'zone' => 'kue_tamu',
            'say'  => 'Di bawah sinar Senter UV, terlihat tetesan krim stroberi bercahaya mengarah ke atas lemari buku sebelah kanan tempat Jam Tangan diletakkan!',
            'clue' => [
                'id'   => 'm4_c2',
                'text' => 'Bukti 2 (Jejak UV): Tetesan krim stroberi mengarah dari meja kue menuju atas lemari buku kanan.',
            ],
        ],
        [
            'item' => 'senter',
            'zone' => 'jam_tamu',
            'say'  => 'Layar jam tangan oranye menyala di bawah Senter UV! Tertulis alarm "Minum Obat" berbunyi pukul 19:45 tepat saat kue dimakan!',
            'clue' => [
                'id'   => 'm4_c3',
                'text' => 'Bukti 3 (Waktu Kejadian): Jam tangan milik pelaku berbunyi pukul 19:45 di ruang tamu.',
            ],
        ],
        [
            'item'     => 'catatan',
            'zone'     => 'jam_tamu',
            'requires' => ['m4_c1', 'm4_c3'],
            'need'     => 'Periksa dulu Piring Kue dengan Kaca Pembesar dan Jam Tangan dengan Senter UV agar kamu tahu waktu kejadiannya sebelum membuka Buku Catatan!',
            'say'      => 'Catatan Tamu Pesta cocok! Pukul 19:45: Naima belum datang (tiba 20:05), Lika sedang menata kado di teras, hanya Cyntia yang ada di ruang tamu sejak 19:30!',
            'clue'     => [
                'id'   => 'm4_c4',
                'text' => 'Bukti 4 (Alibi Waktu 19:45): Naima datang terlambat (20:05), Lika di teras, hanya Cyntia yang ada di ruang tamu.',
            ],
        ],
    ],

    'suspects' => [
        [
            'id'    => 'naima',
            'name'  => 'Naima',
            'photo' => 'images/naima.jpg',
            'role'  => 'Tamu Pesta • Baju Ungu',
            'note'  => 'Memakai kacamata dan tali nama warna-warni. Menurut buku tamu, ia baru tiba pukul 20:05.',
            'wrong' => 'Naima memang berkacamata, tapi menurut Buku Catatan ia baru tiba pukul 20:05, sedangkan kue dimakan pukul 19:45!',
        ],
        [
            'id'    => 'cyntia',
            'name'  => 'Cyntia',
            'photo' => 'images/cyntia.jpg',
            'role'  => 'Tamu Pesta • Kardigan Hijau',
            'note'  => 'Memakai kacamata bulat dan jepit rambut kotak-kotak di sisi kiri. Sudah di ruang tamu sejak pukul 19:30.',
            'win'   => true,
        ],
        [
            'id'    => 'lika',
            'name'  => 'Lika',
            'photo' => 'images/lika.jpg',
            'role'  => 'Tamu Pesta • Sweter Biru Tua',
            'note'  => 'Rambut dikuncir samping tanpa jepit kotak-kotak. Membantu menata kado di teras saat pukul 19:45.',
            'wrong' => 'Lika tidak memakai jepit rambut kotak-kotak hitam-putih dan saat pukul 19:45 ia sedang berada di teras depan.',
        ],
    ],

    'fallback' => [
        'Belum ada petunjuk dengan alat itu di titik ini. Coba gunakan alat lain dari Tas Bukti!',
    ],

    'hints' => [
        'Langkah 1: Seret Kaca Pembesar dan Senter UV ke Piring Kue untuk melihat benda yang tertinggal.',
        'Langkah 2: Seret Senter UV ke Jam Tangan oranye di atas lemari buku kanan untuk mengetahui jam kejadian.',
        'Langkah 3: Setelah tahu jam kejadiannya (19:45), seret Buku Catatan ke Jam Tangan untuk mengecek siapa yang ada di ruang tamu!',
    ],

    'win' => [
        'title'  => 'Kasus Terpecahkan!',
        'text'   => 'Hebat, Detektif! Pelakunya adalah Cyntia. Jepit rambut kotak-kotak di dekat piring kue adalah miliknya, dan hanya dia yang berada di ruang tamu pada pukul 19:45.',
        'lesson' => 'Jangan langsung menebak hanya dari satu ciri yang mirip! Gabungkan bukti benda dan catatan waktu agar kesimpulanmu 100% tepat.',
    ],
];