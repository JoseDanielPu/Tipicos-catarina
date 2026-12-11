<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<style>
    @page { margin: 0.8cm; }
    body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }

    table.hoja { width: 100%; border-collapse: collapse; table-layout: fixed; }

    td.etq {
        width: 33.33%;
        height: 6.1cm;
        border: 1px dashed #777;
        padding: 8px 10px;
        vertical-align: top;
    }
    td.vacia { border: none; }

    .rotulo { font-size: 8px; color: #666; text-transform: uppercase; margin-top: 6px; }
    .valor  { font-size: 12px; font-weight: bold; }
    .cobrar {
        margin-top: 6px; padding-top: 4px;
        border-top: 1px solid #000;
        font-size: 16px; font-weight: bold;
    }
</style>
</head>
<body>

@foreach ($ventas->chunk(12) as $pagina)
    <table class="hoja" @if (!$loop->last) style="page-break-after: always;" @endif>
        @foreach ($pagina->chunk(3) as $fila)
            <tr>
                @foreach ($fila as $venta)
                    <td class="etq">
                        <div class="rotulo">Nombre</div>
                        <div class="valor">{{ $venta->cliente->nombre_cliente ?? '' }}</div>

                        <div class="rotulo">Departamento</div>
                        <div class="valor">{{ $venta->cliente->direccion->departamento ?? '' }}</div>

                        <div class="rotulo">Municipio</div>
                        <div class="valor">{{ $venta->cliente->direccion->municipio ?? '' }}</div>

                        <div class="rotulo">Dirección exacta</div>
                        <div class="valor" style="font-size: 11px;">{{ $venta->cliente->direccion->referencia ?? '' }}</div>

                        <div class="rotulo">Teléfono</div>
                        <div class="valor">{{ $venta->cliente->telefono }}</div>

                        <div class="rotulo">Nota</div>
                        <div style="font-size: 10px; max-height: 1.6cm; overflow: hidden;">
                            <div class="valor">{{ $venta->notas }}</div>
                        </div>

                        @if ($venta->tipoPago->nombre === 'contra_entrega')
                            <div class="cobrar">COBRAR: Q{{ number_format($venta->total, 2) }}</div>
                        @endif
                    </td>
                @endforeach

                @for ($i = $fila->count(); $i < 3; $i++)
                    <td class="etq vacia"></td>
                @endfor
            </tr>
        @endforeach
    </table>
@endforeach

</body>
</html>