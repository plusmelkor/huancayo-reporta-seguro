<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Agrega el rol a la tabla de usuarios creada por Laravel.
 *
 * Roles del sistema:
 *  - ciudadano: registra y consulta sus propios reportes (rol por defecto).
 *  - moderador: verifica, rechaza o marca como atendidos los reportes.
 *  - admin: además gestiona categorías, distritos y usuarios.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('rol', ['ciudadano', 'moderador', 'admin'])
                ->default('ciudadano')
                ->after('email');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('rol');
        });
    }
};
