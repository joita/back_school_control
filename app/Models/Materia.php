<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Materia extends Model
{
    use HasFactory;
    protected $fillable = [
        'id_materia',
        'clave',
        'nombre', 
        'descripcion',
        'tipo',
        'creditos',
        'semestre',
        'empresa_id',
        'plan_estudios_id',
        'is_active',
        'created_by',
        'updated_by'

    ];
}
