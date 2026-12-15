<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class MasukController extends Controller
{
    // Menampilkan formulir
    public function form()
    {
        return view('auth.masuk', [
            'kartu' => Auth::check() ? Auth::user()->card : null,
        ]);
    }

    // Menyimpan kartu
    public function simpan(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:60',
            'foto' => 'nullable|image|max:2048',
        ]);

        $kartuLama = Auth::check() ? Auth::user()->card : null;

        $foto = $kartuLama->foto ?? session('profil.foto');

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $namaFile = $file->hashName();
            $file->move(public_path('uploads'), $namaFile);

            if ($foto && file_exists(public_path($foto))) {
                @unlink(public_path($foto));
            }

            $foto = 'uploads/'.$namaFile;
        }

        if (Auth::check()) {
            $kartu = Auth::user()->card()->updateOrCreate([], [
                'nama' => $data['nama'],
                'foto' => $foto,
            ]);

            $kartu->toSession();

        } else {
            session([
                'profil' => [
                    'nama' => $data['nama'],
                    'foto' => $foto,
                    'id' => 'KDC-'.date('Y').'-'.str_pad(
                        random_int(1, 999), 3, '0', STR_PAD_LEFT
                    ),
                ],
                'detektif_nama' => $data['nama'],
            ]);
        }

        return redirect('/');
    }

    // Menampilkan kartu detektif dan koleksi lencana
    public function kartu()
    {
        $kartu = Auth::check() ? Auth::user()->card : null;

        if ($kartu) {
            $nama = $kartu->nama;
            $foto = $kartu->foto;

            $id = 'KDC-'.date('Y').'-'.str_pad(
                $kartu->id, 3, '0', STR_PAD_LEFT
            );

        } elseif (session()->has('profil')) {

            $nama = session('profil.nama');
            $foto = session('profil.foto');
            $id = session('profil.id', '-');

        } else {
            return redirect()->route('masuk.form');
        }

        $fotoUrl = $foto ? asset($foto) : null;

        // Cari data pemain yang sedang login
        $playerId = null;

        if (Auth::check()) {
            $playerId = DB::table('players')
                ->where('user_id', Auth::id())
                ->value('player_id');
        }

        // Ambil semua achievement dan status perolehannya
        $daftarLencana = DB::table('achievements')
            ->leftJoin('player_achievements', function ($join) use ($playerId) {
                $join->on(
                    'achievements.achievement_id',
                    '=',
                    'player_achievements.achievement_id'
                )->where(
                    'player_achievements.player_id',
                    '=',
                    $playerId ?? 0
                );
            })
            ->select(
                'achievements.achievement_id',
                'achievements.name',
                'achievements.description',
                'achievements.xp_bonus',
                'player_achievements.tanggal_diperoleh as earned_at'
            )
            ->orderBy('achievements.achievement_id')
            ->get();

        return view('kartu.show', compact(
            'nama',
            'fotoUrl',
            'id',
            'daftarLencana'
        ));
    }

    // Logout
    public function keluar(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
