<?php

namespace App\Http\Controllers\Api;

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
    // CONSULTAR TODOS LOS DETALLES
    public function index()
    {
        $this->authorize('viewAny', DetalleVenta::class);

        $detalles = DetalleVenta::all();

        return new DetalleVentaCollection($detalles);
    }

    // CONSULTAR UN DETALLE
    public function show($id)
    {
        $detalle = DetalleVenta::findOrFail($id);

        $this->authorize('view', $detalle);

        return new DetalleVentaResource($detalle);
    }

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