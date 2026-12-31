@props(['titulo', 'nuevo', 'ruta', 'registros', 'columnas', 'acciones' => true])
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
    <h1 class="h3 mb-0">{{ $titulo }}</h1>
    <a class="btn btn-primary" href="{{ route($ruta.'.create') }}">{{ $nuevo }}</a>
</div>
<form class="d-flex gap-2 mb-3" style="max-width: 28rem" role="search">
    <input class="form-control" type="search" name="busca" value="{{ request('busca') }}" placeholder="Buscar" aria-label="Buscar en {{ $titulo }}">
    <button class="btn btn-outline-secondary">Buscar</button>
</form>
<div class="panel">
    @if ($registros->isEmpty())
        <p class="p-4 mb-0">{{ request('busca') ? 'No hay resultados para esa búsqueda.' : 'Todavía no hay registros.' }}</p>
    @else
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        @foreach ($columnas as $columna)
                            <th scope="col" @class(['numero' => str_ends_with($columna, '#')])>{{ rtrim($columna, '#') }}</th>
                        @endforeach
                        <th scope="col"><span class="visually-hidden">Acciones</span></th>
                    </tr>
                </thead>
                <tbody>{{ $slot }}</tbody>
            </table>
        </div>
    @endif
</div>
<div class="mt-3">{{ $registros->links() }}</div>
