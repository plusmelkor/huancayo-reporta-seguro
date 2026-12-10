<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * Usuario del sistema.
 *
 * Seguridad: "rol" NO está en $fillable para impedir que un usuario se
 * asigne a sí mismo el rol de moderador o administrador al registrarse
 * (asignación masiva). Solo un administrador puede cambiarlo.
 */
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROL_CIUDADANO = 'ciudadano';
    public const ROL_MODERADOR = 'moderador';
    public const ROL_ADMIN = 'admin';

    /** Etiquetas legibles de cada rol. */
    public const ROLES = [
        self::ROL_CIUDADANO => 'Ciudadano',
        self::ROL_MODERADOR => 'Moderador',
        self::ROL_ADMIN => 'Administrador',
    ];

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed', // la contraseña se guarda cifrada con bcrypt
        ];
    }

    public function reportes(): HasMany
    {
        return $this->hasMany(Reporte::class);
    }

    public function esAdmin(): bool
    {
        return $this->rol === self::ROL_ADMIN;
    }

    /** El administrador también puede moderar. */
    public function esModerador(): bool
    {
        return in_array($this->rol, [self::ROL_MODERADOR, self::ROL_ADMIN], true);
    }
}
