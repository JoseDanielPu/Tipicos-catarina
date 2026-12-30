@if ($envio && $envio->no_guia)
    @if ($envio->es_link)
        <a href="{{ $envio->no_guia }}" target="_blank" rel="noopener noreferrer" title="Abrir rastreo">
            {{ $envio->guia_corta }} <i class="bi bi-box-arrow-up-right small"></i>
        </a>
    @else
        {{ $envio->no_guia }}
    @endif
@elseif ($envio && $envio->venta->tipoPago->nombre === 'efectivo')
    <span class="text-muted">En persona</span>
@else
    —
@endif