<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class IdiomasModel extends Model
{
    //
    protected $table = "rrhh_idiomas";
    protected $fillable = [
        'idEmpleado',
        'idiomaAdicionalHablado',
        'NivelIdiomaHablado',
        'NivelIdiomaLectura',
        'NivelIdiomaEscrito'
    ];
}
