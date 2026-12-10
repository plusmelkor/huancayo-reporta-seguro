<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Distrito;
use App\Models\Reporte;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Usuarios y reportes de DEMOSTRACIÓN para la sustentación.
 *
 * IMPORTANTE: los reportes son ficticios (no corresponden a hechos reales)
 * y llevan la marca "[DEMO]" en el título. No usar en producción.
 *
 * Usuarios de prueba (contraseña: Demo2026):
 *   admin@demo.test      -> Administrador
 *   moderador@demo.test  -> Moderador
 *   vecino@demo.test     -> Ciudadano
 */
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $this->usuario('Administrador Demo', 'admin@demo.test', User::ROL_ADMIN);
        $moderador = $this->usuario('Moderadora Demo', 'moderador@demo.test', User::ROL_MODERADOR);
        $vecino = $this->usuario('Vecino Demo', 'vecino@demo.test', User::ROL_CIUDADANO);

        $cat = Categoria::pluck('id', 'nombre');
        $dis = Distrito::pluck('id', 'nombre');

        // [categoría, distrito, lat, lng, franja, días atrás, estado]
        $ejemplos = [
            ['Arrebato', 'Huancayo', -12.0672, -75.2098, 'noche', 3, 'verificado'],
            ['Robo de celular', 'Huancayo', -12.0701, -75.2069, 'tarde', 5, 'verificado'],
            ['Robo de celular', 'El Tambo', -12.0548, -75.2155, 'noche', 8, 'verificado'],
            ['Hurto', 'Huancayo', -12.0659, -75.2121, 'manana', 10, 'atendido'],
            ['Asalto a mano armada', 'Chilca', -12.0842, -75.2027, 'madrugada', 12, 'verificado'],
            ['Acoso callejero', 'El Tambo', -12.0575, -75.2201, 'noche', 2, 'verificado'],
            ['Robo de autopartes', 'Chilca', -12.0815, -75.1990, 'madrugada', 6, 'verificado'],
            ['Robo en transporte público', 'Huancayo', -12.0640, -75.2080, 'manana', 1, 'pendiente'],
            ['Arrebato', 'El Tambo', -12.0532, -75.2172, 'tarde', 4, 'pendiente'],
        ];

        foreach ($ejemplos as $i => [$categoria, $distrito, $lat, $lng, $franja, $dias, $estado]) {
            $reporte = new Reporte([
                'categoria_id' => $cat[$categoria],
                'distrito_id' => $dis[$distrito],
                'titulo' => "[DEMO] {$categoria} en {$distrito}",
                'descripcion' => 'Reporte ficticio creado para la demostración del sistema. No corresponde a un hecho real.',
                'direccion_referencia' => 'Referencia de ejemplo',
                'latitud' => $lat,
                'longitud' => $lng,
                'fecha_hecho' => now()->subDays($dias)->toDateString(),
                'franja_horaria' => $franja,
                'anonimo' => $i % 2 === 0,
                'denuncio_pnp' => $i % 3 === 0,
            ]);
            $reporte->user_id = $vecino->id;
            $reporte->estado = Reporte::ESTADO_PENDIENTE;
            $reporte->save();

            $reporte->historial()->create([
                'user_id' => $vecino->id,
                'estado_nuevo' => Reporte::ESTADO_PENDIENTE,
                'comentario' => 'Reporte creado por el ciudadano.',
            ]);

            if ($estado !== Reporte::ESTADO_PENDIENTE) {
                $reporte->cambiarEstado($estado, $moderador, 'Revisado en la demostración.');
            }
        }
    }

    private function usuario(string $nombre, string $email, string $rol): User
    {
        $usuario = User::firstOrNew(['email' => $email]);
        $usuario->name = $nombre;
        $usuario->password = 'Demo2026'; // se cifra automáticamente (cast "hashed")
        $usuario->rol = $rol;
        $usuario->save();

        return $usuario;
    }
}
