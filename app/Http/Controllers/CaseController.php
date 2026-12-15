<?php

namespace App\Http\Controllers;

use App\Support\Progres;
use Illuminate\Http\Request;

class CaseController extends Controller
{
    /* ------------------------------------------------------------------
     |  Login / logout detektif (sistem session lama, tetap dipertahankan)
     * ------------------------------------------------------------------ */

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

    /* ------------------------------------------------------------------
     |  Halaman daftar misi (papan kayu)
     |  Data kartu diambil dari 'meta' di tiap file resources/levels/N.php
     * ------------------------------------------------------------------ */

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
                // terkunci kalau level 'after' belum terpecahkan
                'is_locked' => $after !== null && ! in_array($this->nomorKasus($after), $solvedNos),
                'icon' => $meta['icon'] ?? '🔎',
                'subject' => $meta['subject'] ?? '',
                'title' => $meta['title'] ?? $level['title'] ?? 'Misi '.$no,
                'description' => $meta['description'] ?? '',
            ];
        })->values();

        return view('cases.index', compact('cases'));
    }

    /* ------------------------------------------------------------------
     |  Halaman main satu level
     * ------------------------------------------------------------------ */

    public function show($id)
    {
        $no = (int) $id;
        $level = $this->muatLevel($no);
        abort_unless($level !== null, 404);

        $solved = Progres::daftar();

        // Level terkunci -> kembali ke daftar misi
        $after = $level['meta']['after'] ?? null;
        if ($after !== null && ! in_array($this->nomorKasus($after), $solved)) {
            return redirect()->route('cases.index');
        }

        return view('cases.play', [
            'id' => $no,
            'level' => $level,
            'isSolved' => in_array($this->nomorKasus($no), $solved),
        ]);
    }

    /* ------------------------------------------------------------------
     |  Halaman tersangka + tebak pelaku (hanya untuk level yang punya
     |  daftar 'suspects'; level klik-seret tanpa tersangka tidak memakainya)
     * ------------------------------------------------------------------ */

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

    public function guess(Request $request, $id)
    {
        $no = (int) $id;
        $level = $this->muatLevel($no);
        abort_unless($level !== null && ! empty($level['suspects']), 404);

        $pickedId = $request->input('pelaku');
        $suspect = collect($level['suspects'])->firstWhere('id', $pickedId);

        if (! $suspect) {
            return back()->with('salah', 'Pilih salah satu tersangka terlebih dahulu!');
        }

        if (! empty($suspect['win'])) {
            Progres::catat($this->nomorKasus($no));

            return redirect()->route('cases.suspects', $no);
        }

        $wrongMsg = $suspect['wrong'] ?? 'Bukti yang kamu temukan belum cocok dengan tersangka ini.';

        return back()->with('salah', '❌ Belum tepat ('.$suspect['name'].'). '.$wrongMsg);
    }

    /* ------------------------------------------------------------------
     |  Dipanggil JS lewat POST /misi/{id}/selesai saat level dimenangkan.
     |  Inilah yang mengubah status kartu menjadi "terpecahkan".
     * ------------------------------------------------------------------ */

    public function solve($id)
    {
        $no = (int) $id;
        abort_unless($this->muatLevel($no) !== null, 404);

        Progres::catat($this->nomorKasus($no));

        return response()->json([
            'status' => 'ok',
            'daftar' => Progres::daftar(),
        ]);
    }

    public function resetCase($id)
    {
        $no = (int) $id;
        abort_unless($this->muatLevel($no) !== null, 404);

        Progres::hapus($this->nomorKasus($no));

        return redirect()->route('cases.show', $no);
    }

    /* ------------------------------------------------------------------
     |  Helper
     * ------------------------------------------------------------------ */

    // 1 -> '01' (format yang dipakai Progres di database/session)
    private function nomorKasus(int|string $no): string
    {
        return str_pad((string) (int) $no, 2, '0', STR_PAD_LEFT);
    }

    // Baca satu file level: resources/levels/{no}.php (file mengembalikan array)
    private function muatLevel(int $no): ?array
    {
        if ($no < 1) {
            return null;
        }

        $file = resource_path('levels/'.$no.'.php');

        return is_file($file) ? require $file : null;
    }

    // Baca semua level: resources/levels/1.php, 2.php, ... (folder _scenes diabaikan)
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
