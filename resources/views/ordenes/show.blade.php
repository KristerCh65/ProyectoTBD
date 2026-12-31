@extends('layouts.app')
@section('titulo', 'Orden #'.$orden->id)
@section('contenido')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
    <h1 class="h3 mb-0">Orden #{{ $orden->id }} @if ($orden->anulada)<span class="badge text-bg-danger">Anulada</span>@endif</h1>
    <div class="d-flex gap-2">
        <a class="btn btn-outline-secondary" href="{{ route('ordenes.index') }}">Volver</a>
        @unless ($orden->anulada)
            <form method="POST" action="{{ route('ordenes.anular', $orden) }}" onsubmit="return confirm('¿Anular la orden? Los artículos vuelven al inventario.')">
                @csrf
                <button class="btn btn-outline-danger">Anular</button>
            </form>
        @endunless
    </div>
</div>
<p>
    <strong>{{ $orden->cliente->nombreCompleto() }}</strong> · {{ $orden->cliente->telefono }}<br>
    {{ $orden->fecha->format('d/m/Y') }} · Atendió {{ $orden->empleado->nombreCompleto() }}
</p>
<div class="panel">
    <div class="table-responsive">
        <table class="table">
            <thead><tr><th scope="col">Artículo</th><th scope="col">Servicios</th><th scope="col" class="numero">Precio</th><th scope="col" class="numero">Cantidad</th><th scope="col" class="numero">Total</th></tr></thead>
            <tbody>
                @foreach ($orden->detalles as $detalle)
                    <tr>
                        <td>{{ $detalle->inventario->articulo->nombre }} <span class="text-secondary">{{ $detalle->inventario->material->descripcion }}</span></td>
                        <td>
                            @forelse ($detalle->servicios as $servicio)
                                <div>{{ $servicio->tipo }} (L {{ number_format($servicio->pivot->precio, 2) }})</div>
                            @empty
                                Ninguno
                            @endforelse
                        </td>
                        <td class="numero">L {{ number_format($detalle->precio, 2) }}</td>
                        <td class="numero">{{ $detalle->cantidad }}</td>
                        <td class="numero">L {{ number_format($detalle->total, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr><td colspan="4" class="numero">Subtotal</td><td class="numero">L {{ number_format($orden->subtotal, 2) }}</td></tr>
                <tr><td colspan="4" class="numero">Descuento ({{ $orden->descuento }} %)</td><td class="numero">− L {{ number_format($orden->subtotal - $orden->total, 2) }}</td></tr>
                <tr class="fw-bold"><td colspan="4" class="numero">Total</td><td class="numero">L {{ number_format($orden->total, 2) }}</td></tr>
            </tfoot>
        </table>
    </div>
</div>
@endsection
