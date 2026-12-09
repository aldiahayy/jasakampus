<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Pengguna;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = Validator::make(
            $request->all(),
            [
                'email' => ['required', 'string'],
                'password' => ['required', 'string'],
            ],
            [
                'email.required' => 'Username / email wajib diisi.',
                'password.required' => 'Password wajib diisi.',
            ]
        )->validate();

        $emailInput = strtolower(trim($validated['email']));
        $pengguna = Pengguna::where('email', $emailInput)->first();

        // Kondisi 1: Username / email tidak ditemukan di database
        if (! $pengguna) {
            $passwordCocokAkunLain = Pengguna::limit(50)
                ->get()
                ->contains(fn (Pengguna $user) => Hash::check($validated['password'], $user->password_hash));

            // Jika password cocok dengan salah satu akun terdaftar, berarti hanya username/email yang salah
            if ($passwordCocokAkunLain) {
                return back()
                    ->withInput($request->only('email'))
                    ->withErrors([
                        'email' => 'EJmail yang Anda masukkan salah.',
                    ]);
            }

            // Jika username/email tidak ada DAN password juga tidak cocok, berarti keduanya salah
            return back()
                ->withInput($request->only('email'))
                ->with('error', 'Email dan password yang Anda masukkan salah.')
                ->withErrors([
                    'email' => ' ',
                    'password' => ' ',
                ]);
        }

        // Kondisi 2: Username / email benar, tetapi password salah
        if (! Hash::check($validated['password'], $pengguna->password_hash)) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors([
                    'password' => 'Password yang Anda masukkan salah.',
                ]);
        }

        // Kondisi 3: Akun dinonaktifkan oleh admin
        if ($pengguna->status_akun !== 'aktif') {
            return back()
                ->withInput($request->only('email'))
                ->withErrors([
                    'email' => 'Akun Anda sedang dinonaktifkan. Hubungi Administrator.',
                ]);
        }

        Auth::login($pengguna);
        $request->session()->regenerate();

        return match ($pengguna->peran) {
            'admin' => redirect()->route('admin.dashboard'),
            'penyedia' => redirect()->route('penyedia.dashboard'),
            default => redirect()->route('pemesan.beranda'),
        };
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}