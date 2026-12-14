@extends('layouts.app')

@section('title', 'Markas Besar - Klub Detektif Cilik')

@section('content')
    <div class="kdc-wrap">

        {{-- [TEKS] Label tab map di pojok kiri atas --}}
        <div class="kdc-tabs">
            <div class="kdc-tab">RAHASIA JUNIOR</div>
            <a class="kdc-tab" href="{{ route('panduan') }}">PANDUAN BERMAIN</a>
        </div>

        <section class="kdc-paper">

            {{-- ========== KOLOM KIRI ========== --}}
            <div class="kdc-left">

                {{-- [TEKS] Stempel merah (miring) + label status --}}
                <div class="kdc-top">
                    <span class="kdc-stamp">BERKAS ANAK-ANAK</span>
                    <span class="kdc-status">STATUS: MARKAS SIAGA PENUH</span>
                </div>

                {{-- [TEKS] Judul utama. Bagian merah ada di dalam <span> --}}
                <h1 class="kdc-h1">
                    Selamat Datang di Markas Besar
                    <span class="kdc-red">Klub Detektif Cilik</span>
                </h1>

                {{-- [TEKS] Paragraf pembuka (dummy) --}}
                <p class="kdc-desc">
                    Bantu Banjarmasin Menyelesaikan misteri dan masalah yang ada sebagai detektif cilik yang baik dan
                    terpercaya!!
                </p>

                {{-- [TEKS] Kotak catatan UV. Isi rahasia baru terlihat saat Senter UV NYALA --}}
                <div class="kdc-note">
                    <strong class="kdc-red">
                        👁 CATATAN TINTA TAK TERLIHAT:
                    </strong>
                    Nyalakan Senter UV di pojok kanan atas untuk membaca pesan rahasia ini:
                    <span class="kdc-secret">[PESAN RAHASIA DUMMY: kode sandi markas 1234]</span>
                </div>

                {{-- [LINK] Dua tombol aksi. Ganti href="#" dengan route() nanti --}}
                <div class="kdc-actions">
                    <a href="{{ route('cases.index') }}" class="kdc-btn kdc-btn-dark"> Buka Berkas Misi</a>
                    <a href="{{ route('masuk.form') }}" class="kdc-btn kdc-btn-red">🪪 Buat Kartu Detektif</a>
                </div>
            </div>

            {{-- ========== KOLOM KANAN: KARTU LENCANA ========== --}}
            <aside class="kdc-card">

                {{-- [GAMBAR] Placeholder lencana. Ganti dengan:
                 <img src="{{ asset('images/lencana.png') }}" alt="Lencana"> --}}
                <img src="{{ asset('images/G1.jpg') }}" alt="Lencana" class="kdc-img-real">
                {{-- [TEKS] Judul dan slogan kartu --}}
                <div class="kdc-card-title">LENCANA RESMI</div>
                <div class="kdc-card-sub">"JUJUR • TELITI • PEMBERANI"</div>
            </aside>

        </section>
    </div>

@endsection