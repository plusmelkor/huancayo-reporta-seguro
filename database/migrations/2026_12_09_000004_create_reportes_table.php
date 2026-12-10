<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Reportes ciudadanos de delitos ocurridos en la vía pública.
 *
 * Decisiones éticas reflejadas en el modelo de datos:
 *  - No existen campos para el nombre ni la foto del presunto autor
 *    (presunción de inocencia y prevención de la difamación).
 *  - "anonimo" oculta el nombre del autor del reporte en todas las vistas públicas.
 *  - Todo reporte nace "pendiente" y solo se publica cuando un moderador lo verifica.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reportes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('categoria_id')->constrained('categorias')->restrictOnDelete();
            $table->foreignId('distrito_id')->constrained('distritos')->restrictOnDelete();

            $table->string('titulo', 120);
            $table->text('descripcion');
            $table->string('direccion_referencia', 160)->nullable();
            $table->decimal('latitud', 10, 7);
            $table->decimal('longitud', 10, 7);

            $table->date('fecha_hecho');
            $table->enum('franja_horaria', ['madrugada', 'manana', 'tarde', 'noche']);

            $table->boolean('anonimo')->default(true);
            $table->boolean('denuncio_pnp')->default(false);
            $table->string('foto_path')->nullable();

            $table->enum('estado', ['pendiente', 'verificado', 'rechazado', 'atendido'])
                ->default('pendiente');

            $table->timestamps();

            $table->index('estado');
            $table->index(['distrito_id', 'categoria_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reportes');
    }
};
