@extends('layouts.app')
@section('titulo', 'Nueva orden')
@section('contenido')
<h1 class="h3 mb-3">Nueva orden</h1>
@if ($clientes->isEmpty() || $empleados->isEmpty() || $inventario->isEmpty())
    <p class="panel p-4">Para hacer una orden necesitás al menos un cliente, un empleado y un artículo con existencias en el inventario.</p>
@else
<form class="panel p-3 p-md-4" method="POST" action="{{ route('ordenes.store') }}" id="orden">
    @csrf
    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            @foreach (array_unique($errors->all()) as $error)<div>{{ $error }}</div>@endforeach
        </div>
    @endif
    <div class="row g-3 mb-4">
        <x-campo nombre="cliente_id" etiqueta="Cliente" ancho="col-md-5" :opciones="$clientes->mapWithKeys(fn ($c) => [$c->id => $c->nombreCompleto().($c->descuento ? ' ('.$c->descuento.' % de descuento)' : '')])" />
        <x-campo nombre="empleado_id" etiqueta="Atiende" ancho="col-md-4" :opciones="$empleados->mapWithKeys(fn ($e) => [$e->id => $e->nombreCompleto()])" />
        <x-campo nombre="fecha" etiqueta="Fecha" tipo="date" ancho="col-md-3" :valor="now()->toDateString()" />
    </div>

    <h2 class="h5">Artículos</h2>
    <div id="lineas"></div>
    <button type="button" class="btn btn-outline-secondary my-3" id="agregar">Agregar otro artículo</button>

    <p class="fs-5 text-end mb-1" aria-live="polite">Total: <strong id="total">L 0.00</strong></p>
    <p class="text-secondary text-end" id="detalle-total"></p>
    <div class="d-flex gap-2 justify-content-end">
        <a class="btn btn-outline-secondary" href="{{ route('ordenes.index') }}">Cancelar</a>
        <button class="btn btn-primary">Guardar orden</button>
    </div>
</form>

<template id="linea">
    <fieldset class="linea row g-3 align-items-end py-3 mx-0">
        <div class="col-md-5">
            <label class="form-label">Artículo</label>
            <select class="form-select" data-campo="inventario_id" required>
                <option value="">Elegí un artículo</option>
                @foreach ($inventario as $i)
                    <option value="{{ $i->id }}" data-precio="{{ $i->articulo->precio }}" data-quedan="{{ $i->cantidad }}">{{ trim($i->articulo->nombre.' '.$i->articulo->talla) }}, {{ $i->material->descripcion }} · L {{ number_format($i->articulo->precio, 2) }} · quedan {{ $i->cantidad }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-4 col-md-2">
            <label class="form-label">Cantidad</label>
            <input class="form-control" type="number" min="1" value="1" data-campo="cantidad" required>
        </div>
        <div class="col-8 col-md-4">
            @if ($servicios->isNotEmpty())
                <span class="form-label d-block">Servicios por unidad</span>
                @foreach ($servicios as $s)
                    <label class="form-check mb-0">
                        <input class="form-check-input" type="checkbox" value="{{ $s->id }}" data-campo="servicios" data-precio="{{ $s->precio }}">
                        <span class="form-check-label">{{ $s->tipo }} (L {{ number_format($s->precio, 2) }})</span>
                    </label>
                @endforeach
            @endif
        </div>
        <div class="col-md-1 text-md-end"><button type="button" class="btn btn-sm btn-outline-danger" data-quitar>Quitar</button></div>
    </fieldset>
</template>
@endif
@endsection

@push('scripts')
<script>
(() => {
    const lineas = document.getElementById('lineas');
    if (!lineas) return;
    const plantilla = document.getElementById('linea');
    const descuentos = @json($clientes->pluck('descuento', 'id'));
    const anteriores = @json(array_values((array) old('lineas', [])));
    const cliente = document.getElementById('cliente_id');
    const lempiras = (centavos) => 'L ' + (centavos / 100).toLocaleString('en-US', { minimumFractionDigits: 2 });
    const centavos = (monto) => Math.round(Number(monto || 0) * 100);
    let numero = 0;

    function agregar(datos = {}) {
        const linea = plantilla.content.firstElementChild.cloneNode(true);
        const n = numero++;
        for (const campo of linea.querySelectorAll('[data-campo]')) {
            const nombre = campo.dataset.campo;
            campo.name = `lineas[${n}][${nombre}]` + (nombre === 'servicios' ? '[]' : '');
            if (nombre === 'servicios') campo.checked = (datos.servicios ?? []).map(String).includes(campo.value);
            else {
                campo.id = `linea-${n}-${nombre}`;
                campo.previousElementSibling.htmlFor = campo.id;
                if (datos[nombre]) campo.value = datos[nombre];
            }
        }
        lineas.append(linea);
        calcular();
        return linea;
    }

    // Solo es una vista previa: el servidor vuelve a calcular el total
    function calcular() {
        let subtotal = 0;
        for (const linea of lineas.children) {
            const opcion = linea.querySelector('select').selectedOptions[0];
            const cantidad = linea.querySelector('[type=number]');
            cantidad.max = opcion?.dataset.quedan ?? 9999;
            if (!opcion?.value) continue;
            const servicios = [...linea.querySelectorAll(':checked[data-campo=servicios]')].reduce((s, c) => s + centavos(c.dataset.precio), 0);
            subtotal += (centavos(opcion.dataset.precio) + servicios) * (parseInt(cantidad.value) || 0);
        }
        lineas.querySelectorAll('[data-quitar]').forEach((b) => (b.hidden = lineas.children.length === 1));
        const descuento = descuentos[cliente.value] ?? 0;
        const rebaja = Math.round(subtotal * descuento / 100);
        document.getElementById('total').textContent = lempiras(subtotal - rebaja);
        document.getElementById('detalle-total').textContent = rebaja ? `Subtotal ${lempiras(subtotal)}, menos ${descuento} % de descuento` : '';
    }

    document.getElementById('agregar').addEventListener('click', () => agregar().querySelector('select').focus());
    lineas.addEventListener('click', (e) => {
        if (!e.target.matches('[data-quitar]')) return;
        e.target.closest('.linea').remove();
        calcular();
    });
    document.getElementById('orden').addEventListener('input', calcular);
    (anteriores.length ? anteriores : [{}]).forEach(agregar);
})();
</script>
@endpush
