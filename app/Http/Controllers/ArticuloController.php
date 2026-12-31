<?php

namespace App\Http\Controllers;

use App\Models\Articulo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ArticuloController extends Controller
{
    public function index(Request $request): View
    {
        return view('articulos.index', [
            'registros' => $this->buscar($request, Articulo::query(), ['nombre', 'descripcion', 'marca', 'estilo', 'color']),
        ]);
    }

    public function create(): View
    {
        return view('articulos.form', ['articulo' => new Articulo]);
    }

    public function store(Request $request): RedirectResponse
    {
        $datos = $request->validate($this->reglas());
        $datos = $this->subirFoto($request, $datos);
        Articulo::create($datos);

        return redirect()->route('articulos.index')->with('estado', 'Registro guardado.');
    }

    public function edit(Articulo $articulo): View
    {
        return view('articulos.form', compact('articulo'));
    }

    public function update(Request $request, Articulo $articulo): RedirectResponse
    {
        $datos = $request->validate($this->reglas($articulo));
        $datos = $this->subirFoto($request, $datos);
        $anterior = $articulo->foto;
        $articulo->update($datos);

        if (isset($datos['foto']) && $anterior) {
            Storage::disk('public')->delete($anterior);
        }

        return redirect()->route('articulos.index')->with('estado', 'Cambios guardados.');
    }

    public function destroy(Articulo $articulo): RedirectResponse
    {
        $enUso = $articulo->inventario()->exists();

        if (! $enUso && $articulo->foto) {
            Storage::disk('public')->delete($articulo->foto);
        }

        return $this->borrar($articulo, $enUso, 'articulos.index');
    }

    private function reglas(?Articulo $articulo = null): array
    {
        return [
            'nombre' => 'required|string|max:100',
            'descripcion' => 'nullable|string|max:250',
            'marca' => 'nullable|string|max:100',
            'talla' => 'nullable|string|max:20',
            'estilo' => 'nullable|string|max:100',
            'color' => 'nullable|string|max:100',
            'precio' => 'required|numeric|decimal:0,2|between:0.01,999999.99',
            'foto' => 'nullable|image|mimes:jpg,png,webp|max:4096',
        ];
    }
}
