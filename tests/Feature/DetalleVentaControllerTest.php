<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Venta;
use App\Models\Producto;
use App\Models\DetalleVenta;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\PermissionRegistrar;

class DetalleVentaControllerTest extends TestCase
{
    use RefreshDatabase;

    protected $administrador;
    protected $cajero;
    protected $venta;
    protected $producto;

    protected function setUp(): void
    {
        parent::setUp();

        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $this->seed(\Database\Seeders\RolesAndPermissionsSeeder::class);

        $this->administrador = User::factory()->create([
            'rol' => 'administrador',
        ]);

        $this->administrador->assignRole('administrador');

        $this->cajero = User::factory()->create([
            'rol' => 'cajero',
        ]);

        $this->cajero->assignRole('cajero');

        $this->venta = Venta::create([
            'usuario_id' => $this->administrador->id,
            'fecha_venta' => '2026-11-28 10:00:00',
        ]);

        $this->producto = Producto::create([
            'codigo' => 'PROD-TEST-001',
            'nombre' => 'Producto de prueba',
            'cantidad' => 20,
        ]);
    }

    // 1. Administrador consulta todos los detalles
    public function test_administrador_puede_consultar_detalles()
    {
        DetalleVenta::create([
            'venta_id' => $this->venta->id,
            'producto_id' => $this->producto->id,
            'cantidad' => 2,
        ]);

        $response = $this->actingAs($this->administrador, 'sanctum')
            ->getJson('/api/detalles-ventas');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'venta_id',
                        'producto_id',
                        'cantidad',
                        'fecha_creacion',
                        'fecha_actualizacion',
                    ],
                ],
            ]);
    }

    // 2. Administrador consulta un detalle
    public function test_administrador_puede_consultar_un_detalle()
    {
        $detalle = DetalleVenta::create([
            'venta_id' => $this->venta->id,
            'producto_id' => $this->producto->id,
            'cantidad' => 2,
        ]);

        $response = $this->actingAs($this->administrador, 'sanctum')
            ->getJson('/api/detalles-ventas/' . $detalle->id);

        $response->assertStatus(200)
            ->assertJsonPath('data.id', $detalle->id)
            ->assertJsonPath('data.cantidad', '2');
    }

    // 3. Administrador registra un detalle
    public function test_administrador_puede_crear_detalles()
    {
        $datos = [
            'venta_id' => $this->venta->id,
            'producto_id' => $this->producto->id,
            'cantidad' => 3,
        ];

        $response = $this->actingAs($this->administrador, 'sanctum')
            ->postJson('/api/detalles-ventas', $datos);

        $response->assertStatus(201)
            ->assertJsonPath('detalle.cantidad', 3);

        $this->assertDatabaseHas('detalle_ventas', $datos);
    }

    // 4. Administrador actualiza un detalle
    public function test_administrador_puede_actualizar_detalles()
    {
        $detalle = DetalleVenta::create([
            'venta_id' => $this->venta->id,
            'producto_id' => $this->producto->id,
            'cantidad' => 2,
        ]);

        $response = $this->actingAs($this->administrador, 'sanctum')
            ->putJson('/api/detalles-ventas/' . $detalle->id, [
                'cantidad' => 5,
            ]);

        $response->assertStatus(200)
            ->assertJsonPath('detalle.cantidad', 5);

        $this->assertDatabaseHas('detalle_ventas', [
            'id' => $detalle->id,
            'cantidad' => 5,
        ]);
    }

    // 5. Administrador elimina un detalle
    public function test_administrador_puede_eliminar_detalles()
    {
        $detalle = DetalleVenta::create([
            'venta_id' => $this->venta->id,
            'producto_id' => $this->producto->id,
            'cantidad' => 2,
        ]);

        $response = $this->actingAs($this->administrador, 'sanctum')
            ->deleteJson('/api/detalles-ventas/' . $detalle->id);

        $response->assertStatus(200);

        $this->assertDatabaseMissing('detalle_ventas', [
            'id' => $detalle->id,
        ]);
    }

    // 6. No permite registrar una venta inexistente
    public function test_no_permite_crear_detalle_con_venta_inexistente()
    {
        $datos = [
            'venta_id' => 999999,
            'producto_id' => $this->producto->id,
            'cantidad' => 2,
        ];

        $response = $this->actingAs($this->administrador, 'sanctum')
            ->postJson('/api/detalles-ventas', $datos);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['venta_id']);

        $this->assertDatabaseMissing('detalle_ventas', $datos);
    }

    // 7. No permite registrar un producto inexistente
    public function test_no_permite_crear_detalle_con_producto_inexistente()
    {
        $datos = [
            'venta_id' => $this->venta->id,
            'producto_id' => 999999,
            'cantidad' => 2,
        ];

        $response = $this->actingAs($this->administrador, 'sanctum')
            ->postJson('/api/detalles-ventas', $datos);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['producto_id']);

        $this->assertDatabaseMissing('detalle_ventas', $datos);
    }

    // 8. No permite registrar una cantidad igual a cero
    public function test_no_permite_crear_detalle_con_cantidad_cero()
    {
        $datos = [
            'venta_id' => $this->venta->id,
            'producto_id' => $this->producto->id,
            'cantidad' => 0,
        ];

        $response = $this->actingAs($this->administrador, 'sanctum')
            ->postJson('/api/detalles-ventas', $datos);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['cantidad']);

        $this->assertDatabaseMissing('detalle_ventas', $datos);
    }

    // 9. Cajero puede consultar detalles
    public function test_cajero_puede_consultar_detalles()
    {
        DetalleVenta::create([
            'venta_id' => $this->venta->id,
            'producto_id' => $this->producto->id,
            'cantidad' => 2,
        ]);

        $response = $this->actingAs($this->cajero, 'sanctum')
            ->getJson('/api/detalles-ventas');

        $response->assertStatus(200);
    }

    // 10. Cajero puede registrar detalles
    public function test_cajero_puede_crear_detalles()
    {
        $datos = [
            'venta_id' => $this->venta->id,
            'producto_id' => $this->producto->id,
            'cantidad' => 4,
        ];

        $response = $this->actingAs($this->cajero, 'sanctum')
            ->postJson('/api/detalles-ventas', $datos);

        $response->assertStatus(201);

        $this->assertDatabaseHas('detalle_ventas', $datos);
    }

    // 11. Cajero no puede actualizar detalles
    public function test_cajero_no_puede_actualizar_detalles()
    {
        $detalle = DetalleVenta::create([
            'venta_id' => $this->venta->id,
            'producto_id' => $this->producto->id,
            'cantidad' => 2,
        ]);

        $response = $this->actingAs($this->cajero, 'sanctum')
            ->putJson('/api/detalles-ventas/' . $detalle->id, [
                'cantidad' => 5,
            ]);

        $response->assertStatus(403);

        $this->assertDatabaseHas('detalle_ventas', [
            'id' => $detalle->id,
            'cantidad' => 2,
        ]);
    }

    // 12. Cajero no puede eliminar detalles
    public function test_cajero_no_puede_eliminar_detalles()
    {
        $detalle = DetalleVenta::create([
            'venta_id' => $this->venta->id,
            'producto_id' => $this->producto->id,
            'cantidad' => 2,
        ]);

        $response = $this->actingAs($this->cajero, 'sanctum')
            ->deleteJson('/api/detalles-ventas/' . $detalle->id);

        $response->assertStatus(403);

        $this->assertDatabaseHas('detalle_ventas', [
            'id' => $detalle->id,
        ]);
    }
}
