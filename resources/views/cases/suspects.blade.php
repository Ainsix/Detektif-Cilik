{{--
    |--------------------------------------------------------------------------
    | View: cases.suspects
    |--------------------------------------------------------------------------
    | Halaman memilih tersangka. Kiri: berkas pilihan tersangka / hasil kasus
    | terpecahkan. Kanan: Buku Catatan Bukti yang dibaca dari sessionStorage.
    |
    | Variabel dari controller:
    |   @var int   $id       Nomor kasus
    |   @var array $level    Data level (title, suspects, suspect_heading,
    |                        suspect_intro, win[text, lesson])
    |   @var bool  $isSolved Status kasus sudah selesai di server
    |
    | Struktur tiap item $level['suspects']:
    |   id, name, role, photo, note, wrong, win (true untuk pelaku)
--}}
@extends('layouts.app')

@section('title', 'Pilih Tersangka - ' . ($level['title'] ?? 'Misi'))

@section('content')
    {{-- Nomor kasus, data pelaku sebenarnya, dan status selesai dari server --}}
    @php
        $caseId = $id ?? ($level['id'] ?? (request()->route('id') ?? 2));
        $culprit = collect($level['suspects'] ?? [])->firstWhere('win', true);
        $solvedServer = !empty($isSolved);
    @endphp

    <div class="ks-wrap">
        <div class="sp-layout">
            {{-- KOLOM KIRI: Berkas Pemilihan Tersangka / Hasil Terpecahkan --}}
            <article class="ks-paper">

                {{-- Header berkas: nomor kasus dan label --}}
                <div class="ks-top">
                    <span class="ks-no">KASUS #{{ str_pad($caseId, 2, '0', STR_PAD_LEFT) }}</span>
                    <span class="ks-level">BERKAS TERSANGKA</span>
                </div>

                {{-- Stempel TERPECAHKAN (tampil jika kasus sudah selesai) --}}
                <span id="spStamp" class="ks-stamp" style="{{ $solvedServer ? 'display:inline-block;' : 'display:none;' }}">
                    TERPECAHKAN
                </span>

                <h1>{{ $level['suspect_heading'] ?? 'Siapa Pelakunya?' }}</h1>
                <p class="ks-desc">
                    {{ $level['suspect_intro'] ?? 'Cocokkan seluruh bukti di Buku Catatan sebelah kanan dengan profil masing-masing tersangka, lalu tentukan pelakunya.' }}
                </p>

                {{-- Pesan salah tebak (diisi lewat JavaScript) --}}
                <div id="spSalah" class="ks-msg ks-salah" style="display:none;"></div>

                {{-- Kotak Hasil Terpecahkan: kartu pelaku + penjelasan + pelajaran --}}
                <div id="spBenar" class="sp-solved-wrap" style="{{ $solvedServer ? 'display:grid;' : 'display:none;' }}">

                    {{-- Kartu pelaku --}}
                    <div class="sp-culprit-box">
                        <div class="sp-culprit-photo">
                            {{-- Jika foto gagal dimuat, tampilkan ikon cadangan --}}
                            <img id="spWinnerPhoto"
                                src="{{ $culprit ? asset($culprit['photo']) : '' }}"
                                alt="{{ $culprit['name'] ?? 'Pelaku' }}"
                                onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                            <div class="sp-fallback" style="display:none;">
                                <img src="{{ asset('images/periksa.jpg') }}" alt="" class="js-transparent-icon" style="width:64px;height:64px;image-rendering:pixelated;">
                            </div>
                        </div>
                        <span class="sp-culprit-badge">PELAKU</span>
                        <strong id="spWinnerCardName" class="sp-culprit-name">{{ $culprit['name'] ?? '' }}</strong>
                        <small id="spWinnerRole" class="sp-culprit-role">{{ $culprit['role'] ?? '' }}</small>
                    </div>

                    {{-- Penjelasan kemenangan dan Pelajaran Detektif --}}
                    <div class="ks-msg ks-benar sp-green-box">
                        <div class="sp-win-header">
                            <img src="{{ asset('images/centang.jpg') }}" alt="" class="px-icon-check js-transparent-icon">
                            <div>
                                <strong>Kasus terpecahkan!</strong> Pelakunya adalah
                                <strong id="spWinnerName">{{ $culprit['name'] ?? '' }}</strong>.<br>
                                {{ $level['win']['text'] ?? 'Semua bukti mengarah tepat kepada pelaku!' }}
                            </div>
                        </div>
                        @if (!empty($level['win']['lesson']))
                            <div class="sp-lesson">
                                <img src="{{ asset('images/lampu.jpg') }}" alt="" class="px-icon js-transparent-icon">
                                <div><strong>Pelajaran Detektif:</strong> {{ $level['win']['lesson'] }}</div>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Form POST Resmi untuk Reset / Mainkan Ulang Level --}}
                <form id="spResetForm" method="POST" action="{{ route('cases.reset', $caseId) }}" class="sp-reset-wrap" style="{{ $solvedServer ? 'display:flex;' : 'display:none;' }}">
                    @csrf
                    <button type="submit" class="sp-reset-btn">
                        <img src="{{ asset('images/ulang.jpg') }}" alt="" class="px-icon js-transparent-icon">
                        <span>MAINKAN ULANG LEVEL INI (RESET BUKTI &amp; STATUS)</span>
                    </button>
                </form>

                {{-- Form Memilih Tersangka (disembunyikan jika kasus sudah selesai) --}}
                <form id="spForm" style="{{ $solvedServer ? 'display:none;' : '' }}">
                    <h3>Pilih Satu Tersangka:</h3>

                    <div class="sp-grid">
                        @foreach ($level['suspects'] ?? [] as $suspect)
                            {{-- Kartu tersangka; atribut data-* dipakai JavaScript untuk memeriksa tebakan --}}
                            <label class="ks-opsi sp-card" id="card-{{ $suspect['id'] }}">
                                <div class="sp-photo">
                                    <img src="{{ asset($suspect['photo']) }}" alt="{{ $suspect['name'] }}"
                                        onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                    <div class="sp-fallback" style="display:none;">
                                        <img src="{{ asset('images/periksa.jpg') }}" alt="" class="js-transparent-icon" style="width:64px;height:64px;image-rendering:pixelated;">
                                    </div>
                                </div>

                                <div class="sp-info">
                                    <div class="sp-head">
                                        {{-- data-win: '1' jika pelaku sebenarnya; data-wrong: pesan jika salah --}}
                                        <input type="radio" name="pelaku" value="{{ $suspect['id'] }}"
                                            data-name="{{ $suspect['name'] }}"
                                            data-role="{{ $suspect['role'] ?? '' }}"
                                            data-photo="{{ asset($suspect['photo']) }}"
                                            data-win="{{ !empty($suspect['win']) ? '1' : '0' }}"
                                            data-wrong="{{ $suspect['wrong'] ?? 'Bukti yang kamu temukan belum cocok dengan tersangka ini.' }}"
                                            required>
                                        <strong>{{ $suspect['name'] }}</strong>
                                    </div>
                                    <small class="sp-role">{{ $suspect['role'] ?? 'Siswa Kelas 5A' }}</small>
                                    <p class="sp-note">{{ $suspect['note'] ?? '' }}</p>
                                </div>
                            </label>
                        @endforeach
                    </div>

                    <button type="submit" id="spSubmitBtn" class="ks-btn">
                        <img src="{{ asset('images/kacapemebsar.jpg') }}" alt="" class="px-icon js-transparent-icon">
                        <span>TEBAK PELAKU</span>
                    </button>
                </form>

                {{-- Tombol Navigasi Bawah --}}
                <div class="sp-links">
                    <a href="{{ route('cases.show', $caseId) }}" class="ks-back">
                        ← Kembali Periksa TKP &amp; Bukti
                    </a>
                    <a href="{{ route('cases.index') }}" class="ks-back ks-back-primary">
                        Kembali ke Arsip Misi →
                    </a>
                </div>
            </article>

            {{-- KOLOM KANAN: Buku Catatan Bukti (diisi dari sessionStorage) --}}
            <aside class="sp-notes">
                <div>
                    <h2 class="sp-notes-title">
                        <img src="{{ asset('images/' . rawurlencode('buku bukti.jpg')) }}" alt="" class="px-icon-lg js-transparent-icon">
                        <span>Buku Catatan Bukti</span>
                    </h2>
                    <p class="sp-notes-sub">Daftar petunjuk yang berhasil kamu kumpulkan di TKP:</p>
                    <ul id="spNotesList" class="sp-notes-list">
                        <li class="empty">Belum ada bukti yang dicatat. Kembali ke TKP jika ingin memeriksa ruangan lagi.</li>
                    </ul>
                </div>

                <a href="{{ route('cases.show', $caseId) }}" class="sp-tkp-btn">
                    <img src="{{ asset('images/periksa.jpg') }}" alt="" class="px-icon-lg js-transparent-icon">
                    <span>PERIKSA TKP LAGI</span>
                </a>
            </aside>
        </div>
    </div>

    <style>
        /* Ikon pixel-art */
        .px-icon {
            display: inline-block;
            width: 26px;
            height: 26px;
            object-fit: contain;
            vertical-align: middle;
            image-rendering: pixelated;
            margin-right: 6px;
            flex-shrink: 0;
        }

        .px-icon-lg {
            width: 34px;
            height: 34px;
            object-fit: contain;
            image-rendering: pixelated;
            margin-right: 8px;
            flex-shrink: 0;
        }

        .sp-win-header {
            display: flex;
            align-items: flex-start;
            gap: 12px;
        }

        .px-icon-check {
            flex-shrink: 0;
            width: 42px;
            height: 42px;
            object-fit: contain;
            image-rendering: pixelated;
            margin-top: 2px;
        }

        /* Tata letak halaman */
        .ks-wrap {
            max-width: 1220px;
            margin: 0 auto;
            padding: 36px 20px 70px;
            font-family: 'Courier Prime', monospace;
        }

        .sp-layout {
            display: grid;
            grid-template-columns: 1fr 320px;
            gap: 22px;
            align-items: start;
        }

        /* Kertas berkas (kolom kiri) */
        .ks-paper {
            padding: 34px;
            color: #1a1a1a;
            border-radius: 8px;
            background:
                repeating-linear-gradient(0deg, rgba(0, 0, 0, .04) 0 2px, transparent 2px 5px),
                radial-gradient(ellipse at center, #eee3c6 0%, #d9ccaa 100%);
            box-shadow: 0 10px 30px rgba(0, 0, 0, .5);
        }

        .ks-top {
            display: flex;
            justify-content: space-between;
            font-size: .82rem;
        }

        .ks-no {
            color: #a52a2a;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .ks-level {
            background: #d4cfc4;
            border: 1px solid #b3ad9e;
            padding: 4px 10px;
            border-radius: 3px;
        }

        .ks-stamp {
            display: inline-block;
            margin-top: 14px;
            transform: rotate(-3deg);
            color: #a52a2a;
            border: 3px solid #a52a2a;
            padding: 4px 10px;
            font-family: 'Special Elite', monospace;
            letter-spacing: 2px;
        }

        .ks-paper h1 {
            font-family: 'Special Elite', monospace;
            font-size: clamp(1.5rem, 2.5vw, 1.95rem);
            margin: 14px 0 8px;
        }

        .ks-desc {
            line-height: 1.65;
            margin: 0 0 20px;
            font-size: .95rem;
        }

        .ks-paper h3 {
            font-family: 'Special Elite', monospace;
            margin: 0 0 12px;
        }

        /* Kotak hasil terpecahkan */
        .sp-solved-wrap {
            display: grid;
            grid-template-columns: 185px 1fr;
            gap: 18px;
            align-items: stretch;
            margin-bottom: 16px;
        }

        .sp-culprit-box {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            padding: 12px;
            background: rgba(255, 255, 255, .6);
            border: 2px solid #8c8270;
            border-radius: 6px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, .14);
        }

        .sp-culprit-photo {
            width: 100%;
            aspect-ratio: 1 / 1;
            margin-bottom: 8px;
            overflow: hidden;
            background: #262626;
            border: 2px solid #a52a2a;
            border-radius: 4px;
        }

        .sp-culprit-photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            image-rendering: pixelated;
        }

        .sp-culprit-badge {
            display: inline-block;
            padding: 2px 8px;
            margin-bottom: 4px;
            background: #a52a2a;
            color: #ffffff;
            font-size: .7rem;
            font-weight: 700;
            letter-spacing: 1px;
            border-radius: 3px;
        }

        .sp-culprit-name {
            font-size: 1.02rem;
            color: #1a1a1a;
        }

        .sp-culprit-role {
            margin-top: 2px;
            font-size: .75rem;
            font-weight: 700;
            color: #7a1d1d;
        }

        .sp-green-box {
            display: flex;
            flex-direction: column;
            justify-content: center;
            margin-bottom: 0 !important;
            padding: 18px 20px;
            border-radius: 6px;
            font-size: .95rem;
        }

        .sp-lesson {
            display: flex;
            align-items: flex-start;
            gap: 6px;
            margin-top: 10px;
            padding-top: 10px;
            border-top: 1px dashed #2f7d32;
            font-size: .88rem;
        }

        /* Tombol reset */
        .sp-reset-wrap {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 8px;
        }

        .sp-reset-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            width: 100%;
            padding: 12px 16px;
            background: #fffbeb;
            color: #92400e;
            border: 2px dashed #b45309;
            border-radius: 6px;
            font-family: inherit;
            font-size: .88rem;
            font-weight: 700;
            letter-spacing: .5px;
            cursor: pointer;
            transition: background .15s, color .15s, transform .15s;
        }

        .sp-reset-btn:hover {
            background: #b45309;
            color: #ffffff;
            border-style: solid;
            transform: translateY(-1px);
        }

        /* Kartu tersangka */
        .sp-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 14px;
            margin-bottom: 14px;
        }

        .ks-opsi.sp-card {
            display: flex;
            flex-direction: column;
            padding: 12px;
            margin-bottom: 0;
            cursor: pointer;
            background: rgba(255, 255, 255, .48);
            border: 2px solid #b3ad9e;
            border-radius: 6px;
            transition: border-color .15s, background .15s, transform .15s;
        }

        .ks-opsi.sp-card:hover {
            border-color: #a52a2a;
            background: rgba(255, 255, 255, .75);
            transform: translateY(-2px);
        }

        .ks-opsi.sp-card:has(input:checked) {
            border-color: #1c1612;
            background: #fef9c3;
            box-shadow: 0 4px 12px rgba(0, 0, 0, .15);
        }

        .sp-photo {
            width: 100%;
            aspect-ratio: 1 / 1;
            margin-bottom: 10px;
            overflow: hidden;
            background: #262626;
            border: 1.5px solid #8c8270;
            border-radius: 4px;
        }

        .sp-photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            image-rendering: pixelated;
        }

        .sp-fallback {
            width: 100%;
            height: 100%;
            align-items: center;
            justify-content: center;
        }

        .sp-head {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 1.05rem;
        }

        .sp-role {
            display: block;
            margin-top: 2px;
            color: #7a1d1d;
            font-weight: 700;
            font-size: .78rem;
        }

        .sp-note {
            margin: 6px 0 0;
            font-size: .85rem;
            line-height: 1.45;
            color: #3f3a32;
        }

        /* Tombol tebak pelaku */
        .ks-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            margin-top: 10px;
            width: 100%;
            padding: 14px;
            cursor: pointer;
            font-family: inherit;
            font-size: .95rem;
            font-weight: 700;
            letter-spacing: 1px;
            background: #1c1612;
            color: #d9a441;
            border: 0;
            border-radius: 4px;
        }

        .ks-btn:hover {
            background: #332720;
        }

        /* Pesan benar / salah */
        .ks-msg {
            padding: 12px 16px;
            border-radius: 4px;
            margin-bottom: 18px;
            line-height: 1.6;
        }

        .ks-salah {
            background: #f8d7d7;
            border: 1px solid #a52a2a;
            color: #7a1d1d;
        }

        .ks-benar {
            background: #dcefd9;
            border: 1px solid #2f7d32;
            color: #1f5a22;
        }

        /* Navigasi bawah */
        .sp-links {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 14px;
            margin-top: 24px;
            padding-top: 18px;
            border-top: 1px dashed #a89874;
        }

        .ks-back {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 12px 18px;
            background: rgba(255, 255, 255, .65);
            color: #292524;
            border: 2px solid #8c8270;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 700;
            font-size: .95rem;
            box-shadow: 0 3px 8px rgba(0, 0, 0, .12);
            transition: background .15s, border-color .15s, transform .15s;
        }

        .ks-back:hover {
            background: #ffffff;
            border-color: #1c1612;
            transform: translateY(-2px);
        }

        .ks-back-primary {
            background: #1c1612;
            color: #facc15;
            border-color: #1c1612;
        }

        .ks-back-primary:hover {
            background: #7c2d12;
            color: #ffffff;
            border-color: #7c2d12;
        }

        /* Buku Catatan Bukti (kolom kanan) */
        .sp-notes {
            position: sticky;
            top: 24px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-height: 360px;
            padding: 22px 20px;
            color: #1c1917;
            background:
                repeating-linear-gradient(0deg, rgba(0, 0, 0, 0.04) 0 2px, transparent 2px 24px),
                radial-gradient(ellipse at center, #f3e8cc 0%, #dfd0aa 100%);
            border: 2px solid #b8a67e;
            border-radius: 8px;
            box-shadow: 0 10px 24px rgba(0, 0, 0, 0.45);
        }

        .sp-notes-title {
            display: flex;
            align-items: center;
            margin: 0 0 6px;
            font-family: 'Special Elite', monospace;
            font-size: 1.25rem;
            color: #7c2d12;
        }

        .sp-notes-sub {
            margin: 0 0 14px;
            font-size: 0.82rem;
            color: #57534e;
        }

        .sp-notes-list {
            margin: 0;
            padding-left: 18px;
            display: flex;
            flex-direction: column;
            gap: 10px;
            font-size: 0.88rem;
            line-height: 1.45;
        }

        .sp-notes-list li.empty {
            list-style: none;
            margin-left: -18px;
            color: #78716c;
            font-style: italic;
        }

        .sp-tkp-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            margin-top: 20px;
            padding: 12px;
            background: #1c1612;
            color: #facc15;
            border: 2px solid #7c2d12;
            border-radius: 6px;
            font-size: .88rem;
            font-weight: 700;
            text-align: center;
            text-decoration: none;
        }

        .sp-tkp-btn:hover {
            background: #7c2d12;
            color: #ffffff;
        }

        /* Responsif */
        @media (max-width: 960px) {
            .sp-layout {
                grid-template-columns: 1fr;
            }

            .sp-notes {
                position: static;
                min-height: auto;
            }
        }

        @media (max-width: 680px) {
            .ks-wrap {
                padding: 20px 12px 50px;
            }

            .ks-paper {
                padding: 22px 16px;
            }

            .sp-grid,
            .sp-solved-wrap {
                grid-template-columns: 1fr;
            }

            .sp-links {
                flex-direction: column;
                align-items: stretch;
            }
        }
    </style>

    <script>
        /** @type {string} Endpoint POST untuk menandai kasus selesai di server. */
        const SOLVE_URL = @json(route('cases.solve', $caseId));

        /** @type {string} Kunci sessionStorage berisi daftar petunjuk dari halaman TKP. */
        const STORAGE_KEY = 'clues_case_' + @json($caseId);

        /** @type {string} Kunci localStorage berisi data pelaku yang sudah ditebak benar. */
        const SOLVED_KEY = 'solved_case_' + @json($caseId);

        /** @type {boolean} Status selesai menurut server. */
        const SERVER_SOLVED = @json($solvedServer);

        /**
         * Menghapus latar putih sebuah ikon dengan flood-fill dari tepi gambar,
         * lalu mengganti `src` dengan PNG transparan. Diabaikan bila gambar
         * belum siap, sudah dibersihkan, atau canvas gagal dibaca.
         *
         * @param {HTMLImageElement} img Elemen ikon yang dibersihkan.
         * @returns {void}
         */
        function makeTransparentIcon(img) {
            if (!img.complete || img.naturalWidth === 0 || img.dataset.bgCleaned) return;
            try {
                const w = img.naturalWidth;
                const h = img.naturalHeight;
                const canvas = document.createElement('canvas');
                canvas.width = w;
                canvas.height = h;
                const ctx = canvas.getContext('2d');
                ctx.drawImage(img, 0, 0);
                const imgData = ctx.getImageData(0, 0, w, h);
                const d = imgData.data;
                const visited = new Uint8Array(w * h);
                const stack = [];

                /**
                 * Cek apakah piksel berwarna putih / hampir putih.
                 * @param {number} idx Indeks piksel (y * lebar + x).
                 * @returns {boolean}
                 */
                const isBg = (idx) => {
                    const p = idx * 4;
                    return d[p] > 215 && d[p + 1] > 215 && d[p + 2] > 215;
                };

                // Titik awal: baris atas/bawah dan kolom kiri/kanan
                for (let x = 0; x < w; x++) {
                    stack.push(x, (h - 1) * w + x);
                }
                for (let y = 0; y < h; y++) {
                    stack.push(y * w, y * w + (w - 1));
                }

                // Flood-fill 4 arah
                while (stack.length > 0) {
                    const idx = stack.pop();
                    if (visited[idx]) continue;
                    visited[idx] = 1;
                    if (!isBg(idx)) continue;

                    d[idx * 4 + 3] = 0;
                    const x = idx % w;
                    const y = (idx - x) / w;
                    if (x > 0) stack.push(idx - 1);
                    if (x < w - 1) stack.push(idx + 1);
                    if (y > 0) stack.push(idx - w);
                    if (y < h - 1) stack.push(idx + w);
                }

                ctx.putImageData(imgData, 0, 0);
                img.dataset.bgCleaned = '1';
                img.src = canvas.toDataURL('image/png');
            } catch (e) {}
        }

        /**
         * Mengubah tampilan ke mode "kasus terpecahkan": menyembunyikan form
         * dan pesan salah, menampilkan stempel, kartu pelaku, dan tombol reset.
         *
         * @param {Object|null} [winnerData=null] Data pelaku untuk mengisi kartu hasil.
         *        Jika null, tampilan memakai data bawaan dari server.
         * @param {string} [winnerData.name] Nama pelaku.
         * @param {string} [winnerData.role] Peran pelaku.
         * @param {string} [winnerData.photo] URL foto pelaku.
         * @returns {void}
         */
        function showSolvedUI(winnerData = null) {
            const salahBox = document.getElementById('spSalah');
            const benarBox = document.getElementById('spBenar');
            const stampBox = document.getElementById('spStamp');
            const resetForm = document.getElementById('spResetForm');
            const formEl = document.getElementById('spForm');

            if (winnerData && winnerData.name) {
                document.getElementById('spWinnerName').textContent = winnerData.name;
                document.getElementById('spWinnerCardName').textContent = winnerData.name;
                document.getElementById('spWinnerRole').textContent = winnerData.role || '';
                if (winnerData.photo) {
                    const img = document.getElementById('spWinnerPhoto');
                    img.src = winnerData.photo;
                    img.style.display = 'block';
                }
            }

            salahBox.style.display = 'none';
            benarBox.style.display = 'grid';
            stampBox.style.display = 'inline-block';
            if (resetForm) resetForm.style.display = 'flex';
            formEl.style.display = 'none';
        }

        document.addEventListener('DOMContentLoaded', () => {
            // Transparankan semua ikon bertanda .js-transparent-icon
            document.querySelectorAll('.js-transparent-icon').forEach((img) => {
                if (img.complete) makeTransparentIcon(img);
                else img.addEventListener('load', () => makeTransparentIcon(img), { once: true });
            });

            // Muat petunjuk dari sessionStorage ke Buku Catatan
            const listEl = document.getElementById('spNotesList');
            const savedClues = JSON.parse(sessionStorage.getItem(STORAGE_KEY) || '[]');

            if (savedClues.length > 0) {
                listEl.innerHTML = '';
                savedClues.forEach((clue) => {
                    const li = document.createElement('li');
                    li.textContent = clue.text;
                    listEl.appendChild(li);
                });
            }

            // Sinkronkan tampilan dengan status server
            if (SERVER_SOLVED) {
                const savedSolved = JSON.parse(localStorage.getItem(SOLVED_KEY) || 'null');
                showSolvedUI(savedSolved);
            } else {
                localStorage.removeItem(SOLVED_KEY);
            }

            // Konfirmasi reset, lalu bersihkan data lokal sebelum form dikirim
            const resetForm = document.getElementById('spResetForm');
            if (resetForm) {
                resetForm.addEventListener('submit', (e) => {
                    if (!confirm('Reset level ini? Semua petunjuk di Buku Catatan dan status TERPECAHKAN akan dihapus agar kamu bisa memilih ulang dari awal.')) {
                        e.preventDefault();
                        return;
                    }
                    sessionStorage.removeItem(STORAGE_KEY);
                    localStorage.removeItem(SOLVED_KEY);
                });
            }
        });

        /**
         * Menangani tebakan pelaku. Jika benar, simpan data ke localStorage,
         * tampilkan UI terpecahkan, dan kirim POST ke server untuk mencatat
         * progres. Jika salah, tampilkan pesan `data-wrong` dari tersangka.
         *
         * @param {SubmitEvent} e
         * @returns {void}
         */
        document.getElementById('spForm').addEventListener('submit', (e) => {
            e.preventDefault();
            const picked = document.querySelector('input[name="pelaku"]:checked');
            if (!picked) return;

            const salahBox = document.getElementById('spSalah');
            const benarBox = document.getElementById('spBenar');

            if (picked.dataset.win === '1') {
                const winnerData = {
                    solved: true,
                    name: picked.dataset.name,
                    role: picked.dataset.role,
                    photo: picked.dataset.photo
                };

                localStorage.setItem(SOLVED_KEY, JSON.stringify(winnerData));
                showSolvedUI(winnerData);

                // Catat ke server (kegagalan jaringan diabaikan)
                fetch(SOLVE_URL, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                }).catch(() => {});
            } else {
                benarBox.style.display = 'none';
                salahBox.textContent = 'Belum tepat (' + picked.dataset.name + '). ' + picked.dataset.wrong;
                salahBox.style.display = 'block';
            }
        });
    </script>
@endsection