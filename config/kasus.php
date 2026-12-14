<?php

// [DATA] Daftar kasus. 'pelaku' = jawaban benar (hanya ada di server, tidak tampil di HTML).
// Tidak ada kolom 'solved' lagi, status terpecahkan dicatat per pemain di session.
// Nanti bisa diganti tabel database tanpa mengubah tampilan.
return [
    '01' => [
        'no' => '01', 'level' => 'mudah',
        'judul' => 'Misteri Kue Cokelat Hilang',
        'desc' => 'Sepiring kue cokelat hangat di meja dapur berkurang satu potong. Ditemukan remah kue dan jejak kaki kecil menuju keranjang tidur.',
        'tersangka' => ['Kucing Oyen', 'Adik Rani', 'Paman Joko'],
        'pelaku' => 'Kucing Oyen',
        'penjelasan' => 'Jejak kaki kecil menuju keranjang tidur adalah jejak kucing, bukan sepatu.',
    ],
    '02' => [
        'no' => '02', 'level' => 'sedang',
        'judul' => 'Sepatu Olahraga Budi Tertukar',
        'desc' => 'Setelah pelajaran olahraga selesai, sepatu kiri Budi tertukar di rak kelas dengan sepatu serupa namun berukuran lebih kecil.',
        'tersangka' => ['Dina', 'Eko', 'Fajar'],
        'pelaku' => 'Eko',
        'penjelasan' => 'Penjelasan dummy: sepatu ukuran 34 milik Eko.',
    ],
    '03' => [
        'no' => '03', 'level' => 'sedang',
        'judul' => 'Jejak Kaki Misterius di Taman Sekolah',
        'desc' => 'Tanah gembur di pot bunga matahari taman sekolah berantakan pagi ini, disertai kulit kacang kenari yang terbelah rapi.',
        'tersangka' => ['Tupai', 'Penjaga Sekolah', 'Murid Baru'],
        'pelaku' => 'Tupai',
        'penjelasan' => 'Penjelasan dummy: kulit kenari terbelah rapi khas gigitan tupai.',
    ],
    '04' => [
        'no' => '04', 'level' => 'sulit',
        'judul' => 'Sandi Rahasia Brankas Piala',
        'desc' => 'Brankas ruang kepala sekolah terkunci dengan catatan angka aneh 16-9-1-12-1 yang hanya terlihat di bawah sinar Senter UV.',
        'tersangka' => ['Bu Sari', 'Pak Anton', 'Kakak Kelas'],
        'pelaku' => 'Pak Anton',
        'penjelasan' => 'Penjelasan dummy: 16-9-1-12-1 = PIALA.',
    ],
];
