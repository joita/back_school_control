<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NivelesEducativos extends Model
{
    use HasFactory;
    protected $fillable = [
        'id_nivel_educativo', //depende de la tabla foleadora
        'nombre',
        'descripcion',
        'empresa_id',
        'is_active',
        'created_by',
        'updated_by'
    ];
}
