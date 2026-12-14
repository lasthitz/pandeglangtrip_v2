<?php

namespace Modules\Auth\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\M_Pengelola;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    // Memproses login pengelola
    public function prosesLogin(
        string $email,
        string $password
    ): User {
        $email = strtolower(trim($email));

        $this->validasiDataLogin($email, $password);

        return DB::transaction(function () use ($email, $password) {
            $pengelola = M_Pengelola::where('email', $email)
                ->lockForUpdate()
                ->first();

            if (!$pengelola) {
                throw ValidationException::withMessages([
                    'email' => 'Email atau password salah.',
                ]);
            }

            // Memeriksa akun yang sudah terhubung
            if ($pengelola->user_id !== null) {
                $user = $pengelola->user;

                if (
                    !$user ||
                    $user->role !== 'pengelola' ||
                    !$this->verifikasiPassword(
                        $password,
                        $user->password
                    )
                ) {
                    throw ValidationException::withMessages([
                        'email' => 'Email atau password salah.',
                    ]);
                }

                $this->periksaStatusAkun($pengelola);

                return $user;
            }

            // Memverifikasi akun hasil registrasi UC-01
            if (!$this->verifikasiPassword(
                $password,
                $pengelola->password
            )) {
                throw ValidationException::withMessages([
                    'email' => 'Email atau password salah.',
                ]);
            }

            $this->periksaStatusAkun($pengelola);

            // Mencegah penggabungan akun secara otomatis
            if (User::where('email', $email)->exists()) {
                throw ValidationException::withMessages([
                    'email' => 'Akun tidak dapat dihubungkan. Hubungi pengelola sistem.',
                ]);
            }

            // Membentuk identitas autentikasi kelompok
            $user = User::create([
                'name' => $pengelola->nama_lengkap,
                'email' => $pengelola->email,
                'password' => Hash::make($password),
                'role' => 'pengelola',
                'phone' => $pengelola->no_wa_utama,
                'address' => $pengelola->alamat_domisili,
            ]);

            // Menghubungkan kedua identitas
            $pengelola->update([
                'user_id' => $user->id,
            ]);

            return $user;
        });
    }

    // Memvalidasi data login
    public function validasiDataLogin(
        string $email,
        string $password
    ): void {
        Validator::make([
            'email' => $email,
            'password' => $password,
        ], [
            'email' => 'required|email|max:150',
            'password' => 'required|string',
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ])->validate();
    }

    // Memverifikasi password
    private function verifikasiPassword(
        string $password,
        ?string $passwordHash
    ): bool {
        return !empty($passwordHash)
            && Hash::check($password, $passwordHash);
    }

    // Memeriksa status akun pengelola
    private function periksaStatusAkun(
        M_Pengelola $pengelola
    ): void {
        if ($pengelola->status_akun !== 'approved') {
            throw ValidationException::withMessages([
                'email' => 'Akun pengelola belum aktif.',
            ]);
        }
    }

    // Membentuk sesi autentikasi
    public function bentukSesiAutentikasi(
        Request $request,
        User $user
    ): void {
        Auth::guard('web')->login($user);

        $request->session()->regenerate();
    }

    // Memproses logout pengelola
   
public function logout(Request $request)
{
    try {
        $this->akhiriSesi($request);

        return redirect()->route('login');

    } catch (\Throwable $e) {
        report($e);

        return redirect()->route('login')
            ->withErrors([
                'email' => 'Proses logout gagal. Silakan coba kembali.',
            ]);
    }
}


    // Mengakhiri sesi autentikasi
    private function akhiriSesi(Request $request): void
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();
    }
}
