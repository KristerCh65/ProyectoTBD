@extends('layouts.app')
@section('titulo', 'Iniciar sesión')
@section('contenido')
<div class="mx-auto" style="max-width: 24rem">
    <h1 class="h3 mb-3">Iniciar sesión</h1>
    <form class="panel p-4" method="POST" action="{{ route('login') }}">
        @csrf
        <div class="row g-3">
            <x-campo nombre="login" etiqueta="Correo o usuario" ancho="col-12" autocomplete="username" autofocus />
            <x-campo nombre="password" etiqueta="Contraseña" tipo="password" ancho="col-12" autocomplete="current-password" />
            <div class="col-12 form-check ms-2">
                <input class="form-check-input" type="checkbox" name="remember" value="1" id="remember">
                <label class="form-check-label" for="remember">Mantener la sesión abierta</label>
            </div>
            <div class="col-12"><button class="btn btn-primary w-100">Entrar</button></div>
        </div>
    </form>
</div>
@endsection
