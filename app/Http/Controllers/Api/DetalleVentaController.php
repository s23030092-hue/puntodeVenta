<?php

namespace App\Http\Controllers\Api;

use OpenApi\Annotations as OA;
use App\Http\Controllers\Controller;
use App\Models\DetalleVenta;
use App\Http\Requests\StoreDetalleVentaRequest;
use App\Http\Requests\UpdateDetalleVentaRequest;
use App\Http\Resources\DetalleVentaResource;
use App\Http\Resources\DetalleVentaCollection;

class DetalleVentaController extends Controller
{
    public function __construct()
{
    // Todos los métodos requieren autenticación
    $this->middleware('auth:sanctum');

    // Consultar detalles de ventas
    $this->middleware('permission:ver detalles ventas')->only([
        'index',
        'show'
    ]);

    // Registrar detalles de ventas
    $this->middleware('permission:crear detalles ventas')->only('store');

    // Actualizar detalles de ventas
    $this->middleware('permission:editar detalles ventas')->only('update');

    // Eliminar detalles de ventas
    $this->middleware('permission:eliminar detalles ventas')->only('destroy');
}

/**
 * @OA\Get(
 *     path="/api/detalles-ventas",
 *     operationId="listarDetallesVenta",
 *     tags={"Detalles de ventas"},
 *     summary="Consultar todos los detalles de ventas",
 *     description="Obtiene la lista de todos los detalles de ventas registrados.",
 *     security={{"sanctum":{}}},
 *     @OA\Response(
 *         response=200,
 *         description="Lista de detalles de ventas obtenida correctamente"
 *     ),
 *     @OA\Response(
 *         response=401,
 *         description="No autenticado"
 *     ),
 *     @OA\Response(
 *         response=403,
 *         description="No tiene permiso para consultar detalles de ventas"
 *     )
 * )
 */

    // CONSULTAR TODOS LOS DETALLES
    public function index()
    {
        $this->authorize('viewAny', DetalleVenta::class);

        $detalles = DetalleVenta::all();

        return new DetalleVentaCollection($detalles);
    }

/**
 * @OA\Get(
 *     path="/api/detalles-ventas/{id}",
 *     operationId="mostrarDetalleVenta",
 *     tags={"Detalles de ventas"},
 *     summary="Consultar un detalle de venta",
 *     description="Obtiene un detalle de venta específico mediante su ID.",
 *     security={{"sanctum":{}}},
 *     @OA\Parameter(
 *         name="id",
 *         in="path",
 *         required=true,
 *         description="ID del detalle de venta",
 *         @OA\Schema(type="integer")
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Detalle de venta obtenido correctamente"
 *     ),
 *     @OA\Response(
 *         response=401,
 *         description="No autenticado"
 *     ),
 *     @OA\Response(
 *         response=403,
 *         description="No tiene permiso para consultar este detalle"
 *     ),
 *     @OA\Response(
 *         response=404,
 *         description="Detalle de venta no encontrado"
 *     )
 * )
 */

    // CONSULTAR UN DETALLE
    public function show($id)
    {
        $detalle = DetalleVenta::findOrFail($id);

        $this->authorize('view', $detalle);

        return new DetalleVentaResource($detalle);
    }

/**
 * @OA\Post(
 *     path="/api/detalles-ventas",
 *     operationId="registrarDetalleVenta",
 *     tags={"Detalles de ventas"},
 *     summary="Registrar un detalle de venta",
 *     description="Registra un nuevo detalle asociado a una venta y un producto existentes.",
 *     security={{"sanctum":{}}},
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\JsonContent(
 *             required={"venta_id","producto_id","cantidad"},
 *             @OA\Property(
 *                 property="venta_id",
 *                 type="integer",
 *                 example=1,
 *                 description="ID de la venta existente"
 *             ),
 *             @OA\Property(
 *                 property="producto_id",
 *                 type="integer",
 *                 example=1,
 *                 description="ID del producto existente"
 *             ),
 *             @OA\Property(
 *                 property="cantidad",
 *                 type="integer",
 *                 minimum=1,
 *                 example=2,
 *                 description="Cantidad de unidades del producto"
 *             )
 *         )
 *     ),
 *     @OA\Response(
 *         response=201,
 *         description="Detalle de venta registrado correctamente"
 *     ),
 *     @OA\Response(
 *         response=401,
 *         description="No autenticado"
 *     ),
 *     @OA\Response(
 *         response=403,
 *         description="No tiene permiso para registrar detalles de ventas"
 *     ),
 *     @OA\Response(
 *         response=422,
 *         description="Error de validación en los datos enviados"
 *     )
 * )
 */

    // REGISTRAR UN DETALLE
    public function store(StoreDetalleVentaRequest $request)
{
    $this->authorize('create', DetalleVenta::class);

    $detalle = DetalleVenta::create($request->validated());

    return response()->json([
        'mensaje' => 'Detalle de venta registrado correctamente',
        'detalle' => new DetalleVentaResource($detalle)
    ], 201);
}

/**
 * @OA\Put(
 *     path="/api/detalles-ventas/{id}",
 *     operationId="actualizarDetalleVenta",
 *     tags={"Detalles de ventas"},
 *     summary="Actualizar un detalle de venta",
 *     description="Actualiza los datos de un detalle de venta existente.",
 *     security={{"sanctum":{}}},
 *     @OA\Parameter(
 *         name="id",
 *         in="path",
 *         required=true,
 *         description="ID del detalle de venta",
 *         @OA\Schema(type="integer")
 *     ),
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\JsonContent(
 *             @OA\Property(
 *                 property="venta_id",
 *                 type="integer",
 *                 example=1,
 *                 description="ID de una venta existente"
 *             ),
 *             @OA\Property(
 *                 property="producto_id",
 *                 type="integer",
 *                 example=2,
 *                 description="ID de un producto existente"
 *             ),
 *             @OA\Property(
 *                 property="cantidad",
 *                 type="integer",
 *                 minimum=1,
 *                 example=3,
 *                 description="Cantidad de unidades del producto"
 *             )
 *         )
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Detalle de venta actualizado correctamente"
 *     ),
 *     @OA\Response(
 *         response=401,
 *         description="No autenticado"
 *     ),
 *     @OA\Response(
 *         response=403,
 *         description="No tiene permiso para actualizar detalles de ventas"
 *     ),
 *     @OA\Response(
 *         response=404,
 *         description="Detalle de venta no encontrado"
 *     ),
 *     @OA\Response(
 *         response=422,
 *         description="Error de validación en los datos enviados"
 *     )
 * )
 */

    // ACTUALIZAR UN DETALLE
    public function update(UpdateDetalleVentaRequest $request, $id)
    {
        $detalle = DetalleVenta::findOrFail($id);

        $this->authorize('update', $detalle);

        $detalle->update($request->validated());

        return response()->json([
            'mensaje' => 'Detalle de venta actualizado correctamente',
            'detalle' => new DetalleVentaResource($detalle)
        ], 200);
    }

/**
 * @OA\Delete(
 *     path="/api/detalles-ventas/{id}",
 *     operationId="eliminarDetalleVenta",
 *     tags={"Detalles de ventas"},
 *     summary="Eliminar un detalle de venta",
 *     description="Elimina un detalle de venta mediante su ID.",
 *     security={{"sanctum":{}}},
 *     @OA\Parameter(
 *         name="id",
 *         in="path",
 *         required=true,
 *         description="ID del detalle de venta",
 *         @OA\Schema(type="integer")
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Detalle de venta eliminado correctamente"
 *     ),
 *     @OA\Response(
 *         response=401,
 *         description="No autenticado"
 *     ),
 *     @OA\Response(
 *         response=403,
 *         description="No tiene permiso para eliminar detalles de ventas"
 *     ),
 *     @OA\Response(
 *         response=404,
 *         description="Detalle de venta no encontrado"
 *     )
 * )
 */

    // ELIMINAR UN DETALLE
    public function destroy($id)
    {
        $detalle = DetalleVenta::findOrFail($id);

        $this->authorize('delete', $detalle);

        $detalle->delete();

        return response()->json([
            'mensaje' => 'Detalle de venta eliminado correctamente'
        ], 200);
    }
}