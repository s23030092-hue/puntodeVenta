<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Producto;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class ProductoControllerTest extends TestCase
{
    use RefreshDatabase;

    protected $administrador;
    protected $cajero;

    protected function setUp(): void
    {
        parent::setUp();

        // Limpiar caché de permisos
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // Crear permisos y roles
        $this->seed(\Database\Seeders\RolesAndPermissionsSeeder::class);

        // Crear administrador
        $this->administrador = User::factory()->create([
            'email' => 'admin@test.com',
            'nombre_usuario' => 'admin_test',
            'rol' => 'administrador',
        ]);

        $this->administrador->assignRole('administrador');

        // Crear cajero
        $this->cajero = User::factory()->create([
            'email' => 'cajero@test.com',
            'nombre_usuario' => 'cajero_test',
            'rol' => 'cajero',
        ]);

        $this->cajero->assignRole('cajero');
    }

    // CONSULTAR TODOS LOS PRODUCTOS
    public function test_administrador_puede_consultar_productos()
    {
        Producto::create([
            'codigo' => 'PROD-001',
            'nombre' => 'Teclado',
            'cantidad' => 10,
        ]);

        $response = $this->actingAs($this->administrador, 'sanctum')
            ->getJson('/api/productos');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'codigo',
                        'nombre',
                        'cantidad',
                        'fecha_creacion',
                        'fecha_actualizacion',
                    ]
                ]
            ]);
    }

    // CONSULTAR UN PRODUCTO
    public function test_administrador_puede_consultar_un_producto()
    {
        $producto = Producto::create([
            'codigo' => 'PROD-002',
            'nombre' => 'Mouse',
            'cantidad' => 15,
        ]);

        $response = $this->actingAs($this->administrador, 'sanctum')
            ->getJson('/api/productos/' . $producto->id);

        $response->assertStatus(200)
            ->assertJsonPath('data.codigo', 'PROD-002')
            ->assertJsonPath('data.nombre', 'Mouse');
    }

    // REGISTRAR UN PRODUCTO
    public function test_administrador_puede_crear_productos()
    {
        $response = $this->actingAs($this->administrador, 'sanctum')
            ->postJson('/api/productos', [
                'codigo' => 'PROD-003',
                'nombre' => 'Monitor',
                'cantidad' => 20,
            ]);

        $response->assertStatus(201)
            ->assertJsonPath('producto.codigo', 'PROD-003')
            ->assertJsonPath('producto.nombre', 'Monitor');

        $this->assertDatabaseHas('productos', [
            'codigo' => 'PROD-003',
            'nombre' => 'Monitor',
            'cantidad' => 20,
        ]);
    }

    // ACTUALIZAR UN PRODUCTO
    public function test_administrador_puede_actualizar_productos()
    {
        $producto = Producto::create([
            'codigo' => 'PROD-004',
            'nombre' => 'Laptop',
            'cantidad' => 5,
        ]);

        $response = $this->actingAs($this->administrador, 'sanctum')
            ->putJson('/api/productos/' . $producto->id, [
                'nombre' => 'Laptop actualizada',
                'cantidad' => 8,
            ]);

        $response->assertStatus(200)
            ->assertJsonPath('producto.nombre', 'Laptop actualizada');

        $this->assertDatabaseHas('productos', [
            'id' => $producto->id,
            'nombre' => 'Laptop actualizada',
            'cantidad' => 8,
        ]);
    }

    // ELIMINAR UN PRODUCTO
    public function test_administrador_puede_eliminar_productos()
    {
        $producto = Producto::create([
            'codigo' => 'PROD-005',
            'nombre' => 'Impresora',
            'cantidad' => 3,
        ]);

        $response = $this->actingAs($this->administrador, 'sanctum')
            ->deleteJson('/api/productos/' . $producto->id);

        $response->assertStatus(200);

        $this->assertDatabaseMissing('productos', [
            'id' => $producto->id,
        ]);
    }

    // VALIDAR CANTIDAD NEGATIVA
    public function test_no_permite_crear_productos_con_cantidad_negativa()
    {
        $response = $this->actingAs($this->administrador, 'sanctum')
            ->postJson('/api/productos', [
                'codigo' => 'PROD-006',
                'nombre' => 'Producto inválido',
                'cantidad' => -5,
            ]);

        $response->assertStatus(422);

        $this->assertDatabaseMissing('productos', [
            'codigo' => 'PROD-006',
        ]);
    }

    // EL CAJERO PUEDE CONSULTAR PRODUCTOS
    public function test_cajero_puede_consultar_productos()
    {
        $response = $this->actingAs($this->cajero, 'sanctum')
            ->getJson('/api/productos');

        $response->assertStatus(200);
    }

    // EL CAJERO NO PUEDE CREAR PRODUCTOS
    public function test_cajero_no_puede_crear_productos()
    {
        $response = $this->actingAs($this->cajero, 'sanctum')
            ->postJson('/api/productos', [
                'codigo' => 'PROD-007',
                'nombre' => 'Producto no autorizado',
                'cantidad' => 10,
            ]);

        $response->assertStatus(403);

        $this->assertDatabaseMissing('productos', [
            'codigo' => 'PROD-007',
        ]);
    }

    // EL CAJERO NO PUEDE ACTUALIZAR PRODUCTOS
    public function test_cajero_no_puede_actualizar_productos()
    {
        $producto = Producto::create([
            'codigo' => 'PROD-008',
            'nombre' => 'Producto original',
            'cantidad' => 5,
        ]);

        $response = $this->actingAs($this->cajero, 'sanctum')
            ->putJson('/api/productos/' . $producto->id, [
                'nombre' => 'Producto modificado',
            ]);

        $response->assertStatus(403);

        $this->assertDatabaseHas('productos', [
            'id' => $producto->id,
            'nombre' => 'Producto original',
        ]);
    }

    // EL CAJERO NO PUEDE ELIMINAR PRODUCTOS
    public function test_cajero_no_puede_eliminar_productos()
    {
        $producto = Producto::create([
            'codigo' => 'PROD-009',
            'nombre' => 'Producto protegido',
            'cantidad' => 10,
        ]);

        $response = $this->actingAs($this->cajero, 'sanctum')
            ->deleteJson('/api/productos/' . $producto->id);

        $response->assertStatus(403);

        $this->assertDatabaseHas('productos', [
            'id' => $producto->id,
        ]);
    }
}
