<?php

namespace App\Http\Controllers;

use App\Support\Progres;
use Illuminate\Http\Request;
use App\Services\AchievementService;
use Illuminate\Support\Facades\Auth;

/**
 * Mengelola alur permainan detektif: login, daftar kasus,
 * bermain, menebak pelaku, serta pencatatan progres.
 *
 * @package App\Http\Controllers
 */
class CaseController extends Controller
{
    /**
     * Menampilkan halaman login detektif.
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function showLogin()
    {
        return view('login');
    }

    /**
     * Memvalidasi input login lalu menyimpan nama & lencana detektif ke session.
     *
     * @param  \Illuminate\Http\Request  $request  Berisi `nama_detektif` dan `lencana`.
     * @return \Illuminate\Http\RedirectResponse   Redirect ke daftar kasus.
     *
     * @throws \Illuminate\Validation\ValidationException Jika validasi gagal.
     */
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

    /**
     * Menghapus data detektif dari session (logout).
     *
     * @return \Illuminate\Http\RedirectResponse Redirect ke halaman login.
     */
    public function logout()
    {
        session()->forget(['detektif_nama', 'detektif_lencana']);

        return redirect()->route('login');
    }

    /**
     * Menampilkan daftar semua kasus beserta status selesai/terkunci.
     *
     * @return \Illuminate\Contracts\View\View View `cases.index` dengan variabel `$cases`.
     */
    public function index()
    {
        $solvedNos = Progres::daftar();

        $cases = collect($this->semuaLevel())->map(function ($level, $no) use ($solvedNos) {
            $meta = $level['meta'] ?? [];
            $after = $meta['after'] ?? null;

            return (object) [
                'id' => $no,
                'number' => $meta['number'] ?? $no,
                'level' => $meta['level'] ?? 'mudah',
                'is_solved' => in_array($this->nomorKasus($no), $solvedNos),
                'is_locked' => $after !== null && ! in_array($this->nomorKasus($after), $solvedNos),
                'icon' => 'images/kacapemebsar.jpg',
                'subject' => $meta['subject'] ?? '',
                'title' => $meta['title'] ?? $level['title'] ?? 'Misi '.$no,
                'description' => $meta['description'] ?? '',
            ];
        })->values();

        return view('cases.index', compact('cases'));
    }

    /**
     * Menampilkan halaman bermain untuk satu kasus.
     * Jika kasus prasyarat (`after`) belum selesai, pemain dikembalikan ke daftar kasus.
     *
     * @param  int|string  $id  Nomor kasus.
     * @return \Illuminate\Contracts\View\View|\Illuminate\Http\RedirectResponse
     *
     * @throws \Symfony\Component\HttpKernel\Exception\NotFoundHttpException Jika level tidak ditemukan.
     */
    public function show($id)
    {
        $no = (int) $id;
        $level = $this->muatLevel($no);
        abort_unless($level !== null, 404);

        $solved = Progres::daftar();

        $after = $level['meta']['after'] ?? null;
        if ($after !== null && ! in_array($this->nomorKasus($after), $solved)) {
            return redirect()->route('cases.index');
        }

        // Bersihkan seluruh emoji dari label titik investigasi di semua misi (Misi 1 - 4)
        $level = $this->bersihkanEmojiLevel($level);

        return view('cases.play', [
            'id' => $no,
            'level' => $level,
            'isSolved' => in_array($this->nomorKasus($no), $solved),
        ]);
    }

    /**
     * Menampilkan daftar tersangka untuk satu kasus.
     *
     * @param  int|string  $id  Nomor kasus.
     * @return \Illuminate\Contracts\View\View
     *
     * @throws \Symfony\Component\HttpKernel\Exception\NotFoundHttpException Jika level tidak ada atau tidak punya tersangka.
     */
    public function suspects($id)
    {
        $no = (int) $id;
        $level = $this->muatLevel($no);
        abort_unless($level !== null && ! empty($level['suspects']), 404);

        return view('cases.suspects', [
            'id' => $no,
            'level' => $level,
            'isSolved' => in_array($this->nomorKasus($no), Progres::daftar()),
        ]);
    }

    /**
     * Memproses tebakan pelaku. Jika benar, kasus dicatat selesai
     * dan achievement diberikan (bila pemain login).
     *
     * @param  \Illuminate\Http\Request  $request  Berisi `pelaku` (id tersangka).
     * @param  int|string  $id                     Nomor kasus.
     * @return \Illuminate\Http\RedirectResponse   Dengan flash `success` atau `salah`.
     *
     * @throws \Symfony\Component\HttpKernel\Exception\NotFoundHttpException Jika level tidak ada atau tidak punya tersangka.
     */
    public function guess(Request $request, $id)
    {
        $no = (int) $id;
        $level = $this->muatLevel($no);

        abort_unless($level !== null && ! empty($level['suspects']), 404);

        $pickedId = $request->input('pelaku');

        $suspect = collect($level['suspects'])
            ->firstWhere('id', $pickedId);

        if (! $suspect) {
            return back()->with(
                'salah',
                'Pilih salah satu tersangka terlebih dahulu!'
            );
        }

        if (! empty($suspect['win'])) {

            // Catat kasus selesai
            Progres::catat($this->nomorKasus($no));

            // Berikan achievement jika pemain login
            if (Auth::check()) {
                AchievementService::berikan(
                    (int) Auth::id(),
                    $this->nomorKasus($no)
                );
            }
            return redirect()
                ->route('cases.suspects', $no)
                ->with('success', 'Selamat! Kasus berhasil dipecahkan!');
        }

        $wrongMsg = $suspect['wrong']
            ?? 'Bukti yang kamu temukan belum cocok dengan tersangka ini.';

        return back()->with(
            'salah',
            'Belum tepat ('.$suspect['name'].'). '.$wrongMsg
        );
    }

    /**
     * Menandai kasus selesai secara langsung (endpoint JSON).
     *
     * @param  int|string  $id  Nomor kasus.
     * @return \Illuminate\Http\JsonResponse  `status`, `daftar` (kasus selesai), dan `message`.
     *
     * @throws \Symfony\Component\HttpKernel\Exception\NotFoundHttpException Jika level tidak ditemukan.
     */
    public function solve($id)
    {
        $no = (int) $id;

        abort_unless($this->muatLevel($no) !== null, 404);

        // Catat kasus selesai
        Progres::catat($this->nomorKasus($no));

        // Berikan achievement jika pemain login
        if (Auth::check()) {
            AchievementService::berikan(
                (int) Auth::id(),
                $this->nomorKasus($no)
            );
        }

        return response()->json([
            'status' => 'ok',
            'daftar' => Progres::daftar(),
            'message' => 'Kasus berhasil diselesaikan!',
        ]);
    }

    /**
     * Mereset progres satu kasus (menghapusnya dari daftar selesai).
     *
     * @param  int|string  $id  Nomor kasus.
     * @return \Illuminate\Http\RedirectResponse Redirect ke halaman tersangka.
     *
     * @throws \Symfony\Component\HttpKernel\Exception\NotFoundHttpException Jika level tidak ditemukan.
     */
    public function resetCase($id)
    {
        $no = (int) $id;
        abort_unless($this->muatLevel($no) !== null, 404);

        Progres::hapus($this->nomorKasus($no));

        return redirect()->route('cases.suspects', $no);
    }

    /**
     * Menghapus emoji dan simbol dekoratif dari sebuah teks,
     * lalu merapikan spasi berlebih.
     *
     * @param  string  $text  Teks asli.
     * @return string         Teks tanpa emoji.
     */
    private function bersihkanEmojiTeks(string $text): string
    {
        $clean = preg_replace('/[\x{1F000}-\x{1FFFF}\x{2600}-\x{27BF}\x{FE00}-\x{FE0F}\x{200D}\x{20E3}]+/u', '', $text);

        return trim((string) preg_replace('/\s+/', ' ', (string) $clean));
    }

    /**
     * Membersihkan emoji dari label/nama/judul titik investigasi pada data level,
     * serta mengosongkan field `icon` dan `emoji`.
     *
     * @param  array<string, mixed>  $level  Data level asli.
     * @return array<string, mixed>          Data level yang sudah dibersihkan.
     */
    private function bersihkanEmojiLevel(array $level): array
    {
        foreach (['spots', 'hotspots', 'items', 'targets', 'clues', 'points', 'objects'] as $key) {
            if (! empty($level[$key]) && is_array($level[$key])) {
                foreach ($level[$key] as $idx => $item) {
                    if (is_array($item)) {
                        if (isset($item['label'])) {
                            $level[$key][$idx]['label'] = $this->bersihkanEmojiTeks((string) $item['label']);
                        }
                        if (isset($item['name'])) {
                            $level[$key][$idx]['name'] = $this->bersihkanEmojiTeks((string) $item['name']);
                        }
                        if (isset($item['title'])) {
                            $level[$key][$idx]['title'] = $this->bersihkanEmojiTeks((string) $item['title']);
                        }
                        if (isset($item['icon'])) {
                            $level[$key][$idx]['icon'] = '';
                        }
                        if (isset($item['emoji'])) {
                            $level[$key][$idx]['emoji'] = '';
                        }
                    }
                }
            }
        }

        return $level;
    }

    /**
     * Mengubah nomor kasus menjadi string dua digit (mis. 1 menjadi "01").
     *
     * @param  int|string  $no  Nomor kasus.
     * @return string
     */
    private function nomorKasus(int|string $no): string
    {
        return str_pad((string) (int) $no, 2, '0', STR_PAD_LEFT);
    }

    /**
     * Memuat data satu level dari `resources/levels/{no}.php`.
     *
     * @param  int  $no  Nomor level.
     * @return array<string, mixed>|null  Data level, atau null jika tidak valid/tidak ada.
     */
    private function muatLevel(int $no): ?array
    {
        if ($no < 1) {
            return null;
        }

        $file = resource_path('levels/'.$no.'.php');

        return is_file($file) ? require $file : null;
    }

    /**
     * Memuat semua level dari `resources/levels/*.php`, diurutkan berdasarkan nomor.
     *
     * @return array<int, array<string, mixed>>  Data level dengan nomor level sebagai key.
     */
    private function semuaLevel(): array
    {
        $levels = [];

        foreach (glob(resource_path('levels/*.php')) as $file) {
            $nama = basename($file, '.php');

            if (! ctype_digit($nama)) {
                continue;
            }

            $levels[(int) $nama] = require $file;
        }

        ksort($levels);

        return $levels;
    }
}