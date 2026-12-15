@extends('layouts.app')

@section('content')
    <div class="qb">
        <div class="qb-top">
            <div>
                <small>// FILE INVESTIGASI AKTIF</small>
                <h1>Arsip Misi Misteri Cilik</h1>
            </div>
            <div class="qb-filters" id="qbFilters">
                <button class="on" data-f="all">Semua ({{ $cases->count() }})</button>
                <button data-f="mudah">Mudah</button>
                <button data-f="sedang">Sedang</button>
                <button data-f="sulit">Sulit</button>
                <button data-f="done">Terpecahkan</button>
            </div>
        </div>

        <div class="qb-frame">
            <div class="qb-plaque">QUEST BOARD</div>
            <div class="qb-board">
                @foreach ($cases as $case)
                    <article class="qb-note {{ $case->is_solved ? 'done' : '' }}" data-level="{{ $case->level }}"
                        data-done="{{ $case->is_solved ? '1' : '0' }}">
                        <i class="qb-pin"></i>

                        @if ($case->is_solved)
                            <span class="qb-stamp">TERPECAHKAN</span>
                        @endif

                        <div class="qb-meta">
                            <span class="k">KASUS #{{ str_pad($case->number, 2, '0', STR_PAD_LEFT) }}</span>
                            <span class="l">LEVEL: {{ strtoupper($case->level) }}</span>
                        </div>

                        <h2 @if ($case->is_solved) style="margin-top:22px" @endif>{{ $case->title }}</h2>
                        <p>{{ $case->description }}</p>

                        @if ($case->is_locked)
                            <span class="qb-btn" style="opacity:.55;cursor:not-allowed" aria-disabled="true">
                                TERKUNCI
                            </span>
                        @else
                            <a class="qb-btn qb-btn-flex" href="{{ route('cases.show', $case->id) }}">
                                <img src="{{ asset('images/kacapemebsar.jpg') }}" alt="" class="qb-px-icon js-transparent-icon">
                                <span>PERIKSA &amp; TEBAK PELAKU</span>
                            </a>
                        @endif
                    </article>
                @endforeach

                <p id="qbEmpty" hidden style="margin:auto;padding:40px 0;text-align:center;font-weight:700">
                    Belum ada kasus di kategori ini.
                </p>
            </div>
        </div>
    </div>

    <style>
        .qb-btn-flex {
            display: inline-flex !important;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .qb-px-icon {
            width: 24px;
            height: 24px;
            object-fit: contain;
            image-rendering: pixelated;
            flex-shrink: 0;
        }
    </style>

    <script>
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

                const isBg = (idx) => {
                    const p = idx * 4;
                    return d[p] > 215 && d[p + 1] > 215 && d[p + 2] > 215;
                };

                for (let x = 0; x < w; x++) {
                    stack.push(x, (h - 1) * w + x);
                }
                for (let y = 0; y < h; y++) {
                    stack.push(y * w, y * w + (w - 1));
                }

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

        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('.js-transparent-icon').forEach((img) => {
                if (img.complete) makeTransparentIcon(img);
                else img.addEventListener('load', () => makeTransparentIcon(img), { once: true });
            });
        });

        (() => {
            const bar = document.getElementById('qbFilters');
            const notes = [...document.querySelectorAll('.qb-note')];
            const empty = document.getElementById('qbEmpty');

            bar.addEventListener('click', (e) => {
                const btn = e.target.closest('button[data-f]');
                if (!btn) return;

                bar.querySelectorAll('button').forEach((b) => b.classList.toggle('on', b === btn));

                const f = btn.dataset.f;
                let shown = 0;
                notes.forEach((n) => {
                    const ok = f === 'all' || (f === 'done' ? n.dataset.done === '1' : n.dataset.level === f);
                    n.style.display = ok ? '' : 'none';
                    if (ok) shown++;
                });
                empty.hidden = shown > 0;
            });
        })();
    </script>
@endsection