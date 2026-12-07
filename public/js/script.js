
// =========================================
// 1. NAVBAR - SENTER UV
// =========================================

document.addEventListener('DOMContentLoaded', function () {

    const uvToggle = document.getElementById('uvToggle');
    const uvState = document.getElementById('uvState');

    if (uvToggle && uvState) {
        uvToggle.addEventListener('click', function () {
            const on = this.classList.toggle('on');

            document.body.classList.toggle('uv-on', on);
            uvState.textContent = on ? 'NYALA' : 'MATI';
        });
    }


    // =========================================
    // 2. HOME
    // =========================================

    // JavaScript home


    // =========================================
    // 3. ARSIP MISI
    // =========================================

    document.querySelectorAll('.arsip-chip').forEach(function (chip) {
        chip.addEventListener('click', function () {
            const filter = this.dataset.filter;

            document.querySelectorAll('.arsip-chip').forEach(c => {
                c.classList.remove('active');
            });

            this.classList.add('active');

            document.querySelectorAll('.arsip-card').forEach(function (card) {
                const cocok = filter === 'semua' || card.dataset.level === filter;
                card.style.display = cocok ? 'flex' : 'none';
            });
        });
    });


    // =========================================
    // 4. PAPAN BUKTI
    // =========================================

    document.querySelectorAll('.pb-chip').forEach(function (chip) {
        chip.addEventListener('click', function () {
            const filter = this.dataset.filter;

            document.querySelectorAll('.pb-chip').forEach(c => {
                c.classList.remove('active');
            });

            this.classList.add('active');

            document.querySelectorAll('.pb-tier').forEach(function (t) {
                const cocok = filter === 'semua' || t.dataset.tier === filter;

                t.style.display = cocok ? '' : 'none';

                if (filter !== 'semua' && cocok) {
                    t.open = true;
                }
            });
        });
    });


    // Modal Papan Bukti
    const pbModal = document.getElementById('pbModal');

    if (pbModal) {
        const pbModalKode = document.getElementById('pbModalKode');
        const pbModalJudul = document.getElementById('pbModalJudul');
        const pbModalLaporan = document.getElementById('pbModalLaporan');
        const pbClose = document.getElementById('pbClose');

        document.querySelectorAll('.pb-card').forEach(function (card) {
            card.addEventListener('click', function () {
                if (pbModalKode) pbModalKode.textContent = this.dataset.kode || '';
                if (pbModalJudul) pbModalJudul.textContent = this.dataset.judul || '';
                if (pbModalLaporan) pbModalLaporan.textContent = this.dataset.laporan || '';

                pbModal.hidden = false;
            });
        });

        if (pbClose) {
            pbClose.addEventListener('click', function () {
                pbModal.hidden = true;
            });
        }

        pbModal.addEventListener('click', function (e) {
            if (e.target === pbModal) {
                pbModal.hidden = true;
            }
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                pbModal.hidden = true;
            }
        });
    }


    // =========================================
    // 5. MESIN SANDI
    // =========================================

    // SANDIKAN: teks menjadi angka
    const msInTeks = document.getElementById('msInTeks');
    const msOutAngka = document.getElementById('msOutAngka');

    if (msInTeks && msOutAngka) {
        msInTeks.addEventListener('input', function () {
            const kata = this.value.toUpperCase().split(/\s+/).filter(Boolean);

            const hasil = kata.map(function (k) {
                return k.split('')
                    .filter(h => h >= 'A' && h <= 'Z')
                    .map(h => h.charCodeAt(0) - 64)
                    .join('-');
            }).filter(Boolean).join(' / ');

            msOutAngka.textContent = hasil || '...';
        });
    }


    // PECAHKAN: angka menjadi teks
    const msInAngka = document.getElementById('msInAngka');
    const msOutTeks = document.getElementById('msOutTeks');

    if (msInAngka && msOutTeks) {
        msInAngka.addEventListener('input', function () {
            const kata = this.value.split('/')
                .map(k => k.trim())
                .filter(Boolean);

            const hasil = kata.map(function (k) {
                return k.split('-').map(function (n) {
                    const angka = parseInt(n, 10);

                    if (isNaN(angka)) return '';

                    return (angka >= 1 && angka <= 26)
                        ? String.fromCharCode(angka + 64)
                        : '?';
                }).join('');
            }).join(' ');

            msOutTeks.textContent = hasil || '...';
        });
    }

});

/* ===== Quest Board ===== */
(function () {
  var filters = document.getElementById('qbFilters');
  if (!filters) return; // bukan halaman quest board

  var notes = document.querySelectorAll('.qb-note');
  var buttons = filters.querySelectorAll('button');

  buttons.forEach(function (b) {
    b.addEventListener('click', function () {
      buttons.forEach(function (x) { x.classList.remove('on'); });
      b.classList.add('on');

      notes.forEach(function (n) {
        n.classList.toggle('hide', b.dataset.f !== 'all' && n.dataset.c !== b.dataset.f);
      });
    });
  });
})();