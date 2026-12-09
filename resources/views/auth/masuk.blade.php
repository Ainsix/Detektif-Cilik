@extends('layouts.app')

@section('title', 'Masuk - Klub Detektif Cilik')

@section('content')
    <div class="mk-wrap">
        <form class="mk-card" method="POST" action="{{ route('masuk.simpan') }}" enctype="multipart/form-data">
            @csrf {{-- wajib di Laravel, tanpa ini form error 419 --}}

            {{-- [TEKS] Judul formulir --}}
            <div class="mk-eyebrow">// PENDAFTARAN DETEKTIF</div>
            <h2>Buat Kartu Detektif</h2>

            {{-- Pesan error validasi --}}
            @if ($errors->any())
                <div class="mk-error">
                    @foreach ($errors->all() as $e)
                        <div>• {{ $e }}</div>
                    @endforeach
                </div>
            @endif

            {{-- [TEKS] Label dan isian. name="..." harus sama dengan aturan validasi di controller --}}
            <label>Nama lengkap
                <input type="text" name="nama" value="{{ old('nama') }}" required>
            </label>

            <label>Nomor telepon
                <input type="text" name="telepon" value="{{ old('telepon') }}" required>
            </label>

            <label>Asal sekolah
                <input type="text" name="sekolah" value="{{ old('sekolah') }}" required>
            </label>

            <label>Peran (menentukan pangkat)
                <select name="peran" required>
                    <option value="siswa" @selected(old('peran') === 'siswa')>Siswa → Detektif Cilik</option>
                    <option value="guru" @selected(old('peran') === 'guru')>Guru → Detektif Senior</option>
                </select>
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
