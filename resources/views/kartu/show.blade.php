@extends('layouts.app')

@section('title', 'Kartu Anggota - Klub Detektif Cilik')

@section('content')
    <div class="kdc-wrap">
        <div class="sa-table">
            <div class="sa-stack">

                <div class="sa-folder">
                    <div class="sa-paper">
                        <span class="sa-pin"></span>

                        <div class="sa-bar">AGEN RAHASIA</div>

                        <div class="sa-top">
                            <div class="sa-info">
                                <div class="sa-name">{{ $nama }}</div>

                                <dl class="sa-lines">
                                    <div><dt>ID DETEKTIF</dt><dd>{{ $id }}</dd></div>
                                    <div><dt>PANGKAT</dt><dd>Detektif Cilik</dd></div>
                                    <div><dt>MARKAS</dt><dd>Banjarmasin</dd></div>
                                    <div><dt>STATUS</dt><dd>Aktif</dd></div>
                                </dl>
                            </div>

                            <div class="sa-photo">
                                @if ($fotoUrl)
                                    <img src="{{ $fotoUrl }}" alt="Foto {{ $nama }}" referrerpolicy="no-referrer">
                                @else
                                    <span>🕵️</span>
                                @endif
                            </div>
                        </div>

                        <div class="sa-bar sa-bar-sub">CIRI-CIRI</div>

                        <div class="sa-traits">
                            <div><small>TINGGI</small> ??? cm</div>
                            <div><small>RAMBUT</small> ???</div>
                            <div><small>MATA</small> ???</div>
                        </div>

                        <div class="sa-bottom">
                            <div class="sa-snap">
                                <span class="sa-tape"></span>
                                <div class="sa-snap-img">
                                    @if ($fotoUrl)
                                        <img src="{{ $fotoUrl }}" alt="" referrerpolicy="no-referrer">
                                    @endif
                                </div>
                            </div>

                            <span class="sa-clip sa-clip-1">📎</span>
                            <span class="sa-clip sa-clip-2">📎</span>
                            <span class="sa-seal">KDC<br>2026</span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection