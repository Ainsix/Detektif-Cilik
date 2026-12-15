@extends('layouts.app')

@section('title', 'Kartu Anggota - Klub Detektif Cilik')

@section('content')
<div class="kdc-wrap">
    <div class="sa-table">

        <div class="sa-stage">

            {{-- Tombol untuk membuka koleksi --}}
            <input type="checkbox" id="toggleLencana" class="sa-toggle">

            {{-- KERTAS KOLEKSI LENCANA --}}
            <div class="sa-badge-paper">

                <div class="sa-badge-header">
                    ★ Koleksi Lencana
                </div>

                <div class="sa-badge-grid">

                    @forelse ($daftarLencana as $lencana)

                        <div class="sa-badge-item
                            {{ $lencana->earned_at ? 'earned' : 'locked' }}">

                            <div class="sa-badge-icon">

                                @if ($lencana->earned_at)

                                    @switch($lencana->achievement_id)
                                        @case(1)
                                            <span>🔍</span>
                                            @break
                                        @case(2)
                                            <span>👣</span>
                                            @break
                                        @case(3)
                                            <span>⭐</span>
                                            @break
                                        @case(4)
                                            <span>🏆</span>
                                            @break
                                        @default
                                            <span>🏅</span>
                                    @endswitch

                                @else
                                    <span>🔒</span>
                                @endif

                            </div>

                            <div class="sa-badge-name">
                                {{ $lencana->earned_at
                                    ? $lencana->name
                                    : 'Terkunci' }}
                            </div>

                            @if ($lencana->earned_at)
                                <small>
                                    {{ \Carbon\Carbon::parse($lencana->earned_at)->format('d/m/Y') }}
                                </small>
                            @else
                                <small>
                                    #{{ str_pad($lencana->achievement_id, 2, '0', STR_PAD_LEFT) }}
                                </small>
                            @endif

                        </div>

                    @empty

                        <p>Belum ada lencana tersedia.</p>

                    @endforelse

                </div>

                <div class="sa-badge-footer">
                    Kumpulkan semua lencana, Detektif!
                </div>

            </div>

            {{-- DETECTIVE CARD --}}
            <div class="sa-card-front">

                <div class="sa-folder">
                    <div class="sa-paper">

                        <span class="sa-pin"></span>

                        <div class="sa-bar">
                            AGEN RAHASIA
                        </div>

                        <div class="sa-top">

                            <div class="sa-info">

                                <div class="sa-name">
                                    {{ $nama }}
                                </div>

                                <dl class="sa-lines">
                                    <div>
                                        <dt>ID DETEKTIF</dt>
                                        <dd>{{ $id }}</dd>
                                    </div>

                                    <div>
                                        <dt>PANGKAT</dt>
                                        <dd>Detektif Cilik</dd>
                                    </div>

                                    <div>
                                        <dt>MARKAS</dt>
                                        <dd>Banjarmasin</dd>
                                    </div>

                                    <div>
                                        <dt>STATUS</dt>
                                        <dd>Aktif</dd>
                                    </div>
                                </dl>

                            </div>

                            <div class="sa-photo">
                                @if ($fotoUrl)
                                    <img src="{{ $fotoUrl }}"
                                         alt="Foto {{ $nama }}"
                                         referrerpolicy="no-referrer">
                                @else
                                    <span>🕵️</span>
                                @endif
                            </div>

                        </div>

                        {{-- JUMLAH MISI --}}
                        <div class="sa-progress-title">
                            MISI TERPECAHKAN
                        </div>

                        <div class="sa-progress">
                            <span>
                                {{ collect($daftarLencana)->whereNotNull('earned_at')->count() }}
                                /{{ count($daftarLencana) }}
                            </span>

                            <div class="sa-progress-track">
                                <div class="sa-progress-fill"
                                    style="width: {{ count($daftarLencana) ? collect($daftarLencana)->whereNotNull('earned_at')->count() / count($daftarLencana) * 100 : 0 }}%">
                                </div>
                            </div>
                        </div>

                        <div class="sa-bar sa-bar-sub">
                            CIRI-CIRI
                        </div>

                        <div class="sa-traits">
                            <div>
                                <small>TINGGI</small>
                                ??? cm
                            </div>

                            <div>
                                <small>RAMBUT</small>
                                ???
                            </div>

                            <div>
                                <small>MATA</small>
                                ???
                            </div>
                        </div>

                        <div class="sa-bottom">

                            <div class="sa-snap">
                                <span class="sa-tape"></span>

                                <div class="sa-snap-img">
                                    @if ($fotoUrl)
                                        <img src="{{ $fotoUrl }}"
                                             alt=""
                                             referrerpolicy="no-referrer">
                                    @endif
                                </div>
                            </div>

                            <span class="sa-clip sa-clip-1">📎</span>
                            <span class="sa-clip sa-clip-2">📎</span>

                            <span class="sa-seal">
                                KDC<br>2026
                            </span>

                        </div>

                    </div>
                </div>

            </div>

            {{-- TOMBOL CEK LENCANA --}}
            <label for="toggleLencana" class="sa-check-button">
                <span class="sa-open-text">🔍 Cek Lencana</span>
                <span class="sa-close-text">← Tutup Lencana</span>
            </label>

        </div>

    </div>
</div>
@endsection
