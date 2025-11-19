<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class InformacionAcademia extends Model
{
    protected $table = "rrhh_Informacion_Academica";
    protected $fillable = [
        'id',
        'idEmpleado',
        'tipo',
        'tecnologia',
        'tecnologiaFormacion',
        'TipoEstudioNoFormal',
        'Titulo',
        'Institucion',
        'idCiudadNacimiento',
        'NivelEstudio',
        'PeriodosCursados',
        'FechaInicial',
        'FechaFinal',
        'EstadoEstudio',
        'NumeroTarjetaProfesional',
        'FechaExpedicionTarjetaProfesional'
    ];
}
