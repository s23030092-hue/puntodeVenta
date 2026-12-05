<?php

namespace App\Http\Controllers\Api;

use OpenApi\Annotations as OA;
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

/**
 * @OA\Get(
 *     path="/api/productos",
 *     operationId="listarProductos",
 *     tags={"Productos"},
 *     summary="Listar productos",
 *     description="Obtiene todos los productos registrados.",
 *     security={{"sanctum":{}}},
 *     @OA\Response(
 *         response=200,
 *         description="Lista de productos obtenida correctamente",
 *         @OA\JsonContent(
 *             type="object",
 *             @OA\Property(property="data", type="array", @OA\Items(type="object"))
 *         )
 *     ),
 *     @OA\Response(response=401, description="No autenticado"),
 *     @OA\Response(response=403, description="No tiene permiso para consultar productos")
 * )
 */

    // CONSULTAR TODOS LOS PRODUCTOS
    public function index()
    {
    $this->authorize('viewAny', Producto::class);

    $productos = Producto::all();

    return new ProductoCollection($productos);
    }

    
/**
 * @OA\Get(
 *     path="/api/productos/{id}",
 *     operationId="mostrarProducto",
 *     tags={"Productos"},
 *     summary="Consultar un producto",
 *     description="Obtiene los datos de un producto específico mediante su ID.",
 *     security={{"sanctum":{}}},
 *     @OA\Parameter(
 *         name="id",
 *         in="path",
 *         required=true,
 *         description="Identificador del producto",
 *         @OA\Schema(type="integer", example=1)
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Producto encontrado",
 *         @OA\JsonContent(type="object")
 *     ),
 *     @OA\Response(response=401, description="No autenticado"),
 *     @OA\Response(response=403, description="No tiene permiso para consultar el producto"),
 *     @OA\Response(response=404, description="Producto no encontrado")
 * )
 */


    // CONSULTAR UN PRODUCTO
    public function show($id)
    {
    $producto = Producto::findOrFail($id);

    $this->authorize('view', $producto);

    return new ProductoResource($producto);
    }

    /**
 * @OA\Post(
 *     path="/api/productos",
 *     operationId="registrarProducto",
 *     tags={"Productos"},
 *     summary="Registrar un producto",
 *     description="Registra un nuevo producto en el inventario.",
 *     security={{"sanctum":{}}},
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\JsonContent(
 *             required={"codigo", "nombre", "cantidad"},
 *             @OA\Property(property="codigo", type="string", example="PROD001"),
 *             @OA\Property(property="nombre", type="string", example="Teclado"),
 *             @OA\Property(property="cantidad", type="integer", minimum=0, example=10)
 *         )
 *     ),
 *     @OA\Response(
 *         response=201,
 *         description="Producto registrado correctamente",
 *         @OA\JsonContent(type="object")
 *     ),
 *     @OA\Response(response=401, description="No autenticado"),
 *     @OA\Response(response=403, description="No tiene permiso para registrar productos"),
 *     @OA\Response(response=422, description="Error de validación")
 * )
 */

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

/**
 * @OA\Put(
 *     path="/api/productos/{id}",
 *     operationId="actualizarProducto",
 *     tags={"Productos"},
 *     summary="Actualizar un producto",
 *     description="Actualiza los datos de un producto existente.",
 *     security={{"sanctum":{}}},
 *     @OA\Parameter(
 *         name="id",
 *         in="path",
 *         required=true,
 *         description="Identificador del producto",
 *         @OA\Schema(type="integer", example=1)
 *     ),
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\JsonContent(
 *             @OA\Property(property="codigo", type="string", example="PROD001"),
 *             @OA\Property(property="nombre", type="string", example="Teclado mecánico"),
 *             @OA\Property(property="cantidad", type="integer", minimum=0, example=15)
 *         )
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Producto actualizado correctamente",
 *         @OA\JsonContent(type="object")
 *     ),
 *     @OA\Response(response=401, description="No autenticado"),
 *     @OA\Response(response=403, description="No tiene permiso para actualizar productos"),
 *     @OA\Response(response=404, description="Producto no encontrado"),
 *     @OA\Response(response=422, description="Error de validación")
 * )
 */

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

/**
 * @OA\Delete(
 *     path="/api/productos/{id}",
 *     operationId="eliminarProducto",
 *     tags={"Productos"},
 *     summary="Eliminar un producto",
 *     description="Elimina un producto existente del inventario.",
 *     security={{"sanctum":{}}},
 *     @OA\Parameter(
 *         name="id",
 *         in="path",
 *         required=true,
 *         description="Identificador del producto que se desea eliminar",
 *         @OA\Schema(type="integer", example=1)
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Producto eliminado correctamente",
 *         @OA\JsonContent(type="object")
 *     ),
 *     @OA\Response(response=401, description="No autenticado"),
 *     @OA\Response(response=403, description="No tiene permiso para eliminar productos"),
 *     @OA\Response(response=404, description="Producto no encontrado")
 * )
 */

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