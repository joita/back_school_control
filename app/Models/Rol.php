<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rol extends Model
{
    use HasFactory;
    protected $fillable = [
        'id_rol',        
        'nombre',
        'descripcion',
        'empresa_id',        
        'is_active',
        'created_by',
        'updated_by'
    ];
}
