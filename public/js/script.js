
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
    
    // =========================================
    // 6. PREVIEW FOTO KARTU DETEKTIF
    // =========================================

    const fotoInput = document.getElementById('foto');
    const fotoPreview = document.getElementById('kpPreview');
    const fotoIcon = document.getElementById('kpIcon');
    const fotoHint = document.getElementById('kpHint');

    if (fotoInput && fotoPreview) {
        fotoInput.addEventListener('change', function () {

            const file = this.files[0];

            if (!file) return;

            // Periksa format gambar
            if (!file.type.startsWith('image/')) {
                alert('Silakan pilih file gambar!');
                this.value = '';
                return;
            }

            // Maksimal ukuran 2 MB
            if (file.size > 2 * 1024 * 1024) {
                alert('Ukuran foto maksimal 2 MB!');
                this.value = '';
                return;
            }

            // Tampilkan foto
            const reader = new FileReader();

            reader.onload = function (e) {
                fotoPreview.src = e.target.result;
                fotoPreview.hidden = false;

                if (fotoIcon) {
                    fotoIcon.hidden = true;
                }

                if (fotoHint) {
                    fotoHint.textContent = 'Ganti foto';
                }
            };

            reader.readAsDataURL(file);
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

document.addEventListener('DOMContentLoaded', function () {
  var root = document.getElementById('tq');
  var L = window.TQ_LEVEL;
  if (!root || !L) return; // bukan halaman level

  var triesEl = document.getElementById('tqTries');
  var toast = document.getElementById('tqToast');
  var clueList = document.getElementById('tqClues');
  var modal = document.getElementById('tqModal');

  var clues = {};
  var tries = 0;
  var hintNo = 0;
  var over = false;
  var drag = null;
  var toastTimer;

  function pick(arr) {
    return arr[Math.floor(Math.random() * arr.length)];
  }

  /* ---------- Pesan ---------- */
  function show(icon, text, kind, zoneEl) {
    toast.innerHTML = '<span class="tq-toast-icon"></span><span class="tq-toast-text"></span>';
    toast.firstChild.textContent = icon;
    toast.lastChild.textContent = text;
    toast.className = 'tq-toast show ' + kind;

    clearTimeout(toastTimer);
    toastTimer = setTimeout(function () {
      toast.classList.remove('show');
    }, 6000);

    if (kind === 'troll' && zoneEl) {
      zoneEl.classList.remove('shake');
      void zoneEl.offsetWidth; // restart animasi
      zoneEl.classList.add('shake');
    }
  }

  function addClue(c) {
    clues[c.id] = true;
    var empty = clueList.querySelector('.empty');
    if (empty) empty.remove();

    var li = document.createElement('li');
    li.textContent = c.text;
    clueList.appendChild(li);
  }

  function win() {
    over = true;
    document.getElementById('tqWinTitle').textContent = L.win.title;
    document.getElementById('tqWinText').textContent = L.win.text;
    document.getElementById('tqWinLesson').textContent = L.win.lesson;
    modal.hidden = false;
  }

  /* ---------- Logika interaksi ---------- */
  function play(item, zone, zoneEl) {
    tries++;
    triesEl.textContent = tries;

    var rule = L.rules.find(function (r) {
      return [].concat(r.item).indexOf(item) > -1 && r.zone === zone;
    });

    if (!rule) {
      return show('😏', pick(L.fallback), 'troll', zoneEl);
    }

    var missing = (rule.requires || []).some(function (id) {
      return !clues[id];
    });
    if (missing) {
      return show('😏', rule.need, 'troll', zoneEl);
    }

    if (rule.clue && !clues[rule.clue.id]) addClue(rule.clue);

    if (rule.spawn) {
      var spawned = root.querySelector('[data-item="' + rule.spawn + '"]');
      if (spawned) spawned.classList.remove('hide');
    }

    if (rule.win) return win();

    show('🔎', rule.say, 'info');
  }

  /* ---------- Drag and drop (mouse & sentuh) ---------- */
  function zoneAt(x, y) {
    var el = document.elementFromPoint(x, y);
    return el ? el.closest('.tq-zone') : null;
  }

  function clearOver() {
    root.querySelectorAll('.tq-zone.over').forEach(function (z) {
      z.classList.remove('over');
    });
  }

  function move(e) {
    if (!drag) return;
    drag.ghost.style.left = e.clientX - drag.dx + 'px';
    drag.ghost.style.top = e.clientY - drag.dy + 'px';

    clearOver();
    var z = zoneAt(e.clientX, e.clientY);
    if (z) z.classList.add('over');
  }

  function end(e, dropped) {
    if (!drag) return;

    var z = dropped ? zoneAt(e.clientX, e.clientY) : null;
    var item = drag.el.dataset.item;

    drag.ghost.remove();
    drag.el.classList.remove('is-drag');
    clearOver();
    drag = null;

    if (z) play(item, z.dataset.zone, z);
  }

  root.addEventListener('pointerdown', function (e) {
    var el = e.target.closest('.tq-item');
    if (!el || over) return;
    e.preventDefault();

    var r = el.getBoundingClientRect();
    var ghost = el.cloneNode(true);
    ghost.classList.add('tq-ghost');
    ghost.style.width = r.width + 'px';
    document.body.appendChild(ghost);

    drag = { el: el, ghost: ghost, dx: e.clientX - r.left, dy: e.clientY - r.top };
    el.classList.add('is-drag');
    move(e);
  });

  document.addEventListener('pointermove', move);
  document.addEventListener('pointerup', function (e) { end(e, true); });
  document.addEventListener('pointercancel', function (e) { end(e, false); });

  /* ---------- Petunjuk ---------- */
  document.getElementById('tqHint').addEventListener('click', function () {
    show('💡', L.hints[hintNo % L.hints.length], 'info');
    hintNo++;
  });
});