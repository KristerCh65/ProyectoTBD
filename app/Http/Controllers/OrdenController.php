<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Empleado;
use App\Models\Inventario;
use App\Models\Orden;
use App\Models\Servicio;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class OrdenController extends Controller
{
    public function index(Request $request): View
    {
        return view('ordenes.index', [
            'registros' => $this->buscar($request, Orden::with('cliente', 'empleado'), ['cliente.nombre', 'cliente.apellido', 'empleado.nombre']),
        ]);
    }

    public function create(): View
    {
        return view('ordenes.create', [
            'clientes' => Cliente::orderBy('nombre')->get(),
            'empleados' => Empleado::orderBy('nombre')->get(),
            'inventario' => Inventario::with('articulo', 'material')->where('cantidad', '>', 0)->get()->sortBy('articulo.nombre'),
            'servicios' => Servicio::orderBy('tipo')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'cliente_id' => 'required|integer|exists:clientes,id',
            'empleado_id' => 'required|integer|exists:empleados,id',
            'fecha' => 'required|date_format:Y-m-d',
            'lineas' => 'required|array|min:1|max:50',
            'lineas.*.inventario_id' => 'required|integer|exists:inventarios,id',
            'lineas.*.cantidad' => 'required|integer|between:1,9999',
            'lineas.*.servicios' => 'nullable|array',
            'lineas.*.servicios.*' => 'integer|exists:servicios,id',
        ]);

        // Todo o nada: si falta existencia de un artículo, no se guarda la orden
        $orden = DB::transaction(fn () => $this->guardar($datos));

        return redirect()->route('ordenes.show', $orden)->with('estado', 'Orden guardada.');
    }

    public function show(Orden $orden): View
    {
        $orden->load('cliente', 'empleado', 'detalles.inventario.articulo', 'detalles.inventario.material', 'detalles.servicios');

        return view('ordenes.show', compact('orden'));
    }

    // Anula la orden y devuelve los artículos al inventario
    public function anular(Orden $orden): RedirectResponse
    {
        DB::transaction(function () use ($orden) {
            $orden = Orden::lockForUpdate()->findOrFail($orden->id);

            if ($orden->anulada) {
                return;
            }

            foreach ($orden->detalles as $detalle) {
                Inventario::whereKey($detalle->inventario_id)->increment('cantidad', $detalle->cantidad);
            }

            $orden->update(['anulada' => true]);
        });

        return redirect()->route('ordenes.show', $orden)->with('estado', 'Orden anulada. Los artículos volvieron al inventario.');
    }

    // Los precios salen de la base de datos, nunca del formulario. Se suman en centavos.
    private function guardar(array $datos): Orden
    {
        $cliente = Cliente::findOrFail($datos['cliente_id']);
        $orden = Orden::create([
            'cliente_id' => $cliente->id,
            'empleado_id' => $datos['empleado_id'],
            'fecha' => $datos['fecha'],
            'subtotal' => 0,
            'descuento' => $cliente->descuento,
            'total' => 0,
        ]);
        $subtotal = 0;

        foreach ($datos['lineas'] as $linea) {
            $existencia = Inventario::with('articulo', 'material')->lockForUpdate()->findOrFail($linea['inventario_id']);

            if ($existencia->cantidad < $linea['cantidad']) {
                throw ValidationException::withMessages([
                    'lineas' => "No alcanza: quedan {$existencia->cantidad} de {$existencia->articulo->nombre} ({$existencia->material->descripcion}).",
                ]);
            }

            $servicios = Servicio::findMany($linea['servicios'] ?? []);
            $unidad = $this->centavos($existencia->articulo->precio) + $servicios->sum(fn ($s) => $this->centavos($s->precio));
            $total = $unidad * $linea['cantidad'];
            $subtotal += $total;

            $detalle = $orden->detalles()->create([
                'inventario_id' => $existencia->id,
                'cantidad' => $linea['cantidad'],
                'precio' => $existencia->articulo->precio,
                'total' => $total / 100,
            ]);
            $detalle->servicios()->attach($servicios->mapWithKeys(fn ($s) => [$s->id => ['precio' => $s->precio]]));
            $existencia->decrement('cantidad', $linea['cantidad']);
        }

        $rebaja = (int) round($subtotal * $cliente->descuento / 100);
        $orden->update(['subtotal' => $subtotal / 100, 'total' => ($subtotal - $rebaja) / 100]);

        return $orden;
    }

    private function centavos(string $monto): int
    {
        return (int) round((float) $monto * 100);
    }
}
