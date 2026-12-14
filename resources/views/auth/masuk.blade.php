@extends('layouts.app')

@section('title', 'Daftar Kartu Detektif - Klub Detektif Cilik')

@section('content')
@php
    $fotoLama = $kartu->foto ?? session('profil.foto');
@endphp

<div class="kdc-wrap">
    <div class="sa-table">
        <div class="sa-stack">
            <form class="sa-folder" method="POST" action="{{ route('masuk.simpan') }}" enctype="multipart/form-data">
                @csrf

                <div class="sa-paper">
                    <span class="sa-pin"></span>

                    <div class="sa-bar">FORMULIR AGEN</div>

                    @if ($errors->any())
                        <ul class="sa-error">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    @endif

                    <div class="sa-top">
                        <div class="sa-info">
                            <label class="sa-label" for="nama">NAMA</label>
                            <input id="nama" name="nama" class="sa-input" type="text" maxlength="60"
                                   placeholder="Tulis namamu" required autofocus
                                   value="{{ old('nama', $kartu->nama ?? session('profil.nama')) }}">

                            <label class="sa-label" for="markas">MARKAS</label>
                            <input id="markas" name="markas" class="sa-input" type="text" maxlength="40"
                                   placeholder="Contoh: Banjarmasin" required
                                   value="{{ old('markas', $kartu->markas ?? session('profil.markas')) }}">
                        </div>

                        {{-- Kotak foto: klik untuk memilih gambar --}}
                        <input id="foto" name="foto" type="file" accept="image/*" class="sa-file">
                        <label class="sa-photo sa-photo-pick" for="foto">
                            <img id="kpPreview" alt="Foto detektif"
                                 @if ($fotoLama) src="{{ asset($fotoLama) }}" @else hidden @endif>
                            <span class="sa-photo-icon" id="kpIcon" @if ($fotoLama) hidden @endif>🕵️</span>
                            <span class="sa-photo-hint" id="kpHint">{{ $fotoLama ? 'Ganti foto' : 'Pilih foto' }}</span>
                        </label>
                    </div>

                    <button type="submit" class="sa-submit">🪪 BUAT KARTU</button>
                    <p class="sa-note">Foto boleh dikosongkan (maksimal 2 MB).</p>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="{{ asset('js/kartu-form.js') }}"></script>
@endsection