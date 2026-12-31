@extends('layouts.app')
@section('titulo', 'Cliente')
@section('contenido')
<x-formulario titulo="cliente" ruta="clientes" :registro="$cliente">
    <x-campo nombre="identidad" etiqueta="Identidad o RTN" :valor="$cliente->identidad" maxlength="20" />
    <x-campo nombre="telefono" etiqueta="Teléfono" :valor="$cliente->telefono" tipo="tel" maxlength="20" />
    <x-campo nombre="nombre" etiqueta="Nombre" :valor="$cliente->nombre" maxlength="100" />
    <x-campo nombre="apellido" etiqueta="Apellido" :valor="$cliente->apellido" :opcional="true" maxlength="100" />
    <x-campo nombre="email" etiqueta="Correo" :valor="$cliente->email" tipo="email" :opcional="true" />
    <x-campo nombre="descuento" etiqueta="Descuento (%)" :valor="$cliente->descuento ?? 0" tipo="number" min="0" max="100" />
    <x-campo nombre="calle" etiqueta="Calle y avenida" :valor="$cliente->calle" maxlength="100" />
    <x-campo nombre="colonia" etiqueta="Colonia" :valor="$cliente->colonia" maxlength="100" />
    <x-campo nombre="ciudad" etiqueta="Ciudad" :valor="$cliente->ciudad" maxlength="100" />
    <x-campo nombre="departamento" etiqueta="Departamento" :valor="$cliente->departamento" maxlength="100" />
</x-formulario>
@endsection
