@props(['titulo', 'ruta', 'registro'])
<h1 class="h3 mb-3">{{ $registro->exists ? 'Editar' : 'Agregar' }} {{ $titulo }}</h1>
<form class="panel formulario p-3 p-md-4" method="POST" enctype="multipart/form-data" action="{{ $registro->exists ? route($ruta.'.update', $registro) : route($ruta.'.store') }}">
    @csrf
    @if ($registro->exists) @method('PUT') @endif
    <div class="row g-3">{{ $slot }}</div>
    <div class="d-flex gap-2 mt-4">
        <button class="btn btn-primary">Guardar</button>
        <a class="btn btn-outline-secondary" href="{{ route($ruta.'.index') }}">Cancelar</a>
    </div>
</form>
