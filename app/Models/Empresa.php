<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Empresa extends Model
{
    use HasFactory;
    protected $fillable = [
        'id_empresa', 
        'nombre',
        'rfc',
        'razon_social',
        'is_active',
        'created_by',
        'updated_by',
        
    ];
        

}
