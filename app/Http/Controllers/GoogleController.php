<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class GoogleController extends Controller
{
    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    public function callback(Request $request)
    {
        try {
            $google = Socialite::driver('google')->user();
        } catch (\Throwable $e) {
            return redirect()
                ->route('login')
                ->withErrors(['google' => 'Login dengan Google gagal. Coba lagi ya, Detektif.']);
        }

        $user = User::where('google_id', $google->getId())
            ->orWhere('email', $google->getEmail())
            ->first();

        if ($user) {
            $user->update([
                'google_id' => $google->getId(),
            ]);
        } else {
            $user = User::create([
                'name'      => $google->getName(),
                'email'     => $google->getEmail(),
                'google_id' => $google->getId(),
                'password'  => Str::random(40),
            ]);
        }

        Auth::login($user, true);
        $request->session()->regenerate();

        // Sudah membuat kartu sebagai tamu (masih di session)? Simpan ke akun ini.
        if (! $user->card && session()->has('profil.nama')) {
            $user->card()->create([
                'nama' => session('profil.nama'),
                'foto' => session('profil.foto'),
            ]);
            $user->load('card');
        }

        // Sudah punya kartu: pakai kartu yang tersimpan, langsung main.
        if ($card = $user->card) {
            $card->toSession();
            return redirect()->route('cases.index');
        }

        // Belum punya kartu: buat dulu.
        return redirect()->route('masuk.form');
    }
}