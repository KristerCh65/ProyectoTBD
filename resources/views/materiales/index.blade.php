@extends('layouts.app')
@section('titulo', 'Materiales')
@section('contenido')
<x-lista titulo="Materiales" nuevo="Nuevo material" ruta="materiales" :registros="$registros" :columnas="['Descripción']">
    @foreach ($registros as $r)
        <tr>
            <td>{{ $r->descripcion }}</td>
            <x-acciones ruta="materiales" :registro="$r" :nombre="$r->descripcion" />
        </tr>
    @endforeach
</x-lista>
@endsection
