<?php

namespace App\Http\Controllers;

use App\Models\Empleado;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class EmpleadoController extends Controller
{
    public function index(Request $request): View
    {
        return view('empleados.index', [
            'registros' => $this->buscar($request, Empleado::query(), ['nombre', 'apellido', 'telefono', 'ciudad']),
        ]);
    }

    public function create(): View
    {
        return view('empleados.form', ['empleado' => new Empleado]);
    }

    public function store(Request $request): RedirectResponse
    {
        $datos = $request->validate($this->reglas());
        $datos = $this->subirFoto($request, $datos);
        Empleado::create($datos);

        return redirect()->route('empleados.index')->with('estado', 'Registro guardado.');
    }

    public function edit(Empleado $empleado): View
    {
        return view('empleados.form', compact('empleado'));
    }

    public function update(Request $request, Empleado $empleado): RedirectResponse
    {
        $datos = $request->validate($this->reglas($empleado));
        $datos = $this->subirFoto($request, $datos);
        $anterior = $empleado->foto;
        $empleado->update($datos);

        if (isset($datos['foto']) && $anterior) {
            Storage::disk('public')->delete($anterior);
        }

        return redirect()->route('empleados.index')->with('estado', 'Cambios guardados.');
    }

    public function destroy(Empleado $empleado): RedirectResponse
    {
        $enUso = $empleado->ordenes()->exists();

        if (! $enUso && $empleado->foto) {
            Storage::disk('public')->delete($empleado->foto);
        }

        return $this->borrar($empleado, $enUso, 'empleados.index');
    }

    private function reglas(?Empleado $empleado = null): array
    {
        return [
            'nombre' => 'required|string|max:100',
            'apellido' => 'required|string|max:100',
            'telefono' => 'required|string|max:20',
            'email' => 'nullable|email|max:100',
            'calle' => 'required|string|max:100',
            'colonia' => 'required|string|max:100',
            'ciudad' => 'required|string|max:100',
            'departamento' => 'required|string|max:100',
            'foto' => 'nullable|image|mimes:jpg,png,webp|max:4096',
        ];
    }
}
