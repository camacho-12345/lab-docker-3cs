<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Crear Roles
        $adminRole = \App\Models\Role::create([
            'nombre' => 'Administrador',
            'descripcion' => 'Acceso total al sistema'
        ]);

        \App\Models\Role::create([
            'nombre' => 'Inventario',
            'descripcion' => 'Gestión de productos y stock'
        ]);

        \App\Models\Role::create([
            'nombre' => 'Producción',
            'descripcion' => 'Gestión de órdenes de fabricación'
        ]);

        \App\Models\Role::create([
            'nombre' => 'Ventas',
            'descripcion' => 'Gestión de clientes y pedidos'
        ]);

        // Crear Usuario Administrador
        \App\Models\User::create([
            'name' => 'Admin 3CS',
            'email' => 'admin@3cs.com',
            'password' => \Illuminate\Support\Facades\Hash::make('admin123'),
            'role_id' => $adminRole->id,
            'estado' => 'activo',
        ]);
    }
}
