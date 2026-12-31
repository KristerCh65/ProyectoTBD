<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ClienteController extends Controller
{
    public function index(Request $request): View
    {
        return view('clientes.index', [
            'registros' => $this->buscar($request, Cliente::query(), ['identidad', 'nombre', 'apellido', 'telefono', 'ciudad']),
        ]);
    }

    public function create(): View
    {
        return view('clientes.form', ['cliente' => new Cliente]);
    }

    public function store(Request $request): RedirectResponse
    {
        $datos = $request->validate($this->reglas());
        Cliente::create($datos);

        return redirect()->route('clientes.index')->with('estado', 'Registro guardado.');
    }

    public function edit(Cliente $cliente): View
    {
        return view('clientes.form', compact('cliente'));
    }

    public function update(Request $request, Cliente $cliente): RedirectResponse
    {
        $datos = $request->validate($this->reglas($cliente));
        $cliente->update($datos);

        return redirect()->route('clientes.index')->with('estado', 'Cambios guardados.');
    }

    public function destroy(Cliente $cliente): RedirectResponse
    {
        return $this->borrar($cliente, $cliente->ordenes()->exists(), 'clientes.index');
    }

    private function reglas(?Cliente $cliente = null): array
    {
        return [
            'identidad' => ['required', 'string', 'max:20', Rule::unique('clientes')->ignore($cliente)],
            'nombre' => 'required|string|max:100',
            'apellido' => 'nullable|string|max:100',
            'telefono' => 'required|string|max:20',
            'email' => 'nullable|email|max:100',
            'calle' => 'required|string|max:100',
            'colonia' => 'required|string|max:100',
            'ciudad' => 'required|string|max:100',
            'departamento' => 'required|string|max:100',
            'descuento' => 'required|integer|between:0,100',
        ];
    }
}
