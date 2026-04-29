<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class reporte extends Model
{
    protected $fillable = [
    'user_id', 'fecha_proceso', 'producto_elaborado',
    'litros_leche_usados', 'cantidad_obtenida',
    'ph_leche', 'temperatura_pasteurizacion', 'observaciones'
];

public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
