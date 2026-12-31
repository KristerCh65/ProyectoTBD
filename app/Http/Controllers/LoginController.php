<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function formulario(): View
    {
        return view('auth.login');
    }

    // Se puede entrar con el correo o con el nombre de usuario
    public function entrar(Request $request): RedirectResponse
    {
        $datos = $request->validate(['login' => 'required|string', 'password' => 'required|string']);
        $clave = 'login:'.mb_strtolower($datos['login']).'|'.$request->ip();

        if (RateLimiter::tooManyAttempts($clave, 5)) {
            throw ValidationException::withMessages(['login' => 'Demasiados intentos. Esperá un minuto y probá de nuevo.']);
        }

        $campo = filter_var($datos['login'], FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        if (! Auth::attempt([$campo => $datos['login'], 'password' => $datos['password']], $request->boolean('remember'))) {
            RateLimiter::hit($clave, 60);

            throw ValidationException::withMessages(['login' => 'El usuario o la contraseña no son correctos.']);
        }

        RateLimiter::clear($clave);
        $request->session()->regenerate();

        return redirect()->intended(route('inicio'));
    }

    public function salir(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
