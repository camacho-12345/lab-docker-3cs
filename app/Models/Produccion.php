<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produccion extends Model
{
    protected $fillable = ['producto_id', 'cantidad', 'estado', 'fecha_inicio', 'fecha_fin'];

    protected $table = 'producciones';

    public function producto()
    {
        return $this->belongsTo(Producto::class);
    }
}
