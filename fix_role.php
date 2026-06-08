<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Role;

$role = Role::where('nombre', 'like', '%Secretaria%')->first();
if ($role) {
    $role->update(['nombre' => 'Producción']);
    echo "Rol actualizado correctamente a Producción\n";
} else {
    echo "No se encontró el rol Secretaria en la base de datos\n";
}
