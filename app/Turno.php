<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Turno extends Model
{
    protected $table="turno";
    protected $fillable = [
        'id',
        'turno',
        'cantidad_clientes',
        'hora_inicial',
        'hora_final',
        'estado',
        'id_usuario'
    ];
}
