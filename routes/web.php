<?php

use App\Http\Controllers\TipicosController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\VentaController;
use App\Http\Controllers\EnvioController;
use App\Http\Controllers\InicioController;
use App\Http\Controllers\ReporteController;

Route::resource('productos', ProductoController::class)->only(['index', 'store', 'destroy']);
Route::get('ventas/etiquetas/verificar', [VentaController::class, 'etiquetasVerificar'])->name('ventas.etiquetas.verificar');
Route::get('ventas/etiquetas', [VentaController::class, 'etiquetas'])->name('ventas.etiquetas');
Route::get('ventas/etiquetas', [VentaController::class, 'etiquetas'])->name('ventas.etiquetas');
Route::resource('ventas', VentaController::class);
Route::get('envios/{envio}/completar', [EnvioController::class, 'completar'])->name('envios.completar');
Route::put('envios/{envio}/completar', [EnvioController::class, 'guardar'])->name('envios.guardar');
Route::get('envios', [EnvioController::class, 'index'])->name('envios.index');
Route::patch('envios/{envio}/entregado', [EnvioController::class, 'entregado'])->name('envios.entregado');
Route::get('/', [InicioController::class, 'index'])->name('inicio');
Route::get('reportes', [ReporteController::class, 'index'])->name('reportes.index');
Route::get('reportes/pdf', [ReporteController::class, 'pdf'])->name('reportes.pdf');
Route::post('ventas/{venta}/abonos', [VentaController::class, 'abonar'])->name('ventas.abonar');
Route::post('ventas/{venta}/pago-completo', [VentaController::class, 'pagoCompleto'])->name('ventas.pagoCompleto');
Route::get('envios/{envio}/editar', [EnvioController::class, 'editar'])->name('envios.editar');
Route::put('envios/{envio}/guia', [EnvioController::class, 'actualizarGuia'])->name('envios.actualizarGuia');