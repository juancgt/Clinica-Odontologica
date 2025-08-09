<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    protected $table="cliente";
    protected $fillable = [
        'id',
        'nombre',
        'paterno',
        'materno',
        'ci',
        'fecha_nacimiento',
        'direccion',
        'telefono',
        'sexo',
        'estado',
        'id_usuario'
    ];
}
