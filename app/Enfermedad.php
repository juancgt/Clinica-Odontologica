<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Enfermedad extends Model
{
    protected $table="enfermedad";
    protected $fillable = [
        'id',
        'diente',
        'fecha',
        'estado',
        'id_patologia',
        'id_cliente',
        'id_usuario'
    ];

    public function patologia()
    {
        return $this->belongsTo('App\Patologia','id_patologia');
    }
    public function cliente()
    {
        return $this->belongsTo('App\Cliente','id_cliente');
    }
    public function tratamiento()
    {
        return $this->hasMany('App\Tratamiento','id_enfermedad');
    }
}
