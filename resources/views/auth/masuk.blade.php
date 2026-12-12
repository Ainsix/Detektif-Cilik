@extends('layouts.app')

@section('title', 'Daftar Kartu Detektif - Klub Detektif Cilik')

@section('content')
@php
    $fotoLama = $kartu->foto ?? session('profil.foto');
@endphp

<div class="kp">
    <form class="kp-card" method="POST" action="{{ route('masuk.simpan') }}" enctype="multipart/form-data">
        @csrf

        <div class="kp-title">KARTU DETEKTIF CILIK</div>

        @if ($errors->any())
            <ul class="kp-error">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif

        <div class="kp-body">

            {{-- Kotak foto: klik untuk memilih gambar --}}
            <input id="foto" name="foto" type="file" accept="image/*" class="kp-file">
            <label class="kp-photo" for="foto">
                <img id="kpPreview" alt="Foto detektif"
                     @if ($fotoLama) src="{{ asset($fotoLama) }}" @else hidden @endif>
                <span class="kp-photo-icon" id="kpIcon" @if ($fotoLama) hidden @endif>🕵️</span>
                <span class="kp-photo-hint" id="kpHint">{{ $fotoLama ? 'Ganti foto' : 'Pilih foto' }}</span>
            </label>

            {{-- Kolom nama + garis hiasan --}}
            <div class="kp-fields">
                <label class="kp-label" for="nama">NAMA</label>
                <input id="nama" name="nama" class="kp-name" type="text" maxlength="60"
                       placeholder="Tulis namamu" required autofocus
                       value="{{ old('nama', $kartu->nama ?? session('profil.nama')) }}">

                <div class="kp-lines" aria-hidden="true">
                    <i></i><i></i><i></i><i></i>
                </div>
            </div>
        </div>

        <button type="submit" class="kp-btn">🪪 BUAT KARTU</button>
    </form>

    <p class="kp-note">Foto boleh dikosongkan (maksimal 2 MB).</p>
</div>

<script src="{{ asset('js/kartu-form.js') }}"></script>
@endsection

