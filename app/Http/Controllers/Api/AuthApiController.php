<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\M_Pengelola;
use Modules\Auth\Http\Controllers\LoginController;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

class AuthApiController extends Controller
{
    // Registrasi wisatawan - fungsi sebelumnya milik Eben.
    public function register(Request $request): JsonResponse
    {
        $request->merge([
            'email' => Str::lower(
                trim((string) $request->input('email'))
            ),
        ]);

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email:filter|lowercase|max:255|unique:users',
            'password' => [
                'required',
                'confirmed',
                Password::defaults(),
            ],
            'phone' => 'nullable|string|max:30',
            'address' => 'nullable|string|max:1000',
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
            'phone' => $data['phone'] ?? null,
            'address' => $data['address'] ?? null,
            'role' => 'wisatawan',
        ]);

        event(new Registered($user));

        $token = $user
            ->createToken('mobile-wisatawan')
            ->plainTextToken;

        return response()->json([
            'message' => 'Registrasi akun wisatawan berhasil.',
            'token' => $token,
            'user' => $this->serializeUser($user),
        ], 201);
    }

    // Login wisatawan dan pengelola.
    public function login(Request $request): JsonResponse
    {
        $request->merge([
            'email' => Str::lower(
                trim((string) $request->input('email'))
            ),
        ]);

        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $email = $credentials['email'];
        $password = $credentials['password'];

        $throttleKey = 'mobile-login:' . sha1(
            $email . '|' . $request->ip()
        );

        // Membatasi percobaan login.
        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            throw ValidationException::withMessages([
                'email' => [
                    'Terlalu banyak percobaan login. Silakan coba kembali dalam '
                    . RateLimiter::availableIn($throttleKey)
                    . ' detik.',
                ],
            ]);
        }

        try {
            // Memeriksa akun pengelola.
            $pengelola = M_Pengelola::cariPengelolaByEmail(
                $email
            );

            if ($pengelola) {

                // Menggunakan logika login pengelola website.
                $user = app(LoginController::class)
                    ->prosesLogin($email, $password);

            } else {

                // Mempertahankan autentikasi wisatawan.
                $user = User::where('email', $email)->first();

                if (
                    !$user ||
                    $user->role !== 'wisatawan' ||
                    !Hash::check($password, $user->password)
                ) {
                    throw ValidationException::withMessages([
                        'email' => [
                            'Email atau kata sandi tidak sesuai.',
                        ],
                    ]);
                }
            }

        } catch (ValidationException $e) {
            RateLimiter::hit($throttleKey, 60);

            throw $e;
        }

        // Menghasilkan token berdasarkan akun.
        $token = $user
            ->createToken('mobile-' . $user->role)
            ->plainTextToken;

        RateLimiter::clear($throttleKey);

        return response()->json([
            'message' => $user->role === 'pengelola'
                ? 'Login pengelola berhasil.'
                : 'Login wisatawan berhasil.',

            'token' => $token,

            'user' => $this->serializeUser($user),
        ]);
    }

    // Menampilkan informasi pengguna yang sedang login.
    public function me(Request $request): JsonResponse
    {
        $user = $request->user();

        if ($user->role === 'pengelola') {

            $pengelola = M_Pengelola::where(
                'user_id',
                $user->id
            )->first();

            if (
                !$pengelola ||
                $pengelola->status_akun !== 'approved'
            ) {
                return response()->json([
                    'message' => 'Akun pengelola belum aktif.',
                ], 403);
            }

            return response()->json([
                'user' => $this->serializeUser($user),

                'stats' => [
                    'pending' => 0,
                    'paid' => 0,
                    'cancelled' => 0,
                ],
            ]);
        }

        if ($user->role !== 'wisatawan') {
            return response()->json([
                'message' => 'Akun tidak memiliki hak akses.',
            ], 403);
        }

        // Informasi wisatawan - fungsi sebelumnya milik Eben.
        return response()->json([
            'user' => $this->serializeUser($user),

            'stats' => [
                'pending' => $user->bookings()
                    ->where('status', 'PENDING')
                    ->count(),

                'paid' => $user->bookings()
                    ->where('status', 'PAID')
                    ->count(),

                'cancelled' => $user->bookings()
                    ->where('status', 'CANCELLED')
                    ->count(),
            ],
        ]);
    }

    // Logout dengan menghapus token yang digunakan.
    public function logout(Request $request): JsonResponse
    {
        $request->user()
            ->currentAccessToken()
            ?->delete();

        return response()->json([
            'message' => 'Logout berhasil.',
        ]);
    }

    // Menyusun informasi pengguna untuk aplikasi mobile.
    private function serializeUser(User $user): array
    {
        $data = [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role,
            'phone' => $user->phone,
            'address' => $user->address,
        ];

        if ($user->role === 'pengelola') {

            $pengelola = M_Pengelola::where(
                'user_id',
                $user->id
            )->first();

            $data['id_pengelola'] = $pengelola
                ?->id_pengelola;
        }

        return $data;
    }
}