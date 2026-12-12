@extends('layouts.app')

@section('title', 'Kartu Detektif - Klub Detektif Cilik')

@section('content')
<div class="kd">
    <article class="kd-card">
        <div class="kd-tape"></div>

        <div class="kd-body">
            <div class="kd-photo">
                @if ($fotoUrl)
                    <img src="{{ $fotoUrl }}" alt="Foto {{ $nama }}" referrerpolicy="no-referrer">
                @else
                    <span>🕵️</span>
                @endif
            </div>

            <h1 class="kd-name">{{ $nama }}</h1>

            <div class="kd-role">DETEKTIF</div>

            <p class="kd-line">"Setiap misteri meninggalkan jejak."</p>
        </div>
    </article>

    <div class="kd-actions">
        <a href="{{ route('cases.index') }}" class="kd-btn kd-btn-dark">🔍 Mulai Misi</a>
        <a href="{{ route('masuk.form') }}" class="kd-btn kd-btn-light">✏️ Ubah Kartu</a>
    </div>
</div>
@endsection