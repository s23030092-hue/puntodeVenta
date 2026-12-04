<?php

namespace App\Policies;

use App\Models\DetalleVenta;
use App\Models\User;

class DetalleVentaPolicy
{
    // Consultar todos los detalles de venta
    public function viewAny(User $user)
    {
        return $user->can('ver detalles ventas');
    }

    // Consultar un detalle de venta
    public function view(User $user, DetalleVenta $detalleVenta)
    {
        return $user->can('ver detalles ventas');
    }

    // Registrar detalles de venta
    public function create(User $user)
    {
        return $user->can('crear detalles ventas');
    }

    // Actualizar detalles de venta
    public function update(User $user, DetalleVenta $detalleVenta)
    {
        return $user->can('editar detalles ventas');
    }

    // Eliminar detalles de venta
    public function delete(User $user, DetalleVenta $detalleVenta)
    {
        return $user->can('eliminar detalles ventas');
    }
}