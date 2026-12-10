<?php

namespace App\Policies;

use App\Models\Reporte;
use App\Models\User;

/**
 * Reglas de autorización sobre los reportes.
 * Laravel la descubre automáticamente por convención de nombres (Reporte -> ReportePolicy).
 */
class ReportePolicy
{
    /** Ver el detalle completo (incluye datos privados): el autor o la moderación. */
    public function view(User $usuario, Reporte $reporte): bool
    {
        return $usuario->id === $reporte->user_id || $usuario->esModerador();
    }

    /** Editar: solo el autor y solo mientras el reporte siga pendiente. */
    public function update(User $usuario, Reporte $reporte): bool
    {
        return $usuario->id === $reporte->user_id && $reporte->estaPendiente();
    }

    /** Eliminar: el autor mientras esté pendiente, o un administrador. */
    public function delete(User $usuario, Reporte $reporte): bool
    {
        return ($usuario->id === $reporte->user_id && $reporte->estaPendiente())
            || $usuario->esAdmin();
    }

    /** Cambiar el estado del reporte. */
    public function moderar(User $usuario, Reporte $reporte): bool
    {
        return $usuario->esModerador();
    }
}
