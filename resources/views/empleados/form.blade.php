@extends('layouts.app')
@section('titulo', 'Empleado')
@section('contenido')
<x-formulario titulo="empleado" ruta="empleados" :registro="$empleado">
    <x-campo nombre="nombre" etiqueta="Nombre" :valor="$empleado->nombre" maxlength="100" />
    <x-campo nombre="apellido" etiqueta="Apellido" :valor="$empleado->apellido" maxlength="100" />
    <x-campo nombre="telefono" etiqueta="Teléfono" :valor="$empleado->telefono" tipo="tel" maxlength="20" />
    <x-campo nombre="email" etiqueta="Correo" :valor="$empleado->email" tipo="email" :opcional="true" />
    <x-campo nombre="calle" etiqueta="Calle y avenida" :valor="$empleado->calle" maxlength="100" />
    <x-campo nombre="colonia" etiqueta="Colonia" :valor="$empleado->colonia" maxlength="100" />
    <x-campo nombre="ciudad" etiqueta="Ciudad" :valor="$empleado->ciudad" maxlength="100" />
    <x-campo nombre="departamento" etiqueta="Departamento" :valor="$empleado->departamento" maxlength="100" />
    @if ($empleado->foto)<div class="col-12"><img src="{{ asset('subidas/'.$empleado->foto) }}" alt="Foto actual" class="rounded" style="max-height: 10rem"></div>@endif
    <x-campo nombre="foto" etiqueta="Foto" tipo="file" ancho="col-12" :opcional="true" ayuda="JPG, PNG o WebP de hasta 4 MB." accept="image/jpeg,image/png,image/webp" />
</x-formulario>
@endsection
