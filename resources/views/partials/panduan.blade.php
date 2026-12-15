{{-- ========== PANDUAN BERMAIN ========== --}}
<section class="pg" id="panduan">

    <div class="kdc-tabs">
        <a class="kdc-tab" href="{{ url('/') }}">RAHASIA JUNIOR</a>
        <div class="kdc-tab">PANDUAN BERMAIN</div>
    </div>

    <div class="pg-paper">
        <h2 class="pg-title">Cara Bermain</h2>
        <p class="pg-lead">
            Setiap kasus punya jejak yang menunggu ditemukan. Ikuti enam langkah ini,
            lalu pecahkan misterinya dengan berpikir teliti.
        </p>

        <ol class="pg-steps">
            <li class="pg-step">
                <span class="pg-num">1</span>
                <span class="pg-icon">
                    <img src="{{ asset('images/kartu.jpg') }}" alt="Kartu Detektif" class="pg-px-icon js-panduan-clean" draggable="false">
                </span>
                <h3>Buat Kartu Detektif!!</h3>
                <p>Masuk dengan akun Google, lalu isi nama dan foto untuk membuat kartu detektifmu </p>
            </li>

            <li class="pg-step">
                <span class="pg-num">2</span>
                <span class="pg-icon">
                    <img src="{{ asset('images/berkas.jpg') }}" alt="Berkas Misi" class="pg-px-icon js-panduan-clean" draggable="false">
                </span>
                <h3>Pilih Berkas Misi</h3>
                <p>Buka menu Berkas Misi, lalu pilih kasus yang belum terkunci di papan quest dan selesaikan!.</p>
            </li>

            <li class="pg-step">
                <span class="pg-num">3</span>
                <span class="pg-icon">
                    <img src="{{ asset('images/caribukti.jpg') }}" alt="Cari Bukti" class="pg-px-icon js-panduan-clean" draggable="false">
                </span>
                <h3>Cari Bukti!</h3>
                <p>Ambil Alat Detektif mu dan cari bukti di TKP!</p>
            </li>

            <li class="pg-step">
                <span class="pg-num">4</span>
                <span class="pg-icon">
                    <img src="{{ asset('images/' . rawurlencode('buku bukti.jpg')) }}" alt="Buku Bukti" class="pg-px-icon js-panduan-clean" draggable="false">
                </span>
                <h3>Catat Petunjuk dan hubungkan buktinya!</h3>
                <p>Setiap temuan masuk ke Buku Catatan, Baca dan hubungkan satu sama lain!</p>
            </li>

            <li class="pg-step">
                <span class="pg-num">5</span>
                <span class="pg-icon">
                    <img src="{{ asset('images/lampu.jpg') }}" alt="Petunjuk" class="pg-px-icon js-panduan-clean" draggable="false">
                </span>
                <h3>Kebingungan?</h3>
                <p>Kalau masih kebingungan, coba gunakan clue yang tersedia!</p>
            </li>

            <li class="pg-step">
                <span class="pg-num">6</span>
                <span class="pg-icon">
                    <img src="{{ asset('images/medali.jpg') }}" alt="Medali" class="pg-px-icon js-panduan-clean" draggable="false">
                </span>
                <h3>Pecahkan Kasus</h3>
                <p>Kalau buktinya sudah cukup, Tangkap suspect yang benar!</p>
            </li>
        </ol>

        <div class="pg-tips">
            <h3 class="pg-tips-title">
                <img src="{{ asset('images/kacapemebsar.jpg') }}"
                     onerror="if(!this.dataset.fb){this.dataset.fb='1';this.src='{{ asset('images/kacapembesar.jpg') }}';}"
                     alt="Kaca Pembesar"
                     class="pg-inline-icon js-panduan-clean"
                     draggable="false">
                <span>Tips Detektif Hebat</span>
            </h3>
            <ul>
                <li>Jangan menebak asal. Tebakan yang salah akan ditertawakan</li>
                <li>Satu petunjuk belum cukup. Cocokkan beberapa bukti sebelum menyimpulkan.</li>
                <li>Periksa juga tempat yang jarang dilirik, bukti sering bersembunyi di sana.</li>
                <li>Nyalakan Senter UV di pojok kanan atas untuk membaca tulisan yang tersembunyi.</li>
            </ul>
        </div>

        <div class="pg-cta">
            <a href="{{ route('cases.index') }}" class="kdc-btn kdc-btn-dark pg-cta-btn">
                <img src="{{ asset('images/kacapemebsar.jpg') }}"
                     onerror="if(!this.dataset.fb){this.dataset.fb='1';this.src='{{ asset('images/kacapembesar.jpg') }}';}"
                     alt="Mulai Menyelidiki"
                     class="pg-inline-icon js-panduan-clean"
                     draggable="false">
                <span>Mulai Menyelidiki</span>
            </a>
        </div>
    </div>

</section>

<style>
    .pg-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 88px;
        margin-bottom: 8px;
    }

    .pg-px-icon {
        width: 84px;
        height: 84px;
        object-fit: contain;
        image-rendering: pixelated;
        display: block;
    }

    .pg-tips-title {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .pg-cta-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
    }

    .pg-inline-icon {
        width: 36px;
        height: 36px;
        object-fit: contain;
        image-rendering: pixelated;
        flex-shrink: 0;
    }
</style>

<script>
    (function () {
        function cleanPanduanIcon(imgEl) {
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

                // Bersihkan area pojok kanan bawah jika ada badge watermark kecil
                const wmStartX = Math.floor(w * 0.72);
                const wmStartY = Math.floor(h * 0.72);
                let hasCornerBadge = false;
                for (let y = wmStartY; y < h - 4; y += 4) {
                    for (let x = wmStartX; x < w - 4; x += 4) {
                        const p = (y * w + x) * 4;
                        if (d[p] < 210 || d[p + 1] < 210 || d[p + 2] < 210) {
                            const cp = ((h - 2) * w + (w - 2)) * 4;
                            if (d[cp] > 235 && d[cp + 1] > 235 && d[cp + 2] > 235) {
                                hasCornerBadge = true;
                            }
                        }
                    }
                }
                if (hasCornerBadge) {
                    for (let y = wmStartY; y < h; y++) {
                        for (let x = wmStartX; x < w; x++) {
                            d[(y * w + x) * 4 + 3] = 0;
                        }
                    }
                }

                // Ambil warna background dominan dari 4 sudut gambar
                const corners = [
                    0,
                    w - 1,
                    (h - 1) * w,
                    (h - 1) * w + (w - 1)
                ];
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
                    const dr = Math.abs(d[p] - bgR);
                    const dg = Math.abs(d[p + 1] - bgG);
                    const db = Math.abs(d[p + 2] - bgB);
                    return dr < 36 && dg < 36 && db < 36;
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

                ctx.putImageData(imgData, 0, 0);
                imgEl.src = canvas.toDataURL('image/png');
            };

            if (imgEl.complete) process();
            else imgEl.addEventListener('load', process, { once: true });
        }

        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('.js-panduan-clean').forEach(cleanPanduanIcon);
        });
    })();
</script>