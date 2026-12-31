@props(['ruta', 'registro', 'nombre'])
<td class="text-end text-nowrap">
    <a class="btn btn-sm btn-outline-secondary" href="{{ route($ruta.'.edit', $registro) }}" aria-label="Editar {{ $nombre }}">Editar</a>
    <form class="d-inline" method="POST" action="{{ route($ruta.'.destroy', $registro) }}" onsubmit="return confirm(this.dataset.pregunta)" data-pregunta="¿Borrar {{ $nombre }}?">
        @csrf @method('DELETE')
        <button class="btn btn-sm btn-outline-danger" aria-label="Borrar {{ $nombre }}">Borrar</button>
    </form>
</td>
