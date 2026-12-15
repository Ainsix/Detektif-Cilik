<?php

namespace App\Support;

use App\Models\CaseProgress;
use Illuminate\Support\Facades\Auth;

class Progres
{
    // Daftar nomor kasus yang sudah dipecahkan pemain ini, misalnya ['01', '03'].
    // Sudah login Google -> dari database. Masih tamu -> dari session.
    public static function daftar(): array
    {
        if (Auth::check()) {
            return CaseProgress::where('user_id', Auth::id())->pluck('case_no')->all();
        }

        return session('selesai', []);
    }

    // Mencatat satu kasus terpecahkan untuk pemain ini
    public static function catat(string $no): void
    {
        \Log::info('catat dipanggil', ['no' => $no, 'login' => Auth::check(), 'user' => Auth::id()]);

        if (Auth::check()) {
            CaseProgress::firstOrCreate(['user_id' => Auth::id(), 'case_no' => $no]);

            return;
        }

        $selesai = session('selesai', []);
        if (! in_array($no, $selesai)) {
            $selesai[] = $no;
            session(['selesai' => $selesai]);
            session()->save();
        }

        $selesai = session('selesai', []);
        if (! in_array($no, $selesai)) {
            $selesai[] = $no;
            session(['selesai' => $selesai]);
            session()->save();
        }
    }

    // Menghapus catatan selesai jika pemain mengulang misi
    public static function hapus(string $no): void
    {
        if (Auth::check()) {
            CaseProgress::where('user_id', Auth::id())->where('case_no', $no)->delete();

            return;
        }

        $selesai = array_values(array_diff(session('selesai', []), [$no]));
        session(['selesai' => $selesai]);
        session()->save();
    }
}
