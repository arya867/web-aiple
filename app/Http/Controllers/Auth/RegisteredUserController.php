<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        // 1. Validasi input, termasuk kolom 'role' (harus siswa/guru, default: siswa)
        $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role'     => ['nullable', 'in:siswa,guru'],
        ]);

        // 2. Simpan user ke database beserta role pilihan dari form
        $user = User::create([
            'name'                  => $request->name,
            'email'                 => $request->email,
            'password'              => Hash::make($request->password),
            'role'                  => $request->role ?? 'siswa', // Ambil role dari hidden input form
            'current_support_level' => 'high',
        ]);

        event(new Registered($user));

        Auth::login($user);

        // 3. Pengalihan halaman otomatis sesuai role yang baru terdaftar
        if ($user->role === 'guru') {
            return redirect()->route('guru.exercises.index');
        }

        return redirect()->route('dashboard');
    }
}