<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\TipoPago;

class TipoPagoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (['efectivo', 'transferencia', 'previo_deposito', 'contra_entrega', 'encargo'] as $nombre) {
            TipoPago::firstOrCreate(['nombre' => $nombre]);
        }
    }
}