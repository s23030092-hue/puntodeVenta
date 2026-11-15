<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run()
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $permisos = [
            'ver productos',
            'crear productos',
            'editar productos',
            'eliminar productos',
            'ver ventas',
            'crear ventas',
            'editar ventas',
            'eliminar ventas',
            'ver detalles ventas',
            'crear detalles ventas',
            'editar detalles ventas',
            'eliminar detalles ventas',
        ];

        foreach ($permisos as $permiso) {
            Permission::firstOrCreate([
                'name' => $permiso,
                'guard_name' => 'web',
            ]);
        }

        $administrador = Role::firstOrCreate([
            'name' => 'administrador',
            'guard_name' => 'web',
        ]);

        $cajero = Role::firstOrCreate([
            'name' => 'cajero',
            'guard_name' => 'web',
        ]);

        $administrador->syncPermissions($permisos);

        $cajero->syncPermissions([
            'ver productos',
            'ver ventas',
            'crear ventas',
            'ver detalles ventas',
            'crear detalles ventas',
        ]);

        app()[PermissionRegistrar::class]->forgetCachedPermissions();
    }
}
