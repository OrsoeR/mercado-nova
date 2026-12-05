<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ventas', function (Blueprint $table) {
            $table->string('estado')
                ->default('pendiente')
                ->after('total');

            $table->timestamp('validada_at')
                ->nullable()
                ->after('estado');

            $table->foreignId('validada_por')
                ->nullable()
                ->after('validada_at')
                ->constrained('users')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('ventas', function (Blueprint $table) {
            $table->dropForeign(['validada_por']);
            $table->dropColumn([
                'estado',
                'validada_at',
                'validada_por',
            ]);
        });
    }
};