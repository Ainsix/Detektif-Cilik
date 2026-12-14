@extends('layouts.app')

@section('title', $kasus['judul'] . ' - Klub Detektif Cilik')

@section('content')
    <div class="ks-wrap">
        <article class="ks-paper">

            <div class="ks-top">
                <span class="ks-no">KASUS #{{ $kasus['no'] }}</span>
                <span class="ks-level">LEVEL: {{ strtoupper($kasus['level']) }}</span>
            </div>

            {{-- Stempel hanya muncul kalau pemain INI sudah memecahkannya --}}
            @if ($solved)
                <span class="ks-stamp">TERPECAHKAN</span>
            @endif

            {{-- [TEKS] Judul dan cerita kasus, dari config/kasus.php --}}
            <h1>{{ $kasus['judul'] }}</h1>
            <p class="ks-desc">{{ $kasus['desc'] }}</p>

            {{-- Hasil tebakan terakhir (flash message, hilang setelah refresh) --}}
            @if (session('hasil') === 'salah')
                <div class="ks-msg ks-salah">❌ Belum tepat. Periksa buktinya lagi, lalu coba tebak ulang!</div>
            @endif

            @if ($solved)
                {{-- [TEKS] Penjelasan, tampil setelah kasus terpecahkan --}}
                <div class="ks-msg ks-benar">
                    ✅ <strong>Kasus terpecahkan!</strong> Pelakunya: {{ $kasus['pelaku'] }}.<br>
                    {{ $kasus['penjelasan'] }}
                </div>
            @else
                {{-- Form tebak pelaku. @csrf wajib untuk form POST --}}
                <form method="POST" action="{{ route('misi.tebak', $kasus['no']) }}">
                    @csrf
                    {{-- [TEKS] Judul daftar tersangka --}}
                    <h3>Siapa pelakunya?</h3>

                    @foreach ($kasus['tersangka'] as $nama)
                        <label class="ks-opsi">
                            <input type="radio" name="pelaku" value="{{ $nama }}" required>
                            {{ $nama }}
                        </label>
                    @endforeach

                    <button type="submit" class="ks-btn">🔍 TEBAK PELAKU</button>
                </form>
            @endif

            <a href="{{ url('/') }}" class="ks-back">← Kembali ke Arsip Misi</a>
        </article>
    </div>

    <style>
        .ks-wrap {
            padding: 40px 20px 70px;
            font-family: 'Courier Prime', monospace;
            display: grid;
            place-items: center;
        }

        .ks-paper {
            width: min(720px, 100%);
            padding: 38px;
            color: #1a1a1a;
            border-radius: 6px;
            background:
                repeating-linear-gradient(0deg, rgba(0, 0, 0, .04) 0 2px, transparent 2px 5px),
                radial-gradient(ellipse at center, #eee3c6 0%, #d9ccaa 100%);
            box-shadow: 0 10px 30px rgba(0, 0, 0, .5);
        }

        .ks-top {
            display: flex;
            justify-content: space-between;
            font-size: .8rem;
        }

        .ks-no {
            color: #a52a2a;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .ks-level {
            background: #d4cfc4;
            border: 1px solid #b3ad9e;
            padding: 4px 10px;
            border-radius: 3px;
        }

        .ks-stamp {
            display: inline-block;
            margin-top: 14px;
            transform: rotate(-3deg);
            color: #a52a2a;
            border: 3px solid #a52a2a;
            padding: 4px 10px;
            font-family: 'Special Elite', monospace;
            letter-spacing: 2px;
        }

        .ks-paper h1 {
            font-family: 'Special Elite', monospace;
            font-size: 2rem;
            margin: 16px 0 10px;
        }

        .ks-desc {
            line-height: 1.7;
            margin: 0 0 22px;
        }

        .ks-paper h3 {
            font-family: 'Special Elite', monospace;
            margin: 0 0 10px;
        }

        .ks-opsi {
            display: block;
            padding: 12px 14px;
            margin-bottom: 8px;
            cursor: pointer;
            background: rgba(255, 255, 255, .4);
            border: 1px solid #b3ad9e;
            border-radius: 4px;
        }

        .ks-opsi:hover {
            border-color: #a52a2a;
        }

        .ks-btn {
            margin-top: 10px;
            width: 100%;
            padding: 14px;
            cursor: pointer;
            font-family: inherit;
            font-weight: 700;
            letter-spacing: 1px;
            background: #1c1612;
            color: #d9a441;
            border: 0;
            border-radius: 4px;
        }

        .ks-msg {
            padding: 12px 16px;
            border-radius: 4px;
            margin-bottom: 18px;
            line-height: 1.6;
        }

        .ks-salah {
            background: #f8d7d7;
            border: 1px solid #a52a2a;
            color: #7a1d1d;
        }

        .ks-benar {
            background: #dcefd9;
            border: 1px solid #2f7d32;
            color: #1f5a22;
        }

        .ks-back {
            display: inline-block;
            margin-top: 22px;
            color: #5a5446;
            text-decoration: none;
        }
    </style>
@endsection
