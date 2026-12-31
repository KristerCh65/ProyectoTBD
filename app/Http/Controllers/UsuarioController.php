<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

// Solo lo puede usar un administrador (ver routes/web.php)
class UsuarioController extends Controller
{
    public function index(Request $request): View
    {
        return view('usuarios.index', [
            'registros' => $this->buscar($request, User::query(), ['name', 'last_name', 'username', 'email']),
        ]);
    }

    public function create(): View
    {
        return view('usuarios.form', ['usuario' => new User]);
    }

    public function store(Request $request): RedirectResponse
    {
        User::create($this->validar($request));

        return redirect()->route('usuarios.index')->with('estado', 'Registro guardado.');
    }

    public function edit(User $usuario): View
    {
        return view('usuarios.form', compact('usuario'));
    }

    public function update(Request $request, User $usuario): RedirectResponse
    {
        $datos = $this->validar($request, $usuario);

        if ($usuario->is($request->user()) && $datos['type_user'] !== 'Admin') {
            return back()->withInput()->with('error', 'No podés quitarte el tipo Administrador a vos mismo.');
        }

        $usuario->update($datos);

        return redirect()->route('usuarios.index')->with('estado', 'Cambios guardados.');
    }

    public function destroy(Request $request, User $usuario): RedirectResponse
    {
        if ($usuario->is($request->user())) {
            return redirect()->route('usuarios.index')->with('error', 'No podés borrar tu propio usuario.');
        }

        return $this->borrar($usuario, false, 'usuarios.index');
    }

    private function validar(Request $request, ?User $usuario = null): array
    {
        $datos = $request->validate([
            'name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'username' => ['required', 'alpha_dash:ascii', 'max:15', Rule::unique('users')->ignore($usuario)],
            'type_user' => ['required', Rule::in(array_keys(User::TIPOS))],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($usuario)],
            'password' => [$usuario ? 'nullable' : 'required', 'string', 'min:8', 'confirmed'],
        ]);

        // Al editar, la contraseña vacía deja la anterior
        return array_filter($datos, fn ($valor) => $valor !== null);
    }
}
