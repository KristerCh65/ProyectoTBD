@extends('layouts.app')
@section('titulo', 'Usuario')
@section('contenido')
<x-formulario titulo="usuario" ruta="usuarios" :registro="$usuario">
    <x-campo nombre="name" etiqueta="Nombre" :valor="$usuario->name" maxlength="100" />
    <x-campo nombre="last_name" etiqueta="Apellido" :valor="$usuario->last_name" maxlength="100" />
    <x-campo nombre="username" etiqueta="Usuario" :valor="$usuario->username" maxlength="15" autocomplete="off" />
    <x-campo nombre="email" etiqueta="Correo" :valor="$usuario->email" tipo="email" />
    <x-campo nombre="type_user" etiqueta="Tipo" :valor="$usuario->type_user" :opciones="\App\Models\User::TIPOS" ancho="col-12" ayuda="El registrador puede usar todo, menos Usuarios." />
    <x-campo nombre="password" etiqueta="Contraseña" tipo="password" :opcional="$usuario->exists" :ayuda="$usuario->exists ? 'Dejala vacía para no cambiarla.' : '8 caracteres o más.'" autocomplete="new-password" />
    <x-campo nombre="password_confirmation" etiqueta="Repetir contraseña" tipo="password" :opcional="$usuario->exists" autocomplete="new-password" />
</x-formulario>
@endsection
