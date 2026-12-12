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

            <label>Asal sekolah
                <input type="text" name="sekolah" value="{{ old('sekolah') }}" required>
            </label>

            {{-- [GAMBAR] Foto profil (opsional) --}}
            <label>Foto profil (opsional)
                <input type="file" name="foto" accept="image/*">
            </label>

            <button type="submit">🪪 Masuk ke Markas</button>
        </form>
    </div>

    <style>
        .mk-wrap {
            display: grid;
            place-items: center;
            padding: 50px 20px;
            font-family: 'Courier Prime', monospace;
        }

        .mk-card {
            width: min(460px, 100%);
            padding: 32px;
            color: #e5e7eb;
            background: #11121a;
            border: 1px solid #2a2d3b;
            border-left: 5px solid #d9a441;
            border-radius: 6px;
        }

        .mk-eyebrow {
            color: #d9a441;
            font-size: .75rem;
            letter-spacing: 2px;
        }

        .mk-card h2 {
            font-family: 'Special Elite', monospace;
            font-size: 1.9rem;
            margin: 6px 0 20px;
        }

        .mk-card label {
            display: block;
            font-size: .8rem;
            color: #aab0bd;
            margin-bottom: 14px;
        }

        .mk-card input,
        .mk-card select {
            width: 100%;
            box-sizing: border-box;
            margin-top: 6px;
            padding: 12px 14px;
            font-family: inherit;
            font-size: 1rem;
            color: #e5e7eb;
            background: #0a0b11;
            border: 1px solid #2a2d3b;
            border-radius: 4px;
        }

        .mk-card input:focus,
        .mk-card select:focus {
            outline: none;
            border-color: #d9a441;
        }

        .mk-card button {
            width: 100%;
            margin-top: 8px;
            padding: 14px;
            cursor: pointer;
            font-family: inherit;
            font-weight: 700;
            font-size: 1rem;
            background: #a62626;
            color: #fff;
            border: 0;
            border-radius: 4px;
        }

        .mk-error {
            background: #3b1118;
            border: 1px solid #b91c1c;
            color: #fca5a5;
            padding: 10px 14px;
            border-radius: 4px;
            margin-bottom: 16px;
            font-size: .85rem;
        }
    </style>
@endsection

<script src="{{ asset('js/kartu-form.js') }}"></script>
@endsection

