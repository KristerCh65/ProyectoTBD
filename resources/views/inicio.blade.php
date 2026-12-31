@extends('layouts.app')
@section('titulo', 'Inicio')
@section('contenido')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
    <h1 class="h3 mb-0">Inicio</h1>
    <a class="btn btn-primary" href="{{ route('ordenes.create') }}">Nueva orden</a>
</div>
<p class="fs-5">Este mes: <strong>L {{ number_format($ventas, 2) }}</strong> en {{ $cantidad }} {{ $cantidad === 1 ? 'orden' : 'órdenes' }}.</p>
<div class="row g-4">
    <section class="col-xl-7">
        <h2 class="h5">Últimas órdenes</h2>
        <div class="panel">
            @if ($ultimas->isEmpty())
                <p class="p-4 mb-0">Todavía no hay órdenes.</p>
            @else
                <div class="table-responsive"><table class="table">
                    <thead><tr><th scope="col">Orden</th><th scope="col">Fecha</th><th scope="col">Cliente</th><th scope="col" class="numero">Total</th></tr></thead>
                    <tbody>
                        @foreach ($ultimas as $orden)
                            <tr>
                                <td><a href="{{ route('ordenes.show', $orden) }}">#{{ $orden->id }}</a></td>
                                <td>{{ $orden->fecha->format('d/m/Y') }}</td>
                                <td>{{ $orden->cliente->nombreCompleto() }}</td>
                                <td class="numero">{{ $orden->anulada ? 'Anulada' : 'L '.number_format($orden->total, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table></div>
            @endif
        </div>
    </section>
    <section class="col-xl-5">
        <h2 class="h5">Se están agotando</h2>
        <div class="panel">
            @if ($bajos->isEmpty())
                <p class="p-4 mb-0">Ningún artículo tiene 5 unidades o menos.</p>
            @else
                <div class="table-responsive"><table class="table">
                    <thead><tr><th scope="col">Artículo</th><th scope="col">Material</th><th scope="col" class="numero">Quedan</th></tr></thead>
                    <tbody>
                        @foreach ($bajos as $bajo)
                            <tr><td>{{ $bajo->articulo->nombre }}</td><td>{{ $bajo->material->descripcion }}</td><td class="numero">{{ $bajo->cantidad }}</td></tr>
                        @endforeach
                    </tbody>
                </table></div>
            @endif
        </div>
    </section>
</div>
@endsection
