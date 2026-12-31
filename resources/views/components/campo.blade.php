@props(['nombre', 'etiqueta', 'valor' => '', 'tipo' => 'text', 'ancho' => 'col-md-6', 'opcional' => false, 'opciones' => null, 'ayuda' => null])
<div class="{{ $ancho }}">
    <label class="form-label" for="{{ $nombre }}">{{ $etiqueta }} @if ($opcional)<span class="text-secondary">(opcional)</span>@endif</label>
    @if ($opciones !== null)
        <select id="{{ $nombre }}" name="{{ $nombre }}" @class(['form-select', 'is-invalid' => $errors->has($nombre)]) @required(! $opcional)>
            <option value="">Elegí una opción</option>
            @foreach ($opciones as $clave => $texto)
                <option value="{{ $clave }}" @selected((string) old($nombre, $valor) === (string) $clave)>{{ $texto }}</option>
            @endforeach
        </select>
    @else
        <input id="{{ $nombre }}" name="{{ $nombre }}" type="{{ $tipo }}" @class(['form-control', 'is-invalid' => $errors->has($nombre)])
            @if (! in_array($tipo, ['password', 'file'])) value="{{ old($nombre, $valor) }}" @endif @required(! $opcional) {{ $attributes }}>
    @endif
    @if ($ayuda)<div class="form-text">{{ $ayuda }}</div>@endif
    @error($nombre)<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
</div>
