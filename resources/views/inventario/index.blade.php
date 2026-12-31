@extends('layouts.app')
@section('titulo', 'Inventario')
@section('contenido')
<x-lista titulo="Inventario" nuevo="Agregar al inventario" ruta="inventario" :registros="$registros" :columnas="['Artículo', 'Talla', 'Material', 'Cantidad#']">
    @foreach ($registros as $r)
        <tr>
            <td>{{ $r->articulo->nombre }}</td>
            <td>{{ $r->articulo->talla }}</td>
            <td>{{ $r->material->descripcion }}</td>
            <td class="numero">{{ $r->cantidad }}</td>
            <x-acciones ruta="inventario" :registro="$r" :nombre="$r->articulo->nombre.' ('.$r->material->descripcion.')'" />
        </tr>
    @endforeach
</x-lista>
@endsection
