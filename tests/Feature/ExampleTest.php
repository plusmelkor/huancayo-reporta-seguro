<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Las páginas públicas cargan correctamente.
 */
class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_las_paginas_publicas_responden(): void
    {
        foreach (['/', '/mapa', '/estadisticas', '/como-denunciar', '/privacidad', '/login', '/registro'] as $ruta) {
            $this->get($ruta)->assertOk();
        }
    }
}
