@extends('layouts.app')

@section('titulo', 'Ventas')


@section('contenido')
    <div id="alerta-etiquetas" class="alert alert-warning d-none d-flex justify-content-between align-items-center"
        role="alert" style="max-width: 520px;">
        <span id="alerta-etiquetas-texto"></span>
        <button type="button" class="btn-close" id="cerrar-alerta-etiquetas" aria-label="Cerrar"></button>
    </div>

    <form id="form-etiquetas" method="GET" action="{{ route('ventas.etiquetas') }}" target="_blank"
        class="d-flex gap-2 mb-3" style="max-width: 420px;">
        <input type="date" name="fecha" class="form-control" value="{{ now()->toDateString() }}">
        <button type="submit" class="btn btn-success text-nowrap">
            <i class="bi bi-printer"></i> Exportar etiquetas
        </button>
    </form>

    <form method="GET" action="{{ route('ventas.index') }}" class="row g-2 mb-3">
        <div class="col-md-6">
            <input type="text" name="buscar" class="form-control"
                   placeholder="Buscar por nombre o No. Guía" value="{{ request('buscar') }}">
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-primary">Buscar</button>
            <a href="{{ route('ventas.index') }}" class="btn btn-outline-secondary">Limpiar</a>
        </div>

        <div class="col-md-3">
            <select name="tipo_pago_id" class="form-select">
                <option value="">Filtrar por tipo de pago</option>
                @foreach ($tiposPago as $tipo)
                    <option value="{{ $tipo->id }}" @selected(request('tipo_pago_id') == $tipo->id)>
                        {{ ucfirst(str_replace('_', ' ', $tipo->nombre)) }}
                    </option>
                @endforeach
            </select>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead>
                <tr>
                    <th style="width: 1%;">#</th>
                    <th>Nombre</th>
                    <th>No. Guía</th>
                    <th>Total</th>
                    <th>Tipo de pago</th>
                    <th class="text-nowrap" style="width: 1%;">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($ventas as $venta)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $venta->cliente->nombre_cliente }}</td>
                        <td>{{ $venta->envio->no_guia ?? '—' }}</td>
                        <td>Q{{ number_format($venta->total, 2) }}</td>

                        <td>
                            {{ ucfirst(str_replace('_', ' ', $venta->tipoPago->nombre)) }}
                            @if ($venta->esEncargo() && $venta->saldo > 0)
                                <div>
                                    <span class="badge bg-danger">Falta Q{{ number_format($venta->saldo, 2) }}</span>
                                </div>
                            @endif
                        </td>

                        <td class="text-nowrap">
                            <div class="d-flex gap-1">

                                @if ($venta->esEncargo() && $venta->saldo > 0)
                                    <button type="button" class="btn btn-sm btn-success"
                                            data-bs-toggle="modal" data-bs-target="#modalAbono"
                                            data-action="{{ route('ventas.abonar', $venta) }}"
                                            data-pago-completo="{{ route('ventas.pagoCompleto', $venta) }}"
                                            data-saldo="{{ number_format($venta->saldo, 2, '.', '') }}"
                                            data-cliente="{{ $venta->cliente->nombre_cliente }}">
                                        Abonar
                                    </button>
                                @else
                                    <a href="{{ route('envios.completar', $venta->envio) }}"
                                    class="btn btn-sm btn-info">Completar</a>
                                @endif

                                <a href="{{ route('ventas.show', $venta) }}" class="btn btn-sm btn-warning">Ver</a>
                                <a href="{{ route('ventas.edit', $venta) }}" class="btn btn-sm btn-primary">Editar</a>

                                <button type="button" class="btn btn-sm btn-danger"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalEliminar"
                                        data-form-action="{{ route('ventas.destroy', $venta) }}">
                                    Borrar
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-muted">No se encontraron ventas.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="modal fade" id="modalEliminar" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Alerta</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">¿Desea eliminar esta venta?</div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">No</button>
                    <form id="formEliminar" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Sí</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('modalEliminar').addEventListener('show.bs.modal', function (event) {
            document.getElementById('formEliminar')
                .setAttribute('action', event.relatedTarget.getAttribute('data-form-action'));
        });
    </script>
    <div class="modal fade" id="modalAbono" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title">Abono de <span id="abono-cliente"></span></h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
            <p>Falta por pagar: <strong>Q<span id="abono-saldo"></span></strong></p>
            <form method="POST" id="form-abono">
            @csrf
            <label class="form-label">Monto del abono (Q)</label>
            <div class="input-group">
                <input type="number" name="monto" id="abono-monto" class="form-control"
                    min="0.01" step="0.01" required placeholder="Ej: 50.00">
                <button class="btn btn-primary">Registrar abono</button>
            </div>
            </form>
        </div>
        <div class="modal-footer">
            <form method="POST" id="form-completo">
            @csrf
            <button class="btn btn-success">Pago completado</button>
            </form>
        </div>
        </div>
    </div>
    </div>

    <script>
    document.getElementById('modalAbono').addEventListener('show.bs.modal', e => {
        const b = e.relatedTarget;
        document.getElementById('form-abono').action     = b.dataset.action;
        document.getElementById('form-completo').action  = b.dataset.pagoCompleto;
        document.getElementById('abono-saldo').textContent   = b.dataset.saldo;
        document.getElementById('abono-cliente').textContent = b.dataset.cliente;
        const m = document.getElementById('abono-monto');
        m.max = b.dataset.saldo; m.value = '';
    });
    </script>

    <script>
        const formEtiquetas   = document.getElementById('form-etiquetas');
        const alertaEtiquetas = document.getElementById('alerta-etiquetas');
        const textoAlerta     = document.getElementById('alerta-etiquetas-texto');
        const inputFecha      = formEtiquetas.querySelector('[name="fecha"]');

        function mostrarAlerta(mensaje) {
            textoAlerta.textContent = mensaje;
            alertaEtiquetas.classList.remove('d-none');
        }

        document.getElementById('cerrar-alerta-etiquetas')
            .addEventListener('click', () => alertaEtiquetas.classList.add('d-none'));

        inputFecha.addEventListener('change', () => alertaEtiquetas.classList.add('d-none'));

        formEtiquetas.addEventListener('submit', async (e) => {
            e.preventDefault();
            alertaEtiquetas.classList.add('d-none');

            const fecha = inputFecha.value;
            if (!fecha) {
                mostrarAlerta('Seleccione una fecha para exportar.');
                return;
            }

            try {
                const url = `{{ route('ventas.etiquetas.verificar') }}?fecha=${encodeURIComponent(fecha)}`;
                const resp = await fetch(url, { headers: { 'Accept': 'application/json' } });
                const datos = await resp.json();

                if (datos.total === 0) {
                    const [a, m, d] = fecha.split('-');
                    mostrarAlerta(`No hubo ventas el ${d}/${m}/${a}. Verifique la fecha seleccionada.`);
                    return;
                }
            } catch (error) {
                // Si la consulta falla, se deja pasar al PDF y el servidor valida igual
            }

            formEtiquetas.submit();
        });
    </script>
@endsection