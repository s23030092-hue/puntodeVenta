<?php

namespace App\Policies;

use App\Models\Producto;
use App\Models\User;

class ProductoPolicy
{
    // Consultar todos los productos
    public function viewAny(User $user)
    {
        return $user->can('ver productos');
    }

    // Consultar un producto
    public function view(User $user, Producto $producto)
    {
        return $user->can('ver productos');
    }

    // Registrar productos
    public function create(User $user)
    {
        return $user->can('crear productos');
    }

    // Actualizar productos
    public function update(User $user, Producto $producto)
    {
        return $user->can('editar productos');
    }

    // Eliminar productos
    public function delete(User $user, Producto $producto)
    {
        return $user->can('eliminar productos');
    }
}
