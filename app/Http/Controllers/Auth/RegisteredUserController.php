<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\OtpRegistrasiMail;
use App\Models\Pengguna;
use App\Models\ProfilPenyedia;
use Closure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = Validator::make(
            $request->all(),
            [
                'nama' => ['required', 'string', 'max:100'],
                'email' => [
                    'required',
                    'string',
                    'email:rfc,dns',
                    'max:150',
                    'unique:pengguna,email',
                    function (string $attribute, mixed $value, Closure $fail) {
                        $domain = strtolower(substr(strrchr($value, '@'), 1));

                        // Blokir domain percobaan dan email sementara (disposable email)
                        $domainTerlarang = [
                            'example.com', 'example.org', 'example.net',
                            'test.com', 'localhost', 'mailinator.com',
                            'tempmail.com', 'guerrillamail.com', '10minutemail.com',
                            'yopmail.com', 'trashmail.com', 'fakeinbox.com',
                        ];

                        if (
                            in_array($domain, $domainTerlarang, true) ||
                            str_ends_with($domain, '.test') ||
                            str_ends_with($domain, '.local') ||
                            str_ends_with($domain, '.invalid')
                        ) {
                            $fail('Gunakan alamat email asli yang aktif, bukan email percobaan atau sementara.');
                            return;
                        }

                        // OPSIONAL: Hapus tanda komentar (//) di bawah ini HANYA JIKA dosen mewajibkan email khusus @unsulbar.ac.id
                        // if (! str_ends_with($domain, 'unsulbar.ac.id')) {
                        //     $fail('Pendaftaran hanya diperbolehkan menggunakan email resmi kampus (@unsulbar.ac.id).');
                        // }
                    },
                ],
                'password' => ['required', 'string', 'min:8'],
                'peran' => ['required', 'in:pemesan,penyedia'],
            ],
            [
                'nama.required' => 'Nama lengkap wajib diisi.',
                'nama.max' => 'Nama lengkap maksimal 100 karakter.',
                'email.required' => 'Alamat email wajib diisi.',
                'email.email' => 'Alamat email tidak valid atau domain email tidak aktif.',
                'email.unique' => 'Email ini sudah terdaftar, silakan gunakan email lain.',
                'password.required' => 'Password wajib diisi.',
                'password.min' => 'Password minimal terdiri dari 8 karakter.',
                'peran.required' => 'Silakan pilih peran pendaftaran.',
                'peran.in' => 'Peran yang dipilih tidak valid.',
            ]
        )->stopOnFirstFailure()->validate();

        $kodeOtp = (string) random_int(100000, 999999);
        $emailBersih = strtolower(trim($validated['email']));

        session([
            'registrasi_tertunda' => [
                'nama' => $validated['nama'],
                'email' => $emailBersih,
                'password_hash' => Hash::make($validated['password']),
                'peran' => $validated['peran'],
                'otp' => $kodeOtp,
                'kadaluarsa' => now()->addMinutes(10)->timestamp,
            ],
        ]);

        try {
            Mail::to($emailBersih)->send(
                new OtpRegistrasiMail($validated['nama'], $kodeOtp)
            );
        } catch (\Throwable $e) {
            session()->forget('registrasi_tertunda');

            return back()
                ->withInput($request->except('password'))
                ->withErrors([
                    'email' => 'Gagal mengirim kode OTP ke email tersebut. Pastikan alamat email benar dan aktif.',
                ]);
        }

        return redirect()
            ->route('register.verifikasi')
            ->with('success', 'Kode verifikasi 6 digit telah dikirim ke email Anda.');
    }

    public function formVerifikasi(): View|RedirectResponse
    {
        $data = session('registrasi_tertunda');

        if (! $data) {
            return redirect()->route('register');
        }

        return view('auth.verifikasi-email', ['email' => $data['email']]);
    }

    public function prosesVerifikasi(Request $request): RedirectResponse
    {
        $data = session('registrasi_tertunda');

        if (! $data) {
            return redirect()
                ->route('register')
                ->with('error', 'Sesi pendaftaran telah habis. Silakan daftar ulang.');
        }

        $validated = Validator::make(
            $request->all(),
            [
                'otp' => ['required', 'digits:6'],
            ],
            [
                'otp.required' => 'Kode verifikasi wajib diisi.',
                'otp.digits' => 'Kode verifikasi harus terdiri dari 6 digit angka.',
            ]
        )->stopOnFirstFailure()->validate();

        if (now()->timestamp > $data['kadaluarsa']) {
            return back()->with('error', 'Kode verifikasi sudah kedaluwarsa. Klik Kirim Ulang Kode.');
        }

        if ($validated['otp'] !== $data['otp']) {
            return back()->withErrors(['otp' => 'Kode verifikasi tidak sesuai. Periksa kembali email Anda.']);
        }

        $pengguna = Pengguna::create([
            'nama' => $data['nama'],
            'email' => $data['email'],
            'password_hash' => $data['password_hash'],
            'peran' => $data['peran'],
            'status_akun' => 'aktif',
        ]);

        if ($pengguna->peran === 'penyedia') {
            ProfilPenyedia::create([
                'id_pengguna' => $pengguna->id_pengguna,
                'bio' => null,
                'status_verifikasi' => false,
            ]);
        }

        session()->forget('registrasi_tertunda');

        return redirect()
            ->route('login')
            ->with('success', 'Email berhasil diverifikasi dan akun telah dibuat! Silakan masuk.');
    }

    public function kirimUlangOtp(): RedirectResponse
    {
        $data = session('registrasi_tertunda');

        if (! $data) {
            return redirect()->route('register');
        }

        $kodeBaru = (string) random_int(100000, 999999);
        $data['otp'] = $kodeBaru;
        $data['kadaluarsa'] = now()->addMinutes(10)->timestamp;

        session(['registrasi_tertunda' => $data]);

        try {
            Mail::to($data['email'])->send(
                new OtpRegistrasiMail($data['nama'], $kodeBaru)
            );
        } catch (\Throwable $e) {
            return back()->with('error', 'Gagal mengirim ulang kode OTP. Periksa koneksi internet Anda.');
        }

        return back()->with('success', 'Kode verifikasi baru telah dikirim ke email Anda.');
    }
}