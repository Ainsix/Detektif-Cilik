<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Log;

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

            Log::error('Google OAuth Error', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            return redirect()
                ->route('login')
                ->withErrors([
                    'google' => 'Login Google gagal: ' . $e->getMessage()
                ]);
        }

        $user = User::where('google_id', $google->getId())
            ->orWhere('email', $google->getEmail())
            ->first();

        if ($user) {
            $user->update([
                'google_id' => $google->getId(),
                'avatar' => $google->getAvatar(),
            ]);
        } else {
            $user = User::create([
                'name' => $google->getName(),
                'email' => $google->getEmail(),
                'google_id' => $google->getId(),
                'avatar' => $google->getAvatar(),
                'password' => Str::random(40),
            ]);
        }

        Auth::login($user, true);
        $request->session()->regenerate();

        if ($card = $user->card) {
            $card->toSession();
            return redirect()->route('cases.index');
        }

        return redirect()->route('masuk.form');
    }

}