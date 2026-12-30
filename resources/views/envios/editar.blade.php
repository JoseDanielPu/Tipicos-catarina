@extends('layouts.app')

@section('titulo', 'Editar guía')

@section('contenido')
    <h3 class="mb-4">Editar guía de envío</h3>

    <div class="card mb-3">
        <div class="card-body">
            <div class="text-break"><strong>Cliente:</strong> {{ $envio->venta->cliente->nombre_cliente }}</div>
            <div class="text-break"><strong>Guía actual:</strong> {{ $envio->guia_corta }}</div>
        </div>
    </div>

    <form method="POST" action="{{ route('envios.actualizarGuia', $envio) }}">
        @csrf
        @method('PUT')

        <div class="card mb-3">
            <div class="card-body">
                <label class="form-label">Número de Guía o link de rastreo</label>
                <input type="text" name="no_guia" id="no_guia"
                       class="form-control @error('no_guia') is-invalid @enderror"
                       value="{{ old('no_guia', $envio->no_guia) }}" required>
                @error('no_guia')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <div class="form-text" id="guia-detectada"></div>
            </div>
        </div>

        <div class="text-end pb-4">
            <a href="{{ route('envios.index') }}" class="btn btn-danger">Cancelar</a>
            <button type="submit" class="btn btn-primary">Guardar</button>
        </div>
    </form>

    <script>
        const inputGuia = document.getElementById('no_guia');
        const aviso     = document.getElementById('guia-detectada');

        function extraerGuia(texto) {
            texto = texto.trim();
            try {
                const url = new URL(texto);
                const valores = [...url.searchParams.values()];
                if (valores.length) return valores[valores.length - 1].trim();
                return url.pathname.split('/').filter(Boolean).pop() || texto;
            } catch (e) {
                return texto;
            }
        }

        function actualizarAviso() {
            const texto = inputGuia.value.trim();
            const guia  = extraerGuia(texto);
            aviso.textContent = (texto && guia !== texto) ? `Se mostrará la guía: ${guia}` : '';
        }

        inputGuia.addEventListener('input', actualizarAviso);
        actualizarAviso();
    </script>
@endsection