<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Docente extends Model
{
    use HasFactory;
    protected $fillable = [
        'id_docente', //depende de la tabla foleadora
        'clave_trabajador',
        'primer_nombre',
        'segundo_nombre',
        'apellido_paterno',
        'apellido_materno',
        'rfc',
        'curp',
        'nss',
        'cedula_profesional',
        'empresa_id',
        'is_active',
        'created_by',
        'updated_by'
    ];
}
