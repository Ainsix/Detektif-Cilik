<?php

namespace App\Http\Controllers;

use App\Support\Progres;
use Illuminate\Http\Request;

class CaseController extends Controller
{
    public function showLogin()
    {
        return view('login');
    }

    public function processLogin(Request $request)
    {
        $request->validate([
            'nama_detektif' => 'required|string|max:30',
            'lencana' => 'required|string',
        ]);

        session([
            'detektif_nama' => $request->nama_detektif,
            'detektif_lencana' => $request->lencana,
        ]);

        return redirect()->route('cases.index');
    }

    public function logout()
    {
        session()->forget(['detektif_nama', 'detektif_lencana']);
        return redirect()->route('login');
    }

    public function index()
    {
        $solvedNos = Progres::daftar();

        $cases = collect([
            (object) [
                'id' => 1,
                'number' => 1,
                'level' => 'mudah',
                'is_solved' => in_array('01', $solvedNos),
                'is_locked' => false,
                'icon' => '🐾',
                'subject' => 'IPA • Ciri Hewan',
                'title' => 'Misteri Kue Cokelat Hilang',
                'description' => 'Sepiring kue cokelat di meja dapur berkurang satu potong. Ditemukan remah kue dan jejak kaki kecil menuju keranjang tidur.',
            ],
            (object) [
                'id' => 2,
                'number' => 2,
                'level' => 'sedang',
                'is_solved' => in_array('02', $solvedNos),
                'is_locked' => false,
                'icon' => '👟',
                'subject' => 'Matematika • Ukuran cm',
                'title' => 'Sepatu Olahraga Rama Tertukar',
                'description' => 'Setelah pelajaran olahraga selesai, sepatu kiri Rama tertukar di rak kelas dengan sepatu serupa namun berukuran lebih kecil.',
            ],
            (object) [
                'id' => 3,
                'number' => 3,
                'level' => 'sedang',
                'is_solved' => in_array('03', $solvedNos),
                'is_locked' => false,
                'icon' => '🎒',
                'subject' => 'Logika • Observasi Benda',
                'title' => 'Barang Tertinggal di Lorong Sekolah',
                'description' => 'Sebuah tas ransel biru, buku catatan berkacamata, dan ponsel tertinggal di lorong sekolah setelah bel pulang berbunyi.',
            ],
            (object) [
                'id' => 4,
                'number' => 4,
                'level' => 'sulit',
                'is_solved' => in_array('04', $solvedNos),
                'is_locked' => false,
                'icon' => '🎂',
                'subject' => 'Logika • Alibi Waktu & Jejak',
                'title' => 'Misteri Kue Ulang Tahun di Ruang Tamu',
                'description' => 'Sepotong kue stroberi pesta ulang tahun di meja ruang tamu dimakan diam-diam sebelum acara potong kue dimulai, dan sebuah jam tangan pintar tertinggal di dekatnya.',
            ],
        ]);

        return view('cases.index', compact('cases'));
    }

    public function show($id)
    {
        $levels = $this->semuaMisi();
        abort_unless(isset($levels[(int) $id]), 404);
        $caseNo = str_pad((int) $id, 2, '0', STR_PAD_LEFT);

        return view('cases.play', [
            'id'       => (int) $id,
            'level'    => $levels[(int) $id],
            'isSolved' => in_array($caseNo, Progres::daftar()),
        ]);
    }

    public function suspects($id)
    {
        $levels = $this->semuaMisi();
        abort_unless(isset($levels[(int) $id]), 404);
        $caseNo = str_pad((int) $id, 2, '0', STR_PAD_LEFT);

        return view('cases.suspects', [
            'id'       => (int) $id,
            'level'    => $levels[(int) $id],
            'isSolved' => in_array($caseNo, Progres::daftar()),
        ]);
    }

    public function guess(Request $request, $id)
    {
        $levels = $this->semuaMisi();
        abort_unless(isset($levels[(int) $id]), 404);
        $level = $levels[(int) $id];

        $pickedId = $request->input('pelaku');
        $suspect = collect($level['suspects'])->firstWhere('id', $pickedId);

        if (! $suspect) {
            return back()->with('salah', 'Pilih salah satu tersangka terlebih dahulu!');
        }

        if (! empty($suspect['win'])) {
            $caseNo = str_pad((int) $id, 2, '0', STR_PAD_LEFT);
            Progres::catat($caseNo);

            return redirect()->route('cases.suspects', $id);
        }

        $wrongMsg = $suspect['wrong'] ?? 'Bukti yang kamu temukan belum cocok dengan tersangka ini.';
        return back()->with('salah', '❌ Belum tepat (' . $suspect['name'] . '). ' . $wrongMsg);
    }

    public function solve($id)
    {
        $caseNo = str_pad((int) $id, 2, '0', STR_PAD_LEFT);
        Progres::catat($caseNo);

        return response()->json([
            'status' => 'ok',
            'daftar' => Progres::daftar(),
        ]);
    }

    public function resetCase($id)
    {
        $caseNo = str_pad((int) $id, 2, '0', STR_PAD_LEFT);
        Progres::hapus($caseNo);

        return redirect()->route('cases.show', $id);
    }

    private function semuaMisi(): array
    {
        return [
            1 => $this->misiSatu(),
            2 => $this->misiDua(),
            3 => $this->misiTiga(),
            4 => $this->misiEmpat(),
        ];
    }

    private function misiSatu(): array
    {
        return [
            'id'              => 1,
            'bg_image'        => 'images/kantin.jpg',
            'banner_top'      => 'SELIDIKI',
            'banner_bottom'   => 'MISI 01',
            'title'           => 'Misteri Kue Cokelat Hilang',
            'intro'           => 'Sepiring kue cokelat di meja kantin berkurang satu potong. Seret alat bantu dari Tas Bukti ke titik di kantin untuk memeriksa remah kue, jejak lantai, dan keranjang kucing!',
            'suspect_heading' => 'Siapa yang Mengambil Kue Cokelat?',
            'suspect_intro'   => 'Cocokkan petunjuk di Buku Catatan Bukti sebelah kanan dengan profil masing-masing tersangka.',

            'props' => [
                ['image' => 'images/kue.jpg',         'alt' => 'Kue Cokelat',      'left' => 45.0, 'top' => 56.5, 'width' => 7.5],
                ['image' => 'images/jejakkucing.jpg', 'alt' => 'Jejak Kaki Kecil', 'left' => 23.5, 'top' => 66.0, 'width' => 16.5],
                ['image' => 'images/keranjang.jpg',   'alt' => 'Keranjang Kucing', 'left' => 4.5,  'top' => 76.0, 'width' => 13.0],
            ],

            'zones' => [
                ['id' => 'meja_kue',        'icon' => '🍪', 'label' => 'Meja Kue'],
                ['id' => 'jejak_lantai',    'icon' => '🐾', 'label' => 'Jejak Lantai'],
                ['id' => 'keranjang_tidur', 'icon' => '🧺', 'label' => 'Keranjang Tidur'],
            ],

            'items' => [
                ['id' => 'kaca',   'image' => 'images/kacapemebsar.jpg', 'icon' => '🔎', 'label' => 'Kaca Pembesar'],
                ['id' => 'senter', 'image' => 'images/senter.jpg',       'icon' => '🔦', 'label' => 'Senter UV'],
            ],

            'rules' => [
                [
                    'item' => 'kaca',
                    'zone' => 'meja_kue',
                    'say'  => 'Ditemukan remah kue cokelat di sekitar piring dan jejak telapak kecil berbantalan empat jari.',
                    'clue' => [
                        'id'   => 'm1_c1',
                        'text' => 'Terdapat remah kue cokelat dan jejak kaki kecil berjari empat di dekat meja.',
                    ],
                ],
                [
                    'item' => 'senter',
                    'zone' => 'jejak_lantai',
                    'say'  => 'Di bawah sinar Senter UV, jejak telapak kaki berempat jari terlihat jelas mengarah ke sudut kiri kantin!',
                    'clue' => [
                        'id'   => 'm1_c2',
                        'text' => 'Jejak kaki kecil mengarah lurus dari meja kantin menuju keranjang di lantai kiri.',
                    ],
                ],
                [
                    'item' => 'kaca',
                    'zone' => 'keranjang_tidur',
                    'say'  => 'Di keranjang tidur biru ada Kucing Mochi yang sedang tertidur pulas dengan sisa remah cokelat di kumisnya!',
                    'clue' => [
                        'id'   => 'm1_c3',
                        'text' => 'Kucing Mochi tertidur di keranjang biru tepat di ujung jejak kaki.',
                    ],
                ],
            ],

            'suspects' => [
                [
                    'id'    => 'mochi',
                    'name'  => 'Kucing Mochi',
                    'photo' => 'images/kucing.jpg',
                    'role'  => 'Kucing Peliharaan Sekolah',
                    'note'  => 'Tidur di keranjang biru di sudut kantin.',
                    'win'   => true,
                ],
                [
                    'id'    => 'haliq',
                    'name'  => 'Haliq',
                    'photo' => 'images/haliq.jpg',
                    'role'  => 'Siswa Kelas 5A',
                    'note'  => 'Sedang membaca buku di meja belajar.',
                    'wrong' => 'Jejak yang ditemukan adalah telapak kaki hewan kecil empat jari, bukan sepatu siswa.',
                ],
                [
                    'id'    => 'winda',
                    'name'  => 'Winda',
                    'photo' => 'images/winda.jpg',
                    'role'  => 'Siswa Kelas 5A',
                    'note'  => 'Sedang merapikan tas di kursi kantin.',
                    'wrong' => 'Ukuran sepatu Winda jauh lebih besar daripada jejak kecil menuju keranjang tidur.',
                ],
            ],

            'fallback' => [
                'Tidak ada petunjuk di titik itu dengan alat tersebut. Coba alat lain!',
            ],

            'hints' => [
                'Seret Kaca Pembesar ke titik Meja Kue untuk memeriksa remah cokelat.',
                'Seret Senter UV ke titik Jejak Lantai untuk melihat arah langkahnya.',
                'Periksa Keranjang Tidur memakai Kaca Pembesar untuk melihat siapa yang tidur di dalamnya.',
            ],

            'win' => [
                'title'  => 'Kasus Terpecahkan!',
                'text'   => 'Jejak kaki empat jari mengarah ke keranjang tidur Kucing Mochi!',
                'lesson' => 'Amati bentuk jejak dan arah langkah untuk mengenali pelakunya.',
            ],
        ];
    }

    private function misiDua(): array
    {
        return [
            'id'              => 2,
            'bg_image'        => 'images/kelas.jpg',
            'banner_top'      => 'SELIDIKI',
            'banner_bottom'   => 'MISI 02',
            'title'           => 'Hilangnya Sepatu',
            'intro'           => 'Sepatu ukuran besar tertinggal di kelas dan pemiliknya belum diketahui. '
                               . 'Seret alat bantuan dari Tas Bukti ke titik di dalam kelas untuk menyelidiki, '
                               . 'lalu kembalikan sepatunya ke pemilik yang benar!',
            'suspect_heading' => 'Siapa Pemilik Sepatu Ini?',
            'suspect_intro'   => 'Cocokkan seluruh bukti di Buku Catatan Bukti sebelah kanan dengan profil masing-masing tersangka, lalu tentukan pemiliknya.',

            'props' => [
                ['image' => 'images/alatlukis.jpg',    'alt' => 'Alat Lukis Zikri', 'left' => 45.5, 'top' => 71.5, 'width' => 10.5],
                ['image' => 'images/buku.jpg',         'alt' => 'Buku Rama',        'left' => 80.5, 'top' => 63.5, 'width' => 20.5],
                ['image' => 'images/botol ramuan.jpg', 'alt' => 'Botol Eksperimen', 'left' => 56.5, 'top' => 55.5, 'width' => 5.7],
                ['image' => 'images/sepatu.jpg',       'alt' => 'Sepatu Tertinggal', 'left' => 30.5, 'top' => 62,   'width' => 7.5, 'id' => 'prop-sepatu'],
            ],

            'zones' => [
                ['id' => 'cctv',       'icon' => '📋', 'label' => 'Papan Mading'],
                ['id' => 'rak',        'icon' => '🗄️', 'label' => 'Lemari Kelas'],
                ['id' => 'meja_guru',  'icon' => '🧪', 'label' => 'Meja Guru'],
                ['id' => 'meja_awi',   'icon' => '🎒', 'label' => 'Meja Awi'],
                ['id' => 'kolong',     'icon' => '🎨', 'label' => 'Meja Zikri'],
                ['id' => 'meja_budi',  'icon' => '📚', 'label' => 'Meja Rama'],
            ],

            'items' => [
                ['id' => 'kaca',   'image' => 'images/kacapemebsar.jpg', 'icon' => '🔍', 'label' => 'Kaca Pembesar'],
                ['id' => 'senter', 'image' => 'images/senter.jpg',       'icon' => '🔦', 'label' => 'Senter UV'],
                ['id' => 'piket',  'image' => 'images/bukupiket.jpg',    'icon' => '📋', 'label' => 'Buku Piket'],
                ['id' => 'tisu',   'image' => 'images/tisu.jpg',         'icon' => '🧻', 'label' => 'Tisu'],
            ],

            'rules' => [
                [
                    'item' => 'kaca',
                    'zone' => 'rak',
                    'say'  => 'Sepatu ukuran 42 di dekat lemari diperiksa: ada bekas cat biru di solnya!',
                    'clue' => [
                        'id'   => 'c1',
                        'text' => 'Sepatu ukuran 42 dekat lemari memiliki bekas cat biru di sol.',
                    ],
                ],
                [
                    'item' => 'senter',
                    'zone' => 'rak',
                    'say'  => 'Tulisan UV muncul di lemari: daftar ukuran sepatu. Awi 39, Zikri 40, Rama 42.',
                    'clue' => [
                        'id'   => 'c2',
                        'text' => 'Ukuran sepatu: Awi 39, Zikri 40, Rama 42.',
                    ],
                ],
                [
                    'item' => 'piket',
                    'zone' => 'cctv',
                    'say'  => 'Buku piket di papan mading cocok: hari ini hanya Rama yang praktik mengecat di kelas.',
                    'clue' => [
                        'id'   => 'c3',
                        'text' => 'Hanya Rama yang praktik mengecat di kelas hari ini.',
                    ],
                ],
                [
                    'item' => 'tisu',
                    'zone' => 'meja_guru',
                    'say'  => 'Meja guru sudah dilap bersih di dekat botol eksperimen.',
                ],
                [
                    'item'     => 'kaca',
                    'zone'     => 'meja_awi',
                    'requires' => ['c1', 'c2', 'c3'],
                    'need'     => 'Periksa dulu sepatunya di Lemari Kelas dan kumpulkan semua petunjuk!',
                    'say'      => 'Awi memakai ukuran 39, bukan 42. Sepatu itu bukan milik Awi.',
                ],
                [
                    'item'     => 'kaca',
                    'zone'     => 'kolong',
                    'requires' => ['c1', 'c2', 'c3'],
                    'need'     => 'Periksa dulu sepatunya di Lemari Kelas dan kumpulkan semua petunjuk!',
                    'say'      => 'Zikri memakai ukuran 40 dan tidak mengecat hari ini.',
                ],
                [
                    'item'     => 'kaca',
                    'zone'     => 'meja_budi',
                    'requires' => ['c1', 'c2', 'c3'],
                    'need'     => 'Kumpulkan dulu ke-3 petunjuk (Kaca Pembesar & Senter UV di Lemari Kelas, Buku Piket di Papan Mading) sebelum memeriksa meja pemiliknya!',
                    'say'      => 'Semua bukti cocok dengan Rama! Sekarang klik tombol Periksa & Pilih Tersangka untuk menuntaskan kasus.',
                ],
            ],

            'suspects' => [
                [
                    'id'    => 'awi',
                    'name'  => 'Awi',
                    'photo' => 'images/awi.jpg',
                    'role'  => 'Siswa Kelas 5A',
                    'note'  => 'Duduk di meja barisan kiri.',
                    'wrong' => 'Ukuran sepatu Awi adalah 39, sedangkan sepatu yang tertinggal berukuran 42.',
                ],
                [
                    'id'    => 'zikri',
                    'name'  => 'Zikri',
                    'photo' => 'images/zikri.jpg',
                    'role'  => 'Siswa Kelas 5A',
                    'note'  => 'Suka melukis di kelas.',
                    'wrong' => 'Ukuran sepatu Zikri 40 dan menurut buku piket hari ini ia tidak praktik mengecat.',
                ],
                [
                    'id'    => 'rama',
                    'name'  => 'Rama',
                    'photo' => 'images/rama.jpg',
                    'role'  => 'Siswa Kelas 5A',
                    'note'  => 'Duduk di meja barisan kanan.',
                    'win'   => true,
                ],
            ],

            'fallback' => [
                'Serius, itu idemu? 😏',
                'Tidak terjadi apa-apa. Selamat, kamu membuang waktu 😏',
                'Hmm, menarik. Salah total, tapi menarik 😏',
                'Detektif macam apa yang melakukan itu? 😏',
                'Coba pikir lagi, benda ini cocoknya dipakai di mana?',
            ],

            'hints' => [
                'Sepatunya belum ketemu! Seret Kaca Pembesar ke titik Lemari Kelas untuk memeriksa sepatu.',
                'Ukuran sepatu bisa dicocokkan dengan daftar di Lemari Kelas memakai Senter UV.',
                'Periksa catatan di Papan Mading memakai Buku Piket untuk melihat siapa yang mengecat hari ini.',
            ],

            'win' => [
                'title'  => 'Kasus Terpecahkan!',
                'text'   => 'Sepatu itu milik Rama. Ukurannya 42, ada bekas cat biru, dan hanya dia yang mengecat di kelas hari itu.',
                'lesson' => 'Satu petunjuk saja belum cukup untuk menyimpulkan. '
                        . 'Cocokkan beberapa bukti sekaligus, lalu pastikan hanya satu kandidat yang memenuhi semuanya.',
            ],
        ];
    }

    private function misiTiga(): array
    {
        return [
            'id'              => 3,
            'bg_image'        => 'images/lorong.jpg',
            'banner_top'      => 'SELIDIKI',
            'banner_bottom'   => 'MISI 03',
            'title'           => 'Barang Tertinggal di Lorong',
            'intro'           => 'Ada tiga barang tertinggal di lantai lorong sekolah: tas ransel biru, buku catatan dengan kacamata, dan ponsel pintar. Seret Kaca Pembesar dan Senter UV dari Tas Bukti untuk mencari tahu siapa pemiliknya!',
            'suspect_heading' => 'Punya Siapa Barang-Barang Ini?',
            'suspect_intro'   => 'Cocokkan ciri-ciri tas, buku catatan, kacamata, dan ponsel di Buku Catatan Bukti dengan profil masing-masing siswa.',

            'props' => [
                ['image' => 'images/tas.jpg',     'alt' => 'Tas Ransel Biru',   'left' => 27.0, 'top' => 74.0, 'width' => 13.5],
                ['image' => 'images/catatan.jpg', 'alt' => 'Buku & Kacamata',   'left' => 54.0, 'top' => 70.0, 'width' => 11.5],
                ['image' => 'images/hp.jpg',      'alt' => 'Ponsel Tertinggal', 'left' => 73.0, 'top' => 78.0, 'width' => 6.2],
            ],

            'zones' => [
                ['id' => 'tas_lorong',     'icon' => '🎒', 'label' => 'Tas Ransel'],
                ['id' => 'catatan_lorong', 'icon' => '👓', 'label' => 'Buku & Kacamata'],
                ['id' => 'hp_lorong',      'icon' => '📱', 'label' => 'Ponsel Pintar'],
            ],

            'items' => [
                ['id' => 'kaca',   'image' => 'images/kacapemebsar.jpg', 'icon' => '🔎', 'label' => 'Kaca Pembesar'],
                ['id' => 'senter', 'image' => 'images/senter.jpg',       'icon' => '🔦', 'label' => 'Senter UV'],
            ],

            'rules' => [
                [
                    'item' => 'kaca',
                    'zone' => 'tas_lorong',
                    'say'  => 'Tas biru ini dihiasi pin bintang kuning, pin kucing pink, dan gantungan hati merah bertuliskan inisial C!',
                    'clue' => [
                        'id'   => 'm3_c1',
                        'text' => 'Tas ransel biru berpin kucing pink & gantungan hati bertuliskan inisial huruf C.',
                    ],
                ],
                [
                    'item' => 'kaca',
                    'zone' => 'catatan_lorong',
                    'say'  => 'Di atas buku catatan oranye tergeletak kacamata minus bingkai bulat dan catatan jadwal klub musik.',
                    'clue' => [
                        'id'   => 'm3_c2',
                        'text' => 'Pemiliknya memakai kacamata minus dan mengikuti klub musik.',
                    ],
                ],
                [
                    'item' => 'senter',
                    'zone' => 'hp_lorong',
                    'say'  => 'Di bawah sinar Senter UV, layar ponsel menampilkan wallpaper pink-biru dan daftar putar lagu favorit!',
                    'clue' => [
                        'id'   => 'm3_c3',
                        'text' => 'Ponsel berwallpaper pink-biru berisi daftar putar lagu (playlist musik).',
                    ],
                ],
            ],

            'suspects' => [
                [
                    'id'    => 'calista',
                    'name'  => 'Calista',
                    'photo' => 'images/calista.jpg',
                    'role'  => 'Siswi Kelas 5B • Klub Musik',
                    'note'  => 'Memakai kacamata dan selalu membawa headphone.',
                    'win'   => true,
                ],
                [
                    'id'    => 'rahman',
                    'name'  => 'Rahman',
                    'photo' => 'images/rahman.jpg',
                    'role'  => 'Siswa Kelas 5B • Klub Pramuka',
                    'note'  => 'Tidak berkacamata dan memakai tas selempang cokelat.',
                    'wrong' => 'Rahman tidak memakai kacamata dan tidak membawa tas ransel biru bergantungan hati.',
                ],
                [
                    'id'    => 'ali',
                    'name'  => 'Ali',
                    'photo' => 'images/ali.jpg',
                    'role'  => 'Siswa Kelas 5B • Klub Basket',
                    'note'  => 'Sering memakai jaket varsity hitam-putih.',
                    'wrong' => 'Ali tidak berkacamata dan tidak mengikuti klub musik seperti catatan di buku.',
                ],
            ],

            'fallback' => [
                'Tidak ada petunjuk tambahan dengan alat itu di titik ini. Coba alat bantu lain!',
            ],

            'hints' => [
                'Seret Kaca Pembesar ke titik Tas Ransel untuk memeriksa pin dan inisial gantungan.',
                'Seret Kaca Pembesar ke titik Buku & Kacamata untuk melihat ciri pemiliknya.',
                'Periksa Ponsel Pintar memakai Senter UV untuk melihat isi layar dan notifikasinya.',
            ],

            'win' => [
                'title'  => 'Kasus Terpecahkan!',
                'text'   => 'Semua barang itu milik Calista! Kacamata di atas buku catatan, inisial C di tas ransel biru, dan playlist musik cocok dengan Calista.',
                'lesson' => 'Perhatikan ciri khusus setiap barang pribadi seperti kacamata, hiasan tas, dan catatan hobi untuk menemukan pemilik yang tepat.',
            ],
        ];
    }

    private function misiEmpat(): array
    {
        return [
            'id'              => 4,
            'bg_image'        => 'images/ruangtamu.jpg',
            'banner_top'      => 'SELIDIKI',
            'banner_bottom'   => 'MISI 04',
            'title'           => 'Misteri Kue Ulang Tahun',
            'intro'           => 'Pesta ulang tahun malam ini baru saja dimulai, namun sepotong kue stroberi di meja ruang tamu sudah hilang dimakan dan sebuah jam tangan pintar oranye tertinggal di sebelah piring! Gunakan Kaca Pembesar, Senter UV, dan Buku Catatan untuk membongkar pelakunya.',
            'suspect_heading' => 'Siapa yang Diam-Diam Memakan Kue Ulang Tahun?',
            'suspect_intro'   => 'Level Sulit: Cocokkan waktu kejadian di jam tangan, jejak di piring kue, dan catatan tamu pesta di Buku Catatan Bukti sebelah kanan!',

            'props' => [
                ['image' => 'images/kuebesar.jpg', 'alt' => 'Kue Ulang Tahun Stroberi', 'left' => 45.5, 'top' => 54.0, 'width' => 11.5],
                ['image' => 'images/jam.jpg',      'alt' => 'Jam Tangan Tertinggal',    'left' => 36.0, 'top' => 57.5, 'width' => 5.5],
            ],

            'zones' => [
                ['id' => 'kue_tamu', 'icon' => '🍰', 'label' => 'Piring Kue'],
                ['id' => 'jam_tamu', 'icon' => '⌚', 'label' => 'Jam Tangan'],
            ],

            'items' => [
                ['id' => 'kaca',    'image' => 'images/kacapemebsar.jpg', 'icon' => '🔎', 'label' => 'Kaca Pembesar'],
                ['id' => 'senter',  'image' => 'images/senter.jpg',       'icon' => '🔦', 'label' => 'Senter UV'],
                ['id' => 'catatan', 'image' => 'images/bukupiket.jpg',    'icon' => '📓', 'label' => 'Buku Catatan'],
            ],

            'rules' => [
                [
                    'item' => 'kaca',
                    'zone' => 'kue_tamu',
                    'say'  => 'Potongan kue diambil rapi memakai sendok kecil, dan di tepi piring tersangkut jepit rambut motif kotak-kotak hitam-putih!',
                    'clue' => [
                        'id'   => 'm4_c1',
                        'text' => 'Di tepi piring kue ditemukan jepit rambut kecil bermotif kotak-kotak hitam-putih.',
                    ],
                ],
                [
                    'item' => 'senter',
                    'zone' => 'kue_tamu',
                    'say'  => 'Di bawah sinar Senter UV, terlihat sidik jari di tepi meja mengarah ke posisi duduk bantal biru sebelah kiri.',
                    'clue' => [
                        'id'   => 'm4_c2',
                        'text' => 'Jejak sinar UV menunjukkan pelaku duduk di sisi kiri meja sebelum kue dipotong.',
                    ],
                ],
                [
                    'item' => 'senter',
                    'zone' => 'jam_tamu',
                    'say'  => 'Layar jam tangan oranye menyala di bawah Senter UV: tercatat pengingat "Minum Obat Flu" pukul 19:45 tepat saat kue dimakan!',
                    'clue' => [
                        'id'   => 'm4_c3',
                        'text' => 'Jam tangan oranye berbunyi alarm pukul 19:45 dengan catatan tali jam longgar milik pemakai kardigan hijau.',
                    ],
                ],
                [
                    'item' => 'catatan',
                    'zone' => 'jam_tamu',
                    'say'  => 'Buku Catatan tamu mencatat: Naima tiba pukul 20:05, Lika membawa kado di teras pukul 19:45, sedangkan Cyntia sudah berada di ruang tamu sejak 19:30.',
                    'clue' => [
                        'id'   => 'm4_c4',
                        'text' => 'Catatan waktu tamu: Naima datang 20:05 (terlambat), Lika di teras pukul 19:45, hanya Cyntia yang ada di ruang tamu pukul 19:45.',
                    ],
                ],
            ],

            'suspects' => [
                [
                    'id'    => 'naima',
                    'name'  => 'Naima',
                    'photo' => 'images/naima.jpg',
                    'role'  => 'Tamu Pesta • Baju Ungu',
                    'note'  => 'Memakai kacamata dan tali ID warna-warni, baru tiba pukul 20:05.',
                    'wrong' => 'Menurut Buku Catatan, Naima baru tiba di pesta pukul 20:05, sedangkan kue dimakan pukul 19:45.',
                ],
                [
                    'id'    => 'cyntia',
                    'name'  => 'Cyntia',
                    'photo' => 'images/cyntia.jpg',
                    'role'  => 'Tamu Pesta • Kardigan Hijau',
                    'note'  => 'Memakai kacamata bulat dan jepit rambut kotak-kotak di sisi kiri.',
                    'win'   => true,
                ],
                [
                    'id'    => 'lika',
                    'name'  => 'Lika',
                    'photo' => 'images/lika.jpg',
                    'role'  => 'Tamu Pesta • Sweter Biru Tua',
                    'note'  => 'Rambut dikuncir samping, sedang membantu menata kado di teras saat pukul 19:45.',
                    'wrong' => 'Lika sedang di teras pukul 19:45 dan rambutnya tidak memakai jepit kotak-kotak hitam-putih.',
                ],
            ],

            'fallback' => [
                'Belum ada petunjuk dengan alat itu di titik tersebut. Coba alat lain dari Tas Bukti!',
            ],

            'hints' => [
                'Seret Kaca Pembesar dan Senter UV ke titik Piring Kue di meja ruang tamu.',
                'Periksa Jam Tangan oranye di meja memakai Senter UV untuk melihat waktu kejadian.',
                'Gunakan Buku Catatan pada Jam Tangan untuk mencocokkan jam kehadiran tiap tamu pesta!',
            ],

            'win' => [
                'title'  => 'Kasus Terpecahkan!',
                'text'   => 'Pelakunya adalah Cyntia! Jepit rambut motif kotak-kotak di dekat piring kue cocok dengan milik Cyntia, dan hanya ia yang berada di ruang tamu pada pukul 19:45.',
                'lesson' => 'Pada kasus sulit, satu ciri fisik saja (seperti sama-sama berkacamata) bisa mengecoh. Gabungkan bukti fisik dengan alibi waktu agar kesimpulanmu akurat!',
            ],
        ];
    }
}