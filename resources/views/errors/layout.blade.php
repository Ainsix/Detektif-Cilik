<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('code') - @yield('title') | Klub Detektif Cilik</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Courier+Prime:wght@400;700&family=Special+Elite&display=swap"
        rel="stylesheet">
    <style>
        :root {
            --ink: #1c1712;
            --paper: #ebdfbc;
            --paper-dark: #dccd9f;
            --red: #a82a2a;
            --amber: #e0a030;
            --night: #0a0814;
            --night-2: #111827;
            --uv: #7c3aed;
        }

        * {
            box-sizing: border-box;
        }

        html,
        body {
            margin: 0;
        }

        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background: var(--night);
            color: var(--ink);
            font-family: 'Courier Prime', 'Courier New', monospace;
        }

        .tape {
            height: 10px;
            background: repeating-linear-gradient(-45deg, var(--amber) 0 14px, #16110a 14px 28px);
        }

        .topbar {
            padding: 18px 28px;
            border-bottom: 1px solid rgba(255, 255, 255, .07);
            font-family: 'Special Elite', 'Courier New', monospace;
            color: var(--amber);
            font-size: 1.35rem;
            letter-spacing: .04em;
        }

        .topbar a {
            color: inherit;
            text-decoration: none;
        }

        .topbar small {
            display: block;
            margin-top: 2px;
            font-family: 'Courier Prime', monospace;
            font-size: .72rem;
            letter-spacing: .12em;
            color: #6f8fb8;
        }

        main {
            flex: 1;
            display: grid;
            place-items: center;
            padding: 40px 20px 56px;
        }

        .file {
            position: relative;
            width: min(920px, 100%);
            display: grid;
            grid-template-columns: 1fr 260px;
            gap: 36px;
            align-items: center;
            padding: 52px 52px 48px;
            border-radius: 10px;
            background:
                repeating-linear-gradient(0deg, rgba(0, 0, 0, .035) 0 2px, transparent 2px 4px),
                linear-gradient(135deg, var(--paper), var(--paper-dark));
            box-shadow: 0 30px 60px rgba(0, 0, 0, .55), 0 0 0 1px rgba(224, 160, 48, .25);
        }

        .stamp {
            position: absolute;
            top: -16px;
            left: 40px;
            transform: rotate(-3deg);
            padding: 6px 14px;
            border: 3px solid var(--red);
            border-radius: 3px;
            background: var(--paper);
            color: var(--red);
            font-family: 'Special Elite', monospace;
            font-size: 1.05rem;
            letter-spacing: .08em;
        }

        .code {
            margin: 0;
            font-family: 'Special Elite', monospace;
            font-size: clamp(5.5rem, 17vw, 9.5rem);
            line-height: .95;
            color: var(--red);
            text-shadow: 3px 3px 0 rgba(28, 23, 18, .14);
        }

        h1 {
            margin: 10px 0 14px;
            font-family: 'Special Elite', monospace;
            font-weight: 400;
            font-size: clamp(1.5rem, 4vw, 2.1rem);
            line-height: 1.2;
        }

        .msg {
            margin: 0 0 22px;
            font-size: 1.05rem;
            line-height: 1.7;
            max-width: 46ch;
        }

        .note {
            position: relative;
            margin: 0 0 26px;
            padding: 14px 16px;
            border: 1px solid rgba(28, 23, 18, .25);
            border-radius: 4px;
            background: rgba(255, 255, 255, .28);
            font-size: .85rem;
            line-height: 1.6;
            max-width: 46ch;
            touch-action: none;
            cursor: crosshair;
        }

        .note b {
            color: var(--red);
        }

        .uv-text {
            display: block;
            margin-top: 6px;
            color: var(--uv);
            font-weight: 700;
            -webkit-mask-image: radial-gradient(circle 64px at var(--x, -300px) var(--y, -300px), #000 30%, transparent 100%);
            mask-image: radial-gradient(circle 64px at var(--x, -300px) var(--y, -300px), #000 30%, transparent 100%);
        }

        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 14px;
        }

        .btn {
            padding: 14px 22px;
            border: 0;
            border-radius: 3px;
            font-family: 'Courier Prime', monospace;
            font-weight: 700;
            font-size: .95rem;
            text-decoration: none;
            cursor: pointer;
            box-shadow: 0 4px 0 rgba(0, 0, 0, .35);
            transition: transform .12s, box-shadow .12s;
        }

        .btn:hover {
            transform: translateY(2px);
            box-shadow: 0 2px 0 rgba(0, 0, 0, .35);
        }

        .btn:focus-visible {
            outline: 3px solid var(--uv);
            outline-offset: 3px;
        }

        .btn-red {
            background: var(--red);
            color: #fff;
        }

        .btn-dark {
            background: #1c1712;
            color: var(--amber);
        }

        .badge {
            transform: rotate(2.5deg);
            padding: 26px 20px 22px;
            border-radius: 4px;
            background: var(--night-2);
            border-top: 2px solid var(--amber);
            box-shadow: 0 14px 30px rgba(0, 0, 0, .45);
            text-align: center;
            color: #7fa0d0;
        }

        .badge svg {
            width: 100%;
            height: auto;
            display: block;
            margin-bottom: 14px;
        }

        .badge strong {
            display: block;
            font-family: 'Special Elite', monospace;
            font-weight: 400;
            color: var(--amber);
            letter-spacing: .18em;
            font-size: .95rem;
        }

        .badge span {
            display: block;
            margin-top: 6px;
            font-size: .72rem;
            letter-spacing: .06em;
        }

        @media (max-width: 760px) {
            .file {
                grid-template-columns: 1fr;
                padding: 44px 26px 34px;
            }

            .badge {
                max-width: 240px;
                margin: 0 auto;
            }

            .stamp {
                left: 20px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .btn {
                transition: none;
            }
        }
    </style>
</head>

<body>
    <div class="tape"></div>
    <div class="topbar">
        <a href="{{ url('/') }}">KLUB DETEKTIF CILIK</a>
        <small>ARSIP INVESTIGASI SEKOLAH &amp; MISTERI LINGKUNGAN</small>
    </div>

    <main>
        <section class="file">
            <div class="stamp">@yield('stamp')</div>

            <div>
                <p class="code">@yield('code')</p>
                <h1>@yield('title')</h1>
                <p class="msg">@yield('message')</p>

                <div class="note" id="uv-zone">
                    <b>Catatan tinta tak terlihat:</b> gerakkan kursor atau jarimu di kotak ini untuk menyorotkan senter
                    UV.
                    <span class="uv-text">@yield('secret')</span>
                </div>

                <div class="actions">
                    <a class="btn btn-red" href="{{ url('/') }}">Kembali ke Markas</a>
                    @hasSection('secondary')
                        @yield('secondary')
                    @else
                        <button class="btn btn-dark" type="button" onclick="history.back()">Halaman sebelumnya</button>
                    @endif
                </div>
            </div>

            <aside class="badge" aria-hidden="true">
                <svg viewBox="0 0 200 160" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="86" cy="72" r="46" fill="none" stroke="#e0a030" stroke-width="9" />
                    <circle cx="86" cy="72" r="38" fill="#1b2437" />
                    <line x1="120" y1="106" x2="172" y2="150" stroke="#e0a030" stroke-width="13"
                        stroke-linecap="round" />
                    <text x="86" y="88" text-anchor="middle" font-size="52" font-family="Special Elite, monospace"
                        fill="#a82a2a">?</text>
                </svg>
                <strong>BARANG BUKTI</strong>
                <span>"JUJUR &bull; TELITI &bull; PEMBERANI"</span>
            </aside>
        </section>
    </main>

    <div class="tape"></div>

    <script>
        (function() {
            var zone = document.getElementById('uv-zone');
            if (!zone) return;
            var text = zone.querySelector('.uv-text');

            function move(e) {
                var r = text.getBoundingClientRect();
                text.style.setProperty('--x', (e.clientX - r.left) + 'px');
                text.style.setProperty('--y', (e.clientY - r.top) + 'px');
            }

            function reset() {
                text.style.setProperty('--x', '-300px');
                text.style.setProperty('--y', '-300px');
            }
            zone.addEventListener('pointermove', move);
            zone.addEventListener('pointerdown', move);
            zone.addEventListener('pointerleave', reset);
        })();
    </script>
</body>

</html>
