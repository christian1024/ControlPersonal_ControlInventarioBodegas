<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class CiudadesModel extends Model
{
    protected $table = "rrhh_ciudades";
    protected $fillable = [
        'id',
        'IdDepartamento',
        'Nombre',
        'Codigo'
    ];
}
