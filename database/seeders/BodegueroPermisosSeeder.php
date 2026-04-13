<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class BodegueroPermisosSeeder extends Seeder
{
    public function run(): void
    {
        $role = Role::where('name', 'bodeguero')->first();

        if (!$role) {
            echo "Rol bodeguero no encontrado\n";
            return;
        }

        // Permisos que SÍ debe tener el bodeguero
        $permitidos = [
            'view_encomienda',
            'view_any_encomienda',
            'create_encomienda',
            'update_encomienda',
            'view_manifiesto',
            'view_any_manifiesto',
            'create_manifiesto',
            'update_manifiesto',
            // Páginas permitidas
            'page_SeguimientoEncomienda',
            'page_SeguimientoManifiesto',
        ];

        // Crear permisos de páginas si no existen
        foreach (['page_SeguimientoEncomienda', 'page_SeguimientoManifiesto'] as $perm) {
            Permission::firstOrCreate(['name' => $perm, 'guard_name' => 'web']);
        }

        // Sincronizar — esto QUITA todos los demás y deja solo los permitidos
        $permisoIds = Permission::whereIn('name', $permitidos)->pluck('id');
        $role->permissions()->sync($permisoIds);

        echo "Permisos del bodeguero actualizados correctamente\n";
        echo "Permisos asignados: " . implode(', ', $permitidos) . "\n";
    }
}
