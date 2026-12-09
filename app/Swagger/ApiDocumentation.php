<?php

namespace App\Swagger;

/**
 * @OA\Info(
 *     title="API Punto de Venta",
 *     version="1.0.0",
 *     description="Documentación interactiva de la API REST del sistema Punto de Venta. Incluye autenticación mediante Laravel Sanctum y operaciones CRUD para productos, ventas y detalles de ventas."
 * )
 *
 * @OA\Server(
 *     url="https://puntodeventa-production-b135f3f6.up.railway.app",
 *     description="Servidor de producción Railway"
 * )
 *
 * @OA\SecurityScheme(
 *     securityScheme="sanctum",
 *     type="apiKey",
 *     description="Ingrese el token de Sanctum con el formato: Bearer {token}",
 *     name="Authorization",
 *     in="header"
 * )
 */
class ApiDocumentation
{
    // Información general de la documentación OpenAPI.
}
