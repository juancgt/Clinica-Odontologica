<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Tratamiento extends Model
{
    protected $table="tratamiento";
    protected $fillable = [
        'id',
        'diagnostico',
        'tratamiento',
        'receta',
        'precio',
        'estado',
        'id_enfermedad'
    ];
}
