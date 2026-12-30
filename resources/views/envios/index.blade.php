@extends('layouts.app')

@section('titulo', 'Envíos')

@section('contenido')
    <h3 class="mb-4">Envíos</h3>

    <form method="GET" action="{{ route('envios.index') }}" class="row g-2 mb-3">
        <div class="col-md-5">
            <input type="text" name="buscar" class="form-control"
                placeholder="Buscar por nombre o No. Guía" value="{{ request('buscar') }}">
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

        <div class="col-md-2">
            <select name="estado" class="form-select">
                <option value="">Todos los estados</option>
                <option value="Pendiente" @selected(request('estado') === 'Pendiente')>Pendiente</option>
                <option value="Entregado" @selected(request('estado') === 'Entregado')>Entregado</option>
            </select>
        </div>

        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-primary">Buscar</button>
            <a href="{{ route('envios.index') }}" class="btn btn-outline-secondary">Limpiar</a>
        </div>
    </form>

        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead>
                    <tr>
                        <th style="width: 1%;">#</th>
                        <th>Nombre</th>
                        <th>Tipo de Pago</th>
                        <th>No. Guía</th>
                        <th>Total</th>
                        <th>Estado</th>
                        <th class="text-nowrap" style="width: 1%;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($envios as $envio)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $envio->venta->cliente->nombre_cliente }}</td>
                            <td>{{ ucfirst(str_replace('_', ' ', $envio->venta->tipoPago->nombre)) }}</td>
                            <td class="text-nowrap">
                                @include('partials.guia', ['envio' => $envio])

                                @if ($envio->no_guia)
                                    <a href="{{ route('envios.editar', $envio) }}"
                                    class="btn btn-link btn-sm p-1 ms-1 align-baseline"
                                    title="Editar guía" aria-label="Editar guía">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                @endif
                            </td>
                            <td>Q{{ number_format($envio->venta->total, 2) }}</td>
                            <td>
                                <span class="badge {{ $envio->estado === 'Entregado' ? 'bg-success' : 'bg-warning text-dark' }}">
                                    {{ $envio->estado }}
                                </span>
                            </td>
                            <td class="text-nowrap">
                                <div class="d-flex gap-1">
                                    <a href="{{ route('ventas.show', $envio->venta) }}" class="btn btn-sm btn-warning">Ver</a>

                                    @if ($envio->estado !== 'Entregado')
                                        <form action="{{ route('envios.entregado', $envio) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-sm btn-success">Entregado</button>
                                        </form>
                                    @endif

                                    <button type="button" class="btn btn-sm btn-danger"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalEliminar"
                                            data-form-action="{{ route('ventas.destroy', $envio->venta) }}">
                                        Borrar
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-muted">No hay envíos registrados todavía.</td></tr>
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
                <div class="modal-body">
                    ¿Desea eliminar este envío? También se eliminará la venta asociada.
                </div>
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
@endsection