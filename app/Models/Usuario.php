<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Usuario extends Authenticatable
{
    use HasFactory;

    protected $table = 'usuarios'; // tu tabla

    protected $fillable = [
        'nombre',
        'apellido',
        'documento',
        'numero_documento',
        'correo',
        'contraseña',
        'telefono',
        'rol'
    ];

    protected $hidden = ['contraseña']; // no mostrar contraseña
}


