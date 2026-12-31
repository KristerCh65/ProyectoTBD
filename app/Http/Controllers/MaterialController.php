<?php

namespace App\Http\Controllers;

use App\Models\Material;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MaterialController extends Controller
{
    public function index(Request $request): View
    {
        return view('materiales.index', [
            'registros' => $this->buscar($request, Material::query(), ['descripcion']),
        ]);
    }

    public function create(): View
    {
        return view('materiales.form', ['material' => new Material]);
    }

    public function store(Request $request): RedirectResponse
    {
        $datos = $request->validate($this->reglas());
        Material::create($datos);

        return redirect()->route('materiales.index')->with('estado', 'Registro guardado.');
    }

    public function edit(Material $material): View
    {
        return view('materiales.form', compact('material'));
    }

    public function update(Request $request, Material $material): RedirectResponse
    {
        $datos = $request->validate($this->reglas($material));
        $material->update($datos);

        return redirect()->route('materiales.index')->with('estado', 'Cambios guardados.');
    }

    public function destroy(Material $material): RedirectResponse
    {
        return $this->borrar($material, $material->inventario()->exists(), 'materiales.index');
    }

    private function reglas(?Material $material = null): array
    {
        return [
            'descripcion' => ['required', 'string', 'max:250', Rule::unique('materiales')->ignore($material)],
        ];
    }
}
