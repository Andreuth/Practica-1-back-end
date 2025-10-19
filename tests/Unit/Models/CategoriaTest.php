<?php

namespace Tests\Unit\Models;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Categoria;
use App\Models\Producto;

class CategoriaTest extends TestCase
{
    use RefreshDatabase;

    public function test_categoria_tiene_productos_relacion_hasMany()
    {
        $categoria = Categoria::factory()->create();
        Producto::factory(3)->create(['categoria_id' => $categoria->id]);

        $this->assertCount(3, $categoria->productos()->get());
    }
}