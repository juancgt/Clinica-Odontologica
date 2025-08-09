<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Saldo extends Model
{
    protected $table="saldo";
    protected $fillable = [
        'id',
        'monto',
        'estado',
        'id_cliente',
        'id_tratamiento',
        'id_usuario'
    ];
}
