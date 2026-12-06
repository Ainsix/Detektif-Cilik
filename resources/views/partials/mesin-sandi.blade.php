<section class="ms">

    {{-- ========== HEADER: JUDUL + KOTAK KUNCI SANDI ========== --}}
    <div class="ms-head">
        <div>
            {{-- [TEKS] Label kecil emas di atas judul --}}
            <div class="ms-eyebrow">// PERANGKAT KRIPTOGRAFI JUNIOR</div>
            {{-- [TEKS] Judul section --}}
            <h2 class="ms-title">Mesin Kode Rahasia (Sandi A=1 – Z=26)</h2>
        </div>
        {{-- [TEKS] Kotak petunjuk kunci sandi di kanan atas --}}
        <div class="ms-key">KUNCI SANDI: A=1, B=2, C=3 ... Z=26</div>
    </div>

    <div class="ms-grid">

        {{-- ========== PANEL 1: SANDIKAN (teks -> angka) ========== --}}
        <div class="ms-panel ms-gold">
            <div class="ms-panel-top">
                {{-- [TEKS] Judul panel + ikon (emoji sementara, ganti SVG kalau mau) --}}
                <h3>🔒 1. Sandikan Pesan Rahasia</h3>
                {{-- [TEKS] Label arah konversi --}}
                <span class="ms-dir">TEKS → ANGKA</span>
            </div>

            {{-- [TEKS] Petunjuk singkat --}}
            <p class="ms-desc">Ketik kata rahasia untuk diubah menjadi kode angka telegraf:</p>

            {{-- [TEKS] Kolom input. placeholder = contoh yang tampil saat kosong --}}
            <input type="text" id="msInTeks" class="ms-input" placeholder="CONTOH: MISI SELESAI" autocomplete="off">

            {{-- Kotak hasil. Isi #msOutAngka diubah otomatis oleh JavaScript --}}
            <div class="ms-out">
                {{-- [TEKS] Label kotak hasil --}}
                <div class="ms-out-label">KELUARAN SANDI ANGKA:</div>
                <div class="ms-out-value" id="msOutAngka">...</div>
            </div>
        </div>

        {{-- ========== PANEL 2: PECAHKAN (angka -> teks) ========== --}}
        <div class="ms-panel ms-purple">
            <div class="ms-panel-top">
                {{-- [TEKS] Judul panel + ikon --}}
                <h3>🗝️ 2. Pecahkan Kode Angka</h3>
                <span class="ms-dir">ANGKA → TEKS</span>
            </div>

            {{-- [TEKS] Petunjuk singkat --}}
            <p class="ms-desc">Masukkan angka yang dipisah tanda strip (-) untuk membaca sandi:</p>

            {{-- [TEKS] Kolom input angka --}}
            <input type="text" id="msInAngka" class="ms-input" placeholder="Contoh: 15-25-5-14" autocomplete="off">

            <div class="ms-out">
                {{-- [TEKS] Label kotak hasil --}}
                <div class="ms-out-label">HASIL TERJEMAHAN:</div>
                <div class="ms-out-value" id="msOutTeks">...</div>
            </div>
        </div>
    </div>
</section>

<style>
    .ms {
        margin: 30px 36px 70px;
        padding: 50px 52px;
        font-family: 'Courier Prime', monospace;
        color: #e5e7eb;
        background: #0f1119;
        border: 1px solid #1c1e2a;
        border-radius: 8px;
    }

    /* Header */
    .ms-head {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        flex-wrap: wrap;
        gap: 20px;
        padding-bottom: 26px;
        margin-bottom: 30px;
        border-bottom: 1px solid #1c1e2a;
    }

    .ms-eyebrow {
        color: #d9a441;
        font-size: .8rem;
        letter-spacing: 2px;
        margin-bottom: 8px;
    }

    .ms-title {
        font-family: 'Special Elite', monospace;
        font-size: 2.2rem;
        margin: 0;
        color: #f3f4f6;
    }

    .ms-key {
        color: #d9a441;
        font-size: .8rem;
        letter-spacing: 1px;
        padding: 12px 18px;
        background: #14110a;
        border: 1px solid #6b5420;
        border-radius: 4px;
    }

    /* Dua panel berdampingan */
    .ms-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 40px;
    }

    .ms-panel {
        padding: 26px 26px 30px;
        background: #0a0b11;
        border: 1px solid #1c1e2a;
        border-radius: 6px;
    }

    .ms-panel-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
    }

    .ms-panel h3 {
        font-family: 'Special Elite', monospace;
        font-size: 1.4rem;
        margin: 0;
        font-weight: 400;
    }

    .ms-dir {
        color: #7fb3d5;
        font-size: .72rem;
        letter-spacing: 1px;
        white-space: nowrap;
    }

    .ms-desc {
        font-size: .85rem;
        color: #aab0bd;
        margin: 16px 0 18px;
    }

    /* Warna tema tiap panel: emas (kiri) dan ungu (kanan) */
    .ms-gold h3 {
        color: #d9a441;
    }

    .ms-purple h3 {
        color: #c084fc;
    }

    /* Kolom input */
    .ms-input {
        width: 100%;
        box-sizing: border-box;
        font-family: 'Courier Prime', monospace;
        font-size: 1.1rem;
        letter-spacing: 1px;
        padding: 18px 20px;
        color: #e5e7eb;
        background: #11131c;
        border: 1px solid #2a2d3b;
        border-radius: 6px;
        outline: none;
        transition: .2s;
    }

    .ms-input::placeholder {
        color: #6b7080;
    }

    .ms-gold .ms-input:focus {
        border-color: #d9a441;
        box-shadow: 0 0 10px rgba(217, 164, 65, .3);
    }

    .ms-purple .ms-input:focus {
        border-color: #c084fc;
        box-shadow: 0 0 10px rgba(192, 132, 252, .35);
    }

    /* Kotak hasil (garis putus-putus) */
    .ms-out {
        margin-top: 20px;
        padding: 18px 20px;
        min-height: 70px;
        border-radius: 6px;
        border: 1px dashed;
    }

    .ms-gold .ms-out {
        border-color: #6b5420;
    }

    .ms-purple .ms-out {
        border-color: #5b3fa0;
    }

    .ms-out-label {
        font-size: .7rem;
        letter-spacing: 1px;
        color: #9ca3af;
        margin-bottom: 10px;
    }

    .ms-out-value {
        font-size: 1.3rem;
        letter-spacing: 2px;
        word-break: break-word;
    }

    .ms-gold .ms-out-value {
        color: #d9a441;
    }

    .ms-purple .ms-out-value {
        color: #c084fc;
    }

    @media (max-width: 992px) {
        .ms-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 640px) {
        .ms {
            margin: 20px 12px 50px;
            padding: 28px 18px;
        }

        .ms-title {
            font-size: 1.6rem;
        }
    }
</style>

<script>
    /* ===== 1. SANDIKAN: teks -> angka =====
       Huruf diubah jadi angka (A=1 ... Z=26), antar huruf dipisah "-",
       antar kata dipisah " / ". Karakter selain huruf diabaikan. */
    const msInTeks = document.getElementById('msInTeks');
    const msOutAngka = document.getElementById('msOutAngka');

    msInTeks.addEventListener('input', function() {
        const kata = this.value.toUpperCase().split(/\s+/).filter(Boolean);

        const hasil = kata.map(function(k) {
            return k.split('')
                .filter(h => h >= 'A' && h <= 'Z') // ambil huruf A-Z saja
                .map(h => h.charCodeAt(0) - 64) // 'A' = kode 65, jadi dikurangi 64 -> 1
                .join('-');
        }).filter(Boolean).join(' / ');

        msOutAngka.textContent = hasil || '...'; // kosong -> tampil titik-titik
    });

    /* ===== 2. PECAHKAN: angka -> teks =====
       Angka dipisah "-" (antar huruf), kata dipisah "/" . Angka di luar 1-26 jadi "?". */
    const msInAngka = document.getElementById('msInAngka');
    const msOutTeks = document.getElementById('msOutTeks');

    msInAngka.addEventListener('input', function() {
        const kata = this.value.split('/').map(k => k.trim()).filter(Boolean);

        const hasil = kata.map(function(k) {
            return k.split('-').map(function(n) {
                const angka = parseInt(n, 10);
                if (isNaN(angka)) return ''; // abaikan sisa kosong
                return (angka >= 1 && angka <= 26) ? String.fromCharCode(angka + 64) : '?';
            }).join('');
        }).join(' ');

        msOutTeks.textContent = hasil || '...';
    });
</script>
