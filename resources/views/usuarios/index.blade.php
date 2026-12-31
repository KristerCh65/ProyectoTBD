@extends('layouts.app')
@section('titulo', 'Usuarios')
@section('contenido')
<x-lista titulo="Usuarios" nuevo="Nuevo usuario" ruta="usuarios" :registros="$registros" :columnas="['Usuario', 'Nombre', 'Correo', 'Tipo']">
    @foreach ($registros as $r)
        <tr>
            <td>{{ $r->username }}</td>
            <td>{{ $r->name.' '.$r->last_name }}</td>
            <td>{{ $r->email }}</td>
            <td>{{ \App\Models\User::TIPOS[$r->type_user] ?? $r->type_user }}</td>
            <x-acciones ruta="usuarios" :registro="$r" :nombre="$r->username" />
        </tr>
    @endforeach
</x-lista>
@endsection
