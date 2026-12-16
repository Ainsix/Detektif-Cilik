(() => {
    const L = window.LEVEL;
    if (!L) return;
    const $ = (s) => document.querySelector(s);
    const stage = $("#stage"),
        sayBox = $("#say"),
        bag = $("#bag"),
        notes = $("#notes");

    const state = {
        flags: new Set(),
        inv: new Set(L.items.filter((i) => !i.hidden).map((i) => i.id)),
        done: new Set(),
        hint: 0,
        lastFb: -1,
    };
    const itemById = Object.fromEntries(L.items.map((i) => [i.id, i]));
    const zoneEl = {};

    const place = (e, r) => {
        e.style.left = r[0] + "%";
        e.style.top = r[1] + "%";
        e.style.width = r[2] + "%";
        e.style.height = r[3] + "%";
    };

    // ---------- bangun panggung ----------
    (L.decor || []).forEach((d) => {
        const e = document.createElement("div");
        e.className = "decor " + d.class;
        place(e, d.rect);
        if (d.text) e.textContent = d.text;
        stage.appendChild(e);
    });

    L.zones.forEach((z) => {
        const e = document.createElement("button");
        e.type = "button";
        e.className = "zone " + (z.class || "");
        e.dataset.zone = z.id;
        if (z.plate) e.dataset.plate = z.plate;
        if (z.z) e.style.zIndex = z.z;
        if (z.hidden) e.hidden = true;
        place(e, z.rect);
        e.setAttribute("aria-label", z.label);
        if (z.icon) {
            const i = document.createElement("span");
            i.className = "zicon";
            i.textContent = z.icon;
            e.appendChild(i);
        }
        const t = document.createElement("span");
        t.className = "tag";
        t.textContent = z.label;
        e.appendChild(t);
        e.addEventListener("click", () => onClick(z));
        stage.appendChild(e);
        zoneEl[z.id] = e;
    });

    // ---------- UI ----------
    function talk(text) {
        sayBox.textContent = text;
        sayBox.classList.add("on");
        clearTimeout(talk.t);
        talk.t = setTimeout(() => sayBox.classList.remove("on"), 7000);
    }

    function renderBag() {
        bag.innerHTML = "";
        L.items
            .filter((i) => state.inv.has(i.id))
            .forEach((it) => {
                const b = document.createElement("div");
                b.className = "item";
                b.title = it.label;
                b.innerHTML = "<span></span><small></small>";
                b.firstChild.textContent = it.icon;
                b.lastChild.textContent = it.label;
                b.addEventListener("pointerdown", (ev) => startDrag(ev, it));
                bag.appendChild(b);
            });
    }

    function addNote(text) {
        const li = document.createElement("li");
        li.textContent = text;
        notes.appendChild(li);
    }

    // ---------- drag dari tas (mouse + sentuh) ----------
    function startDrag(ev, item) {
        ev.preventDefault();
        const ghost = document.createElement("div");
        ghost.className = "ghost";
        ghost.textContent = item.icon;
        document.body.appendChild(ghost);
        stage.classList.add("dragging");
        const move = (e) => {
            ghost.style.left = e.clientX + "px";
            ghost.style.top = e.clientY + "px";
        };
        const up = (e) => {
            removeEventListener("pointermove", move);
            removeEventListener("pointerup", up);
            removeEventListener("pointercancel", up);
            ghost.remove();
            stage.classList.remove("dragging");
            const hit = document.elementFromPoint(e.clientX, e.clientY);
            const z = hit && hit.closest("[data-zone]");
            if (z) onDrop(item.id, z.dataset.zone);
        };
        move(ev);
        addEventListener("pointermove", move);
        addEventListener("pointerup", up);
        addEventListener("pointercancel", up);
    }

    // ---------- logika rule ----------
    const met = (r) => (r.requires || []).every((f) => state.flags.has(f));

    function resolve(list) {
        if (!list.length) return false;
        const r = list.find(met);
        if (!r) {
            talk(list[0].need || "Belum bisa dilakukan sekarang.");
            return true;
        }
        const idx = L.rules.indexOf(r);
        if (state.done.has(idx) && !r.win) {
            talk(r.again || r.say || "Sudah dilakukan.");
            return true;
        }
        state.done.add(idx);
        run(r);
        return true;
    }

    function onDrop(itemId, zoneId) {
        const hit = resolve(
            L.rules.filter((r) => r.item === itemId && r.zone === zoneId),
        );
        if (!hit) fallback();
    }

    function onClick(z) {
        const hit = resolve(L.rules.filter((r) => r.click === z.id));
        if (!hit && z.look) talk(z.look);
    }

    function fallback() {
        const f = L.fallback || ["Tidak terjadi apa-apa."];
        let n;
        do {
            n = Math.floor(Math.random() * f.length);
        } while (f.length > 1 && n === state.lastFb);
        state.lastFb = n;
        talk(f[n]);
    }

    function run(r) {
        if (r.say) talk(r.say);
        if (r.clue) {
            state.flags.add(r.clue.id);
            addNote(r.clue.text);
        }
        if (r.flag) state.flags.add(r.flag);
        if (r.spawn) {
            state.inv.add(r.spawn);
            renderBag();
        }
        if (r.consume && r.item) {
            state.inv.delete(r.item);
            renderBag();
        }
        (r.reveal || []).forEach((id) => {
            zoneEl[id].hidden = false;
        });
        (r.hide || []).forEach((id) => {
            zoneEl[id].hidden = true;
        });
        if (r.move) {
            const [id, dx, dy] = r.move,
                z = L.zones.find((q) => q.id === id),
                e = zoneEl[id];
            z.rect = [
                z.rect[0] + dx,
                z.rect[1] + (dy || 0),
                z.rect[2],
                z.rect[3],
            ];
            place(e, z.rect);
        }
        if (r.win) win();
    }

    function win() {
        // simpan progres di server (session) supaya kartu di /misi jadi "Terpecahkan"
        if (window.SOLVE_URL) {
            const tok = document.querySelector('meta[name="csrf-token"]');
            fetch(window.SOLVE_URL, {
                method: "POST",
                headers: {
                    "X-CSRF-TOKEN": tok ? tok.content : "",
                    Accept: "application/json",
                },
            }).catch(() => {});
        }
        const w = L.win || {};
        $("#win-title").textContent = w.title || "Selesai!";
        $("#win-text").textContent = w.text || "";
        $("#win-lesson").textContent = w.lesson || "";
        $("#win").hidden = false;
    }

    $("#hint").addEventListener("click", () => {
        const h = L.hints || [];
        if (h.length) talk(h[Math.min(state.hint++, h.length - 1)]);
    });

    renderBag();
    talk(L.intro || "");
    
})();

// =====================================================
// MESIN SANDI (A=1 ... Z=26)
// =====================================================
document.addEventListener('DOMContentLoaded', function () {
    var inTeks = document.getElementById('msInTeks');
    var outAngka = document.getElementById('msOutAngka');
    var inAngka = document.getElementById('msInAngka');
    var outTeks = document.getElementById('msOutTeks');
    if (!inTeks || !inAngka) return; // bukan halaman sandi

    // "ambatukam" -> "1-13-2-1-20-21-11-1-13"; antarkata dipisah " / "
    function keAngka(teks) {
        return teks
            .toUpperCase()
            .split(/\s+/)
            .map(function (kata) {
                return kata
                    .split('')
                    .filter(function (h) { return h >= 'A' && h <= 'Z'; })
                    .map(function (h) { return h.charCodeAt(0) - 64; })
                    .join('-');
            })
            .filter(Boolean)
            .join('  /  ');
    }

    // "15-25-5-14" -> "OYEN"; pisahkan kata dengan "/"
    function keTeks(kode) {
        return kode
            .split('/')
            .map(function (kata) {
                return kata
                    .split(/[\s,\-]+/)
                    .filter(Boolean)
                    .map(function (n) {
                        var x = parseInt(n, 10);
                        return x >= 1 && x <= 26 ? String.fromCharCode(64 + x) : '?';
                    })
                    .join('');
            })
            .filter(Boolean)
            .join(' ');
    }

    inTeks.addEventListener('input', function () {
        outAngka.textContent = keAngka(inTeks.value) || '...';
    });

    inAngka.addEventListener('input', function () {
        outTeks.textContent = keTeks(inAngka.value) || '...';
    });
});

// =====================================================
// SENTER UV (aktif di semua halaman)
// =====================================================
document.addEventListener('DOMContentLoaded', function () {
    var tombol = document.getElementById('uvToggle');
    if (!tombol) return;

    var nyala = false;
    try {
        nyala = localStorage.getItem('uv') === '1';
    } catch (e) {}

    function terapkan() {
        document.body.classList.toggle('uv-on', nyala);
        tombol.classList.toggle('on', nyala);
        tombol.setAttribute('aria-pressed', nyala ? 'true' : 'false');

        var status = document.getElementById('uvState');
        if (status) status.textContent = nyala ? 'NYALA' : 'MATI';
    }

    terapkan();

    tombol.addEventListener('click', function () {
        nyala = !nyala;
        terapkan();
        try {
            localStorage.setItem('uv', nyala ? '1' : '0');
        } catch (e) {}
    });
});

document.addEventListener('DOMContentLoaded', function () {
    var input = document.getElementById('foto');
    var preview = document.getElementById('kpPreview');
    var icon = document.getElementById('kpIcon');
    var hint = document.getElementById('kpHint');
    if (!input || !preview) return;

    var MAKS = 2 * 1024 * 1024; // 2 MB, sama dengan validasi di controller
    var urlLama = null;

    input.addEventListener('change', function () {
        var file = input.files && input.files[0];
        if (!file) return;

        // Hanya gambar
        if (!file.type || file.type.indexOf('image/') !== 0) {
            alert('File harus berupa gambar.');
            input.value = '';
            return;
        }

        // Maksimal 2 MB
        if (file.size > MAKS) {
            alert('Ukuran foto maksimal 2 MB.');
            input.value = '';
            return;
        }

        // Bebaskan pratinjau sebelumnya supaya memori tidak menumpuk
        if (urlLama) URL.revokeObjectURL(urlLama);
        urlLama = URL.createObjectURL(file);

        preview.src = urlLama;
        preview.hidden = false;
        if (icon) icon.hidden = true;
        if (hint) hint.textContent = 'Ganti foto';
    });
});