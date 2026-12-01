<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class GoogleController extends Controller
{
    // 1. Arahkan user ke halaman login Google
    public function redirect()
    {
        return Socialite::driver('google')
            // ->with(['hd' => 'mail.ugm.ac.id'])
            ->redirect();
    }

    // 2. Google mengembalikan user setelah login berhasil
    public function callback(Request $request)
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (\Throwable $e) {
            return redirect()->route('login')
                ->with('error', 'Login dengan Google gagal atau dibatalkan. Silakan coba lagi.');
        }
        // if (!str_ends_with($googleUser->getEmail(), '@mail.ugm.ac.id')) {
        //     return redirect()->route('login')
        //         ->with('error', 'Login hanya diperbolehkan menggunakan email kampus UGM.');
        // }

        // 3. Cari user berdasarkan google_id atau email
        $user = User::where('google_id', $googleUser->getId())
            ->orWhere('email', $googleUser->getEmail())
            ->first();
        $userBaru = false;

        if (!$user) {
            // 4a. Jika belum terdaftar, buat akun baru
            $user = User::create([
                'email' => $googleUser->getEmail(),
                'google_id' => $googleUser->getId(),
                'password' => Str::random(40),
                'email_verified_at' => now(),
                'level' => 'user',
            ]);
            $userBaru = true;
        } else {
            // 4b. Jika sudah terdaftar, hubungkan dengan akun Google
            $user->update([
                'google_id' => $googleUser->getId(),
            ]);
        }

        // 5. Login-kan user ke aplikasi Laravel
        Auth::login($user, remember: true);
        $request->session()->regenerate();
        return redirect()->intended(route('home'))->with('success', 'Login berhasil menggunakan Google.');
    }
}