@php
    $profil = session('profil', [
        'nama' => 'Belum ada data',
        'foto' => null,
        'id' => '-',
    ]);
@endphp

<div class="ag-folder">
    <div class="ag-paper">
        <span class="ag-pin"></span>

        <div class="ag-header">AGEN DETEKTIF</div>

        <div class="ag-main">
            <div class="ag-data">
                <div class="ag-name">{{ $profil['nama'] }}</div>

                <dl class="ag-lines">
                    <div><dt>ID DETEKTIF</dt><dd>{{ $profil['id'] }}</dd></div>
                    <div><dt>PANGKAT</dt><dd>Detektif Cilik</dd></div>
                    <div><dt>MARKAS</dt><dd>Banjarmasin</dd></div>
                </dl>
            </div>

            <div class="ag-photo">
                @if ($profil['foto'])
                    <img src="{{ asset($profil['foto']) }}" alt="Foto {{ $profil['nama'] }}">
                @else
                    <span>{{ strtoupper(substr($profil['nama'], 0, 1)) }}</span>
                @endif
            </div>
        </div>

        <div class="ag-header ag-sub">CIRI-CIRI</div>
        <div class="ag-footer">
            <span class="ag-clip">📎</span>
            <span class="ag-stamp">DISETUJUI</span>
        </div>
    </div>
</div>