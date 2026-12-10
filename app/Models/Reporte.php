<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Reporte ciudadano de un delito en la vía pública.
 *
 * Ciclo de vida: pendiente -> verificado | rechazado -> atendido.
 * Solo los reportes verificados o atendidos son visibles al público.
 */
class Reporte extends Model
{
    protected $table = 'reportes';

    public const ESTADO_PENDIENTE = 'pendiente';
    public const ESTADO_VERIFICADO = 'verificado';
    public const ESTADO_RECHAZADO = 'rechazado';
    public const ESTADO_ATENDIDO = 'atendido';

    public const ESTADOS = [
        self::ESTADO_PENDIENTE => 'Pendiente de revisión',
        self::ESTADO_VERIFICADO => 'Verificado',
        self::ESTADO_RECHAZADO => 'Rechazado',
        self::ESTADO_ATENDIDO => 'Atendido',
    ];

    /** Estados que se muestran en el mapa y en las estadísticas públicas. */
    public const ESTADOS_PUBLICOS = [self::ESTADO_VERIFICADO, self::ESTADO_ATENDIDO];

    public const FRANJAS = [
        'madrugada' => 'Madrugada (00:00 - 06:00)',
        'manana' => 'Mañana (06:00 - 12:00)',
        'tarde' => 'Tarde (12:00 - 18:00)',
        'noche' => 'Noche (18:00 - 24:00)',
    ];

    /** Clase de color de Bootstrap para cada estado. */
    public const COLORES_ESTADO = [
        self::ESTADO_PENDIENTE => 'warning',
        self::ESTADO_VERIFICADO => 'success',
        self::ESTADO_RECHAZADO => 'secondary',
        self::ESTADO_ATENDIDO => 'primary',
    ];

    /**
     * Decimales con que se publica la ubicación. 3 decimales equivalen a
     * unos 100 metros: suficiente para ubicar la zona de riesgo sin revelar
     * el punto exacto donde estaba la víctima.
     */
    public const DECIMALES_UBICACION_PUBLICA = 3;

    /**
     * Campos asignables. "estado" y "user_id" quedan fuera a propósito:
     * el estado solo lo cambia un moderador y el autor lo fija el sistema.
     */
    protected $fillable = [
        'categoria_id',
        'distrito_id',
        'titulo',
        'descripcion',
        'direccion_referencia',
        'latitud',
        'longitud',
        'fecha_hecho',
        'franja_horaria',
        'anonimo',
        'denuncio_pnp',
    ];

    protected function casts(): array
    {
        return [
            'fecha_hecho' => 'date',
            'anonimo' => 'boolean',
            'denuncio_pnp' => 'boolean',
            'latitud' => 'float',
            'longitud' => 'float',
        ];
    }

    // ---------------------------------------------------------------- Relaciones

    public function autor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class);
    }

    public function distrito(): BelongsTo
    {
        return $this->belongsTo(Distrito::class);
    }

    public function historial(): HasMany
    {
        return $this->hasMany(ReporteHistorial::class)->latest();
    }

    // ---------------------------------------------------------------- Scopes

    /** Reportes que el público puede ver. */
    public function scopePublicos(Builder $query): Builder
    {
        return $query->whereIn('estado', self::ESTADOS_PUBLICOS);
    }

    // ---------------------------------------------------------------- Ayudantes

    public function estaPendiente(): bool
    {
        return $this->estado === self::ESTADO_PENDIENTE;
    }

    public function etiquetaEstado(): string
    {
        return self::ESTADOS[$this->estado] ?? $this->estado;
    }

    public function colorEstado(): string
    {
        return self::COLORES_ESTADO[$this->estado] ?? 'secondary';
    }

    public function etiquetaFranja(): string
    {
        return self::FRANJAS[$this->franja_horaria] ?? $this->franja_horaria;
    }

    /** Nombre que se muestra como autor: respeta el anonimato. */
    public function nombreAutorPublico(): string
    {
        return $this->anonimo ? 'Vecino anónimo' : ($this->autor?->name ?? 'Vecino');
    }

    public function latitudPublica(): float
    {
        return round($this->latitud, self::DECIMALES_UBICACION_PUBLICA);
    }

    public function longitudPublica(): float
    {
        return round($this->longitud, self::DECIMALES_UBICACION_PUBLICA);
    }

    /**
     * Cambia el estado y deja constancia en el historial de auditoría.
     */
    public function cambiarEstado(string $nuevoEstado, ?User $usuario, ?string $comentario = null): void
    {
        $anterior = $this->estado;
        $this->estado = $nuevoEstado;
        $this->save();

        $this->historial()->create([
            'user_id' => $usuario?->id,
            'estado_anterior' => $anterior,
            'estado_nuevo' => $nuevoEstado,
            'comentario' => $comentario,
        ]);
    }
}
