@extends('layouts.app')
@section('titulo', 'Clientes')
@section('contenido')
<x-lista titulo="Clientes" nuevo="Nuevo cliente" ruta="clientes" :registros="$registros" :columnas="['Identidad', 'Nombre', 'Teléfono', 'Ciudad', 'Descuento#']">
    @foreach ($registros as $r)
        <tr>
            <td>{{ $r->identidad }}</td>
            <td>{{ $r->nombreCompleto() }}</td>
            <td>{{ $r->telefono }}</td>
            <td>{{ $r->ciudad }}</td>
            <td class="numero">{{ $r->descuento.' %' }}</td>
            <x-acciones ruta="clientes" :registro="$r" :nombre="$r->nombreCompleto()" />
        </tr>
    @endforeach
</x-lista>
@endsection
