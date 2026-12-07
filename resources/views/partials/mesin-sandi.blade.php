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
