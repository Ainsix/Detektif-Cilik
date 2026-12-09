
Play.blade
 · PHP
@extends('layouts.app')
 
@section('title', $level['title'] . ' - Klub Detektif Cilik')
 
@section('content')
<div class="tq" id="tq">
 
    <div class="tq-head">
        <div>
            <a href="{{ route('cases.index') }}" class="tq-back">← Kembali ke Berkas Misi</a>
            <h1 class="tq-title">{{ $level['title'] }}</h1>
        </div>
        <div class="tq-stats">
            <span>Percobaan: <b id="tqTries">0</b></span>
            <button type="button" class="tq-hint" id="tqHint">💡 Petunjuk</button>
        </div>
    </div>
 
    <p class="tq-intro">{{ $level['intro'] }}</p>
 
    <div class="tq-layout">
 
        {{-- ========== ADEGAN LAB 25 ========== --}}
        <section class="tq-scene">
            <svg class="tq-svg" viewBox="0 0 800 450" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
                <defs>
                    <pattern id="tqTile" width="40" height="40" patternUnits="userSpaceOnUse">
                        <rect width="40" height="40" fill="#d9cfae"/>
                        <path d="M0 0H40M0 0V40" stroke="#c4b88f" stroke-width="2" fill="none"/>
                    </pattern>
                    <pattern id="tqPlank" width="120" height="34" patternUnits="userSpaceOnUse">
                        <rect width="120" height="34" fill="#8a6a48"/>
                        <path d="M0 0H120M60 0V34" stroke="#6f5236" stroke-width="3" fill="none"/>
                    </pattern>
                </defs>
 
                <rect width="800" height="290" fill="url(#tqTile)"/>
                <rect y="290" width="800" height="160" fill="url(#tqPlank)"/>
                <rect y="284" width="800" height="8" fill="#5a3d22"/>
 
                <rect x="40" y="30" width="150" height="110" fill="#ffe9a8" stroke="#6b4a2b" stroke-width="6"/>
                <path d="M46 52H184M46 70H184M46 88H184M46 106H184M46 124H184" stroke="#e0b85a" stroke-width="6"/>
 
                <rect x="288" y="36" width="176" height="108" rx="6" fill="#15171f" stroke="#3a3d4d" stroke-width="4"/>
                <rect x="298" y="46" width="156" height="88" fill="#1f3a2f"/>
                <text x="312" y="72" fill="#7ee2a8" font-size="15" font-family="monospace">CCTV LAB 25</text>
                <circle cx="436" cy="64" r="5" fill="#ef4444"/>
 
                <rect x="500" y="50" width="100" height="64" fill="#f3e9c9" stroke="#8a6a48" stroke-width="3"/>
                <text x="516" y="88" fill="#a52a2a" font-size="18" font-family="Georgia,serif" font-weight="700">LAB 25</text>
 
                <rect x="655" y="60" width="120" height="230" fill="#8a6a48" stroke="#4a3320" stroke-width="5"/>
                <circle cx="755" cy="180" r="7" fill="#d9a441"/>
 
                <ellipse cx="412" cy="378" rx="230" ry="30" fill="rgba(0,0,0,.2)"/>
 
                <rect x="24" y="189" width="136" height="216" fill="#6b4a2b" stroke="#3a2713" stroke-width="3"/>
                <rect x="30" y="250" width="124" height="8" fill="#4a3320"/>
                <rect x="30" y="320" width="124" height="8" fill="#4a3320"/>
                <rect x="30" y="390" width="124" height="8" fill="#4a3320"/>
                <g font-size="34">
                    <text x="38" y="246">👟</text><text x="80" y="246">👞</text><text x="118" y="246">🥾</text>
                    <text x="38" y="316">👟</text><text x="80" y="316">🥿</text><text x="118" y="316">👟</text>
                    <text x="38" y="386">🥾</text><text x="80" y="386">👞</text>
                </g>
 
                <g stroke="#4a3320" stroke-width="3">
                    <rect x="192" y="189" width="136" height="16" fill="#a78358"/>
                    <rect x="200" y="205" width="10" height="100" fill="#6b4a2b"/>
                    <rect x="310" y="205" width="10" height="100" fill="#6b4a2b"/>
                    <rect x="344" y="189" width="136" height="16" fill="#a78358"/>
                    <rect x="352" y="205" width="10" height="100" fill="#6b4a2b"/>
                    <rect x="462" y="205" width="10" height="100" fill="#6b4a2b"/>
                    <rect x="496" y="189" width="136" height="16" fill="#a78358"/>
                    <rect x="504" y="205" width="10" height="100" fill="#6b4a2b"/>
                    <rect x="614" y="205" width="10" height="100" fill="#6b4a2b"/>
                </g>
                <g font-size="30" text-anchor="middle">
                    <text x="260" y="184">🧪</text>
                    <text x="412" y="184">🎨</text>
                    <text x="564" y="184">📚</text>
                </g>
                <g font-size="13" font-family="monospace" font-weight="700" text-anchor="middle" fill="#3a2713">
                    <rect x="226" y="215" width="68" height="22" fill="#f3e9c9"/><text x="260" y="231">AWI</text>
                    <rect x="378" y="215" width="68" height="22" fill="#f3e9c9"/><text x="412" y="231">ZIKRI</text>
                    <rect x="530" y="215" width="68" height="22" fill="#f3e9c9"/><text x="564" y="231">BUDI</text>
                </g>
            </svg>
 
            <div class="tq-banner" aria-hidden="true">
                <span class="tq-banner-y">SELIDIKI</span>
                <span class="tq-banner-b">LAB 25</span>
            </div>
 
            <div class="tq-zones">
                @foreach ($level['zones'] as $zone)
                    <div class="tq-zone" data-zone="{{ $zone['id'] }}">
                        <span class="tq-zone-icon">{{ $zone['icon'] }}</span>
                        <span class="tq-zone-label">{{ $zone['label'] }}</span>
                    </div>
                @endforeach
            </div>
        </section>
 
        <aside class="tq-notes">
            <h3>📓 Buku Catatan</h3>
            <ul class="tq-clue-list" id="tqClues">
                <li class="empty">Belum ada bukti.</li>
            </ul>
        </aside>
    </div>
 
    <section class="tq-tray">
        <div class="tq-tray-label">TAS BUKTI — seret benda ke titik di dalam gambar lab</div>
        <div class="tq-items">
            @foreach ($level['items'] as $item)
                <div class="tq-item {{ !empty($item['hidden']) ? 'hide' : '' }}" data-item="{{ $item['id'] }}">
                    <span class="tq-item-icon">{{ $item['icon'] }}</span>
                    <span class="tq-item-label">{{ $item['label'] }}</span>
                </div>
            @endforeach
        </div>
    </section>
 
    <div class="tq-toast" id="tqToast"></div>
 
    <div class="tq-modal" id="tqModal" hidden>
        <div class="tq-modal-box">
            <div class="tq-modal-stamp">TERPECAHKAN</div>
            <h2 id="tqWinTitle"></h2>
            <p id="tqWinText"></p>
            <p class="tq-lesson"><strong>🧠 Pelajaran berpikir kritis:</strong> <span id="tqWinLesson"></span></p>
            <a href="{{ route('cases.index') }}" class="tq-modal-btn">Kembali ke Berkas Misi</a>
        </div>
    </div>
 
</div>
 
<script>
    window.TQ_LEVEL = @json($level);
</script>
@endsection
