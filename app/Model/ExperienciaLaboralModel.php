<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class ExperienciaLaboralModel extends Model
{
    protected $table = "rrhh_experiencia_laboral";
    protected $fillable = [
        'empresa',
        'cargo',
        'FechaIngreso',
        'FechaRetiro',
        'JefeInmediato',
        'TelefonoJefe',
        'Funciones',
        'direccion',
        'TelefonoEmpresa',
        'MotivoRetiro',
        'Observacion',
        'rol',
        'idEmpleado',
        'idDepartamento',
        'idCiudad',
    ];
}
