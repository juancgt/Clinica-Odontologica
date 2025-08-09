<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Patologia extends Model
{
    protected $table="patologia";
    protected $fillable = [
        'id',
        'codigo',
        'nombre',
        'descripcion',
        'estado'
    ];
}
