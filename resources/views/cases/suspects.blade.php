@extends('layouts.app')

@section('title', 'Pilih Tersangka - ' . ($level['title'] ?? 'Misi'))

@section('content')
    @php
        $caseId = $id ?? ($level['id'] ?? (request()->route('id') ?? 2));
    @endphp

    <div class="ks-wrap">
        <div class="sp-layout">
            {{-- KOLOM KIRI: Berkas Pemilihan Tersangka --}}
            <article class="ks-paper">
                <div class="ks-top">
                    <span class="ks-no">KASUS #{{ str_pad($caseId, 2, '0', STR_PAD_LEFT) }}</span>
                    <span class="ks-level">BERKAS TERSANGKA</span>
                </div>

                <span id="spStamp" class="ks-stamp" style="display:none;">TERPECAHKAN</span>

                <h1>{{ $level['suspect_heading'] ?? 'Siapa Pelakunya?' }}</h1>
                <p class="ks-desc">
                    {{ $level['suspect_intro'] ?? 'Cocokkan seluruh bukti di Buku Catatan sebelah kanan dengan profil masing-masing tersangka, lalu tentukan pelakunya.' }}
                </p>

                <div id="spSalah" class="ks-msg ks-salah" style="display:none;"></div>

                <div id="spBenar" class="ks-msg ks-benar" style="display:none;">
                    ✅ <strong>Kasus terpecahkan!</strong> Pelakunya adalah <strong id="spWinnerName"></strong>.<br>
                    {{ $level['win']['text'] ?? 'Semua bukti mengarah tepat kepada pelaku!' }}
                </div>

                <form id="spForm">
                    <h3>Pilih Satu Tersangka:</h3>

                    <div class="sp-grid">
                        @foreach ($level['suspects'] ?? [] as $suspect)
                            <label class="ks-opsi sp-card" id="card-{{ $suspect['id'] }}">
                                <div class="sp-photo">
                                    <img src="{{ asset($suspect['photo']) }}" alt="{{ $suspect['name'] }}"
                                        onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                    <div class="sp-fallback" style="display:none;">🕵️</div>
                                </div>

                                <div class="sp-info">
                                    <div class="sp-head">
                                        <input type="radio" name="pelaku" value="{{ $suspect['id'] }}"
                                            data-name="{{ $suspect['name'] }}"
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

                    <button type="submit" id="spSubmitBtn" class="ks-btn">🔍 TEBAK PELAKU</button>
                </form>

                <div class="sp-links">
                    <a href="{{ route('cases.show', $caseId) }}" class="ks-back">← Kembali Periksa TKP &amp; Bukti</a>
                    <a href="{{ route('cases.index') }}" class="ks-back">Kembali ke Arsip Misi →</a>
                </div>
            </article>

            {{-- KOLOM KANAN: Buku Catatan Bukti --}}
            <aside class="sp-notes">
                <div>
                    <h2>📓 Buku Catatan Bukti</h2>
                    <p class="sp-notes-sub">Daftar petunjuk yang berhasil kamu kumpulkan di TKP:</p>
                    <ul id="spNotesList" class="sp-notes-list">
                        <li class="empty">Belum ada bukti yang dicatat. Kembali ke TKP jika ingin memeriksa ruangan lagi.
                        </li>
                    </ul>
                </div>

                <a href="{{ route('cases.show', $caseId) }}" class="sp-tkp-btn">
                    🔎 PERIKSA TKP LAGI
                </a>
            </aside>
        </div>
    </div>

    <style>
        .ks-wrap {
            max-width: 1180px;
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
            font-size: .8rem;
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
            font-size: 1.9rem;
            margin: 14px 0 8px;
        }

        .ks-desc {
            line-height: 1.65;
            margin: 0 0 20px;
            font-size: .92rem;
        }

        .ks-paper h3 {
            font-family: 'Special Elite', monospace;
            margin: 0 0 12px;
        }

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
            font-size: 3rem;
        }

        .sp-head {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 1.02rem;
        }

        .sp-role {
            display: block;
            margin-top: 2px;
            color: #7a1d1d;
            font-weight: 700;
            font-size: .74rem;
        }

        .sp-note {
            margin: 6px 0 0;
            font-size: .8rem;
            line-height: 1.45;
            color: #3f3a32;
        }

        .ks-btn {
            margin-top: 10px;
            width: 100%;
            padding: 14px;
            cursor: pointer;
            font-family: inherit;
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

        .sp-links {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 22px;
        }

        .ks-back {
            color: #5a5446;
            text-decoration: none;
            font-weight: 700;
            font-size: .88rem;
        }

        .ks-back:hover {
            text-decoration: underline;
        }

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

        .sp-notes h2 {
            margin: 0 0 6px;
            font-family: 'Special Elite', monospace;
            font-size: 1.2rem;
            color: #7c2d12;
        }

        .sp-notes-sub {
            margin: 0 0 14px;
            font-size: 0.78rem;
            color: #57534e;
        }

        .sp-notes-list {
            margin: 0;
            padding-left: 18px;
            display: flex;
            flex-direction: column;
            gap: 10px;
            font-size: 0.85rem;
            line-height: 1.45;
        }

        .sp-notes-list li.empty {
            list-style: none;
            margin-left: -18px;
            color: #78716c;
            font-style: italic;
        }

        .sp-tkp-btn {
            display: block;
            margin-top: 20px;
            padding: 11px 12px;
            background: #1c1612;
            color: #facc15;
            border: 2px solid #7c2d12;
            border-radius: 6px;
            font-size: .8rem;
            font-weight: 700;
            text-align: center;
            text-decoration: none;
        }

        .sp-tkp-btn:hover {
            background: #7c2d12;
            color: #ffffff;
        }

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
            .sp-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <script>
        const SOLVE_URL = @json(route('cases.solve', $caseId));
        const STORAGE_KEY = 'clues_case_' + @json($caseId);

        document.addEventListener('DOMContentLoaded', () => {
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
        });

        document.getElementById('spForm').addEventListener('submit', (e) => {
            e.preventDefault();
            const picked = document.querySelector('input[name="pelaku"]:checked');
            if (!picked) return;

            const salahBox = document.getElementById('spSalah');
            const benarBox = document.getElementById('spBenar');
            const stampBox = document.getElementById('spStamp');

            if (picked.dataset.win === '1') {
                salahBox.style.display = 'none';
                document.getElementById('spWinnerName').textContent = picked.dataset.name;
                benarBox.style.display = 'block';
                stampBox.style.display = 'inline-block';
                document.getElementById('spForm').style.display = 'none';

                const token = '{{ csrf_token() }}';
                fetch(SOLVE_URL, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': token
                    }
                }).catch(() => {});
            } else {
                benarBox.style.display = 'none';
                salahBox.textContent = '❌ Belum tepat (' + picked.dataset.name + '). ' + picked.dataset.wrong;
                salahBox.style.display = 'block';
            }
        });
    </script>
@endsection
