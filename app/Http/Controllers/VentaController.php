<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Direccion;
use App\Models\Venta;
use App\Models\DetalleVenta;
use App\Models\Envio;
use App\Models\TipoPago;
use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Barryvdh\DomPDF\Facade\Pdf;

class VentaController extends Controller
{
    /**
     * Display a listing of the resource.
     * reglas 
     */
    public function index(Request $request)
    {
        $ventas = Venta::with(['cliente', 'tipoPago', 'envio', 'abonos'])
            ->whereHas('envio', fn ($e) => $e->whereNull('no_guia'))
            ->whereHas('tipoPago', fn ($t) => $t->where('nombre', '!=', 'efectivo')) 
            ->when($request->buscar, function ($query, $buscar) {
                $query->where(function ($q) use ($buscar) {
                    $q->whereHas('cliente', fn ($c) => $c->where('nombre_cliente', 'like', "%{$buscar}%"))
                    ->orWhereHas('envio', fn ($e) => $e->where('no_guia', 'like', "%{$buscar}%"));
                });
            })
            ->when($request->tipo_pago_id, fn ($query, $id) => $query->where('tipo_pago_id', $id))
            ->latest()
            ->get();

        $tiposPago = TipoPago::orderBy('nombre')->get();

        return view('ventas.index', compact('ventas', 'tiposPago'));
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $productos = Producto::orderBy('nombre_producto')->get();
        $tiposPago = TipoPago::orderBy('nombre')->get();
        $colores = $this->coloresDisponibles();
        return view('ventas.create', compact('productos', 'tiposPago', 'colores'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate($this->reglas());

        // Totales
        $subtotal   = collect($request->productos)->sum(fn ($l) => $l['cantidad'] * $l['precio']);
        $costoEnvio = $request->boolean('con_envio') ? config('tienda.costo_envio') : 0;
        $total      = $subtotal + $costoEnvio;

        // Encargo y anticipo
        $esEncargo = TipoPago::findOrFail($request->tipo_pago_id)->nombre === 'encargo';
        $anticipo  = $esEncargo ? (float) $request->anticipo : 0;

        if ($esEncargo && !is_numeric($request->anticipo)) {
            throw ValidationException::withMessages(['anticipo' => 'Escriba el anticipo (puede ser 0).']);
        }
        if ($anticipo > $total) {
            throw ValidationException::withMessages(['anticipo' => 'El anticipo no puede ser mayor al total.']);
        }

        DB::transaction(function () use ($request, $total, $costoEnvio, $anticipo) {
            $cliente = Cliente::create([
                'nombre_cliente' => $request->nombre_cliente,
                'telefono'       => $request->telefono,
            ]);

            Direccion::create([
                'cliente_id'   => $cliente->id,
                'referencia'   => $request->referencia,
                'departamento' => $request->departamento,
                'municipio'    => $request->municipio,
            ]);

            $venta = Venta::create([
                'cliente_id'    => $cliente->id,
                'tipo_pago_id'  => $request->tipo_pago_id,
                'fecha'         => now(),
                'notas'         => $request->notas,
                'costo_envio'   => $costoEnvio,
                'total'         => $total,
            ]);

            foreach ($request->productos as $linea) {
                DetalleVenta::create([
                    'venta_id'         => $venta->id,
                    'producto_id'      => $linea['producto_id'],
                    'cantidad'         => $linea['cantidad'],
                    'color'            => $linea['color'] ?? null,
                    'precio'           => $linea['precio'],
                    'subtotal'         => $linea['cantidad'] * $linea['precio'],
                    'detalle_producto' => $linea['detalle_producto'] ?? null,
                ]);
            }

            Envio::create([
                'venta_id' => $venta->id,
                'estado'   => 'Pendiente',
            ]);

            if ($anticipo > 0) {
                $venta->abonos()->create(['monto' => $anticipo, 'fecha' => now()]);
            }
        });

        return redirect()->route('ventas.index')->with('success', 'Venta registrada correctamente.');
    }
    /**
     * Display the specified resource.
     */
    public function show(Venta $venta)
    {
        $venta->load(['cliente.direccion', 'tipoPago', 'detalleVentas.producto', 'envio']);

        return view('ventas.show', compact('venta'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Venta $venta)
    {
        $venta->load(['cliente.direccion', 'detalleVentas']);

        $lineas = $venta->detalleVentas->map(fn($d) => [
            'producto_id'      => $d->producto_id,
            'color'            => $d->color,
            'cantidad'         => $d->cantidad,
            'precio'           => $d->precio,
            'detalle_producto' => $d->detalle_producto,
        ])->values();

        return view('ventas.edit', [
            'venta'            => $venta,
            'tiposPago'        => TipoPago::all(),
            'productos'        => Producto::all(),
            'lineas'           => $lineas,
            'coloresDisponibles' => $this->coloresDisponibles(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Venta $venta)
    {
        $request->validate(array_merge($this->reglas(), ['fecha' => 'required|date']));

        DB::transaction(function () use ($request, $venta) {
            $venta->cliente->update([
                'nombre_cliente' => $request->nombre_cliente,
                'telefono' => $request->telefono,
            ]);

            $venta->cliente->direccion()->updateOrCreate([], [
                'referencia' => $request->referencia,
                'departamento' => $request->departamento,
                'municipio' => $request->municipio,
            ]);

            
            $venta->detalleVentas()->delete();

            $total = 0;

            foreach ($request->productos as $linea) {
                $subtotal = $linea['cantidad'] * $linea['precio'];
                $total += $subtotal;

                DetalleVenta::create([
                    'venta_id' => $venta->id,
                    'producto_id' => $linea['producto_id'],
                    'cantidad' => $linea['cantidad'],
                    'color' => mb_strtolower(trim($linea['color'])),
                    'precio' => $linea['precio'],
                    'subtotal' => $subtotal,
                    'detalle_producto' => $linea['detalle_producto'] ?? null,
                ]);
            }

            $venta->update([
                'tipo_pago_id' => $request->tipo_pago_id,
                'fecha' => $request->fecha,
                'notas' => $request->notas,
                'total' => $total,
            ]);
        });

        return redirect()->route('ventas.index')->with('success', 'Venta actualizada correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Venta $venta)
    {
        DB::transaction(function () use ($venta) {
            $cliente = $venta->cliente;

            $venta->detalleVentas()->delete();
            $venta->envio()->delete();
            $venta->delete();

            if ($cliente && !$cliente->ventas()->exists()) {
                $cliente->direccion()->delete();
                $cliente->delete();
            }
        });

        return redirect()->back()->with('success', 'Venta eliminada correctamente.');
    }

    private function reglas(): array
    {
        return [
            'nombre_cliente' => 'required|string|max:150',
            'telefono' => 'required|string|max:20',
            'departamento' => 'required|string|max:100',
            'municipio' => 'required|string|max:100',
            'referencia' => 'required|string|max:255',
            'tipo_pago_id' => 'required|exists:tipo_pagos,id',
            'notas' => 'nullable|string|max:255',
            'productos' => 'required|array|min:1',
            'productos.*.producto_id' => 'required|exists:productos,id',
            'productos.*.cantidad' => 'required|integer|min:1',
            'productos.*.color' => 'required|string|max:50',
            'productos.*.precio' => 'required|numeric|min:0',
            'productos.*.detalle_producto' => 'nullable|string|max:255',
            'con_envio' => 'nullable|boolean',
            'anticipo'  => 'nullable|numeric|min:0',
        ];
    }
    private function coloresDisponibles(): array
    {
        $usados = DetalleVenta::whereNotNull('color')
            ->distinct()
            ->pluck('color')
            ->map(fn ($c) => mb_strtolower(trim($c)));

        return collect(array_keys(config('colores')))
            ->merge($usados)
            ->unique()
            ->sort()
            ->values()
            ->all();
    }

    public function abonar(Request $request, Venta $venta)
    {
        abort_unless($venta->esEncargo(), 404);
        $request->validate(['monto' => 'required|numeric|min:0.01']);

        if ($request->monto > $venta->saldo) {
            return back()->with('error', 'El abono no puede ser mayor a lo que falta: Q' . number_format($venta->saldo, 2));
        }

        $venta->abonos()->create(['monto' => $request->monto, 'fecha' => now()]);
        $venta->load('abonos');

        return back()->with('success', $venta->saldo > 0
            ? 'Abono registrado. Falta Q' . number_format($venta->saldo, 2)
            : 'Abono registrado. El pago quedó completo.');
    }

    public function pagoCompleto(Venta $venta)
    {
        abort_unless($venta->esEncargo(), 404);

        if ($venta->saldo > 0) {
            $venta->abonos()->create(['monto' => $venta->saldo, 'fecha' => now()]);
        }

        return back()->with('success', 'Pago completado. Ya puede registrar el número de guía.');
    }
    public function etiquetas(Request $request)
    {
        $request->validate(['fecha' => 'nullable|date']);
        $fecha = $request->input('fecha', now()->toDateString());

        $ventas = Venta::with(['cliente.direccion', 'tipoPago', 'detalleVentas.producto'])
            ->whereDate('fecha', $fecha)
            ->orderBy('id')
            ->get();

        if ($ventas->isEmpty()) {
            return back()->with('error', 'No hay ventas registradas el ' . \Carbon\Carbon::parse($fecha)->format('d/m/Y') . '.');
        }

        return Pdf::loadView('ventas.etiquetas', compact('ventas', 'fecha'))
            ->setPaper('letter')
            ->stream("etiquetas-{$fecha}.pdf");
    }
    public function etiquetasVerificar(Request $request)
    {
        $datos = $request->validate(['fecha' => 'required|date']);

        return response()->json([
            'total' => Venta::whereDate('fecha', $datos['fecha'])->count(),
        ]);
    }
}

