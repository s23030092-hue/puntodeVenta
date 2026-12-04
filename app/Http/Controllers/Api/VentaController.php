<?php

namespace App\Http\Controllers\Api;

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

    // CONSULTAR TODAS LAS VENTAS
    public function index()
    {
        $this->authorize('viewAny', Venta::class);

        $ventas = Venta::all();

        return new VentaCollection($ventas);
    }

    // CONSULTAR UNA VENTA
    public function show($id)
    {
        $venta = Venta::findOrFail($id);

        $this->authorize('view', $venta);

        return new VentaResource($venta);
    }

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