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

                {{-- [LINK] Dua tombol aksi --}}
                <div class="kdc-actions">
                    <a href="{{ route('cases.index') }}" class="kdc-btn kdc-btn-dark">Buka Berkas Misi</a>
                    <a href="{{ route('masuk.form') }}" class="kdc-btn kdc-btn-red kdc-btn-with-icon">
                        <img src="{{ asset('images/kartu.jpg') }}" alt="Kartu Detektif" class="kdc-btn-icon js-home-clean" draggable="false">
                        <span>Buat Kartu Detektif</span>
                    </a>
                </div>
            </div>

            {{-- ========== KOLOM KANAN: KARTU LENCANA ========== --}}
            <aside class="kdc-card">
                <img src="{{ asset('images/G1.jpg') }}" alt="Lencana" class="kdc-img-real">
                <div class="kdc-card-title">LENCANA RESMI</div>
                <div class="kdc-card-sub">"JUJUR • TELITI • PEMBERANI"</div>
            </aside>

        </section>

        {{-- ========== STATISTIK ========== --}}
        <section class="hb">
            <div class="hb-stats">
                <div class="hb-stat">
                    <span class="hb-stat-label">MISI TERPECAHKAN</span>
                    <span class="hb-stat-value">{{ $jumlah }}<small>/{{ $total }}</small></span>
                    <span class="hb-bar"><i style="width: {{ $persen }}%"></i></span>
                </div>
                <div class="hb-stat">
                    <span class="hb-stat-label">LENCANA</span>
                    <span class="hb-stat-value">{{ $jumlah }}<small>/{{ $total }}</small></span>
                </div>
                <div class="hb-stat">
                    <span class="hb-stat-label">PANGKAT</span>
                    <span class="hb-stat-value hb-rank">{{ $pangkat }}</span>
                </div>
            </div>

            {{-- ========== MISI UNTUKMU ========== --}}
            <h2 class="hb-heading">// MISI UNTUKMU</h2>

            @if ($misi->isEmpty())
                <p class="hb-empty">🎉 Semua misi sudah terpecahkan. Kamu detektif hebat!</p>
            @else
                <div class="hb-missions">
                    @foreach ($misi as $k)
                        <article class="hb-note">
                            <span class="hb-pin"></span>
                            <div class="hb-note-meta">
                                <span class="hb-no">KASUS #{{ $k['no'] }}</span>
                                <span class="hb-level">{{ strtoupper($k['level']) }}</span>
                            </div>
                            <h3>{{ $k['judul'] }}</h3>
                            <a href="{{ route('cases.show', $k['no']) }}" class="hb-go">LANJUTKAN →</a>
                        </article>
                    @endforeach
                </div>
            @endif

            {{-- ========== LENCANA ========== --}}
            <h2 class="hb-heading">// KOLEKSI LENCANA</h2>

            <div class="hb-badges">
                @foreach ($kasus as $k)
                    @php $buka = in_array($k['no'], $selesai, true); @endphp
                    <div class="hb-badge {{ $buka ? 'open' : '' }}" title="{{ $buka ? $k['lencana'] : 'Selesaikan kasus #'.$k['no'].' untuk membuka' }}">
                        <span class="hb-badge-icon">{{ $buka ? $k['ikon'] : '🔒' }}</span>
                        <span class="hb-badge-name">{{ $buka ? $k['lencana'] : 'Terkunci' }}</span>
                        <span class="hb-badge-no">#{{ $k['no'] }}</span>
                    </div>
                @endforeach
            </div>
        </section>
    </div>

    <style>
        .kdc-btn-with-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .kdc-btn-icon {
            width: 38px;
            height: 38px;
            object-fit: contain;
            image-rendering: pixelated;
            flex-shrink: 0;
        }
    </style>

    <script>
        (function () {
            function cleanHomeIcon(imgEl) {
                if (imgEl.dataset.cleaned) return;
                const process = () => {
                    if (!imgEl.naturalWidth || imgEl.dataset.cleaned) return;
                    imgEl.dataset.cleaned = '1';

                    const w = imgEl.naturalWidth;
                    const h = imgEl.naturalHeight;
                    const canvas = document.createElement('canvas');
                    canvas.width = w;
                    canvas.height = h;
                    const ctx = canvas.getContext('2d');
                    ctx.drawImage(imgEl, 0, 0);

                    const imgData = ctx.getImageData(0, 0, w, h);
                    const d = imgData.data;

                    const corners = [0, w - 1, (h - 1) * w, (h - 1) * w + (w - 1)];
                    let bgR = 0, bgG = 0, bgB = 0;
                    corners.forEach(idx => {
                        bgR += d[idx * 4];
                        bgG += d[idx * 4 + 1];
                        bgB += d[idx * 4 + 2];
                    });
                    bgR /= 4;
                    bgG /= 4;
                    bgB /= 4;

                    const isSameBg = (idx) => {
                        const p = idx * 4;
                        if (d[p + 3] === 0) return true;
                        return Math.abs(d[p] - bgR) < 36 &&
                               Math.abs(d[p + 1] - bgG) < 36 &&
                               Math.abs(d[p + 2] - bgB) < 36;
                    };

                    const visited = new Uint8Array(w * h);
                    const stack = [];

                    for (let x = 0; x < w; x++) {
                        const top = x;
                        const bot = (h - 1) * w + x;
                        if (isSameBg(top) && !visited[top]) { visited[top] = 1; stack.push(top); }
                        if (isSameBg(bot) && !visited[bot]) { visited[bot] = 1; stack.push(bot); }
                    }
                    for (let y = 0; y < h; y++) {
                        const left = y * w;
                        const right = y * w + (w - 1);
                        if (isSameBg(left) && !visited[left]) { visited[left] = 1; stack.push(left); }
                        if (isSameBg(right) && !visited[right]) { visited[right] = 1; stack.push(right); }
                    }

                    while (stack.length > 0) {
                        const curr = stack.pop();
                        d[curr * 4 + 3] = 0;
                        const cx = curr % w;
                        const cy = (curr - cx) / w;

                        if (cx > 0 && !visited[curr - 1] && isSameBg(curr - 1)) { visited[curr - 1] = 1; stack.push(curr - 1); }
                        if (cx < w - 1 && !visited[curr + 1] && isSameBg(curr + 1)) { visited[curr + 1] = 1; stack.push(curr + 1); }
                        if (cy > 0 && !visited[curr - w] && isSameBg(curr - w)) { visited[curr - w] = 1; stack.push(curr - w); }
                        if (cy < h - 1 && !visited[curr + w] && isSameBg(curr + w)) { visited[curr + w] = 1; stack.push(curr + w); }
                    }

                    // Pangkas area kosong di sekeliling ikon agar tampil maksimal & besar
                    let minX = w, minY = h, maxX = 0, maxY = 0;
                    for (let y = 0; y < h; y++) {
                        for (let x = 0; x < w; x++) {
                            if (d[(y * w + x) * 4 + 3] > 0) {
                                if (x < minX) minX = x;
                                if (x > maxX) maxX = x;
                                if (y < minY) minY = y;
                                if (y > maxY) maxY = y;
                            }
                        }
                    }

                    ctx.putImageData(imgData, 0, 0);

                    if (maxX > minX && maxY > minY) {
                        const cw = maxX - minX + 1;
                        const ch = maxY - minY + 1;
                        const cropCanvas = document.createElement('canvas');
                        cropCanvas.width = cw;
                        cropCanvas.height = ch;
                        cropCanvas.getContext('2d').drawImage(canvas, minX, minY, cw, ch, 0, 0, cw, ch);
                        imgEl.src = cropCanvas.toDataURL('image/png');
                    } else {
                        imgEl.src = canvas.toDataURL('image/png');
                    }
                };

                if (imgEl.complete) process();
                else imgEl.addEventListener('load', process, { once: true });
            }

            document.addEventListener('DOMContentLoaded', () => {
                document.querySelectorAll('.js-home-clean').forEach(cleanHomeIcon);
            });
        })();
    </script>
@endsection