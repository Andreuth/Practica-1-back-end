<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Producto;
use App\Models\Categoria;

class ProductoApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_crear_producto_valido()
    {
        // Arrange: crear una categoría para asociar el producto
        $categoria = Categoria::factory()->create();

        $payload = [
            'categoria_id' => $categoria->id,
            'nombre' => 'Laptop Gamer',
            'sku' => 'SKU-1234',
            'precio' => 1500.50,
            'stock' => 10,
            'activo' => true,
        ];

        // Act
        $response = $this->postJson('/api/guardar-producto', $payload);

        // Assert
        $response->assertStatus(201)
                 ->assertJsonFragment(['nombre' => 'Laptop Gamer']);

        $this->assertDatabaseHas('productos', ['nombre' => 'Laptop Gamer', 'sku' => 'SKU-1234']);
    }

    public function test_validacion_sku_unico()
    {
        // Crear producto existente
        $productoExistente = Producto::factory()->create(['sku' => 'SKU-9999']);

        $categoria = Categoria::factory()->create();

        $payload = [
            'categoria_id' => $categoria->id,
            'nombre' => 'Producto Duplicado',
            'sku' => 'SKU-9999', // duplicado
            'precio' => 100,
            'stock' => 5,
            'activo' => true,
        ];

        $response = $this->postJson('/api/guardar-producto', $payload);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors('sku');
    }

    public function test_crear_producto_sin_categoria_falla()
    {
        $payload = [
            'nombre' => 'Producto Sin Categoria',
            'sku' => 'SKU-5678',
            'precio' => 200,
            'stock' => 3,
            'activo' => true,
        ];

        $response = $this->postJson('/api/guardar-producto', $payload);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors('categoria_id');
    }
}
