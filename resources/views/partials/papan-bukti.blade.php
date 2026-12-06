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

<style>
    .pb {
        padding: 30px 36px 70px;
        font-family: 'Courier Prime', monospace;
        color: #e5e7eb;
    }

    /* Header + filter */
    .pb-head {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        flex-wrap: wrap;
        gap: 20px;
        padding-bottom: 22px;
        margin-bottom: 24px;
        border-bottom: 1px solid #1c1e2a;
    }

    .pb-eyebrow {
        color: #a52a2a;
        font-size: .8rem;
        letter-spacing: 2px;
        margin-bottom: 6px;
    }

    .pb-title {
        font-family: 'Special Elite', monospace;
        font-size: 2.3rem;
        margin: 0;
        color: #f3f4f6;
    }

    .pb-hint {
        color: #7fb3d5;
        margin: 8px 0 0;
    }

    .pb-filters {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
    }

    .pb-chip {
        font-family: 'Courier Prime', monospace;
        font-weight: 700;
        background: #11121a;
        color: #e5e7eb;
        border: 1px solid #2a2d3b;
        border-radius: 4px;
        padding: 10px 18px;
        cursor: pointer;
        transition: .2s;
    }

    .pb-chip:hover {
        border-color: #d9a441;
    }

    .pb-chip-solved {
        border-color: #d9a441;
    }

    .pb-chip.active {
        background: #d9a441;
        color: #1a1305;
        border-color: #d9a441;
    }

    /* Ciri umum panel lipat: sembunyikan segitiga bawaan, putar panah saat terbuka */
    .pb summary {
        display: flex;
        align-items: center;
        gap: 14px;
        cursor: pointer;
        list-style: none;
    }

    .pb summary::-webkit-details-marker {
        display: none;
    }

    .pb-arrow {
        margin-left: auto;
        color: #9ca3af;
        transition: transform .2s;
    }

    details[open]>summary>.pb-arrow {
        transform: rotate(180deg);
    }

    .pb-count {
        color: #9ca3af;
        font-size: .85rem;
    }

    /* Lapis 1: tier */
    .pb-tier {
        margin-bottom: 14px;
        background: #11121a;
        border: 1px solid #2a2d3b;
        border-left: 5px solid #d9a441;
        border-radius: 6px;
    }

    .pb-tier-sedang {
        border-left-color: #f59e0b;
    }

    .pb-tier-terpecahkan {
        border-left-color: #22c55e;
    }

    .pb-tier>summary {
        padding: 18px 22px;
    }

    .pb-tier-name {
        font-family: 'Special Elite', monospace;
        font-size: 1.2rem;
        letter-spacing: 2px;
        color: #d9a441;
    }

    .pb-tier-terpecahkan .pb-tier-name {
        color: #86efac;
    }

    /* Lapis 2: daftar misi di dalam tier */
    .pb-misi-list {
        padding: 4px 22px 22px;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .pb-misi {
        background: #181a24;
        border: 1px solid #2a2d3b;
        border-radius: 5px;
    }

    .pb-misi>summary {
        padding: 14px 18px;
    }

    .pb-misi:hover {
        border-color: #d9a441;
    }

    .pb-misi-no {
        color: #f87171;
        font-weight: 700;
        font-size: .8rem;
        letter-spacing: 1px;
        white-space: nowrap;
    }

    .pb-misi-judul {
        font-family: 'Special Elite', monospace;
        font-size: 1.1rem;
        color: #f3f4f6;
    }

    /* Lapis 3: grid kartu bukti di dalam misi */
    .pb-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 24px;
        padding: 10px 18px 22px;
    }

    .pb-card {
        display: flex;
        flex-direction: column;
        cursor: pointer;
        padding: 20px;
        color: #1a1a1a;
        border-radius: 6px;
        background:
            repeating-linear-gradient(0deg, rgba(0, 0, 0, .04) 0 2px, transparent 2px 5px),
            radial-gradient(ellipse at center, #eee3c6 0%, #d9ccaa 100%);
        box-shadow: 0 6px 16px rgba(0, 0, 0, .5);
        transition: transform .2s, box-shadow .2s;
    }

    .pb-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 24px rgba(0, 0, 0, .65);
    }

    .pb-photo {
        height: 110px;
        margin-bottom: 12px;
        display: grid;
        place-items: center;
        font-size: 2.4rem;
        background: #141a2a;
        border-radius: 3px;
    }

    .pb-photo img {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
    }

    .pb-meta {
        display: flex;
        justify-content: space-between;
        font-size: .72rem;
        letter-spacing: 1px;
    }

    .pb-kode {
        color: #a52a2a;
        font-weight: 700;
    }

    .pb-lokasi {
        color: #5a5446;
    }

    .pb-card-title {
        font-family: 'Special Elite', monospace;
        font-size: 1.2rem;
        margin: 8px 0 6px;
    }

    .pb-card-desc {
        font-size: .85rem;
        line-height: 1.5;
        margin: 0 0 16px;
    }

    .pb-open {
        margin-top: auto;
        text-align: center;
        background: #1c1612;
        color: #d9a441;
        font-weight: 700;
        font-size: .78rem;
        letter-spacing: 1px;
        padding: 11px;
        border-radius: 4px;
    }

    /* Modal laporan */
    .pb-modal {
        position: fixed;
        inset: 0;
        z-index: 50;
        display: grid;
        place-items: center;
        background: rgba(0, 0, 0, .75);
    }

    .pb-modal[hidden] {
        display: none;
    }

    .pb-modal-box {
        position: relative;
        width: min(520px, 90vw);
        padding: 34px 30px;
        color: #1a1a1a;
        background: radial-gradient(ellipse at center, #eee3c6 0%, #d9ccaa 100%);
        border-radius: 6px;
        box-shadow: 0 20px 50px rgba(0, 0, 0, .7);
    }

    .pb-modal-kode {
        color: #a52a2a;
        font-weight: 700;
        letter-spacing: 2px;
        font-size: .8rem;
    }

    .pb-modal-box h3 {
        font-family: 'Special Elite', monospace;
        font-size: 1.6rem;
        margin: 8px 0 12px;
    }

    .pb-close {
        position: absolute;
        top: 10px;
        right: 12px;
        background: none;
        border: 0;
        font-size: 1.2rem;
        cursor: pointer;
        color: #3a3328;
    }

    @media (max-width: 992px) {
        .pb-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 640px) {
        .pb {
            padding: 24px 16px;
        }

        .pb-grid {
            grid-template-columns: 1fr;
        }

        .pb-misi>summary {
            flex-wrap: wrap;
        }
    }
</style>

<script>
    /* Filter tier: klik tombol, tampilkan hanya tier yang cocok (langsung terbuka) */
    document.querySelectorAll('.pb-chip').forEach(function(chip) {
        chip.addEventListener('click', function() {
            const filter = this.dataset.filter;

            document.querySelectorAll('.pb-chip').forEach(c => c.classList.remove('active'));
            this.classList.add('active');

            document.querySelectorAll('.pb-tier').forEach(function(t) {
                const cocok = filter === 'semua' || t.dataset.tier === filter;
                t.style.display = cocok ? '' : 'none';
                if (filter !== 'semua' && cocok) t.open = true;
            });
        });
    });

    /* Klik kartu bukti: isi modal dari data-* kartu, lalu tampilkan */
    const pbModal = document.getElementById('pbModal');
    document.querySelectorAll('.pb-card').forEach(function(card) {
        card.addEventListener('click', function() {
            document.getElementById('pbModalKode').textContent = this.dataset.kode;
            document.getElementById('pbModalJudul').textContent = this.dataset.judul;
            document.getElementById('pbModalLaporan').textContent = this.dataset.laporan;
            pbModal.hidden = false;
        });
    });

    /* Tutup modal: tombol X, klik area gelap, atau tekan Esc */
    document.getElementById('pbClose').addEventListener('click', () => pbModal.hidden = true);
    pbModal.addEventListener('click', e => {
        if (e.target === pbModal) pbModal.hidden = true;
    });
    document.addEventListener('keydown', e => {
        if (e.key === 'Escape') pbModal.hidden = true;
    });
</script>
