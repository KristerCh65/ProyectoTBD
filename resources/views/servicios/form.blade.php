@extends('layouts.app')
@section('titulo', 'Servicio')
@section('contenido')
<x-formulario titulo="servicio" ruta="servicios" :registro="$servicio">
    <x-campo nombre="tipo" etiqueta="Tipo" :valor="$servicio->tipo" maxlength="100" />
    <x-campo nombre="precio" etiqueta="Precio (L)" :valor="$servicio->precio" tipo="number" min="0" max="999999.99" step="0.01" />
    <x-campo nombre="descripcion" etiqueta="Descripción" :valor="$servicio->descripcion" ancho="col-12" maxlength="250" />
</x-formulario>
@endsection
