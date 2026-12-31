@extends('layouts.app')
@section('titulo', 'Artículo')
@section('contenido')
<x-formulario titulo="artículo" ruta="articulos" :registro="$articulo">
    <x-campo nombre="nombre" etiqueta="Nombre" :valor="$articulo->nombre" maxlength="100" />
    <x-campo nombre="precio" etiqueta="Precio (L)" :valor="$articulo->precio" tipo="number" min="0.01" max="999999.99" step="0.01" />
    <x-campo nombre="descripcion" etiqueta="Descripción" :valor="$articulo->descripcion" ancho="col-12" :opcional="true" maxlength="250" />
    <x-campo nombre="marca" etiqueta="Marca" :valor="$articulo->marca" :opcional="true" maxlength="100" />
    <x-campo nombre="estilo" etiqueta="Estilo" :valor="$articulo->estilo" :opcional="true" maxlength="100" />
    <x-campo nombre="talla" etiqueta="Talla" :valor="$articulo->talla" :opcional="true" maxlength="20" />
    <x-campo nombre="color" etiqueta="Color" :valor="$articulo->color" :opcional="true" maxlength="100" />
    @if ($articulo->foto)<div class="col-12"><img src="{{ asset('subidas/'.$articulo->foto) }}" alt="Foto actual" class="rounded" style="max-height: 10rem"></div>@endif
    <x-campo nombre="foto" etiqueta="Foto" tipo="file" ancho="col-12" :opcional="true" ayuda="JPG, PNG o WebP de hasta 4 MB." accept="image/jpeg,image/png,image/webp" />
</x-formulario>
@endsection
