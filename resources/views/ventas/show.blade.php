@extends('layouts.app')

@section('titulo', 'Datos de la Venta')

@section('contenido')
    <h3 class="mb-4">Datos de la Venta</h3>

    <div class="card mb-3">
        <div class="card-body">
            <h5>Datos de la Venta y Envío</h5>
            <div class="row g-2">
                <div class="col-md-6 text-break"><strong>Cliente:</strong> {{ $venta->cliente->nombre_cliente }}</div>
                <div class="col-md-6"><strong>Teléfono:</strong> {{ $venta->cliente->telefono }}</div>
                <div class="col-md-6 text-break"><strong>Departamento:</strong> {{ $venta->cliente->direccion->departamento ?? '—' }}</div>
                <div class="col-md-6 text-break"><strong>Municipio:</strong> {{ $venta->cliente->direccion->municipio ?? '—' }}</div>
                <div class="col-md-6 text-break">
                    <strong>Dirección exacta:</strong> {{ $venta->cliente->direccion->referencia ?? '—' }}
                </div>
                <div class="col-md-6"><strong>Tipo de pago:</strong> {{ ucfirst(str_replace('_', ' ', $venta->tipoPago->nombre)) }}</div>
                <div class="col-md-6"><strong>Fecha:</strong> {{ \Carbon\Carbon::parse($venta->fecha)->format('d/m/Y H:i') }}</div>
                <div class="col-md-6">
                    <strong>No. Guía:</strong>
                    @if ($venta->envio && $venta->envio->no_guia)
                        @include('partials.guia', ['envio' => $venta->envio])
                    @elseif ($venta->tipoPago->nombre === 'efectivo')
                        No aplica (entrega en persona)
                    @else
                        Pendiente
                    @endif
                </div>
                <div class="col-md-6"><strong>Estado del envío:</strong> {{ $venta->envio->estado ?? '—' }}</div>
                <div class="col-md-6 text-break"><strong>Notas:</strong> {{ $venta->notas ?: '—' }}</div>
            </div>
        </div>
    </div>

        <div class="card mb-3">
            <div class="card-body">
                <h5>Productos</h5>

                @foreach ($venta->detalleVentas as $linea)
                    <div class="row g-2 {{ $loop->last ? '' : 'pb-3 mb-3 border-bottom' }}">
                        <div class="col-md-12">
                            <strong>Producto {{ $loop->iteration }}:</strong> {{ $linea->producto->nombre_producto }}
                        </div>
                        <div class="col-md-6"><strong>Color:</strong> {{ $linea->color ?: '—' }}</div>
                        <div class="col-md-6"><strong>Cantidad:</strong> {{ $linea->cantidad }}</div>
                        <div class="col-md-6"><strong>Precio por unidad:</strong> Q{{ number_format($linea->precio, 2) }}</div>
                        <div class="col-md-6"><strong>Subtotal:</strong> Q{{ number_format($linea->subtotal, 2) }}</div>
                        <div class="col-md-6 text-break"><strong>Especificación:</strong> {{ $linea->detalle_producto ?: '—' }}</div>
                    </div>
                @endforeach

                <hr>

                <div class="text-end">
                    @if ($venta->costo_envio > 0)
                        <div>Envío: Q{{ number_format($venta->costo_envio, 2) }}</div>
                    @endif
                    <strong>Total: Q{{ number_format($venta->total, 2) }}</strong>
                </div>

                @if ($venta->esEncargo())
                    <hr>
                    <p class="mb-1">
                        Abonado: Q{{ number_format($venta->abonos->sum('monto'), 2) }}
                        · Falta: Q{{ number_format($venta->saldo, 2) }}
                    </p>
                    <ul class="mb-0">
                        @foreach ($venta->abonos as $a)
                            <li>{{ $a->fecha->format('d/m/Y') }}: Q{{ number_format($a->monto, 2) }}</li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
    </div>    

    <a href="{{ url()->previous(route('ventas.index')) }}" class="btn btn-secondary mb-4">Regresar</a>
@endsection