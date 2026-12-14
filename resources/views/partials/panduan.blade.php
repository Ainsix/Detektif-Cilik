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
                <span class="pg-icon">🪪</span>
                <h3>Buat Kartu Detektif</h3>
                <p>Masuk dengan akun Google, lalu isi nama dan foto untuk membuat kartu detektifmu.</p>
            </li>

            <li class="pg-step">
                <span class="pg-num">2</span>
                <span class="pg-icon">🗂️</span>
                <h3>Pilih Berkas Misi</h3>
                <p>Buka menu Berkas Misi, lalu pilih kasus yang belum terkunci di papan quest.</p>
            </li>

            <li class="pg-step">
                <span class="pg-num">3</span>
                <span class="pg-icon">🎒</span>
                <h3>Seret Bukti</h3>
                <p>Ambil benda dari Tas Bukti, lalu seret ke titik di gambar lab untuk memeriksanya.</p>
            </li>

            <li class="pg-step">
                <span class="pg-num">4</span>
                <span class="pg-icon">📓</span>
                <h3>Catat Petunjuk</h3>
                <p>Setiap temuan masuk ke Buku Catatan. Baca baik-baik dan hubungkan satu sama lain.</p>
            </li>

            <li class="pg-step">
                <span class="pg-num">5</span>
                <span class="pg-icon">💡</span>
                <h3>Butuh Bantuan?</h3>
                <p>Kalau buntu, tekan tombol Petunjuk. Tapi coba pikirkan dulu sebelum menekannya.</p>
            </li>

            <li class="pg-step">
                <span class="pg-num">6</span>
                <span class="pg-icon">🏅</span>
                <h3>Pecahkan Kasus</h3>
                <p>Kalau buktinya sudah cukup, serahkan jawabanmu ke tempat yang tepat dan kasus pun selesai.</p>
            </li>
        </ol>

        <div class="pg-tips">
            <h3 class="pg-tips-title">🔎 Tips Detektif Hebat</h3>
            <ul>
                <li>Jangan menebak asal. Tebakan yang salah akan ditertawakan 😏</li>
                <li>Satu petunjuk belum cukup. Cocokkan beberapa bukti sebelum menyimpulkan.</li>
                <li>Periksa juga tempat yang jarang dilirik, bukti sering bersembunyi di sana.</li>
                <li>Nyalakan Senter UV di pojok kanan atas untuk membaca tulisan yang tersembunyi.</li>
            </ul>
        </div>

        <div class="pg-cta">
            <a href="{{ route('cases.index') }}" class="kdc-btn kdc-btn-dark">🔍 Mulai Menyelidiki</a>
        </div>
    </div>

</section>