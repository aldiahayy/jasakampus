<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\ResetPasswordMail;
use App\Models\Pengguna;
use Closure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class LupaPasswordController extends Controller
{
    public function create(): View
    {
        return view('auth.lupa-password');
    }

    public function sendResetLink(Request $request): RedirectResponse
    {
        $validated = Validator::make(
            $request->all(),
            [
                'email' => ['required', 'email:rfc,dns', 'exists:pengguna,email'],
            ],
            [
                'email.required' => 'Alamat email wajib diisi.',
                'email.email' => 'Format alamat email tidak valid.',
                'email.exists' => 'Alamat email tersebut tidak terdaftar di JasaKampus.',
            ]
        )->stopOnFirstFailure()->validate();

        $pengguna = Pengguna::where('email', $validated['email'])->firstOrFail();

        if ($pengguna->status_akun !== 'aktif') {
            return back()->withErrors([
                'email' => 'Akun Anda sedang dinonaktifkan. Hubungi Administrator.',
            ]);
        }

        $token = substr(hash('sha256', $pengguna->password_hash), 0, 32);

        $resetUrl = URL::temporarySignedRoute(
            'password.reset',
            now()->addMinutes(30),
            [
                'email' => $pengguna->email,
                'token' => $token,
            ]
        );

        try {
            Mail::to($pengguna->email)->send(new ResetPasswordMail($pengguna, $resetUrl));
        } catch (\Throwable $e) {
            return back()
                ->withInput()
                ->with('error', 'Gagal mengirim email reset password. Periksa koneksi internet atau konfigurasi SMTP: ' . $e->getMessage());
        }

        return back()->with('success', 'Tautan reset password telah dikirim ke email Anda. Silakan periksa kotak masuk atau folder Spam.');
    }

    public function showResetForm(Request $request): View|RedirectResponse
    {
        if (! $request->hasValidSignature()) {
            return redirect()
                ->route('password.request')
                ->with('error', 'Tautan reset password tidak valid atau sudah kedaluwarsa.');
        }

        $pengguna = Pengguna::where('email', $request->query('email'))->first();

        if (! $pengguna || ! hash_equals(substr(hash('sha256', $pengguna->password_hash), 0, 32), (string) $request->query('token'))) {
            return redirect()
                ->route('password.request')
                ->with('error', 'Tautan reset password sudah pernah digunakan atau tidak valid.');
        }

        return view('auth.reset-password', [
            'email' => $pengguna->email,
        ]);
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        if (! $request->hasValidSignature()) {
            return redirect()
                ->route('password.request')
                ->with('error', 'Tautan reset password tidak valid atau sudah kedaluwarsa.');
        }

        $pengguna = Pengguna::where('email', $request->query('email'))->first();

        if (! $pengguna || ! hash_equals(substr(hash('sha256', $pengguna->password_hash), 0, 32), (string) $request->query('token'))) {
            return redirect()
                ->route('password.request')
                ->with('error', 'Tautan reset password sudah pernah digunakan atau tidak valid.');
        }

        $validated = Validator::make(
            $request->all(),
            [
                'password' => [
                    'required',
                    'string',
                    'min:8',
                    'confirmed',
                    function (string $attribute, mixed $value, Closure $fail) use ($pengguna) {
                        if (Hash::check($value, $pengguna->password_hash)) {
                            $fail('Password baru tidak boleh sama dengan password lama.');
                        }
                    },
                ],
            ],
            [
                'password.required' => 'Password baru wajib diisi.',
                'password.min' => 'Password baru minimal terdiri dari 8 karakter.',
                'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
            ]
        )->stopOnFirstFailure()->validate();

        $pengguna->update([
            'password_hash' => Hash::make($validated['password']),
        ]);

        return redirect()
            ->route('login')
            ->with('success', 'Password berhasil diperbarui! Silakan masuk dengan password baru Anda.');
    }
}