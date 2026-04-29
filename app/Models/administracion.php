<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class administracion extends Model
{
    protected $fillable = [
        'nombre_item',
        'categoria',
        'cantidad_disponible',
        'unidad_medida',
        'estado_equipo',
    ];

    protected $casts = [
        'cantidad_disponible' => 'decimal:2',
    ];
}
