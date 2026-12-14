<?php

namespace App\Http\Controllers;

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
        session()->forget(['detektif_nama', 'detektif_lencana', 'solved_cases']);

        return redirect()->route('login');
    }

    /** Peta level: kartu dibuat otomatis dari resources/levels/{id}.php (key 'meta'). */
    public function index()
    {
        $solved = session('solved_cases', []);

        $cases = collect($this->loadLevels())->map(function ($lv, $id) use ($solved) {
            $m = $lv['meta'] ?? [];
            $after = $m['after'] ?? null;

            return (object) [
                'id' => $id,
                'number' => $m['number'] ?? $id,
                'level' => $m['level'] ?? 'mudah',
                'is_solved' => in_array($id, $solved, true),
                'is_locked' => ! empty($lv['coming_soon']) || ($after !== null && ! in_array($after, $solved, true)),
                'icon' => $m['icon'] ?? '🔎',
                'subject' => $m['subject'] ?? '',
                'title' => $m['title'] ?? $lv['title'],
                'description' => $m['description'] ?? '',
            ];
        })->values();

        return view('cases.index', compact('cases'));
    }

    public function show($id)
    {
        $levels = $this->loadLevels();
        $id = (int) $id;
        abort_unless(isset($levels[$id]), 404);

        if (! empty($levels[$id]['coming_soon'])) {
            return redirect()->route('cases.index'); // level belum dibuat
        }

        $after = $levels[$id]['meta']['after'] ?? null;
        if ($after !== null && ! in_array($after, session('solved_cases', []), true)) {
            return redirect()->route('cases.index'); // level masih terkunci
        }

        return view('cases.play', ['level' => $levels[$id], 'id' => $id]);
    }

    /** Dipanggil play.js saat pemain menang. */
    public function solve($id)
    {
        $id = (int) $id;
        abort_unless(isset($this->loadLevels()[$id]), 404);

        $solved = session('solved_cases', []);
        if (! in_array($id, $solved, true)) {
            $solved[] = $id;
            session(['solved_cases' => $solved]);
        }

        return response()->json(['ok' => true]);
    }

    /** Baca semua file resources/levels/{angka}.php => [id => array level]. */
    private function loadLevels(): array
    {
        $levels = [];
        foreach (glob(resource_path('levels/*.php')) as $file) {
            $name = basename($file, '.php');
            if (ctype_digit($name)) {
                $levels[(int) $name] = require $file;
            }
        }
        ksort($levels);

        return $levels;
    }
}
