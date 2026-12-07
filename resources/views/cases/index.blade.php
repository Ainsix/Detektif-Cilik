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
                <article class="qb-note {{ $case->is_solved ? 'done' : '' }}"
                         data-c="{{ $case->is_solved ? 'done' : $case->level }}">
                    <i class="qb-pin"></i>

                    @if ($case->is_solved)
                        <span class="qb-stamp">TERPECAHKAN</span>
                    @endif

                    <div class="qb-meta">
                        <span class="k">KASUS #{{ str_pad($case->number, 2, '0', STR_PAD_LEFT) }}</span>
                        <span class="l">LEVEL: {{ strtoupper($case->level) }}</span>
                    </div>

                    <h2 @if($case->is_solved) style="margin-top:22px" @endif>{{ $case->title }}</h2>
                    <p>{{ $case->description }}</p>

                    <a class="qb-btn" href="{{ route('cases.show', $case->id) }}">🔍 PERIKSA &amp; TEBAK PELAKU</a>
                </article>
            @endforeach
        </div>
    </div>
</div>
@endsection