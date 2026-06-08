<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    protected $fillable = ['codigo', 'nombre', 'descripcion', 'stock', 'precio', 'tipo'];

    public function inventarios()
    {
        return $this->hasMany(Inventario::class);
    }

    public function producciones()
    {
        return $this->hasMany(Produccion::class);
    }
}
