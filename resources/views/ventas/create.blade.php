@extends('layouts.app')

@section('titulo', 'Nueva Venta')

@section('contenido')

<style>
    .venta { max-width: 1400px; margin: auto; }
    .caja {
        background: var(--bs-body-bg);
        border: 1px solid var(--bs-border-color);
        border-radius: 8px;
        padding: 20px;
        margin-bottom: 20px;
    }
    .form-label { font-size: 0.9rem; }
</style>

<div class="venta">

    <h3 class="mb-4">Registrar Nueva Venta</h3>
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('ventas.store') }}" method="POST">
        @csrf

        <!-- Datos de venta y envío -->
        <div class="caja">

            <h5>Datos de la Venta y Envío</h5>

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label">Nombre del cliente</label>
                    <input type="text" name="nombre_cliente" class="form-control"
                        placeholder="Ej: María López"
                        value="{{ old('nombre_cliente') }}" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Tipo de Pago</label>
                    <select name="tipo_pago_id" class="form-select" required>
                        <option value="" disabled selected>Seleccione el Tipo de Pago</option>
                        @foreach ($tiposPago as $tipo)
                            <option value="{{ $tipo->id }}"
                                    data-encargo="{{ $tipo->nombre === 'encargo' ? '1' : '0' }}"
                                    @selected(old('tipo_pago_id') == $tipo->id)>
                                {{ ucfirst(str_replace('_', ' ', $tipo->nombre)) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 d-none" id="bloque-anticipo">
                    <label class="form-label">Anticipo (Q)</label>
                    <input type="number" name="anticipo" id="anticipo" class="form-control"
                        min="0" step="0.01" placeholder="Ej: 100.00" value="{{ old('anticipo') }}">
                </div>
                <div class="col-md-6 d-none" id="bloque-falta">
                    <label class="form-label">Falta por pagar (Q)</label>
                    <input type="text" id="falta" class="form-control" readonly>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Departamento</label>
                    <input type="text" name="departamento" id="departamento" class="form-control"
                        list="lista-departamentos" autocomplete="off"
                        placeholder="Ej: Totonicapán"
                        value="{{ old('departamento') }}" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Municipio</label>
                    <input type="text" name="municipio" id="municipio" class="form-control"
                        list="lista-municipios" autocomplete="off"
                        placeholder="Ej: Momostenango"
                        value="{{ old('municipio') }}" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Dirección exacta</label>
                    <input type="text" name="referencia" class="form-control"
                        placeholder="Ej: Calle Principal, #123"
                        value="{{ old('referencia') }}" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Teléfono</label>
                    <input type="text" name="telefono" class="form-control"
                           placeholder="Ej: 1234-5678"
                           value="{{ old('telefono') }}" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Notas</label>
                    <textarea name="notas" class="form-control" rows="3"
                        placeholder="Ej: Entregar por la tarde, llamar antes de llegar">{{ old('notas') }}</textarea>
                </div>

            </div>
        </div>


        <!-- Productos -->
        <div class="caja">

            <h5>Productos</h5>

            <div id="lineas-productos"></div>

            <button type="button" id="btn-agregar-producto"
                    class="btn btn-success btn-sm">
                + Agregar Nuevo Producto
            </button>
            <div class="form-check mt-3">
                <input class="form-check-input" type="checkbox" name="con_envio" id="con_envio" value="1"
                    {{ old('con_envio') ? 'checked' : '' }}>
                <label class="form-check-label" for="con_envio">
                    + Envío (Q{{ number_format(config('tienda.costo_envio'), 2) }})
                </label>
            </div>

            <div class="text-end mt-3">
                <strong>Total: Q. <span id="total-venta">0.00</span></strong>
            </div>

        </div>


        <!-- Botones -->
        <div class="text-end">
            <a href="{{ route('ventas.index') }}" class="btn btn-danger">
                Cancelar
            </a>

            <button type="submit" class="btn btn-primary">
                Guardar
            </button>
        </div>

    </form>
</div>


<!-- Plantilla de producto -->
<template id="plantilla-linea">

    <div class="row g-2 align-items-end mb-3 linea-producto">

        <div class="col-md-3">
            <label class="form-label">Producto</label>
            <select name="productos[__i__][producto_id]" class="form-select" required>
                <option value="" disabled selected>Seleccione</option>

                @foreach ($productos as $producto)
                    <option value="{{ $producto->id }}">
                        {{ $producto->nombre_producto }}
                    </option>
                @endforeach

            </select>
        </div>

        <div class="col-md-2">
            <label class="form-label">Color</label>
            <input type="text" name="productos[__i__][color]" class="form-control"
                list="lista-colores" placeholder="Ej: Rojo" autocomplete="off" required>
        </div>

        <div class="col-md-2">
            <label class="form-label">Cantidad</label>
            <input type="number" name="productos[__i__][cantidad]"
                   class="form-control cantidad" min="1" value="1" required>
        </div>

        <div class="col-md-2">
            <label class="form-label">Precio por unidad</label>
            <input type="number" name="productos[__i__][precio]"
                class="form-control precio" min="0" step="0.01"
                placeholder="Ej: 150.00" required>
        </div>

        <div class="col-md-2">
            <label class="form-label">Especificación</label>
            <input type="text" name="productos[__i__][detalle_producto]"
                   placeholder="Ej: Talla M, Material: Algodón"
                   class="form-control">
        </div>

        <div class="col-md-1">
            <button type="button" class="btn btn-outline-danger btn-quitar-linea">
                ×
            </button>
        </div>

    </div>

</template>

<datalist id="lista-colores">
    @foreach ($colores as $color)
        <option value="{{ \Illuminate\Support\Str::ucfirst($color) }}">
    @endforeach
</datalist>

<datalist id="lista-departamentos">
    @foreach (array_keys(config('guatemala')) as $dep)
        <option value="{{ $dep }}">
    @endforeach
</datalist>

<datalist id="lista-municipios"></datalist>


<script>
let contador = 0;
const contenedor = document.getElementById('lineas-productos');
const plantilla = document.getElementById('plantilla-linea').innerHTML;

function agregarLinea() {
    contenedor.insertAdjacentHTML(
        'beforeend',
        plantilla.replaceAll('__i__', contador++)
    );
    calcularTotal();
}

const COSTO_ENVIO = {{ config('tienda.costo_envio') }};
const selectPago  = document.querySelector('[name="tipo_pago_id"]');
const chkEnvio    = document.getElementById('con_envio');
const inAnticipo  = document.getElementById('anticipo');

function esEncargo() {
    return selectPago.selectedOptions[0]?.dataset.encargo === '1';
}

function calcularTotal() {
    let total = 0;
    document.querySelectorAll('.linea-producto').forEach(l => {
        total += (parseFloat(l.querySelector('.cantidad').value) || 0) *
                 (parseFloat(l.querySelector('.precio').value) || 0);
    });
    if (chkEnvio.checked) total += COSTO_ENVIO;

    document.getElementById('total-venta').textContent = total.toFixed(2);
    const falta = total - (parseFloat(inAnticipo.value) || 0);
    document.getElementById('falta').value = falta.toFixed(2);
}

function actualizarEncargo() {
    const ver = esEncargo();
    document.getElementById('bloque-anticipo').classList.toggle('d-none', !ver);
    document.getElementById('bloque-falta').classList.toggle('d-none', !ver);
    inAnticipo.disabled = !ver;     // si está oculto, no se envía
    inAnticipo.required = ver;
    calcularTotal();
}

selectPago.addEventListener('change', actualizarEncargo);
chkEnvio.addEventListener('change', calcularTotal);
inAnticipo.addEventListener('input', calcularTotal);
actualizarEncargo();

document.getElementById('btn-agregar-producto')
    .addEventListener('click', agregarLinea);

contenedor.addEventListener('input', calcularTotal);

contenedor.addEventListener('click', e => {
    if (e.target.classList.contains('btn-quitar-linea')) {
        e.target.closest('.linea-producto').remove();
        calcularTotal();
    }
});

agregarLinea();

const guatemala = @json(config('guatemala'));
const inputDep  = document.getElementById('departamento');
const listaMuni = document.getElementById('lista-municipios');

const normalizar = t => t.normalize('NFD').replace(/[\u0300-\u036f]/g, '').trim().toLowerCase();

function cargarMunicipios() {
    const clave = Object.keys(guatemala).find(d => normalizar(d) === normalizar(inputDep.value));
    listaMuni.innerHTML = '';
    if (!clave) return;
    guatemala[clave].forEach(m => {
        const o = document.createElement('option');
        o.value = m;
        listaMuni.appendChild(o);
    });
}

inputDep.addEventListener('input', cargarMunicipios);
cargarMunicipios();
</script>

@endsection