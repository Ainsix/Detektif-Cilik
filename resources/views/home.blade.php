@extends('layouts.app')

@section('title', 'Markas Besar - Klub Detektif Cilik')

@section('content')
    <div class="kdc-wrap">

        {{-- [TEKS] Label tab map di pojok kiri atas --}}
        <div class="kdc-tab">RAHASIA JUNIOR</div>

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
                {{-- ========== DATA DUMMY PROFIL ==========
     [DATA] Nanti ganti dengan data akun yang login, misalnya auth()->user().
     'peran' hanya boleh 'siswa' atau 'guru'. Pangkat dihitung otomatis dari peran,
     jadi tidak perlu diisi manual. Coba ganti 'siswa' jadi 'guru' untuk melihat bedanya. --}}
                @php
                    // [DATA] Ambil dari session hasil formulir. Kalau belum mengisi, pakai data kosong (dummy)
                    $sudahMasuk = session()->has('profil');
                    $profil = session('profil', [
                        'nama' => 'Belum ada data',
                        'foto' => null,
                        'telepon' => '-',
                        'id' => '-',
                        'sekolah' => '-',
                    ]);

                    // [TEKS] Pangkat tetap untuk semua pengguna
                    $pangkat = 'DETEKTIF CILIK';
                @endphp

                <div class="kdc-profile">
                    {{-- [TEKS] Judul kecil bagian berkas --}}
                    <div class="kdc-profile-title">// DATA DETEKTIF</div>

                    <div class="kdc-profile-body">

                        {{-- [GAMBAR] Foto profil. Kalau 'foto' kosong, tampil inisial nama sebagai pengganti.
             Foto taruh di public/images/, lalu isi 'foto' => 'images/namafile.jpg' --}}
                        <div class="kdc-avatar">
                            @if ($profil['foto'])
                                <img src="{{ asset($profil['foto']) }}" alt="Foto {{ $profil['nama'] }}">
                            @else
                                {{ strtoupper(substr($profil['nama'], 0, 1)) }}
                            @endif
                        </div>

                        {{-- [TEKS] Kolom data. Tiap <div> = satu baris: label (dt) dan isi (dd) --}}
                        <dl class="kdc-fields">
                            <div class="kdc-wide">
                                <dt>NAMA</dt>
                                <dd>{{ $profil['nama'] }}</dd>
                            </div>
                            <div>
                                <dt>ID DETEKTIF</dt>
                                <dd>{{ $profil['id'] }}</dd>
                            </div>
                            <div>
                                <dt>NOMOR TELEPON</dt>
                                <dd>{{ $profil['telepon'] }}</dd>
                            </div>
                            <div class="kdc-wide">
                                <dt>ASAL SEKOLAH</dt>
                                <dd>{{ $profil['sekolah'] }}</dd>
                            </div>
                            {{-- Pangkat tampil sebagai stempel merah, nilainya dari variabel $pangkat di atas --}}
                            <div class="kdc-wide">
                                <dt>PANGKAT</dt>
                                <dd><span class="kdc-rank">{{ $pangkat }}</span></dd>
                            </div>
                        </dl>
                    </div>
                </div>
                {{-- [TEKS] Kotak catatan UV. Isi rahasia baru terlihat saat Senter UV NYALA --}}
                <div class="kdc-note">
                    <strong class="kdc-red">
                        <> CATATAN TINTA TAK TERLIHAT:
                    </strong>
                    Nyalakan Senter UV di pojok kanan atas untuk membaca pesan rahasia ini:
                    <span class="kdc-secret">[PESAN RAHASIA DUMMY: kode sandi markas 1234]</span>
                </div>

                {{-- [LINK] Dua tombol aksi. Ganti href="#" dengan route() nanti --}}
                {{-- [LINK] Tombol aksi. Tombol merah hanya tampil kalau BELUM membuat kartu detektif --}}
                <div class="kdc-actions">
                    <a href="#" class="kdc-btn kdc-btn-dark">Buka Berkas Misi</a>

                    {{-- session()->has('profil') = true kalau formulir sudah dikirim (sudah "login") --}}
                    @unless (session()->has('profil'))
                        <a href="{{ route('masuk') }}" class="kdc-btn kdc-btn-red">
                            Buat Kartu Detektif</a>
                    @endunless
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
