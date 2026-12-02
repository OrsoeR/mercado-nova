<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('comprobantes_pago', function (Blueprint $table) {
            $table->id();

            $table->foreignId('venta_id')
                ->unique()
                ->constrained('ventas')
                ->cascadeOnDelete();

            $table->string('ruta');
            $table->string('nombre_original');
            $table->string('tipo_mime', 100);
            $table->unsignedBigInteger('tamano');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('comprobantes_pago');
    }
};
