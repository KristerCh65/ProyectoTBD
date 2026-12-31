@extends('layouts.app')
@section('titulo', 'Existencia')
@section('contenido')
<x-formulario titulo="existencia" ruta="inventario" :registro="$inventario">
    @if ($articulos->isEmpty() || $materiales->isEmpty())
        <p class="col-12 mb-0">Primero agregá al menos un artículo y un material.</p>
    @endif
    <x-campo nombre="articulo_id" etiqueta="Artículo" :valor="$inventario->articulo_id" :opciones="$articulos->mapWithKeys(fn ($a) => [$a->id => trim($a->nombre.' '.$a->talla)])" />
    <x-campo nombre="material_id" etiqueta="Material" :valor="$inventario->material_id" :opciones="$materiales->pluck('descripcion', 'id')" />
    <x-campo nombre="cantidad" etiqueta="Cantidad" :valor="$inventario->cantidad" tipo="number" min="0" max="99999" />
</x-formulario>
@endsection
