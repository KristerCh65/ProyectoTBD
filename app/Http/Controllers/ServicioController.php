<?php

namespace App\Http\Controllers;

use App\Models\Servicio;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ServicioController extends Controller
{
    public function index(Request $request): View
    {
        return view('servicios.index', [
            'registros' => $this->buscar($request, Servicio::query(), ['tipo', 'descripcion']),
        ]);
    }

    public function create(): View
    {
        return view('servicios.form', ['servicio' => new Servicio]);
    }

    public function store(Request $request): RedirectResponse
    {
        $datos = $request->validate($this->reglas());
        Servicio::create($datos);

        return redirect()->route('servicios.index')->with('estado', 'Registro guardado.');
    }

    public function edit(Servicio $servicio): View
    {
        return view('servicios.form', compact('servicio'));
    }

    public function update(Request $request, Servicio $servicio): RedirectResponse
    {
        $datos = $request->validate($this->reglas($servicio));
        $servicio->update($datos);

        return redirect()->route('servicios.index')->with('estado', 'Cambios guardados.');
    }

    public function destroy(Servicio $servicio): RedirectResponse
    {
        return $this->borrar($servicio, $servicio->detalles()->exists(), 'servicios.index');
    }

    private function reglas(?Servicio $servicio = null): array
    {
        return [
            'tipo' => 'required|string|max:100',
            'descripcion' => 'required|string|max:250',
            'precio' => 'required|numeric|decimal:0,2|between:0,999999.99',
        ];
    }
}
