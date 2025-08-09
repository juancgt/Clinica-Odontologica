<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Cita extends Model
{
    protected $table="cita";
    protected $fillable = [
        'id',
        'fecha_inicial',
        'fecha_final',
        'id_cliente',
        'id_usuario',
        'id_turno'
    ];
    public function turno()
    {
        return $this->belongsTo('App\Turno','id_turno');
    }
    public function cliente()
    {
        return $this->belongsTo('App\Cliente','id_cliente');
    }
    public function usuario()
    {
        return $this->belongsTo('App\User','id_usuario');
    }
}
