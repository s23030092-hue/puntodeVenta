<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Venta;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\PermissionRegistrar;

class VentaControllerTest extends TestCase
{
    use RefreshDatabase;

    protected $administrador;
    protected $cajero;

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
    }

    // 1. Administrador consulta todas las ventas
    public function test_administrador_puede_consultar_ventas()
    {
        Venta::create([
            'usuario_id' => $this->administrador->id,
            'fecha_venta' => '2026-11-28 10:00:00',
        ]);

        $response = $this->actingAs($this->administrador, 'sanctum')
            ->getJson('/api/ventas');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'usuario_id',
                        'fecha_venta',
                        'fecha_creacion',
                        'fecha_actualizacion',
                    ],
                ],
            ]);
    }

    // 2. Administrador consulta una venta
    public function test_administrador_puede_consultar_una_venta()
    {
        $venta = Venta::create([
            'usuario_id' => $this->administrador->id,
            'fecha_venta' => '2026-11-28 10:00:00',
        ]);

        $response = $this->actingAs($this->administrador, 'sanctum')
            ->getJson('/api/ventas/' . $venta->id);

        $response->assertStatus(200)
            ->assertJsonPath('data.id', $venta->id)
            ->assertJsonPath('data.usuario_id', (string) $this->administrador->id);
    }

    // 3. Administrador registra una venta
    public function test_administrador_puede_crear_ventas()
    {
        $datos = [
            'usuario_id' => $this->administrador->id,
            'fecha_venta' => '2026-11-28 12:00:00',
        ];

        $response = $this->actingAs($this->administrador, 'sanctum')
            ->postJson('/api/ventas', $datos);

        $response->assertStatus(201)
            ->assertJsonPath('venta.usuario_id', $datos['usuario_id']);

        $this->assertDatabaseHas('ventas', $datos);
    }

    // 4. Administrador actualiza una venta
    public function test_administrador_puede_actualizar_ventas()
    {
        $venta = Venta::create([
            'usuario_id' => $this->administrador->id,
            'fecha_venta' => '2026-11-28 10:00:00',
        ]);

        $datos = [
            'fecha_venta' => '2026-11-28 15:00:00',
        ];

        $response = $this->actingAs($this->administrador, 'sanctum')
            ->putJson('/api/ventas/' . $venta->id, $datos);

        $response->assertStatus(200)
            ->assertJsonPath('venta.fecha_venta', $datos['fecha_venta']);

        $this->assertDatabaseHas('ventas', [
            'id' => $venta->id,
            'fecha_venta' => $datos['fecha_venta'],
        ]);
    }

    // 5. Administrador elimina una venta
    public function test_administrador_puede_eliminar_ventas()
    {
        $venta = Venta::create([
            'usuario_id' => $this->administrador->id,
            'fecha_venta' => '2026-11-28 10:00:00',
        ]);

        $response = $this->actingAs($this->administrador, 'sanctum')
            ->deleteJson('/api/ventas/' . $venta->id);

        $response->assertStatus(200);

        $this->assertDatabaseMissing('ventas', [
            'id' => $venta->id,
        ]);
    }

    // 6. No permite registrar una venta con usuario inexistente
    public function test_no_permite_crear_ventas_con_usuario_inexistente()
    {
        $datos = [
            'usuario_id' => 999999,
            'fecha_venta' => '2026-11-28 12:00:00',
        ];

        $response = $this->actingAs($this->administrador, 'sanctum')
            ->postJson('/api/ventas', $datos);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['usuario_id']);

        $this->assertDatabaseMissing('ventas', $datos);
    }

    // 7. Cajero puede consultar ventas
    public function test_cajero_puede_consultar_ventas()
    {
        Venta::create([
            'usuario_id' => $this->administrador->id,
            'fecha_venta' => '2026-11-28 10:00:00',
        ]);

        $response = $this->actingAs($this->cajero, 'sanctum')
            ->getJson('/api/ventas');

        $response->assertStatus(200);
    }

    // 8. Cajero no puede registrar ventas
    // 8. Cajero puede registrar ventas porque tiene el permiso
public function test_cajero_puede_crear_ventas()
{
    $datos = [
        'usuario_id' => $this->cajero->id,
        'fecha_venta' => '2026-11-28 12:00:00',
    ];

    $response = $this->actingAs($this->cajero, 'sanctum')
        ->postJson('/api/ventas', $datos);

    $response->assertStatus(201);

    $this->assertDatabaseHas('ventas', $datos);
}

    // 9. Cajero no puede actualizar ventas
    public function test_cajero_no_puede_actualizar_ventas()
    {
        $venta = Venta::create([
            'usuario_id' => $this->administrador->id,
            'fecha_venta' => '2026-11-28 10:00:00',
        ]);

        $response = $this->actingAs($this->cajero, 'sanctum')
            ->putJson('/api/ventas/' . $venta->id, [
                'fecha_venta' => '2026-11-28 15:00:00',
            ]);

        $response->assertStatus(403);

        $this->assertDatabaseHas('ventas', [
            'id' => $venta->id,
            'fecha_venta' => '2026-11-28 10:00:00',
        ]);
    }

    // 10. Cajero no puede eliminar ventas
    public function test_cajero_no_puede_eliminar_ventas()
    {
        $venta = Venta::create([
            'usuario_id' => $this->administrador->id,
            'fecha_venta' => '2026-11-28 10:00:00',
        ]);

        $response = $this->actingAs($this->cajero, 'sanctum')
            ->deleteJson('/api/ventas/' . $venta->id);

        $response->assertStatus(403);

        $this->assertDatabaseHas('ventas', [
            'id' => $venta->id,
        ]);
    }
}
