<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        \App\Models\Producto::class => \App\Policies\ProductoPolicy::class,
        \App\Models\Venta::class => \App\Policies\VentaPolicy::class,
        \App\Models\DetalleVenta::class => \App\Policies\DetalleVentaPolicy::class,
    ];

    public function boot()
    {
        $this->registerPolicies();
    }
}