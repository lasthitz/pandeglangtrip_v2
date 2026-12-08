<?php

namespace Modules\Auth\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

class RegisteredUserController extends Controller
{
    public function create(Request $request)
    {
        return view('auth::register', ['pengelola' => $request->routeIs('register.pengelola')]);
    }

    public function store(Request $request)
    {
        $request->merge([
            'email' => Str::lower(trim((string) $request->input('email'))),
        ]);
        $pengelola = $request->is('register/pengelola');
        $data = $request->validate([
            'name' => 'required|string|max:255', 'email' => 'required|email:filter|lowercase|max:255|unique:users',
            'password' => ['required', 'confirmed', Password::defaults()],
            'phone' => 'nullable|string|max:30', 'address' => 'nullable|string|max:1000',
            'business_name' => ($pengelola ? 'required' : 'nullable').'|string|max:255',
        ]);
        $user = DB::transaction(function () use ($data, $pengelola) {
            $user = User::create(collect($data)->only(['name', 'email', 'password', 'phone', 'address'])->all() + ['role' => $pengelola ? 'pengelola' : 'wisatawan']);
            if ($pengelola) {
                DB::table('pengelola_profiles')->insert(['user_id' => $user->id, 'business_name' => $data['business_name'], 'phone' => $data['phone'] ?? null, 'address' => $data['address'] ?? null, 'description' => null, 'created_at' => now(), 'updated_at' => now()]);
            }

            return $user;
        });
        event(new Registered($user));

        if (! $pengelola) {
            return redirect()->route('login')->with('status', 'Akun berhasil dibuat. Silakan masuk.');
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('pengelola.dashboard');
    }
}
