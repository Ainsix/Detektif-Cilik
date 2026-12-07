{{-- ========== DATA DUMMY ==========
     [DATA] Struktur 3 lapis: tier -> misi -> bukti.
     - Tier   : 'mudah' / 'sedang' / 'terpecahkan' (sama dengan data-filter tombol)
     - Misi   : bebas ditambah di dalam 'misi' => [ ... ]
     - Bukti  : bebas ditambah di dalam 'bukti' => [ ... ]
     Nanti di database: tabel missions (kolom tingkat) punya banyak evidences
     (kolom mission_id). Controller kirim $missions->groupBy('tingkat'). --}}
@php
    $tiers = [
        'mudah' => [
            'label' => 'TIER MUDAH',
            'misi' => [
                [
                    'no' => '01',
                    'judul' => 'Misteri Kue Cokelat yang Hilang',
                    'bukti' => [
                        [
                            'kode' => '#A-01',
                            'lokasi' => 'DAPUR',
                            'judul' => 'Remah Kue Cokelat',
                            'desc' => 'Deskripsi dummy bukti.',
                            'icon' => '🍪',
                            'laporan' => 'Laporan lab dummy: remah kue masih segar, jatuh sekitar 1 jam lalu.',
                        ],
                        [
                            'kode' => '#A-02',
                            'lokasi' => 'LANTAI',
                            'judul' => 'Jejak Kaki Kucing',
                            'desc' => 'Deskripsi dummy bukti.',
                            'icon' => '🐾',
                        ],
                        [
                            'kode' => '#A-03',
                            'lokasi' => 'SUDUT KURSI',
                            'judul' => 'Bulu Oranye Halus',
                            'desc' => 'Deskripsi dummy bukti.',
                            'icon' => '🪶',
                        ],
                    ],
                ],
                [
                    'no' => '04',
                    'judul' => 'Misi Mudah Dummy Kedua',
                    'bukti' => [
                        [
                            'kode' => '#D-01',
                            'lokasi' => 'HALAMAN',
                            'judul' => 'Bukti Dummy',
                            'desc' => 'Deskripsi dummy bukti.',
                            'icon' => '🔎',
                        ],
                    ],
                ],
            ],
        ],
        'sedang' => [
            'label' => 'TIER SEDANG',
            'misi' => [
                [
                    'no' => '02',
                    'judul' => 'Sepatu Olahraga Budi yang Tertukar',
                    'bukti' => [
                        [
                            'kode' => '#B-04',
                            'lokasi' => 'RAK SEPATU',
                            'judul' => 'Kertas Bungkus Permen',
                            'desc' => 'Deskripsi dummy bukti.',
                            'icon' => '🍬',
                        ],
                        [
                            'kode' => '#B-05',
                            'lokasi' => 'KELAS',
                            'judul' => 'Sepatu Kiri Ukuran 34',
                            'desc' => 'Deskripsi dummy bukti.',
                            'icon' => '👟',
                        ],
                    ],
                ],
            ],
        ],
        'terpecahkan' => [
            'label' => 'TIER TERPECAHKAN',
            'misi' => [
                [
                    'no' => '03',
                    'judul' => 'Jejak Kaki Misterius di Taman Sekolah',
                    'bukti' => [
                        [
                            'kode' => '#C-06',
                            'lokasi' => 'TERENKRIPSI',
                            'judul' => 'Catatan Sandi Angka',
                            'desc' => 'Tertulis kode: 15-25-5-14',
                            'icon' => '🔐',
                        ],
                    ],
                ],
            ],
        ],
    ];
    // Total misi, dihitung otomatis untuk tombol "Semua"
    $totalMisi = collect($tiers)->sum(fn($t) => count($t['misi']));
@endphp

<section class="pb">

    {{-- ========== HEADER: JUDUL + TOMBOL FILTER ========== --}}
    <div class="pb-head">
        <div>
            {{-- [TEKS] Label kecil merah di atas judul --}}
            <div class="pb-eyebrow">// ANALISIS FORENSIK JUNIOR</div>
            {{-- [TEKS] Judul section --}}
            <h2 class="pb-title">Papan Bukti Klub</h2>
            {{-- [TEKS] Petunjuk singkat --}}
            <p class="pb-hint">Pilih tier, pilih misi, lalu klik kartu bukti untuk membaca laporan lab!</p>
        </div>

        {{-- [TEKS] Tombol filter tier. data-filter harus sama dengan kunci $tiers --}}
        <div class="pb-filters">
            <button type="button" class="pb-chip active" data-filter="semua">Semua ({{ $totalMisi }} misi)</button>
            <button type="button" class="pb-chip" data-filter="mudah">Mudah</button>
            <button type="button" class="pb-chip" data-filter="sedang">Sedang</button>
            <button type="button" class="pb-chip pb-chip-solved" data-filter="terpecahkan">Terpecahkan</button>
        </div>
    </div>

    {{-- ========== LAPIS 1: TIER ==========
         <details> = panel lipat bawaan HTML, tanpa JavaScript.
         Tambahkan atribut "open" kalau mau terbuka dari awal. --}}
    @foreach ($tiers as $tier => $data)
        <details class="pb-tier pb-tier-{{ $tier }}" data-tier="{{ $tier }}">

            {{-- Bagian yang selalu terlihat: klik untuk buka/tutup tier --}}
            <summary>
                <span class="pb-tier-name">{{ $data['label'] }}</span>
                <span class="pb-count">{{ count($data['misi']) }} misi</span>
                <span class="pb-arrow">▾</span>
            </summary>

            <div class="pb-misi-list">

                {{-- ========== LAPIS 2: MISI (di dalam tier) ========== --}}
                @foreach ($data['misi'] as $m)
                    <details class="pb-misi">

                        <summary>
                            {{-- [TEKS] Nomor kasus (merah) + judul misi + jumlah bukti --}}
                            <span class="pb-misi-no">KASUS #{{ $m['no'] }}</span>
                            <span class="pb-misi-judul">{{ $m['judul'] }}</span>
                            <span class="pb-count">{{ count($m['bukti']) }} bukti</span>
                            <span class="pb-arrow">▾</span>
                        </summary>

                        {{-- ========== LAPIS 3: KARTU BUKTI (clue) ========== --}}
                        <div class="pb-grid">
                            @foreach ($m['bukti'] as $b)
                                {{-- data-* dipakai JavaScript untuk mengisi modal laporan --}}
                                <article class="pb-card" data-judul="{{ $b['judul'] }}"
                                    data-kode="BUKTI {{ $b['kode'] }}"
                                    data-laporan="{{ $b['laporan'] ?? 'Laporan lab dummy: belum ada hasil pemeriksaan untuk bukti ini.' }}">

                                    {{-- [GAMBAR] Kotak foto bukti. Ganti isinya dengan:
                                         <img src="{{ asset('images/bukti-a01.png') }}" alt="{{ $b['judul'] }}"> --}}
                                    <div class="pb-photo">{{ $b['icon'] }}</div>

                                    {{-- [TEKS] Kode bukti (kiri) + lokasi penemuan (kanan) --}}
                                    <div class="pb-meta">
                                        <span class="pb-kode">BUKTI {{ $b['kode'] }}</span>
                                        <span class="pb-lokasi">{{ $b['lokasi'] }}</span>
                                    </div>

                                    {{-- [TEKS] Nama bukti --}}
                                    <h4 class="pb-card-title">{{ $b['judul'] }}</h4>

                                    {{-- [TEKS] Deskripsi singkat --}}
                                    <p class="pb-card-desc">{{ $b['desc'] }}</p>

                                    <span class="pb-open">🔍 BACA LAPORAN</span>
                                </article>
                            @endforeach
                        </div>
                    </details>
                @endforeach

            </div>
        </details>
    @endforeach

    {{-- ========== MODAL LAPORAN LAB ========== --}}
    <div class="pb-modal" id="pbModal" hidden>
        <div class="pb-modal-box">
            <button type="button" class="pb-close" id="pbClose" aria-label="Tutup">✕</button>
            {{-- Tiga elemen ini diisi otomatis oleh JavaScript dari data-* kartu --}}
            <div class="pb-modal-kode" id="pbModalKode"></div>
            <h3 id="pbModalJudul"></h3>
            <p id="pbModalLaporan"></p>
        </div>
    </div>
</section>

