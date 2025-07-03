<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FolioControl extends Model
{
    use HasFactory;
    protected $fillable = [
        'nombre_tabla_referencia', 
        'ultimo_id_consecutivo',
        'descripcion',
        'is_active'
    ];
}
