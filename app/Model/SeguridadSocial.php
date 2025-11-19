<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class SeguridadSocial extends Model
{
    protected $table = "rrhh_seguridad_social";
    protected $fillable = [
        'id',
        'idEmpleado',
        'seguridadSocialTable',
        'PensionCompartia',
        'MesaPensionalSuspendida',
        'PagoExtranjero'
    ];
}
