<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class CargosModel extends Model
{
    protected $table = "rrhh_cargos";
    protected $fillable = [
        'id',
        'idArea',
        'Cargo',
    ];
}
