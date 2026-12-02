<?php

namespace Tests\Feature;

use App\Models\Almacen;
use App\Models\Categoria;
use App\Models\Producto;
use App\Models\Stock_Almacen;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductosPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_see_product_records(): void
    {
        $user = User::factory()->create(['rol' => 'admin']);
        $categoria = Categoria::create(['nombre' => 'Prueba']);
        $almacen = Almacen::create(['nombre' => 'Central']);
        $producto = Producto::create([
            'codigo' => 'PRUEBA-001',
            'categoria_id' => $categoria->id,
            'nombre' => 'Producto visible',
            'descripcion' => 'Registro para validar el listado',
            'precio' => 10.50,
        ]);

        Stock_Almacen::create([
            'producto_id' => $producto->id,
            'almacen_id' => $almacen->id,
            'stock' => 12,
        ]);

        $this->actingAs($user)
            ->get('/productos')
            ->assertOk()
            ->assertSee('Producto visible')
            ->assertSee('PRUEBA-001');
    }
}
