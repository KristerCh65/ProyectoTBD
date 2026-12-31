@extends('layouts.app')
@section('titulo', 'Artículos')
@section('contenido')
<x-lista titulo="Artículos" nuevo="Nuevo artículo" ruta="articulos" :registros="$registros" :columnas="['Foto', 'Nombre', 'Marca', 'Talla', 'Color', 'Precio#']">
    @foreach ($registros as $r)
        <tr>
            <td>@if ($r->foto)<img class="foto" src="{{ asset('subidas/'.$r->foto) }}" alt="">@else<span class="foto foto-vacia"></span>@endif</td>
            <td>{{ $r->nombre }}</td>
            <td>{{ $r->marca }}</td>
            <td>{{ $r->talla }}</td>
            <td>{{ $r->color }}</td>
            <td class="numero">{{ 'L '.number_format($r->precio, 2) }}</td>
            <x-acciones ruta="articulos" :registro="$r" :nombre="$r->nombre" />
        </tr>
    @endforeach
</x-lista>
@endsection
