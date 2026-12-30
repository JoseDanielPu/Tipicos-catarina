<?php

namespace App\Http\Controllers;

use App\Models\Envio;
use Illuminate\Http\Request;
use App\Models\TipoPago;

class EnvioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $envios = Envio::with(['venta.cliente', 'venta.tipoPago'])

            // Con guía, o en efectivo (sin guía)
            ->where(function ($q) {
                $q->whereNotNull('no_guia')
                ->orWhereHas('venta.tipoPago', fn ($t) => $t->where('nombre', 'efectivo'));
            })

            // Buscador: nombre del cliente o guía
            ->when($request->buscar, function ($query, $buscar) {
                $query->where(function ($q) use ($buscar) {
                    $q->where('no_guia', 'like', "%{$buscar}%")
                    ->orWhereHas('venta.cliente', fn ($c) => $c->where('nombre_cliente', 'like', "%{$buscar}%"));
                });
            })

            // Filtro por tipo de pago
            ->when($request->tipo_pago_id, function ($query, $id) {
                $query->whereHas('venta', fn ($v) => $v->where('tipo_pago_id', $id));
            })

            // Filtro por estado
            ->when($request->estado, fn ($query, $estado) => $query->where('estado', $estado))

            ->get();   // deja aquí tu orden actual (latest, orderBy...) si lo tenías

        $tiposPago = TipoPago::all();

        return view('envios.index', compact('envios', 'tiposPago'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Envio $envio)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Envio $envio)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Envio $envio)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Envio $envio)
    {
        //
    }

    public function completar(Envio $envio)
    {
        if ($envio->venta->saldo > 0) {
            return redirect()->route('ventas.index')
                ->with('error', 'Este encargo tiene saldo pendiente. Complete el pago antes de enviarlo.');
        }
        $envio->load(['venta.cliente.direccion', 'venta.tipoPago', 'venta.detalleVentas.producto']);

        return view('envios.completar', compact('envio'));
    }

    public function guardar(Request $request, Envio $envio)
    {
        if ($envio->venta->saldo > 0) {
            return redirect()->route('ventas.index')
                ->with('error', 'Este encargo tiene saldo pendiente. Complete el pago antes de enviarlo.');
        }

        $request->validate([
            'no_guia' => [
                'required', 'string', 'max:250',
                function ($atributo, $valor, $fallar) {
                    if (preg_match('#^[a-z][a-z0-9+.\-]*:#i', $valor) && !preg_match('#^https?://#i', $valor)) {
                        $fallar('El link debe empezar con http:// o https://');
                    }
                },
            ],
            'fecha' => 'required|date',
        ]);

        $envio->update([
            'no_guia' => trim($request->no_guia),
            'fecha'   => $request->fecha,
        ]);

        return redirect()->route('envios.index')->with('success', 'Datos de envío guardados correctamente.');
    }
    public function entregado(Envio $envio)
    {
        $envio->update(['estado' => 'Entregado']);

        return back()->with('success', 'Envío marcado como entregado.');
    }
    private function reglasGuia(): array
    {
        return [
            'no_guia' => [
                'required', 'string', 'max:250',
                function ($atributo, $valor, $fallar) {
                    if (preg_match('#^[a-z][a-z0-9+.\-]*:#i', $valor) && !preg_match('#^https?://#i', $valor)) {
                        $fallar('El link debe empezar con http:// o https://');
                    }
                },
            ],
        ];
    }

    public function editar(Envio $envio)
    {
        abort_unless($envio->no_guia, 404);   // solo se edita si ya tiene guía

        $envio->load('venta.cliente');

        return view('envios.editar', compact('envio'));
    }

    public function actualizarGuia(Request $request, Envio $envio)
    {
        $request->validate($this->reglasGuia());

        $envio->update(['no_guia' => trim($request->no_guia)]);

        return redirect()->route('envios.index')->with('success', 'Guía actualizada correctamente.');
    }
}
