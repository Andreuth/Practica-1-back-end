<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Categoria;

class CategoryApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_crear_categoria_valida()
    {
        // Arrange
        $payload = [
            'nombre' => 'Electrónica',
            'descripcion' => 'Productos electrónicos',
            'activa' => true,
        ];

        // Act
        $response = $this->postJson('/api/guardar-categoria', $payload);

        // Assert
        $response->assertStatus(200)
                 ->assertJsonFragment(['nombre' => 'Electrónica']);

        $this->assertDatabaseHas('categorias', ['nombre' => 'Electrónica']);
    }

    public function test_validacion_nombre_unico()
    {
        Categoria::factory()->create(['nombre' => 'Ropa']);

        $payload = [
            'nombre' => 'Ropa', // duplicado
        ];

        $response = $this->postJson('/api/guardar-categoria', $payload);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors('nombre');
    }
}