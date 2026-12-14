<?php

namespace Modules\Auth\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth::login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        return redirect()->route($request->user()->role === 'pengelola' ? 'pengelola.dashboard' : 'dashboard');
    }

    /**
     * Destroy an authenticated session.
     */
    
public function destroy(Request $request): RedirectResponse
{
    // Logout pengelola sesuai skenario UC-02
    if ($request->user()?->role === 'pengelola') {
        return app(LoginController::class)->logout($request);
    }

    // Logout bawaan wisatawan
    Auth::guard('web')->logout();

    $request->session()->invalidate();

    $request->session()->regenerateToken();

    return redirect('/');
}

}
