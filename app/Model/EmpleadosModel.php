<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class EmpleadosModel extends Model
{
    protected $table = "rrhh_empleados";
    protected $fillable = [
        'id',
        'NumeroDocumento',
        'FechaNacimiento',
        'TelefonoMovil',
        'TelefonoFijo',
        'DireccionRecidencia',
        'BarrioRecidencia',
        'LibretaMilitar',
        'DistritoClase',
        'FechaExpedicionCedula',
        'FechaIncio',
        'FechaIncioContrato',
        'NumeroContrato',
        'idTipoDocumento',
        'idUsers',
        'idGenero',
        'idPaisNacimiento',
        'idDepartamentoNacimiento',
        'idCiudadNacimiento',
        'idTipoPersona',
        'idEstadoCivil',
        'idPaisResidencia',
        'idDepartamentoResidencia',
        'idCiudadResidencia',
        'idTipoVivienda',
        'idGrupoSanguineo',
        'idDepartamentoExpedicion',
        'idCiudadExpedicion',
        'idCiudadLaboral',
        'IdCargo',
        'IdArea',
        'IdTipoContrato',
        'imagen',
        'hojavida',
        'idiomaNativo',
        'estado'
    ];
}
