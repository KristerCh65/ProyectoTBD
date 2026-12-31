<?php

namespace App\Http\Controllers;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

abstract class Controller
{
    // Lista con búsqueda en las columnas indicadas. "articulo.nombre" busca en una relación.
    protected function buscar(Request $request, Builder $consulta, array $columnas): LengthAwarePaginator
    {
        $busca = trim($request->string('busca'));

        if ($busca !== '') {
            $consulta->where(function (Builder $q) use ($busca, $columnas) {
                foreach ($columnas as $columna) {
                    str_contains($columna, '.')
                        ? $q->orWhereRelation(strtok($columna, '.'), strtok(''), 'like', "%{$busca}%")
                        : $q->orWhere($columna, 'like', "%{$busca}%");
                }
            });
        }

        return $consulta->latest('id')->paginate(10)->withQueryString();
    }

    // No borra un registro que otro módulo está usando
    protected function borrar(Model $modelo, bool $enUso, string $ruta): RedirectResponse
    {
        if ($enUso) {
            return redirect()->route($ruta)->with('error', 'No se puede borrar porque otro registro lo está usando.');
        }

        $modelo->delete();

        return redirect()->route($ruta)->with('estado', 'Registro borrado.');
    }

    // Guarda la foto nueva. Si no se eligió ninguna, deja la que había.
    protected function subirFoto(Request $request, array $datos): array
    {
        unset($datos['foto']);

        if ($request->hasFile('foto')) {
            $datos['foto'] = $request->file('foto')->store('fotos', 'public');
        }

        return $datos;
    }
}
