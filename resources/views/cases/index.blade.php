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
                            <span class="qb-btn" style="opacity:.55;cursor:not-allowed" aria-disabled="true">🔒
                                TERKUNCI</span>
                        @else
                            <a class="qb-btn" href="{{ route('cases.show', $case->id) }}">🔍 PERIKSA &amp; TEBAK PELAKU</a>
                        @endif
                    </article>
                @endforeach

                <p id="qbEmpty" hidden style="margin:auto;padding:40px 0;text-align:center;font-weight:700">
                    Belum ada kasus di kategori ini.
                </p>
            </div>
        </div>
    </div>

    <script>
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
                    const ok = f === 'all' || (f === 'done' ? n.dataset.done === '1' : n.dataset
                        .level === f);
                    n.style.display = ok ? '' : 'none';
                    if (ok) shown++;
                });
                empty.hidden = shown > 0;
            });
        })();
    </script>
@endsection
