<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlanEstudio extends Model
{
    use HasFactory;
    protected $fillable = [
        'id_plan_estudios',
        'nombre',
        'clave',
        'descripcion',
        'fecha_inicio', 
        'fecha_fin',
        'empresa_id',
        'is_active',
        'created_by',
        'updated_by'

    ];
}
