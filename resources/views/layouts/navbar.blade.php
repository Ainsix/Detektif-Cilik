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
            <a href="{{ route('cases.index') }}" class="{{ request()->routeIs('cases.*') ? 'active' : '' }}">Berkas
                Misi</a>
            <a href="{{ route('bukti.index') }}" class="{{ request()->is('bukti*') ? 'active' : '' }}">Papan Bukti</a>
            <a href="{{ route('sandi.index') }}" class="{{ request()->is('sandi*') ? 'active' : '' }}">Mesin Sandi</a>
            <a href="#" class="{{ request()->is('anggota*') ? 'active' : '' }}">Kartu Anggota</a>
            @if (session()->has('profil'))
                {{-- Logout harus POST (aturan Laravel), jadi pakai form + @csrf --}}
                <form method="POST" action="{{ route('keluar') }}" style="margin:0">
                    @csrf
                    <button type="submit">Log out</button>
                </form>
            @else
                <a href="{{ route('masuk') }}">Login</a>
            @endif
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
