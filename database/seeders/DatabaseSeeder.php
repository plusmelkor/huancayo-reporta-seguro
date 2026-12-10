<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Distrito;
use Illuminate\Database\Seeder;

/**
 * Datos base del sistema: categorías de delito y distritos.
 * En entorno local también carga usuarios y reportes de demostración.
 *
 * Ejecutar: php artisan migrate:fresh --seed
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $categorias = [
            ['nombre' => 'Arrebato', 'descripcion' => 'Sustracción rápida de un objeto (cartera, celular) al paso.', 'color' => '#dc3545'],
            ['nombre' => 'Robo de celular', 'descripcion' => 'Robo del teléfono con amenaza o violencia.', 'color' => '#fd7e14'],
            ['nombre' => 'Asalto a mano armada', 'descripcion' => 'Robo con uso o amenaza de arma.', 'color' => '#6f42c1'],
            ['nombre' => 'Hurto', 'descripcion' => 'Sustracción sin violencia ni amenaza (p. ej., carterismo).', 'color' => '#0d6efd'],
            ['nombre' => 'Acoso callejero', 'descripcion' => 'Conductas de connotación sexual no deseadas en la vía pública.', 'color' => '#d63384'],
            ['nombre' => 'Robo de autopartes', 'descripcion' => 'Sustracción de espejos, llantas u otras piezas de vehículos estacionados.', 'color' => '#20c997'],
            ['nombre' => 'Robo en transporte público', 'descripcion' => 'Robo o hurto dentro de combis, buses o mototaxis.', 'color' => '#6c757d'],
        ];

        foreach ($categorias as $categoria) {
            Categoria::updateOrCreate(['nombre' => $categoria['nombre']], $categoria);
        }

        // Coordenadas aproximadas del centro de cada distrito (para centrar el mapa).
        $distritos = [
            ['nombre' => 'Huancayo', 'latitud' => -12.0686, 'longitud' => -75.2103],
            ['nombre' => 'El Tambo', 'latitud' => -12.0560, 'longitud' => -75.2180],
            ['nombre' => 'Chilca', 'latitud' => -12.0830, 'longitud' => -75.2010],
        ];

        foreach ($distritos as $distrito) {
            Distrito::updateOrCreate(['nombre' => $distrito['nombre']], $distrito + ['provincia' => 'Huancayo']);
        }

        if (app()->environment('local')) {
            $this->call(DemoSeeder::class);
        }
    }
}
