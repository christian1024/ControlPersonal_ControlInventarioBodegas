<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Afiliacion extends Model
{
    protected $table = "rrhh_afiliaciones";
    protected $fillable = [
        'id',
        'TipoAfiliacio',
        'entidad',
        'FechaAfiliacion',
        'idEmpleado'
    ];
}
