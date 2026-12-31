@extends('layouts.app')
@section('titulo', 'Servicios')
@section('contenido')
<x-lista titulo="Servicios" nuevo="Nuevo servicio" ruta="servicios" :registros="$registros" :columnas="['Tipo', 'Descripción', 'Precio#']">
    @foreach ($registros as $r)
        <tr>
            <td>{{ $r->tipo }}</td>
            <td>{{ $r->descripcion }}</td>
            <td class="numero">{{ 'L '.number_format($r->precio, 2) }}</td>
            <x-acciones ruta="servicios" :registro="$r" :nombre="$r->tipo" />
        </tr>
    @endforeach
</x-lista>
@endsection
