@extends('layouts.app')
@section('titulo', 'Material')
@section('contenido')
<x-formulario titulo="material" ruta="materiales" :registro="$material">
    <x-campo nombre="descripcion" etiqueta="Descripción" :valor="$material->descripcion" ancho="col-12" maxlength="250" />
</x-formulario>
@endsection
