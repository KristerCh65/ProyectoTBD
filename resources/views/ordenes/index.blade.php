@extends('layouts.app')
@section('titulo', 'Órdenes de compra')
@section('contenido')
<x-lista titulo="Órdenes de compra" nuevo="Nueva orden" ruta="ordenes" :registros="$registros" :columnas="['Orden', 'Fecha', 'Cliente', 'Atendió', 'Total#']">
    @foreach ($registros as $r)
        <tr>
            <td>#{{ $r->id }}</td>
            <td>{{ $r->fecha->format('d/m/Y') }}</td>
            <td>{{ $r->cliente->nombreCompleto() }}</td>
            <td>{{ $r->empleado->nombreCompleto() }}</td>
            <td class="numero">{{ $r->anulada ? 'Anulada' : 'L '.number_format($r->total, 2) }}</td>
            <td class="text-end"><a class="btn btn-sm btn-outline-secondary" href="{{ route('ordenes.show', $r) }}" aria-label="Ver orden {{ $r->id }}">Ver</a></td>
        </tr>
    @endforeach
</x-lista>
@endsection
