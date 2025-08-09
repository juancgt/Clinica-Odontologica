<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Antecedentes extends Model
{
    protected $table="antecedentes";
    protected $fillable = [
        'id',
        'fecha',
        'descripcion',
        'id_cliente',
        'id_usuario'
    ];
}
