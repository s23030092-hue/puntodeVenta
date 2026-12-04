<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Venta;

class VentaPolicy
{
    // Consultar todas las ventas
    public function viewAny(User $user)
    {
        return $user->can('ver ventas');
    }

    // Consultar una venta
    public function view(User $user, Venta $venta)
    {
        return $user->can('ver ventas');
    }

    // Registrar ventas
    public function create(User $user)
    {
        return $user->can('crear ventas');
    }

    // Actualizar ventas
    public function update(User $user, Venta $venta)
    {
        return $user->can('editar ventas');
    }

    // Eliminar ventas
    public function delete(User $user, Venta $venta)
    {
        return $user->can('eliminar ventas');
    }
}
