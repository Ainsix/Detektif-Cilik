{{--
    |--------------------------------------------------------------------------
    | View: cases.play
    |--------------------------------------------------------------------------
    | Halaman bermain satu misi detektif. Pemain menyeret benda dari Tas Bukti
    | ke titik zona pada gambar TKP untuk menemukan petunjuk.
    |
    | Variabel dari controller:
    |   @var int   $id       Nomor kasus
    |   @var array $level    Data level (title, intro, bg_image, props, zones,
    |                        items, rules, hints, fallback, banner_top/bottom)
    |   @var bool  $isSolved Status kasus sudah selesai atau belum
--}}
@extends('layouts.app')

@section('hideNavbar', true)

@section('title', $level['title'] . ' - Klub Detektif Cilik')

@section('content')
<style>
    .dc-play {
        max-width: 1180px;
        margin: 0 auto;
        padding: 24px 20px 60px;
        font-family: 'Courier Prime', monospace;
        color: #f3f4f6;
    }

    /* Header: tombol kembali, judul, tombol petunjuk */
    .dc-head {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        flex-wrap: wrap;
        gap: 16px;
        margin-bottom: 14px;
    }

    .dc-back {
        display: inline-block;
        margin-bottom: 6px;
        color: #d9a441;
        text-decoration: none;
        font-size: 0.85rem;
        font-weight: 700;
    }
    .dc-back:hover { text-decoration: underline; }

    .dc-title {
        margin: 0;
        font-family: 'Special Elite', monospace;
        font-size: 1.7rem;
        color: #f8fafc;
    }

    .dc-hint-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 9px 16px;
        background: #facc15;
        color: #1c1917;
        border: 2px solid #ca8a04;
        border-radius: 6px;
        font: 700 0.85rem 'Courier Prime', monospace;
        cursor: pointer;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.35);
    }
    .dc-hint-btn:hover { background: #fde047; }
    .dc-hint-icon {
        width: 24px;
        height: 24px;
        object-fit: contain;
        image-rendering: pixelated;
        flex-shrink: 0;
    }

    /* Teks pengantar misi */
    .dc-intro {
        margin: 0 0 20px;
        padding: 12px 16px;
        background: #141622;
        border-left: 4px solid #d9a441;
        border-radius: 4px;
        color: #cbd5e1;
        font-size: 0.92rem;
        line-height: 1.55;
    }

    /* Grid utama: panggung TKP (kiri) + buku catatan (kanan) */
    .dc-grid {
        display: grid;
        grid-template-columns: 1fr 310px;
        gap: 20px;
        align-items: stretch;
    }

    /* Panggung TKP */
    .dc-stage {
        position: relative;
        aspect-ratio: 16 / 10;
        overflow: hidden;
        border: 3px solid #3f2814;
        border-radius: 12px;
        background: #1e1e1e;
        box-shadow: 0 14px 34px rgba(0, 0, 0, 0.6);
    }

    .tkp-bg {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        image-rendering: pixelated;
        pointer-events: none;
        z-index: 0;
    }

    .tkp-prop {
        position: absolute;
        height: auto;
        image-rendering: pixelated;
        filter: drop-shadow(0 3px 3px rgba(0, 0, 0, 0.55));
        pointer-events: none;
        z-index: 1;
    }

    /* Banner miring di pojok kiri atas */
    .dc-banner {
        position: absolute;
        left: 2.2%;
        top: 3%;
        z-index: 3;
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 2px;
        pointer-events: none;
        transform: rotate(-3deg);
    }
    .dc-banner span {
        padding: 3px 12px;
        font: 900 clamp(0.8rem, 2vw, 1.25rem) system-ui, sans-serif;
        letter-spacing: 1px;
        border: 2px solid #0d0e14;
        box-shadow: 3px 3px 0 rgba(0, 0, 0, 0.45);
        transform: skewX(-10deg);
    }
    .dc-banner-y { background: #ffc107; color: #1a1305; }
    .dc-banner-b { margin-left: 14px; background: #1ea7ff; color: #fff; }

    /* Titik Zona Interaksi (Tersembunyi di semua misi sampai item mulai dipencet/diseret) */
    .dc-zone {
        position: absolute;
        z-index: 4;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 10px;
        background: rgba(15, 23, 42, 0.78);
        color: #ffffff;
        border: 1.5px dashed rgba(255, 255, 255, 0.75);
        border-radius: 999px;
        font-size: 0.78rem;
        font-weight: 700;
        white-space: nowrap;
        text-shadow:
            0 1px 3px rgba(0, 0, 0, 0.95),
            0 0 6px rgba(0, 0, 0, 0.9);
        transform: translate(-50%, -50%) scale(0.92);
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.18s ease, transform 0.15s ease, background 0.15s ease, border-color 0.15s ease;
    }

    /* Muncul saat item dari Tas Bukti dipencet atau diseret */
    .dc-stage.dragging-active .dc-zone {
        opacity: 1;
        pointer-events: auto;
        transform: translate(-50%, -50%) scale(1);
    }

    .dc-stage.dragging-active .dc-zone.over {
        background: rgba(217, 164, 65, 0.95);
        color: #141008;
        border: 1.5px solid #ffd54f;
        text-shadow: none;
        box-shadow: 0 0 16px rgba(217, 164, 65, 0.9);
        transform: translate(-50%, -50%) scale(1.12);
    }

    .dc-zone.shake {
        opacity: 1;
        animation: dc-shake 0.35s ease;
    }
    @keyframes dc-shake {
        0%, 100% { transform: translate(-50%, -50%); }
        25% { transform: translate(calc(-50% - 6px), -50%); }
        75% { transform: translate(calc(-50% + 6px), -50%); }
    }

    /* Zona Misi 01 (Kantin) */
    .dc-zone[data-zone="meja_kue"]        { left: 48.5%; top: 53.5%; }
    .dc-zone[data-zone="jejak_lantai"]    { left: 32.5%; top: 68.0%; }
    .dc-zone[data-zone="keranjang_tidur"] { left: 11.5%; top: 93.5%; }

    /* Zona Misi 02 (Kelas - koordinat awal) */
    .dc-zone[data-zone="cctv"]      { left: 81%; top: 44%; }
    .dc-zone[data-zone="rak"]       { left: 26%; top: 68%; }
    .dc-zone[data-zone="meja_guru"] { left: 54%; top: 73%; }
    .dc-zone[data-zone="meja_awi"]  { left: 13%; top: 92%; }
    .dc-zone[data-zone="kolong"]    { left: 53%; top: 92%; }
    .dc-zone[data-zone="meja_budi"] { left: 87%; top: 92%; }

    /* Koordinat Zona Misi 03 (Lorong) */
    .dc-zone[data-zone="catatan_lorong"]  { left: 45.8%; top: 87.0%; }
    .dc-zone[data-zone="hp_lorong"]       { left: 73.3%; top: 67.5%; }
    .dc-zone[data-zone="tas_lorong"]      { left: 86.8%; top: 92.5%; }

    /* Koordinat Zona Misi 04 (Ruang Tamu - pas di atas permukaan lemari & kue) */
    .dc-zone[data-zone="kue_tamu"]        { left: 42.2%; top: 67.5%; }
    .dc-zone[data-zone="jam_tamu"]        { left: 81.3%; top: 34.0%; }

    /* Buku Catatan Kertas (Kanan) */
    .dc-notes {
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        padding: 20px;
        color: #1c1917;
        background:
            repeating-linear-gradient(0deg, rgba(0, 0, 0, 0.04) 0 2px, transparent 2px 24px),
            radial-gradient(ellipse at center, #f3e8cc 0%, #dfd0aa 100%);
        border: 2px solid #b8a67e;
        border-radius: 10px;
        box-shadow: 0 10px 24px rgba(0, 0, 0, 0.45);
    }
    .dc-notes h2 {
        display: flex;
        align-items: center;
        gap: 8px;
        margin: 0 0 6px;
        font-family: 'Special Elite', monospace;
        font-size: 1.2rem;
        color: #7c2d12;
    }
    .dc-notes-icon {
        width: 28px;
        height: 28px;
        object-fit: contain;
        image-rendering: pixelated;
        flex-shrink: 0;
    }
    .dc-notes-sub {
        margin: 0 0 14px;
        font-size: 0.78rem;
        color: #57534e;
    }
    .dc-notes-list {
        margin: 0;
        padding-left: 18px;
        display: flex;
        flex-direction: column;
        gap: 10px;
        font-size: 0.85rem;
        line-height: 1.45;
    }
    .dc-notes-list li.empty {
        list-style: none;
        margin-left: -18px;
        color: #78716c;
        font-style: italic;
    }

    /* Tombol Menuju Halaman Tersangka */
    .dc-suspect-link {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        width: 100%;
        margin-top: 18px;
        padding: 12px 14px;
        background: #1c1612;
        color: #facc15;
        border: 2px solid #7c2d12;
        border-radius: 6px;
        font: 700 0.82rem 'Courier Prime', monospace;
        letter-spacing: 0.5px;
        text-align: center;
        text-decoration: none;
        transition: background 0.15s, transform 0.15s;
    }
    .dc-suspect-link:hover {
        background: #7c2d12;
        color: #ffffff;
        transform: translateY(-2px);
    }
    .dc-suspect-icon {
        width: 30px;
        height: 30px;
        object-fit: contain;
        image-rendering: pixelated;
        flex-shrink: 0;
    }

    /* Kotak Dialog/Komentar Detektif */
    .dc-say {
        margin-top: 14px;
        padding: 12px 16px;
        background: #181a24;
        border: 1.5px solid #d9a441;
        border-radius: 8px;
        color: #fef08a;
        font-size: 0.9rem;
        min-height: 46px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .dc-say:empty { display: none; }
    .dc-say-icon {
        width: 24px;
        height: 24px;
        object-fit: contain;
        image-rendering: pixelated;
        flex-shrink: 0;
    }

    /* Tas Bukti (Bawah Penuh) */
    .dc-tray {
        margin-top: 18px;
        padding: 16px 20px;
        background: #141622;
        border: 2px solid #2b3044;
        border-radius: 10px;
    }
    .dc-tray-title {
        display: flex;
        align-items: center;
        gap: 8px;
        margin: 0 0 12px;
        color: #d9a441;
        font-size: 0.82rem;
        font-weight: 700;
        letter-spacing: 0.5px;
    }
    .dc-tray-icon {
        width: 26px;
        height: 26px;
        object-fit: contain;
        image-rendering: pixelated;
        flex-shrink: 0;
    }
    .dc-bag {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
    }
    .dc-bag-item {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 6px;
        min-width: 108px;
        padding: 12px 14px;
        background: #1f2333;
        border: 2px solid #475569;
        border-radius: 10px;
        color: #f1f5f9;
        font-size: 0.78rem;
        font-weight: 700;
        cursor: grab;
        user-select: none;
        touch-action: none;
        transition: transform 0.15s, border-color 0.15s;
    }
    .dc-bag-item:hover {
        border-color: #d9a441;
        transform: translateY(-3px);
    }
    .dc-bag-item.hide { display: none; }
    .dc-bag-item.is-drag { opacity: 0.4; }

    .bag-item-photo {
        width: 46px;
        height: 46px;
        object-fit: contain;
        image-rendering: pixelated;
        filter: drop-shadow(0 2px 3px rgba(0, 0, 0, 0.6));
        pointer-events: none;
    }

    /* Ghost saat diseret: transparan tanpa kotak & tanpa teks */
    .dc-ghost {
        position: fixed;
        z-index: 999;
        pointer-events: none;
        background: transparent !important;
        border: none !important;
        box-shadow: none !important;
        padding: 0 !important;
        min-width: auto !important;
        opacity: 0.92;
        transform: scale(1.2) rotate(-6deg);
    }
    .dc-ghost span:last-child { display: none !important; }
    .dc-ghost .bag-item-photo {
        width: 54px;
        height: 54px;
        filter: drop-shadow(0 6px 8px rgba(0, 0, 0, 0.7));
    }

    @media (max-width: 960px) {
        .dc-grid { grid-template-columns: 1fr; }
    }
</style>

{{-- Tentukan nomor kasus: prioritas $id, lalu $level['id'], lalu parameter route --}}
@php
    $caseId = $id ?? $level['id'] ?? request()->route('id');
@endphp

<div class="dc-play">

    {{-- Header: tombol kembali, judul misi, dan tombol petunjuk --}}
    <div class="dc-head">
        <div>
            <a class="dc-back" href="{{ route('cases.index') }}">← Kembali ke Berkas Misi</a>
            <h1 class="dc-title">{{ $level['title'] }}</h1>
        </div>
        <button id="dcHint" type="button" class="dc-hint-btn">
            <img src="{{ asset('images/lampu.jpg') }}" alt="Petunjuk" class="dc-hint-icon js-remove-white" draggable="false">
            <span>Petunjuk</span>
        </button>
    </div>

    {{-- Pengantar cerita misi --}}
    <p class="dc-intro">{{ $level['intro'] }}</p>

    {{-- Grid Atas: Gambar TKP (Kiri) + Buku Catatan (Kanan) --}}
    <div class="dc-grid">

        {{-- Panggung TKP: latar, banner, properti, dan zona interaksi --}}
        <div id="dcStage" class="dc-stage" data-case="{{ $caseId }}">

            {{-- Gambar latar TKP --}}
            <img src="{{ asset($level['bg_image'] ?? 'images/kelas.jpg') }}" alt="{{ $level['title'] }}" class="tkp-bg" draggable="false">

            {{-- Banner judul misi --}}
            <div class="dc-banner" aria-hidden="true">
                <span class="dc-banner-y">{{ $level['banner_top'] ?? 'SELIDIKI' }}</span>
                <span class="dc-banner-b">{{ $level['banner_bottom'] ?? 'MISI 02' }}</span>
            </div>

            {{-- Properti dekoratif (posisi dan lebar dalam persen) --}}
            @foreach ($level['props'] ?? [] as $prop)
                <img
                    src="{{ asset($prop['image']) }}"
                    alt="{{ $prop['alt'] ?? '' }}"
                    class="tkp-prop js-remove-white"
                    style="left: {{ $prop['left'] }}%; top: {{ $prop['top'] }}%; width: {{ $prop['width'] }}%;"
                    onerror="this.style.display='none'"
                    draggable="false"
                >
            @endforeach

            {{-- Zona interaksi: target drop untuk benda dari Tas Bukti --}}
            @foreach ($level['zones'] ?? [] as $zone)
                <div class="dc-zone" data-zone="{{ $zone['id'] }}">
                    @if (!empty($zone['icon']))
                        <span>{{ $zone['icon'] }}</span>
                    @endif
                    <span>{{ $zone['label'] }}</span>
                </div>
            @endforeach
        </div>

        {{-- Buku Catatan Bukti: daftar petunjuk yang sudah ditemukan --}}
        <aside class="dc-notes">
            <div>
                <h2>
                    {{-- Ikon memakai fallback ke nama file tanpa spasi jika gambar utama gagal dimuat --}}
                    <img
                        src="{{ asset('images/' . rawurlencode('buku bukti.jpg')) }}"
                        onerror="if(!this.dataset.fb){this.dataset.fb='1';this.src='{{ asset('images/bukubukti.jpg') }}';}"
                        alt="Buku Catatan Bukti"
                        class="dc-notes-icon js-remove-white"
                        draggable="false"
                    >
                    <span>Buku Catatan Bukti</span>
                </h2>
                <p class="dc-notes-sub">Seret benda dari tas ke titik di gambar untuk memeriksa petunjuk.</p>
                <ul id="dcNotes" class="dc-notes-list">
                    <li class="empty">Belum ada petunjuk ditemukan.</li>
                </ul>
            </div>

            {{-- Tautan ke halaman pemilihan tersangka --}}
            <a href="{{ route('cases.suspects', $caseId) }}" class="dc-suspect-link">
                <img src="{{ asset('images/periksa.jpg') }}" alt="Periksa" class="dc-suspect-icon js-remove-white" draggable="false">
                <span>PERIKSA &amp; PILIH TERSANGKA →</span>
            </a>
        </aside>
    </div>

    {{-- Kotak dialog detektif (diisi lewat JavaScript, tersembunyi saat kosong) --}}
    <div id="dcSay" class="dc-say" role="status" aria-live="polite"></div>

    {{-- Tas Bukti (Bawah Penuh): benda yang bisa diseret ke zona --}}
    <section class="dc-tray">
        <h2 class="dc-tray-title">
            <img src="{{ asset('images/tasbukti.jpg') }}" alt="Tas Bukti" class="dc-tray-icon js-remove-white" draggable="false">
            <span>TAS BUKTI — seret alat detektif ke titik di dalam gambar</span>
        </h2>
        <div id="dcBag" class="dc-bag">
            @foreach ($level['items'] ?? [] as $item)
                {{-- Item dengan 'hidden' baru muncul setelah di-spawn oleh sebuah rule --}}
                <div class="dc-bag-item {{ !empty($item['hidden']) ? 'hide' : '' }}" data-item="{{ $item['id'] }}">
                    @if (!empty($item['image']))
                        {{-- Jika gambar gagal dimuat, tampilkan ikon teks sebagai cadangan --}}
                        <img
                            src="{{ asset($item['image']) }}"
                            alt="{{ $item['label'] }}"
                            class="bag-item-photo js-remove-white"
                            onerror="this.style.display='none'; this.nextElementSibling.style.display='inline';"
                            draggable="false"
                        >
                        <span style="display:none; font-size:1.8rem;">{{ $item['icon'] ?? '' }}</span>
                    @else
                        <span style="font-size:1.8rem;">{{ $item['icon'] ?? '' }}</span>
                    @endif
                    <span>{{ $item['label'] }}</span>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Slot iklan --}}
    @include('partials.iklan')
</div>

<script>
    /**
     * Data level lengkap dari server (title, zones, items, rules, hints, fallback).
     * @type {Object}
     */
    window.LEVEL = @json($level);

    /** @type {string} Kunci sessionStorage untuk menyimpan petunjuk per kasus. */
    const STORAGE_KEY = 'clues_case_' + @json($caseId);

    /** @type {string} URL ikon lampu untuk kotak petunjuk. */
    const LAMPU_ICON_URL = @json(asset('images/lampu.jpg'));

    /**
     * Menghapus latar putih dari sebuah gambar dengan flood-fill dari tepi,
     * lalu mengganti `src` gambar dengan versi PNG transparan.
     * Hanya piksel putih/abu terang yang terhubung ke tepi yang dihapus.
     *
     * @param {HTMLImageElement} imgEl Elemen gambar yang akan dibersihkan.
     * @returns {void}
     */
    function stripWhiteBackground(imgEl) {
        if (imgEl.dataset.cleaned) return;

        /** Menjalankan proses pembersihan setelah gambar siap. */
        const apply = () => {
            if (!imgEl.naturalWidth || imgEl.dataset.cleaned) return;
            imgEl.dataset.cleaned = '1';

            const w = imgEl.naturalWidth;
            const h = imgEl.naturalHeight;
            const canvas = document.createElement('canvas');
            canvas.width = w;
            canvas.height = h;
            const ctx = canvas.getContext('2d');
            ctx.drawImage(imgEl, 0, 0);

            const imgData = ctx.getImageData(0, 0, w, h);
            const data = imgData.data;
            const visited = new Uint8Array(w * h);
            const stack = [];

            // Hapus bingkai tepi gambar
            const borderMargin = Math.max(4, Math.round(Math.min(w, h) * 0.055));
            for (let y = 0; y < h; y++) {
                for (let x = 0; x < w; x++) {
                    if (x < borderMargin || x >= w - borderMargin || y < borderMargin || y >= h - borderMargin) {
                        const idx = y * w + x;
                        data[idx * 4 + 3] = 0;
                        visited[idx] = 1;
                    }
                }
            }

            /**
             * Cek apakah piksel termasuk latar (putih / abu sangat terang).
             * @param {number} idx Indeks piksel (y * lebar + x).
             * @returns {boolean}
             */
            const isBg = (idx) => {
                const p = idx * 4;
                const r = data[p], g = data[p + 1], b = data[p + 2];
                const min = Math.min(r, g, b);
                const max = Math.max(r, g, b);
                return min > 215 && (max - min) < 32;
            };

            // Titik awal flood-fill: sisi atas dan bawah
            for (let x = borderMargin; x < w - borderMargin; x++) {
                const topIdx = borderMargin * w + x;
                const botIdx = (h - 1 - borderMargin) * w + x;
                if (isBg(topIdx) && !visited[topIdx]) { stack.push(topIdx); visited[topIdx] = 1; }
                if (isBg(botIdx) && !visited[botIdx]) { stack.push(botIdx); visited[botIdx] = 1; }
            }
            // Titik awal flood-fill: sisi kiri dan kanan
            for (let y = borderMargin; y < h - borderMargin; y++) {
                const leftIdx = y * w + borderMargin;
                const rightIdx = y * w + (w - 1 - borderMargin);
                if (isBg(leftIdx) && !visited[leftIdx]) { stack.push(leftIdx); visited[leftIdx] = 1; }
                if (isBg(rightIdx) && !visited[rightIdx]) { stack.push(rightIdx); visited[rightIdx] = 1; }
            }

            // Flood-fill 4 arah: jadikan piksel latar transparan
            while (stack.length > 0) {
                const curr = stack.pop();
                data[curr * 4 + 3] = 0;
                const cx = curr % w;
                const cy = (curr - cx) / w;

                if (cx > 0 && !visited[curr - 1] && isBg(curr - 1)) { visited[curr - 1] = 1; stack.push(curr - 1); }
                if (cx < w - 1 && !visited[curr + 1] && isBg(curr + 1)) { visited[curr + 1] = 1; stack.push(curr + 1); }
                if (cy > 0 && !visited[curr - w] && isBg(curr - w)) { visited[curr - w] = 1; stack.push(curr - w); }
                if (cy < h - 1 && !visited[curr + w] && isBg(curr + w)) { visited[curr + w] = 1; stack.push(curr + w); }
            }

            ctx.putImageData(imgData, 0, 0);
            imgEl.src = canvas.toDataURL('image/png');
        };

        if (imgEl.complete) apply();
        else imgEl.addEventListener('load', apply, { once: true });
    }

    document.addEventListener('DOMContentLoaded', () => {
        // Bersihkan latar putih semua gambar bertanda .js-remove-white
        document.querySelectorAll('.js-remove-white').forEach(stripWhiteBackground);

        const level = window.LEVEL;
        const stageEl = document.getElementById('dcStage');
        const notesEl = document.getElementById('dcNotes');
        const sayEl = document.getElementById('dcSay');
        const hintBtn = document.getElementById('dcHint');

        /** @type {Set<string>} ID petunjuk yang sudah ditemukan. */
        const foundClues = new Set();

        /** @type {number} Penunjuk urutan petunjuk berikutnya. */
        let hintIndex = 0;

        /**
         * Menampilkan teks pada kotak dialog detektif.
         *
         * @param {string} text Teks yang ditampilkan (kosong = kosongkan kotak).
         * @param {boolean} [withLamp=false] Tampilkan ikon lampu di depan teks.
         * @returns {void}
         */
        function say(text, withLamp = false) {
            sayEl.innerHTML = '';
            if (!text) return;
            if (withLamp) {
                const img = document.createElement('img');
                img.src = LAMPU_ICON_URL;
                img.alt = 'Petunjuk';
                img.className = 'dc-say-icon';
                stripWhiteBackground(img);
                sayEl.appendChild(img);
            }
            const span = document.createElement('span');
            span.textContent = text;
            sayEl.appendChild(span);
        }

        /**
         * Menambahkan petunjuk ke Buku Catatan dan (opsional) menyimpannya
         * ke sessionStorage. Petunjuk yang sudah ada diabaikan.
         *
         * @param {Object} clue Data petunjuk.
         * @param {string} clue.id ID unik petunjuk.
         * @param {string} clue.text Teks petunjuk.
         * @param {boolean} [save=true] Simpan ke sessionStorage atau tidak.
         * @returns {void}
         */
        function addClue(clue, save = true) {
            if (!clue || foundClues.has(clue.id)) return;
            foundClues.add(clue.id);

            const empty = notesEl.querySelector('.empty');
            if (empty) empty.remove();
            const li = document.createElement('li');
            li.textContent = clue.text;
            notesEl.appendChild(li);

            if (save) {
                const saved = JSON.parse(sessionStorage.getItem(STORAGE_KEY) || '[]');
                if (!saved.some(c => c.id === clue.id)) {
                    saved.push(clue);
                    sessionStorage.setItem(STORAGE_KEY, JSON.stringify(saved));
                }
            }
        }

        // Pulihkan petunjuk yang tersimpan dari sesi sebelumnya
        JSON.parse(sessionStorage.getItem(STORAGE_KEY) || '[]').forEach(c => addClue(c, false));

        /**
         * Memproses benda yang dilepas pada sebuah zona.
         * Mencocokkan pasangan item + zona dengan `level.rules`, memeriksa
         * syarat (`requires`), lalu memberi petunjuk, memunculkan item
         * tersembunyi (`spawn`), dan menampilkan dialog (`say`).
         *
         * @param {string} itemId ID benda yang dilepas.
         * @param {HTMLElement} zoneEl Elemen zona tujuan.
         * @returns {void}
         */
        function handleDrop(itemId, zoneEl) {
            const zoneId = zoneEl.dataset.zone;
            const rule = (level.rules || []).find(r => r.item === itemId && r.zone === zoneId);

            // Tidak ada aturan cocok: getarkan zona dan tampilkan komentar acak
            if (!rule) {
                zoneEl.classList.add('shake');
                setTimeout(() => zoneEl.classList.remove('shake'), 400);
                const fb = level.fallback || ['Tidak ada petunjuk di titik itu!'];
                say(fb[Math.floor(Math.random() * fb.length)]);
                return;
            }

            // Syarat petunjuk sebelumnya belum terpenuhi
            if (rule.requires && !rule.requires.every(req => foundClues.has(req))) {
                zoneEl.classList.add('shake');
                setTimeout(() => zoneEl.classList.remove('shake'), 400);
                say(rule.need || 'Kumpulkan petunjuk lainnya terlebih dahulu!');
                return;
            }

            if (rule.clue) addClue(rule.clue);

            // Munculkan benda tersembunyi di Tas Bukti
            if (rule.spawn) {
                const hiddenEl = document.querySelector(`.dc-bag-item[data-item="${rule.spawn}"]`);
                if (hiddenEl) hiddenEl.classList.remove('hide');
            }

            if (rule.say) say(rule.say);
        }

        // Seret-dan-lepas benda dari Tas Bukti memakai Pointer Events
        document.querySelectorAll('.dc-bag-item').forEach(item => {
            item.addEventListener('pointerdown', e => {
                e.preventDefault();
                const itemId = item.dataset.item;

                // Buat "ghost" yang mengikuti kursor/jari
                const ghost = item.cloneNode(true);
                ghost.classList.add('dc-ghost');
                ghost.style.width = item.offsetWidth + 'px';
                document.body.appendChild(ghost);
                item.classList.add('is-drag');

                // Tampilkan semua zona saat drag dimulai
                if (stageEl) stageEl.classList.add('dragging-active');

                /**
                 * Memindahkan ghost mengikuti pointer dan menyorot zona di bawahnya.
                 * @param {PointerEvent} ev
                 * @returns {void}
                 */
                const moveGhost = (ev) => {
                    ghost.style.left = (ev.clientX - ghost.offsetWidth / 2) + 'px';
                    ghost.style.top = (ev.clientY - ghost.offsetHeight / 2) + 'px';
                    document.querySelectorAll('.dc-zone').forEach(z => z.classList.remove('over'));
                    const target = document.elementFromPoint(ev.clientX, ev.clientY);
                    const zone = target ? target.closest('.dc-zone') : null;
                    if (zone) zone.classList.add('over');
                };

                moveGhost(e);

                /**
                 * Menyelesaikan drag: bersihkan ghost, lalu proses drop jika
                 * pointer dilepas di atas sebuah zona.
                 * @param {PointerEvent} ev
                 * @returns {void}
                 */
                const onUp = (ev) => {
                    window.removeEventListener('pointermove', moveGhost);
                    window.removeEventListener('pointerup', onUp);
                    ghost.remove();
                    item.classList.remove('is-drag');
                    document.querySelectorAll('.dc-zone').forEach(z => z.classList.remove('over'));

                    const target = document.elementFromPoint(ev.clientX, ev.clientY);
                    const zone = target ? target.closest('.dc-zone') : null;
                    if (zone) handleDrop(itemId, zone);

                    if (stageEl) stageEl.classList.remove('dragging-active');
                };

                window.addEventListener('pointermove', moveGhost);
                window.addEventListener('pointerup', onUp);
            });
        });

        // Tombol Petunjuk: tampilkan petunjuk berikutnya secara bergilir
        if (hintBtn) {
            hintBtn.addEventListener('click', () => {
                const hints = level.hints || [];
                if (!hints.length) return;
                say('Petunjuk: ' + hints[hintIndex % hints.length], true);
                hintIndex++;
            });
        }
    });
</script>
@endsection