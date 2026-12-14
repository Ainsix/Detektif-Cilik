{{-- ========== DATA DUMMY ==========
     [DATA] Nanti ganti array ini dengan data dari database,
     misalnya $missions yang dikirim dari Controller (Mission::all()).
     Kunci 'level' dipakai juga untuk filter tombol di atas kartu. --}}
@php
    // [DATA] Kasus dari config/kasus.php
    $cases = config('kasus');
    // Daftar kasus yang dipecahkan pemain ini (dari database kalau sudah login Google)
    $selesai = \App\Support\Progres::daftar();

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
            {{-- [DATA] Cek: apakah nomor kasus ini ada di daftar $selesai milik pemain?
         in_array(cari_apa, di_mana). Hasilnya true / false.
          --}}
            @php $solved = in_array($c['no'], $selesai); @endphp
            {{-- data-level dipakai JavaScript di bawah untuk menyaring kartu --}}
            {{-- data-level = tingkat kasus (dipakai filter Mudah/Sedang/Sulit).
     data-solved = 1 kalau sudah dipecahkan, 0 kalau belum (dipakai filter Terpecahkan).
     Dua atribut ini dibaca oleh JavaScript di bagian bawah file. --}}
            <article class="arsip-card" data-level="{{ $c['level'] }}" data-solved="{{ $solved ? 1 : 0 }}">
                {{-- [TEKS] Baris atas: nomor kasus + badge level --}}
                <div class="arsip-card-top">
                    <span class="arsip-no">KASUS #{{ $c['no'] }}</span>
                    <span class="arsip-level">LEVEL: {{ strtoupper($c['level']) }}</span>
                </div>

                {{-- [TEKS] Stempel TERPECAHKAN. Tampil hanya kalau $solved = true,
     yaitu kalau pemain ini sudah menebak pelaku kasus ini dengan benar.
     Dulu kondisinya @if ($c['solved']) yang sama untuk semua orang, itu penyebab bug. --}}
                @if ($solved)
                    <span class="arsip-stamp">TERPECAHKAN</span>
                @endif

                {{-- [LINK] Tombol menuju halaman kasus.
     route('misi.show', $c['no']) membuat URL /misi/01, /misi/02, dst.
     'misi.show' adalah nama route yang kita tulis di routes/web.php.
     Kalau pemain belum membuat kartu detektif, controller akan
     mengalihkannya ke halaman /masuk. --}}
                <a href="{{ route('misi.show', $c['no']) }}" class="arsip-btn">🔍 PERIKSA &amp; TEBAK PELAKU</a>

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
