@extends('layouts.app')

@section('title', 'Markas Besar - Klub Detektif Cilik')

@section('content')
    <div class="kdc-wrap">

        {{-- [TEKS] Label tab map di pojok kiri atas --}}
        <div class="kdc-tab">MAP ARSIP NO. KDC-2026 // RAHASIA JUNIOR</div>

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
                    Ini teks dummy. Setiap misteri meninggalkan jejak. Ganti paragraf ini
                    dengan deskripsi klub Kakak sendiri.
                </p>

                {{-- [TEKS] Kotak catatan UV. Isi rahasia baru terlihat saat Senter UV NYALA --}}
                <div class="kdc-note">
                    <strong class="kdc-red">👁 CATATAN TINTA TAK TERLIHAT:</strong>
                    Nyalakan Senter UV di pojok kanan atas untuk membaca pesan rahasia ini:
                    <span class="kdc-secret">[PESAN RAHASIA DUMMY: kode sandi markas 1234]</span>
                </div>

                {{-- [LINK] Dua tombol aksi. Ganti href="#" dengan route() nanti --}}
                <div class="kdc-actions">
                    <a href="#" class="kdc-btn kdc-btn-dark">📁 Buka Berkas Misi</a>
                    <a href="#" class="kdc-btn kdc-btn-red">🪪 Buat Kartu Detektif</a>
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

    <style>
        .kdc-wrap {
            padding: 16px 36px 60px;
            font-family: 'Courier Prime', monospace;
        }

        .kdc-img-real {
            width: 200px;
            height: 200px;
            object-fit: contain;
            display: block;
            margin: 0 auto 24px;
        }

        /* Tab map di atas kertas */
        .kdc-tab {
            display: inline-block;
            background: #d8cba8;
            color: #3a3328;
            font-weight: 700;
            font-size: .75rem;
            letter-spacing: 2px;
            padding: 8px 26px;
            border-radius: 8px 8px 0 0;
            margin-left: 40px;
        }

        /* Kertas utama (latar krem bergaris) */
        .kdc-paper {
            display: grid;
            grid-template-columns: 1fr 400px;
            gap: 40px;
            align-items: center;
            padding: 48px 60px;
            border-radius: 8px;
            color: #1a1a1a;
            background:
                repeating-linear-gradient(0deg, rgba(0, 0, 0, .04) 0 2px, transparent 2px 5px),
                radial-gradient(ellipse at center, #eee3c6 0%, #d9ccaa 100%);
            box-shadow: 0 10px 30px rgba(0, 0, 0, .5);
        }

        /* Stempel + status */
        .kdc-top {
            display: flex;
            align-items: center;
            gap: 18px;
            margin-bottom: 12px;
        }

        .kdc-stamp {
            display: inline-block;
            transform: rotate(-4deg);
            color: #a52a2a;
            border: 3px solid #a52a2a;
            padding: 6px 14px;
            font-family: 'Special Elite', monospace;
            letter-spacing: 2px;
            font-weight: 700;
        }

        .kdc-status {
            font-size: .8rem;
            background: #d4cfc4;
            border: 1px solid #b3ad9e;
            padding: 6px 12px;
            border-radius: 4px;
        }

        /* Judul */
        .kdc-h1 {
            font-family: 'Special Elite', monospace;
            font-size: 3.4rem;
            line-height: 1.05;
            margin: 0 0 24px;
        }

        .kdc-red {
            color: #a52a2a;
        }

        .kdc-desc {
            font-size: 1.15rem;
            line-height: 1.7;
            max-width: 700px;
        }

        /* Kotak catatan UV */
        .kdc-note {
            margin: 24px 0;
            padding: 16px 20px;
            background: rgba(255, 255, 255, .35);
            border: 1px solid #b3ad9e;
            border-radius: 4px;
            font-size: .9rem;
            line-height: 1.6;
            max-width: 700px;
        }

        /* Pesan rahasia: tersembunyi dulu */
        .kdc-secret {
            display: block;
            margin-top: 8px;
            color: transparent;
            transition: color .4s, text-shadow .4s;
        }

        /* Muncul saat body punya class .uv-on (dari tombol Senter UV di navbar) */
        body.uv-on .kdc-secret {
            color: #7c3aed;
            text-shadow: 0 0 8px #c084fc;
        }

        /* Tombol */
        .kdc-actions {
            display: flex;
            gap: 16px;
            flex-wrap: wrap;
        }

        .kdc-btn {
            padding: 16px 26px;
            border-radius: 4px;
            font-weight: 700;
            text-decoration: none;
            box-shadow: 0 3px 6px rgba(0, 0, 0, .35);
            transition: transform .15s;
        }

        .kdc-btn:hover {
            transform: translateY(-2px);
        }

        .kdc-btn-dark {
            background: #1c1612;
            color: #d9a441;
        }

        .kdc-btn-red {
            background: #a62626;
            color: #fff;
        }

        /* Kartu lencana gelap */
        .kdc-card {
            background: #0f1420;
            border: 2px solid #d9a441;
            border-radius: 6px;
            padding: 36px 28px 24px;
            text-align: center;
            transform: rotate(1.5deg);
            box-shadow: 0 8px 20px rgba(0, 0, 0, .45);
        }

        .kdc-img {
            width: 200px;
            height: 200px;
            margin: 0 auto 24px;
            display: grid;
            place-items: center;
            border: 2px dashed #d9a441;
            border-radius: 50%;
            color: #d9a441;
            font-size: .8rem;
            letter-spacing: 2px;
        }

        .kdc-card-title {
            color: #d9a441;
            letter-spacing: 3px;
            font-size: 1.1rem;
        }

        .kdc-card-sub {
            color: #9ca3af;
            font-size: .8rem;
            margin-top: 8px;
        }

        /* HP / layar kecil: jadi satu kolom */
        @media (max-width: 992px) {
            .kdc-paper {
                grid-template-columns: 1fr;
                padding: 32px 24px;
            }

            .kdc-h1 {
                font-size: 2.2rem;
            }

            .kdc-card {
                transform: none;
            }
        }
    </style>
    @include('partials.arsip-misi')
    @include('partials.papan-bukti')
    @include('partials.mesin-sandi')
@endsection
