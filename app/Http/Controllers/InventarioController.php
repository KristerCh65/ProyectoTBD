<?php

namespace App\Http\Controllers;

use App\Models\Articulo;
use App\Models\Inventario;
use App\Models\Material;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class InventarioController extends Controller
{
    public function index(Request $request): View
    {
        return view('inventario.index', [
            'registros' => $this->buscar($request, Inventario::with('articulo', 'material'), ['articulo.nombre', 'material.descripcion']),
        ]);
    }

    public function create(): View
    {
        return $this->formulario(new Inventario);
    }

    public function store(Request $request): RedirectResponse
    {
        Inventario::create($this->validar($request));

        return redirect()->route('inventario.index')->with('estado', 'Registro guardado.');
    }

    public function edit(Inventario $inventario): View
    {
        return $this->formulario($inventario);
    }

    public function update(Request $request, Inventario $inventario): RedirectResponse
    {
        $inventario->fill($this->validar($request, $inventario));

        // Las órdenes ya hechas no deben cambiar de artículo ni de material
        if ($inventario->isDirty(['articulo_id', 'material_id']) && $inventario->detalles()->exists()) {
            return back()->withInput()->with('error', 'Ya hay órdenes con este artículo: solo podés cambiar la cantidad.');
        }

        $inventario->save();

        return redirect()->route('inventario.index')->with('estado', 'Cambios guardados.');
    }

    public function destroy(Inventario $inventario): RedirectResponse
    {
        return $this->borrar($inventario, $inventario->detalles()->exists(), 'inventario.index');
    }

    private function formulario(Inventario $inventario): View
    {
        return view('inventario.form', [
            'inventario' => $inventario,
            'articulos' => Articulo::orderBy('nombre')->get(),
            'materiales' => Material::orderBy('descripcion')->get(),
        ]);
    }

    private function validar(Request $request, ?Inventario $inventario = null): array
    {
        return $request->validate([
            'articulo_id' => 'required|integer|exists:articulos,id',
            'material_id' => [
                'required', 'integer', 'exists:materiales,id',
                Rule::unique('inventarios')->where('articulo_id', $request->integer('articulo_id'))->ignore($inventario),
            ],
            'cantidad' => 'required|integer|between:0,99999',
        ], ['material_id.unique' => 'Ese artículo ya está en el inventario con ese material.']);
    }
}
