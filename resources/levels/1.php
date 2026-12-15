<?php

return [
    'id' => 1,
    'title' => 'Misteri Bekal di Kantin Sekolah',
    'banner_top' => 'SELIDIKI',
    'banner_bottom' => 'MISI 01',
    'bg_image' => 'images/kantin.jpg',
    'intro' => 'Sepotong bolu cokelat milik Raka hilang dari meja kantin saat jam istirahat. Di lantai sekitar meja terdapat bekas tetesan cairan samar, dan di sudut ruangan terdapat sebuah keranjang istirahat. Periksa setiap titik untuk mencatat bukti yang ada.',

    'zones' => [
        [
            'id' => 'meja_kue',
            'label' => 'Meja Bekal Kantin',
            'icon' => '',
        ],
        [
            'id' => 'jejak_lantai',
            'label' => 'Lantai Dekat Meja',
            'icon' => '',
        ],
        [
            'id' => 'keranjang_tidur',
            'label' => 'Keranjang Sudut Kantin',
            'icon' => '',
        ],
    ],

    'items' => [
        [
            'id' => 'kaca_pembesar',
            'label' => 'Kaca Pembesar',
            'image' => 'images/kacapemebsar.jpg',
        ],
        [
            'id' => 'senter_uv',
            'label' => 'Senter UV',
            'image' => 'images/senteruv.jpg',
        ],
        [
            'id' => 'buku_catatan',
            'label' => 'Buku Catatan',
            'image' => 'images/buku bukti.jpg',
        ],
    ],

    'rules' => [
        [
            'item' => 'kaca_pembesar',
            'zone' => 'meja_kue',
            'say' => 'Tutup kotak bekal dibuka dari sisi kiri dan remah bolu menumpuk di bagian kiri meja. Di tepi meja juga tersangkut seutas benang kuning.',
            'clue' => [
                'id' => 'm1_bukti_1',
                'text' => 'Catatan 01 (Meja Bekal): Bekas bukaan tutup kotak dan tumpukan remah berada di sisi kiri meja (indikasi pengguna tangan kiri). Ditemukan seutas benang kain berwarna kuning pada tepi meja.',
            ],
        ],
        [
            'item' => 'senter_uv',
            'zone' => 'jejak_lantai',
            'say' => 'Sorotan sinar UV memperlihatkan bercak cairan manis beraroma jeruk yang mengering di lantai, membentuk jalur langkah dari meja menuju keranjang sudut.',
            'clue' => [
                'id' => 'm1_bukti_2',
                'text' => 'Catatan 02 (Lantai Kantin): Bercak cairan sirup jeruk berpendar di bawah sinar UV, mengarah dari meja bekal menuju keranjang di sudut kantin.',
            ],
        ],
        [
            'item' => 'kaca_pembesar',
            'zone' => 'keranjang_tidur',
            'requires' => ['m1_bukti_2'],
            'need' => 'Periksa dulu jejak cairan di lantai memakai Senter UV untuk mengetahui arah langkahnya.',
            'say' => 'Di pinggir keranjang ditemukan tisu bekas lap sirup jeruk dan beberapa helai bulu halus berwarna oranye-putih.',
            'clue' => [
                'id' => 'm1_bukti_3',
                'text' => 'Catatan 03 (Keranjang Sudut): Ditemukan tisu bekas noda sirup jeruk dan helai bulu halus berwarna oranye-putih di tepi keranjang.',
            ],
        ],
        [
            'item' => 'buku_catatan',
            'zone' => 'meja_kue',
            'requires' => ['m1_bukti_1', 'm1_bukti_3'],
            'need' => 'Kumpulkan bukti dari meja bekal dan keranjang sudut terlebih dahulu sebelum menyusun catatan.',
            'say' => 'Seluruh temuan sudah dicatat. Cocokkan ciri tangan kiri, benang kuning, minuman jeruk, dan bulu kucing oranye dengan profil tersangka.',
            'clue' => [
                'id' => 'm1_bukti_4',
                'text' => 'Catatan 04 (Kesimpulan Sementara): Pelaku menggunakan tangan kiri, mengenakan pakaian berunsur kuning, membawa minuman sirup jeruk, dan berinteraksi dengan kucing oranye.',
            ],
        ],
    ],

    'hints' => [
        'Periksa kondisi kotak bekal di meja kantin memakai Kaca Pembesar.',
        'Sorot permukaan lantai di sekitar meja memakai Senter UV.',
        'Periksa tepi keranjang di sudut kantin dengan Kaca Pembesar setelah melihat arah jejak lantai.',
        'Gunakan Buku Catatan di meja kantin untuk menyusun kesimpulan bukti.',
    ],

    'fallback' => [
        'Tidak ditemukan tanda yang relevan dengan alat ini di titik tersebut.',
        'Coba periksa bagian lain atau gunakan alat yang lebih sesuai.',
    ],
];