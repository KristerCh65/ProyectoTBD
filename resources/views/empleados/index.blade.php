@extends('layouts.app')
@section('titulo', 'Empleados')
@section('contenido')
<x-lista titulo="Empleados" nuevo="Nuevo empleado" ruta="empleados" :registros="$registros" :columnas="['Foto', 'Nombre', 'Teléfono', 'Correo', 'Ciudad']">
    @foreach ($registros as $r)
        <tr>
            <td>@if ($r->foto)<img class="foto" src="{{ asset('subidas/'.$r->foto) }}" alt="">@else<span class="foto foto-vacia"></span>@endif</td>
            <td>{{ $r->nombreCompleto() }}</td>
            <td>{{ $r->telefono }}</td>
            <td>{{ $r->email }}</td>
            <td>{{ $r->ciudad }}</td>
            <x-acciones ruta="empleados" :registro="$r" :nombre="$r->nombreCompleto()" />
        </tr>
    @endforeach
</x-lista>
@endsection
