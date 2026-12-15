<?php

namespace App\Http\Controllers;

use App\Support\Progres;

class HomeController extends Controller
{
    public function index()
    {
        // Daftar kasus. Ganti dengan sumber yang dipakai CaseController jika ada.
        $kasus = collect([
            ['no' => '01', 'judul' => 'Demo: Brankas di Balik Lemari',        'level' => 'Mudah',  'ikon' => '🗝️', 'lencana' => 'Pembuka Brankas'],
            ['no' => '02', 'judul' => 'Sendal Hilang di Lab 25',              'level' => 'Sedang', 'ikon' => '🩴', 'lencana' => 'Pemburu Bukti'],
            ['no' => '03', 'judul' => 'Jejak Kaki Misterius di Taman Sekolah', 'level' => 'Sedang', 'ikon' => '👣', 'lencana' => 'Pelacak Jejak'],
            ['no' => '04', 'judul' => 'Sandi Rahasia Brankas Piala',          'level' => 'Sulit',  'ikon' => '🏆', 'lencana' => 'Pemecah Sandi'],
        ]);

        $selesai = array_map('strval', Progres::daftar());
        $total   = $kasus->count();
        $jumlah  = $kasus->whereIn('no', $selesai)->count();
        $persen  = $total ? (int) round($jumlah / $total * 100) : 0;

        $pangkat = match (true) {
            $total > 0 && $jumlah >= $total => 'Detektif Senior',
            $jumlah >= 2                    => 'Detektif Muda',
            default                         => 'Detektif Cilik',
        };

        // Misi untukmu: maksimal 3 kasus yang belum selesai
        $misi = $kasus->reject(fn ($k) => in_array($k['no'], $selesai, true))->take(3);

        return view('home', compact('kasus', 'selesai', 'total', 'jumlah', 'persen', 'pangkat', 'misi'));
    }
}