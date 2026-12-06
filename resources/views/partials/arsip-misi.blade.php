{{-- ========== DATA DUMMY ==========
     [DATA] Nanti ganti array ini dengan data dari database,
     misalnya $missions yang dikirim dari Controller (Mission::all()).
     Kunci 'level' dipakai juga untuk filter tombol di atas kartu. --}}
@php
    $cases = [
        [
            'no' => '01',
            'level' => 'mudah',
            'judul' => 'Misteri sperma luber',
            'desc' => 'ketahuan di lab 25 ada sperma luber di lantai, punya siapakah itu',
            'solved' => false,
        ],
        [
            'no' => '02',
            'level' => 'sedang',
            'judul' => 'celana awi ketinggalan di lab TA',
            'desc' => 'Ini deskripsi dummy kasus kedua, awi lupa celananya di lab TA dan sekarang malah ilang',
            'solved' => false,
        ],
        [
            'no' => '03',
            'level' => 'terpecahkan',
            'judul' => 'spion kiri zikri ilang',
            'desc' => 'Ini deskripsi dummy kasus ketiga, spion zikri ilang dan ada tisu sperma di dashboard nya',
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
                <a href="#" class="arsip-btn">🔍 PERIKSA &amp; TEBAK PELAKU</a>
            </article>
        @endforeach
    </div>
</section>

<style>
    .arsip {
        padding: 40px 36px 70px;
        font-family: 'Courier Prime', monospace;
        color: #e5e7eb;
    }

    /* Header */
    .arsip-head {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        flex-wrap: wrap;
        gap: 20px;
        padding-bottom: 22px;
        margin-bottom: 28px;
        border-bottom: 1px solid #1c1e2a;
    }

    .arsip-eyebrow {
        color: #d9a441;
        font-size: .8rem;
        letter-spacing: 2px;
        margin-bottom: 6px;
    }

    .arsip-title {
        font-family: 'Special Elite', monospace;
        font-size: 2.3rem;
        margin: 0;
        color: #f3f4f6;
    }

    /* Tombol filter */
    .arsip-filters {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
    }

    .arsip-chip {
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

    .arsip-chip:hover {
        border-color: #d9a441;
    }

    .arsip-chip-solved {
        border-color: #d9a441;
    }

    .arsip-chip.active {
        background: #d9a441;
        color: #1a1305;
        border-color: #d9a441;
    }

    /* Grid 3 kolom */
    .arsip-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 30px;
    }

    /* Kartu kertas krem */
    .arsip-card {
        display: flex;
        flex-direction: column;
        padding: 30px;
        border-radius: 6px;
        color: #1a1a1a;
        background:
            repeating-linear-gradient(0deg, rgba(0, 0, 0, .04) 0 2px, transparent 2px 5px),
            radial-gradient(ellipse at center, #eee3c6 0%, #d9ccaa 100%);
        box-shadow: 0 8px 22px rgba(0, 0, 0, .5);
    }

    .arsip-card-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: .8rem;
    }

    .arsip-no {
        color: #a52a2a;
        font-weight: 700;
        letter-spacing: 1px;
    }

    .arsip-level {
        background: #d4cfc4;
        border: 1px solid #b3ad9e;
        padding: 4px 10px;
        border-radius: 3px;
    }

    /* Stempel miring */
    .arsip-stamp {
        align-self: flex-start;
        margin-top: 14px;
        transform: rotate(-3deg);
        color: #a52a2a;
        border: 3px solid #a52a2a;
        padding: 4px 10px;
        font-family: 'Special Elite', monospace;
        font-size: .8rem;
        letter-spacing: 2px;
    }

    .arsip-card-title {
        font-family: 'Special Elite', monospace;
        font-size: 1.5rem;
        line-height: 1.3;
        margin: 18px 0 12px;
    }

    .arsip-card-desc {
        font-size: 1rem;
        line-height: 1.6;
        margin: 0 0 28px;
    }

    /* Tombol di dasar kartu (margin-top:auto = selalu menempel di bawah) */
    .arsip-btn {
        margin-top: auto;
        text-align: center;
        text-decoration: none;
        background: #1c1612;
        color: #d9a441;
        font-weight: 700;
        letter-spacing: 1px;
        font-size: .85rem;
        padding: 16px;
        border-radius: 4px;
        transition: .2s;
    }

    .arsip-btn:hover {
        background: #2b211a;
    }

    /* Layar menengah dan HP */
    @media (max-width: 992px) {
        .arsip-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 640px) {
        .arsip-grid {
            grid-template-columns: 1fr;
        }

        .arsip {
            padding: 30px 18px;
        }
    }
</style>

<script>
    /* Filter kartu: klik tombol, tampilkan hanya kartu dengan data-level yang cocok */
    document.querySelectorAll('.arsip-chip').forEach(function(chip) {
        chip.addEventListener('click', function() {
            const filter = this.dataset.filter;

            document.querySelectorAll('.arsip-chip').forEach(c => c.classList.remove('active'));
            this.classList.add('active');

            document.querySelectorAll('.arsip-card').forEach(function(card) {
                const cocok = filter === 'semua' || card.dataset.level === filter;
                card.style.display = cocok ? 'flex' : 'none';
            });
        });
    });
</script>
