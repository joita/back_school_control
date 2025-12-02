<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Grado extends Model
{
    use HasFactory;
    protected $fillable = [
        'id_grado',
        'nivel_educativo_id',
        'nombre',
        'orden',
        'descripcion',
        'is_active',
        'created_by',
        'updated_by'
    ];
}
