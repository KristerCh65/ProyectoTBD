<?php

namespace App\Http\Controllers;

use App\Models\Inventario;
use App\Models\Orden;
use Illuminate\View\View;

class InicioController extends Controller
{
    private const EXISTENCIA_BAJA = 5;

    public function __invoke(): View
    {
        $mes = Orden::where('anulada', false)
            ->whereDate('fecha', '>=', now()->startOfMonth())
            ->whereDate('fecha', '<=', now()->endOfMonth());

        return view('inicio', [
            'ventas' => (clone $mes)->sum('total'),
            'cantidad' => (clone $mes)->count(),
            'ultimas' => Orden::with('cliente')->latest('id')->limit(5)->get(),
            'bajos' => Inventario::with('articulo', 'material')
                ->where('cantidad', '<=', self::EXISTENCIA_BAJA)->orderBy('cantidad')->limit(8)->get(),
        ]);
    }
}
