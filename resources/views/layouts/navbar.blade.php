<header class="dc-nav">
    <div class="dc-tape"></div>

    <div class="dc-inner">
        {{-- Brand --}}
        <a href="/" class="dc-brand">
            <span class="dc-logo">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2.5" stroke-linecap="round">
                    <circle cx="11" cy="11" r="7" />
                    <line x1="16.5" y1="16.5" x2="21" y2="21" />
                </svg>
            </span>
            <span class="dc-brand-text">
                <span class="dc-title">
                    KLUB DETEKTIF CILIK
                    <span class="dc-badge">DIVISI JUNIOR</span>
                </span>
                <span class="dc-sub">ARSIP INVESTIGASI SEKOLAH &amp; MISTERI LINGKUNGAN</span>
            </span>
        </a>

        {{-- Menu --}}
        <nav class="dc-menu">
            <a href="#" class="{{ request()->is('misi*') ? 'active' : '' }}">Berkas Misi</a>
            <a href="#" class="{{ request()->is('bukti*') ? 'active' : '' }}">Papan Bukti</a>
            <a href="#" class="{{ request()->is('sandi*') ? 'active' : '' }}">Mesin Sandi</a>
            <a href="#" class="{{ request()->is('anggota*') ? 'active' : '' }}">Kartu Anggota</a>
        </nav>

        {{-- Tombol senter UV --}}
        <button type="button" id="uvToggle" class="dc-uv">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                <path d="M9 21h6v-1H9v1zm3-19a7 7 0 0 0-4 12.7V17h8v-2.3A7 7 0 0 0 12 2z" />
            </svg>
            Senter UV: <span id="uvState">MATI</span>
        </button>
    </div>
</header>

<link
    href="https://fonts.googleapis.com/css2?family=Special+Elite&family=Courier+Prime&family=Inter:wght@500&display=swap"
    rel="stylesheet">

<style>
    .dc-nav {
        --gold: #d9a441;
        --bg: #0d0e14;
        --uv: #c084fc;
        background: var(--bg);
        border-bottom: 1px solid #1c1e2a;
        font-family: 'Inter', sans-serif;

    }

    /* Pita garis polisi */
    .dc-tape {
        height: 9px;
        background: repeating-linear-gradient(-60deg,
                var(--gold) 0 18px, transparent 18px 36px);
    }

    .dc-inner {
        max-width: none;
        margin: 0;
        padding: 14px 24px;
        display: flex;
        align-items: center;
        justify-content: flex-start;
        gap: 24px;
    }

    .dc-brand {
        display: flex;
        align-items: center;
        gap: 14px;
        text-decoration: none;
    }

    .dc-logo {
        width: 54px;
        height: 54px;
        display: grid;
        place-items: center;
        border: 1px solid #3a3d4d;
        border-radius: 12px;
        color: var(--gold);
        background: #11121a;

    }

    .dc-brand-text {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .dc-title {
        font-family: 'Special Elite', monospace;
        font-size: 1.5rem;
        letter-spacing: 1px;
        color: var(--gold);
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .dc-badge {
        font-family: 'Courier Prime', monospace;
        font-size: .65rem;
        letter-spacing: 1px;
        color: #f87171;
        background: #3b1118;
        border: 1px solid #b91c1c;
        border-radius: 3px;
        padding: 3px 8px;
    }

    .dc-sub {
        font-family: 'Courier Prime', monospace;
        font-size: .75rem;
        letter-spacing: 1px;
        color: #9ca3af;
    }

    .dc-menu {
        display: flex;
        gap: 30px;
        margin-left: auto;
    }

    .dc-menu a {
        color: #e5e7eb;
        text-decoration: none;
        font-size: 1rem;
        padding-bottom: 4px;
        border-bottom: 2px solid transparent;
        transition: color .2s, border-color .2s;
    }

    .dc-menu a:hover,
    .dc-menu a.active {
        color: var(--gold);
        border-color: var(--gold);
    }

    .dc-uv {
        font-family: 'Courier Prime', monospace;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 8px;
        color: var(--uv);
        background: #1a1230;
        border: 1px solid #5b3fa0;
        border-radius: 6px;
        padding: 10px 16px;
        cursor: pointer;
        transition: .2s;
    }

    .dc-uv:hover {
        background: #241848;
    }

    .dc-uv.on {
        box-shadow: 0 0 14px var(--uv);
        color: #fff;
        background: #4c2a85;
    }

    /* Mode UV nyala: seluruh halaman agak keunguan */
    body.uv-on {
        background: #0a0614;
    }

    @media (max-width: 992px) {
        .dc-inner {
            flex-wrap: wrap;
            justify-content: center;
        }

        .dc-menu {
            flex-wrap: wrap;
            justify-content: center;
            gap: 18px;
        }
    }
</style>

<script>
    document.getElementById('uvToggle').addEventListener('click', function() {
        const on = this.classList.toggle('on');
        document.body.classList.toggle('uv-on', on);
        document.getElementById('uvState').textContent = on ? 'NYALA' : 'MATI';
    });
</script>
