<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Producto;
use App\Http\Requests\StoreProductoRequest;
use App\Http\Requests\UpdateProductoRequest;
use App\Http\Resources\ProductoResource;
use App\Http\Resources\ProductoCollection;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    public function __construct()
{
    // Todos los métodos requieren autenticación
    $this->middleware('auth:sanctum');

    // Consultar productos
    $this->middleware('permission:ver productos')->only([
        'index',
        'show'
    ]);

    // Registrar productos
    $this->middleware('permission:crear productos')->only('store');

    // Actualizar productos
    $this->middleware('permission:editar productos')->only('update');

    // Eliminar productos
    $this->middleware('permission:eliminar productos')->only('destroy');
}

    // CONSULTAR TODOS LOS PRODUCTOS
    public function index()
    {
    $this->authorize('viewAny', Producto::class);

    $productos = Producto::all();

    return new ProductoCollection($productos);
    }

    // CONSULTAR UN PRODUCTO
    public function show($id)
    {
    $producto = Producto::findOrFail($id);

    $this->authorize('view', $producto);

    return new ProductoResource($producto);
    }

    // REGISTRAR UN PRODUCTO
    public function store(StoreProductoRequest $request)
    {
    $this->authorize('create', Producto::class);

    $producto = Producto::create($request->validated());

    return response()->json([
        'mensaje' => 'Producto registrado correctamente',
        'producto' => new ProductoResource($producto)
    ], 201);
    }

    // ACTUALIZAR UN PRODUCTO
    public function update(UpdateProductoRequest $request, $id)
    {
    $producto = Producto::findOrFail($id);

    $this->authorize('update', $producto);

    $producto->update($request->validated());

    return response()->json([
        'mensaje' => 'Producto actualizado correctamente',
        'producto' => new ProductoResource($producto)
    ], 200);
}

    // ELIMINAR UN PRODUCTO
    public function destroy($id)
    {
        $producto = Producto::findOrFail($id);

        $this->authorize('delete', $producto);

        $producto->delete();

        return response()->json([
            'mensaje' => 'Producto eliminado correctamente'
        ], 200);
    }
}