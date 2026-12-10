<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Registro de auditoría de los cambios de estado de un reporte.
 */
class ReporteHistorial extends Model
{
    protected $table = 'reporte_historial';

    protected $fillable = ['user_id', 'estado_anterior', 'estado_nuevo', 'comentario'];

    public function reporte(): BelongsTo
    {
        return $this->belongsTo(Reporte::class);
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function etiquetaEstadoNuevo(): string
    {
        return Reporte::ESTADOS[$this->estado_nuevo] ?? $this->estado_nuevo;
    }
}
