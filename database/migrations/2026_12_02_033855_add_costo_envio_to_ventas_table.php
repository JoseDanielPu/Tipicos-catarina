<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('ventas', function (Blueprint $table) {
            $table->decimal('costo_envio', 8, 2)->default(0)->after('total');
        });
    }
    public function down(): void
    {
        Schema::table('ventas', fn (Blueprint $table) => $table->dropColumn('costo_envio'));
    }
};
