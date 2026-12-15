<?php

namespace App\Http\Controllers;

use App\Support\Progres;
use Illuminate\Http\Request;
use App\Services\AchievementService;
use Illuminate\Support\Facades\Auth;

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


    public function resetCase($id)
    {
        $no = (int) $id;
        abort_unless($this->muatLevel($no) !== null, 404);

        Progres::hapus($this->nomorKasus($no));

        return redirect()->route('cases.suspects', $no);
    }

    private function bersihkanEmojiTeks(string $text): string
    {
        $clean = preg_replace('/[\x{1F000}-\x{1FFFF}\x{2600}-\x{27BF}\x{FE00}-\x{FE0F}\x{200D}\x{20E3}]+/u', '', $text);

        return trim((string) preg_replace('/\s+/', ' ', (string) $clean));
    }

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

    private function nomorKasus(int|string $no): string
    {
        return str_pad((string) (int) $no, 2, '0', STR_PAD_LEFT);
    }

    private function muatLevel(int $no): ?array
    {
        if ($no < 1) {
            return null;
        }

        $file = resource_path('levels/'.$no.'.php');

        return is_file($file) ? require $file : null;
    }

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