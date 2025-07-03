<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Estudiante extends Model
{
    use HasFactory;
    protected $fillable = [
        'id_estudiante', //depende de la tabla foleadora
        'matricula',
        'primer_nombre',
        'segundo_nombre',
        'apellido_paterno',
        'apellido_materno',
        'empresa_id'.
        'is_active',
        'created_by',
        'updated_by'
    ];
}
