<?php

namespace App\Http\Controllers\Api;

use OpenApi\Annotations as OA;
use App\Http\Controllers\Controller;
use App\Models\Venta;
use App\Http\Requests\StoreVentaRequest;
use App\Http\Requests\UpdateVentaRequest;
use App\Http\Resources\VentaResource;
use App\Http\Resources\VentaCollection;

class VentaController extends Controller
{
    public function __construct()
{
    // Todos los métodos requieren autenticación
    $this->middleware('auth:sanctum');

    // Consultar ventas
    $this->middleware('permission:ver ventas')->only([
        'index',
        'show'
    ]);

    // Registrar ventas
    $this->middleware('permission:crear ventas')->only('store');

    // Actualizar ventas
    $this->middleware('permission:editar ventas')->only('update');

    // Eliminar ventas
    $this->middleware('permission:eliminar ventas')->only('destroy');
}

/**
 * @OA\Get(
 *     path="/api/ventas",
 *     operationId="listarVentas",
 *     tags={"Ventas"},
 *     summary="Listar ventas",
 *     description="Obtiene todas las ventas registradas en el sistema.",
 *     security={{"sanctum":{}}},
 *     @OA\Response(
 *         response=200,
 *         description="Lista de ventas obtenida correctamente",
 *         @OA\JsonContent(
 *             type="object",
 *             @OA\Property(property="data", type="array", @OA\Items(type="object"))
 *         )
 *     ),
 *     @OA\Response(response=401, description="No autenticado"),
 *     @OA\Response(response=403, description="No tiene permiso para consultar ventas")
 * )
 */

    // CONSULTAR TODAS LAS VENTAS
    public function index()
    {
        $this->authorize('viewAny', Venta::class);

        $ventas = Venta::all();

        return new VentaCollection($ventas);
    }

/**
 * @OA\Get(
 *     path="/api/ventas/{id}",
 *     operationId="mostrarVenta",
 *     tags={"Ventas"},
 *     summary="Consultar una venta",
 *     description="Obtiene los datos de una venta específica mediante su ID.",
 *     security={{"sanctum":{}}},
 *     @OA\Parameter(
 *         name="id",
 *         in="path",
 *         required=true,
 *         description="Identificador de la venta",
 *         @OA\Schema(type="integer", example=1)
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Venta encontrada",
 *         @OA\JsonContent(type="object")
 *     ),
 *     @OA\Response(response=401, description="No autenticado"),
 *     @OA\Response(response=403, description="No tiene permiso para consultar la venta"),
 *     @OA\Response(response=404, description="Venta no encontrada")
 * )
 */

    // CONSULTAR UNA VENTA
    public function show($id)
    {
        $venta = Venta::findOrFail($id);

        $this->authorize('view', $venta);

        return new VentaResource($venta);
    }

/**
 * @OA\Post(
 *     path="/api/ventas",
 *     operationId="registrarVenta",
 *     tags={"Ventas"},
 *     summary="Registrar una venta",
 *     description="Registra una nueva venta asociada a un usuario.",
 *     security={{"sanctum":{}}},
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\JsonContent(
 *             required={"usuario_id", "fecha_venta"},
 *             @OA\Property(property="usuario_id", type="integer", example=1),
 *             @OA\Property(property="fecha_venta", type="string", format="date", example="2026-12-04")
 *         )
 *     ),
 *     @OA\Response(
 *         response=201,
 *         description="Venta registrada correctamente",
 *         @OA\JsonContent(type="object")
 *     ),
 *     @OA\Response(response=401, description="No autenticado"),
 *     @OA\Response(response=403, description="No tiene permiso para registrar ventas"),
 *     @OA\Response(response=422, description="Error de validación")
 * )
 */

    // REGISTRAR UNA VENTA
    public function store(StoreVentaRequest $request)
    {
        $this->authorize('create', Venta::class);

        $venta = Venta::create($request->validated());

        return response()->json([
            'mensaje' => 'Venta registrada correctamente',
            'venta' => new VentaResource($venta)
        ], 201);
    }

/**
 * @OA\Put(
 *     path="/api/ventas/{id}",
 *     operationId="actualizarVenta",
 *     tags={"Ventas"},
 *     summary="Actualizar una venta",
 *     description="Actualiza los datos de una venta existente.",
 *     security={{"sanctum":{}}},
 *     @OA\Parameter(
 *         name="id",
 *         in="path",
 *         required=true,
 *         description="Identificador de la venta",
 *         @OA\Schema(type="integer", example=1)
 *     ),
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\JsonContent(
 *             @OA\Property(property="usuario_id", type="integer", example=1),
 *             @OA\Property(property="fecha_venta", type="string", format="date", example="2026-12-05")
 *         )
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Venta actualizada correctamente",
 *         @OA\JsonContent(type="object")
 *     ),
 *     @OA\Response(response=401, description="No autenticado"),
 *     @OA\Response(response=403, description="No tiene permiso para actualizar ventas"),
 *     @OA\Response(response=404, description="Venta no encontrada"),
 *     @OA\Response(response=422, description="Error de validación")
 * )
 */

    // ACTUALIZAR UNA VENTA
    public function update(UpdateVentaRequest $request, $venta)
    {
        $venta = Venta::findOrFail($venta);

        $this->authorize('update', $venta);

        $venta->update($request->validated());

        return response()->json([
            'mensaje' => 'Venta actualizada correctamente',
            'venta' => new VentaResource($venta)
        ], 200);
    }

/**
 * @OA\Delete(
 *     path="/api/ventas/{id}",
 *     operationId="eliminarVenta",
 *     tags={"Ventas"},
 *     summary="Eliminar una venta",
 *     description="Elimina una venta existente del sistema.",
 *     security={{"sanctum":{}}},
 *     @OA\Parameter(
 *         name="id",
 *         in="path",
 *         required=true,
 *         description="Identificador de la venta que se desea eliminar",
 *         @OA\Schema(type="integer", example=1)
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Venta eliminada correctamente",
 *         @OA\JsonContent(type="object")
 *     ),
 *     @OA\Response(response=401, description="No autenticado"),
 *     @OA\Response(response=403, description="No tiene permiso para eliminar ventas"),
 *     @OA\Response(response=404, description="Venta no encontrada")
 * )
 */

    // ELIMINAR UNA VENTA
    public function destroy($id)
    {
        $venta = Venta::findOrFail($id);

        $this->authorize('delete', $venta);

        $venta->delete();

        return response()->json([
            'mensaje' => 'Venta eliminada correctamente'
        ], 200);
    }
}