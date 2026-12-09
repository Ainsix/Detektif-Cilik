{{-- ========== DATA DUMMY ==========
     [DATA] Nanti ganti array ini dengan data dari database,
     misalnya $missions yang dikirim dari Controller (Mission::all()).
     Kunci 'level' dipakai juga untuk filter tombol di atas kartu. --}}
@php
    $cases = [
        [
            'no' => '01',
            'level' => 'mudah',
            'judul' => 'kabel hdmi proyektor ilang',
            'desc' => 'Waktu memasang proyektor saat kelas, kabel hdmi tidak ditemukan CARI KABELMNYA',
            'solved' => false,
        ],
        [
            'no' => '02',
            'level' => 'sedang',
            'judul' => 'Sendal ilang depan lab 25',
            'desc' => 'Kamu ga sengaja bawa sendal besar punya orang lain, cari tau dan kembalikan sendal itu',
            'solved' => false,
        ],
        [
            'no' => '03',
            'level' => 'terpecahkan',
            'judul' => 'spion kiri zikri ilang',
            'desc' => 'Spion kiri zikriwil ilang dan ga tau siapa yang nyruri di parkiran FKIP saat STATISTIKAAAAA',
            'solved' => true, // true = tampil stempel TERPECAHKAN
        ],
    ];
@endphp

<section class="arsip">

    {{-- ========== HEADER: JUDUL + TOMBOL FILTER ========== --}}
    <div class="arsip-head">
        <div>
            {{-- [TEKS] Label kecil di atas judul --}}
            <div class="arsip-eyebrow">// FILE INVESTIGASI AKTIF</div>
            {{-- [TEKS] Judul section --}}
            <h2 class="arsip-title">Arsip Misi Misteri Cilik</h2>
        </div>

        {{-- [TEKS] Tombol filter. data-filter harus sama dengan 'level' di data kartu.
             Angka (3) dihitung otomatis dari jumlah kasus. --}}
        <div class="arsip-filters">
            <button type="button" class="arsip-chip active" data-filter="semua">Semua ({{ count($cases) }})</button>
            <button type="button" class="arsip-chip" data-filter="mudah">Mudah</button>
            <button type="button" class="arsip-chip" data-filter="sedang">Sedang</button>
            <button type="button" class="arsip-chip arsip-chip-solved" data-filter="terpecahkan">Terpecahkan</button>
        </div>
    </div>

    {{-- ========== DAFTAR KARTU KASUS ========== --}}
    <div class="arsip-grid">
        @foreach ($cases as $c)
            {{-- data-level dipakai JavaScript di bawah untuk menyaring kartu --}}
            <article class="arsip-card" data-level="{{ $c['level'] }}">

                {{-- [TEKS] Baris atas: nomor kasus + badge level --}}
                <div class="arsip-card-top">
                    <span class="arsip-no">KASUS #{{ $c['no'] }}</span>
                    <span class="arsip-level">LEVEL: {{ strtoupper($c['level']) }}</span>
                </div>

                {{-- [TEKS] Stempel merah, hanya muncul kalau 'solved' = true --}}
                @if ($c['solved'])
                    <span class="arsip-stamp">TERPECAHKAN</span>
                @endif

                {{-- [TEKS] Judul kasus --}}
                <h3 class="arsip-card-title">{{ $c['judul'] }}</h3>

                {{-- [TEKS] Deskripsi singkat kasus --}}
                <p class="arsip-card-desc">{{ $c['desc'] }}</p>

                {{-- [LINK] Tombol aksi. Ganti '#' dengan route(), misalnya
                     route('misi.show', $c['no']) setelah halaman detail dibuat --}}
                <a href="#" class="arsip-btn">PERIKSA &amp; TEBAK PELAKU</a>
            </article>
        @endforeach
    </div>
</section>
