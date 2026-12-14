<?php

// Level 1 - DEMO mekanik: klik untuk menggeser lemari, seret kunci ke brankas.
// Zone dengan 'z' lebih tinggi menutupi zone di belakangnya, jadi brankas baru bisa dijatuhi
// benda setelah lemari digeser.
return [
    // Data kartu di halaman /misi. 'after' => id level yang harus selesai dulu (null = langsung terbuka).
    'meta' => [
        'number' => 1,
        'level' => 'mudah',
        'icon' => '🗝️',
        'subject' => 'Demo • Klik & Seret',
        'title' => 'Demo: Brankas di Balik Lemari',
        'description' => 'Ada yang janggal dengan lemari di Lab 25. Geser lemarinya, temukan kunci, lalu buka brankas.',
        'after' => null,
    ],

    'title' => 'Demo: Brankas di Balik Lemari',
    'intro' => 'Ada yang janggal dengan lemari itu. Coba klik lemarinya.',

    'decor' => require __DIR__.'/_scenes/lab.php',

    'zones' => [
        ['id' => 'brankas', 'label' => 'Brankas', 'class' => 'safe',    'rect' => [44, 58, 9, 17], 'icon' => '🔐', 'z' => 1,
            'look' => 'Brankas besi. Terkunci rapat.'],
        ['id' => 'lemari',  'label' => 'Lemari',  'class' => 'cabinet', 'rect' => [38, 40, 14, 50], 'z' => 2,
            'look' => 'Lemari ini kelihatan berat. Mungkin bisa digeser.'],
    ],

    'items' => [
        ['id' => 'kunci', 'icon' => '🗝️', 'label' => 'Kunci', 'hidden' => true],
    ],

    'rules' => [
        ['click' => 'lemari',
            'say' => 'Lemari bergeser! Ada brankas di baliknya, dan sebuah kunci jatuh ke lantai.',
            'move' => ['lemari', 17, 0],
            'spawn' => 'kunci',
            'again' => 'Lemarinya sudah digeser.'],

        ['item' => 'kunci', 'zone' => 'brankas', 'win' => true],
    ],

    'fallback' => ['Tidak cocok. Coba tempat lain.', 'Tidak terjadi apa-apa 😏'],
    'hints' => ['Klik lemari untuk menggesernya.', 'Seret kunci dari tas bukti ke brankas.'],
    'win' => ['title' => 'Brankas Terbuka!', 'text' => 'Kuncinya pas.', 'lesson' => 'Ini hanya demo mekanik klik dan seret.'],
];
