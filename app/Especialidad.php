<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Especialidad extends Model
{
    protected $table="especialidad";
    protected $fillable = [
        'id',
        'nombre',
        'id_usuario'
    ];
    public function medico()
    {
        return $this->belongsTo('App\User','id_usuario');
    }
}
