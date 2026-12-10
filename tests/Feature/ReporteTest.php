<?php

namespace Tests\Feature;

use App\Models\Categoria;
use App\Models\Distrito;
use App\Models\Reporte;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Pruebas funcionales de los flujos principales y de las reglas de seguridad.
 * Ejecutar: php artisan test
 */
class ReporteTest extends TestCase
{
    use RefreshDatabase;

    private Categoria $categoria;
    private Distrito $distrito;

    protected function setUp(): void
    {
        parent::setUp();

        $this->categoria = Categoria::create(['nombre' => 'Arrebato', 'color' => '#dc3545']);
        $this->distrito = Distrito::create(['nombre' => 'Huancayo', 'latitud' => -12.0686, 'longitud' => -75.2103]);
    }

    private function datosValidos(array $cambios = []): array
    {
        return array_merge([
            'categoria_id' => $this->categoria->id,
            'distrito_id' => $this->distrito->id,
            'titulo' => 'Arrebato de celular en el paradero',
            'descripcion' => 'Dos personas en moto arrebataron un celular a una vecina que esperaba la combi.',
            'latitud' => -12.0681234,
            'longitud' => -75.2104567,
            'fecha_hecho' => now()->subDay()->toDateString(),
            'franja_horaria' => 'noche',
            'anonimo' => '1',
            'declaracion' => '1',
        ], $cambios);
    }

    private function crearReporte(User $autor, string $estado = Reporte::ESTADO_PENDIENTE): Reporte
    {
        $reporte = new Reporte($this->datosValidos());
        $reporte->user_id = $autor->id;
        $reporte->estado = $estado;
        $reporte->save();

        return $reporte;
    }

    public function test_un_visitante_debe_iniciar_sesion_para_reportar(): void
    {
        $this->get(route('reportes.create'))->assertRedirect('/login');
    }

    public function test_un_ciudadano_puede_crear_un_reporte_que_queda_pendiente(): void
    {
        $vecino = User::factory()->create();

        $this->actingAs($vecino)
            ->post(route('reportes.store'), $this->datosValidos())
            ->assertRedirect();

        $reporte = Reporte::first();
        $this->assertSame(Reporte::ESTADO_PENDIENTE, $reporte->estado);
        $this->assertSame($vecino->id, $reporte->user_id);
        $this->assertCount(1, $reporte->historial);
    }

    public function test_no_se_acepta_una_ubicacion_fuera_de_huancayo(): void
    {
        $vecino = User::factory()->create();

        $this->actingAs($vecino)
            // Cusco: latitud y longitud quedan fuera del área de Huancayo.
            // (Lima no sirve: su latitud, -12.05, cae dentro del rango de Huancayo).
            ->post(route('reportes.store'), $this->datosValidos(['latitud' => -13.5320, 'longitud' => -71.9675]))
            ->assertSessionHasErrors(['latitud', 'longitud']);
    }

    public function test_un_ciudadano_no_puede_asignarse_un_estado_al_crear(): void
    {
        $vecino = User::factory()->create();

        $this->actingAs($vecino)->post(route('reportes.store'), $this->datosValidos(['estado' => 'verificado']));

        $this->assertSame(Reporte::ESTADO_PENDIENTE, Reporte::first()->estado);
    }

    public function test_un_reporte_pendiente_no_aparece_en_el_mapa_publico(): void
    {
        $this->crearReporte(User::factory()->create());

        $this->getJson(route('mapa.datos'))->assertOk()->assertJsonCount(0);
    }

    public function test_el_mapa_publico_no_expone_autor_y_redondea_la_ubicacion(): void
    {
        $vecino = User::factory()->create(['name' => 'Nombre Privado']);
        $this->crearReporte($vecino, Reporte::ESTADO_VERIFICADO);

        $respuesta = $this->getJson(route('mapa.datos'))->assertOk()->assertJsonCount(1);

        $punto = $respuesta->json(0);
        $this->assertEquals(-12.068, $punto['lat']);
        $this->assertEquals(-75.21, $punto['lng']);
        $this->assertArrayNotHasKey('autor', $punto);
        $respuesta->assertDontSee('Nombre Privado');
    }

    public function test_un_ciudadano_no_puede_ver_ni_editar_reportes_ajenos(): void
    {
        $reporte = $this->crearReporte(User::factory()->create());
        $otro = User::factory()->create();

        $this->actingAs($otro)->get(route('reportes.show', $reporte))->assertForbidden();
        $this->actingAs($otro)->get(route('reportes.edit', $reporte))->assertForbidden();
    }

    public function test_el_autor_no_puede_editar_un_reporte_ya_verificado(): void
    {
        $vecino = User::factory()->create();
        $reporte = $this->crearReporte($vecino, Reporte::ESTADO_VERIFICADO);

        $this->actingAs($vecino)->get(route('reportes.edit', $reporte))->assertForbidden();
    }

    public function test_un_ciudadano_no_puede_entrar_a_moderacion_ni_a_administracion(): void
    {
        $vecino = User::factory()->create();

        $this->actingAs($vecino)->get(route('moderacion.index'))->assertForbidden();
        $this->actingAs($vecino)->get(route('admin.categorias.index'))->assertForbidden();
    }

    public function test_un_moderador_verifica_un_reporte_y_queda_registrado_en_el_historial(): void
    {
        $reporte = $this->crearReporte(User::factory()->create());
        $moderador = User::factory()->create(['rol' => User::ROL_MODERADOR]);

        $this->actingAs($moderador)
            ->patch(route('moderacion.actualizar', $reporte), ['estado' => Reporte::ESTADO_VERIFICADO])
            ->assertRedirect(route('moderacion.index'));

        $this->assertSame(Reporte::ESTADO_VERIFICADO, $reporte->fresh()->estado);
        $this->assertDatabaseHas('reporte_historial', [
            'reporte_id' => $reporte->id,
            'user_id' => $moderador->id,
            'estado_nuevo' => Reporte::ESTADO_VERIFICADO,
        ]);
        $this->getJson(route('mapa.datos'))->assertJsonCount(1);
    }

    public function test_rechazar_un_reporte_exige_un_motivo(): void
    {
        $reporte = $this->crearReporte(User::factory()->create());
        $moderador = User::factory()->create(['rol' => User::ROL_MODERADOR]);

        $this->actingAs($moderador)
            ->patch(route('moderacion.actualizar', $reporte), ['estado' => Reporte::ESTADO_RECHAZADO])
            ->assertSessionHasErrors('comentario');
    }

    public function test_el_registro_no_permite_elegir_el_rol(): void
    {
        $this->post('/registro', [
            'name' => 'Vecina',
            'email' => 'vecina@example.com',
            'password' => 'Clave2026',
            'password_confirmation' => 'Clave2026',
            'acepta_privacidad' => '1',
            'rol' => 'admin',
        ])->assertRedirect(route('reportes.create'));

        $this->assertSame(User::ROL_CIUDADANO, User::where('email', 'vecina@example.com')->first()->rol);
    }
}
