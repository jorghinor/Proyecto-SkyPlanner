<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\LegacyPasswordVerifier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(Request $request, LegacyPasswordVerifier $passwordVerifier): RedirectResponse
    {
        $credentials = $request->validate([
            'login' => ['required', 'string'], // Cambiado de 'email' a 'login' para aceptar ambos
            'password' => ['required', 'string'],
        ]);

        // Buscamos al usuario por correo O por username
        $user = User::query()
            ->where('email', $credentials['login'])
            ->orWhere('username', $credentials['login'])
            ->first();

        if (! $user || ! $passwordVerifier->attempt($user, $credentials['password'])) {
            return back()
                ->withErrors(['login' => 'Credenciales invalidas.'])
                ->withInput($request->only('login'));
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
