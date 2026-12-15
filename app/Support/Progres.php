<?php

namespace App\Support;

use App\Models\CaseProgress;
use App\Services\AchievementService;
use Illuminate\Support\Facades\Auth;

class Progres
{
    // Mengambil daftar kasus yang sudah diselesaikan
    public static function daftar(): array
    {
        if (Auth::check()) {
            return CaseProgress::where('user_id', Auth::id())
                ->pluck('case_no')
                ->all();
        }

        return session('selesai', []);
    }

    // Mencatat kasus yang berhasil diselesaikan
    public static function catat(string $no): void
    {
        if (Auth::check()) {

            CaseProgress::firstOrCreate([
                'user_id' => Auth::id(),
                'case_no' => $no,
            ]);

            \App\Services\AchievementService::berikan(
                Auth::id(),
                $no
            );

            return;
        }

        // Penyimpanan untuk pemain tamu
        $selesai = session('selesai', []);

        if (!in_array($no, $selesai)) {
            $selesai[] = $no;

            session([
                'selesai' => $selesai
            ]);

            session()->save();
        }
    }

    // Menghapus progres kasus
    public static function hapus(string $no): void
    {
        if (Auth::check()) {

            CaseProgress::where('user_id', Auth::id())
                ->where('case_no', $no)
                ->delete();

            return;
        }

        $selesai = array_values(
            array_diff(session('selesai', []), [$no])
        );

        session([
            'selesai' => $selesai
        ]);

        session()->save();
    }
}
