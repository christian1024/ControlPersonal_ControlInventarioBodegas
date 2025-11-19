<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class DepartamentosModel extends Model
{
    protected $table = "rrhh_departamentos";
    protected $fillable = [
        'id',
        'IdPais',
        'Nombre',
        'Codigo'
    ];
}
