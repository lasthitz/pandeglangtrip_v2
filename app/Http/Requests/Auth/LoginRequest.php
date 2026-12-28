<?php

namespace App\Http\Requests\Auth;

use App\Models\M_Pengelola;
use Modules\Auth\Http\Controllers\LoginController;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    protected function prepareForValidation(): void
    {
        $this->merge(['email' => Str::lower(trim((string) $this->input('email')))]);
    }

    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ];
    }

    /**
     * Attempt to authenticate the request's credentials.
     *
     * @throws ValidationException
     */
   
public function authenticate(): void
{
    $this->ensureIsNotRateLimited();

    $email = strtolower(trim($this->input('email')));

    $pengelola = M_Pengelola::cariPengelolaByEmail($email);

    if ($pengelola) {
        try {
            $user = app(LoginController::class)->prosesLogin(
                $email,
                $this->input('password')
            );

            Auth::guard('web')->login(
                $user,
                $this->boolean('remember')
            );

        } catch (ValidationException $e) {
    RateLimiter::hit($this->throttleKey());

    throw $e;

} catch (\Throwable $e) {
    report($e);

    throw ValidationException::withMessages([
        'email' => 'Autentikasi gagal. Silakan coba kembali.',
    ]);
}

    } else {
        if (!Auth::attempt(
            $this->only('email', 'password'),
            $this->boolean('remember')
        )) {
            RateLimiter::hit($this->throttleKey());

            throw ValidationException::withMessages([
                'email' => trans('auth.failed'),
            ]);
        }

        $user = Auth::user();

        $pengelolaTerhubung = M_Pengelola::where(
            'user_id',
            $user->id
        )->first();

        if (
            $pengelolaTerhubung &&
            $pengelolaTerhubung->status_akun !== 'approved'
        ) {
            Auth::guard('web')->logout();

            RateLimiter::hit($this->throttleKey());

            throw ValidationException::withMessages([
                'email' => 'Akun pengelola belum aktif.',
            ]);
        }
    }

    RateLimiter::clear($this->throttleKey());
}


    /**
     * Ensure the login request is not rate limited.
     *
     * @throws ValidationException
     */
    public function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout($this));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'email' => trans('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    /**
     * Get the rate limiting throttle key for the request.
     */
    public function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->string('email')).'|'.$this->ip());
    }
}
