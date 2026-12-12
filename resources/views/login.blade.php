@extends('layouts.app')

@section('title', 'Masuk Markas - Klub Detektif Cilik')

@section('content')
@php
    $badges = [
        ['value' => 'Elang Teliti',        'icon' => '🦅'],
        ['value' => 'Burung Hantu Bijak',  'icon' => '🦉'],
        ['value' => 'Rubah Cerdik',        'icon' => '🦊'],
        ['value' => 'Singa Pemberani',     'icon' => '🦁'],
    ];
@endphp

<div class="lg">
    <form class="lg-card" method="POST" action="{{ route('login.process') }}">
        @csrf

        <div class="lg-tab">FORMULIR PENDAFTARAN // DETEKTIF BARU</div>

        <span class="lg-stamp">IZIN MASUK MARKAS</span>

        <h1 class="lg-title">Siapa Namamu, Detektif?</h1>
        <p class="lg-desc">
            Isi data diri dan pilih lencanamu. Setelah itu kamu bisa membuka Berkas Misi
            dan mulai menyelidiki kasus pertamamu.
        </p>

        @if ($errors->any())
            <div class="lg-error">
                <strong>Ups, ada yang belum lengkap:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <a href="{{ route('google.redirect') }}" class="lg-google">
            <svg viewBox="0 0 48 48" aria-hidden="true">
                <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/>
                <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/>
                <path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/>
                <path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/>
            </svg>
            MASUK DENGAN GOOGLE
        </a>

        <div class="lg-or">ATAU ISI MANUAL</div>

        <label class="lg-label" for="nama_detektif">NAMA DETEKTIF</label>
        <input
            id="nama_detektif"
            name="nama_detektif"
            class="lg-input"
            type="text"
            maxlength="30"
            placeholder="Contoh: Detektif Awi"
            value="{{ old('nama_detektif') }}"
            required
            autofocus
        >

        <div class="lg-label">PILIH LENCANA</div>
        <div class="lg-badges">
            @foreach ($badges as $badge)
                <label class="lg-badge">
                    <input
                        type="radio"
                        name="lencana"
                        value="{{ $badge['value'] }}"
                        @checked(old('lencana') === $badge['value'])
                        required
                    >
                    <span class="lg-badge-box">
                        <span class="lg-badge-icon">{{ $badge['icon'] }}</span>
                        <span class="lg-badge-name">{{ $badge['value'] }}</span>
                    </span>
                </label>
            @endforeach
        </div>

        <button type="submit" class="lg-btn">🔍 MASUK MARKAS</button>

        <p class="lg-motto">"JUJUR • TELITI • PEMBERANI"</p>
    </form>
</div>
@endsection