<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class GoogleController extends Controller
{
    public function redirectToGoogle(Request $request)
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        try {
            $driver = Socialite::driver('google');

            if (app()->environment('local')) {
                $driver->setHttpClient(new \GuzzleHttp\Client(['verify' => false]));
            }

            $googleUser = $driver->stateless()->user();

            $user = User::where('google_id', $googleUser->id)
                        ->orWhere('email', $googleUser->email)
                        ->first();

            if (! $user) {
                // Akun baru via Google OAuth selalu terdaftar sebagai siswa
                $user = User::create([
                    'name'                  => $googleUser->name,
                    'email'                 => $googleUser->email,
                    'google_id'             => $googleUser->id,
                    'role'                  => 'siswa',
                    'password'              => bcrypt(Str::random(16)),
                    'current_support_level' => 'high',
                ]);
            } else {
                if (! $user->google_id) {
                    $user->update(['google_id' => $googleUser->id]);
                }
            }

            Auth::login($user);

            // Pengalihan halaman otomatis berdasarkan role user
            if ($user->role === 'guru') {
                return redirect()->route('guru.exercises.index');
            }

            return redirect()->intended('/dashboard');

        } catch (\Exception $e) {
            Log::error('Google SSO Error: ' . $e->getMessage());

            return redirect()->route('login')->with('error', 'Gagal masuk via Google: ' . $e->getMessage());
        }
    }
}