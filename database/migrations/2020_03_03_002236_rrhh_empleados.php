<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RrhhEmpleados extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('rrhh_empleados', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('NumeroDocumento');
            $table->date('FechaNacimiento');
            $table->string('TelefonoMovil')->nullable();
            $table->string('TelefonoFijo')->nullable();
            $table->string('DireccionRecidencia',50);
            $table->string('BarrioRecidencia',50);
            $table->string('LibretaMilitar',10)->nullable();
            $table->string('DistritoClase',50)->nullable();
            $table->date('FechaExpedicionCedula')->nullable();
            $table->date('FechaIncio');
            $table->date('FechaIncioContrato')->nullable();
            $table->string('NumeroContrato')->nullable();
            $table->string('estado');
            $table->string('imagen')->nullable();
            $table->string('hojavida')->nullable();
            $table->string('idiomaNativo')->nullable();
            $table->unsignedBigInteger('idTipoDocumento')->unsigned();
            $table->foreign('idTipoDocumento')->references('id')->on('RRHH_TipoIdentificacion')->onDelete('cascade');
            $table->unsignedBigInteger('idUsers')->unsigned()->unique();
            $table->foreign('idUsers')->references('id')->on('users')->onDelete('cascade');
            $table->unsignedBigInteger('idGenero')->unsigned();
            $table->foreign('idGenero')->references('id')->on('rrhh_Generos')->onDelete('cascade');
            $table->unsignedBigInteger('idPaisNacimiento')->unsigned();
            $table->foreign('idPaisNacimiento')->references('id')->on('rrhh_Pais')->onDelete('cascade');
            $table->unsignedBigInteger('idDepartamentoNacimiento')->unsigned();
            $table->foreign('idDepartamentoNacimiento')->references('id')->on('rrhh_departamentos')->onDelete('cascade');
            $table->unsignedBigInteger('idCiudadNacimiento')->unsigned();
            $table->foreign('idCiudadNacimiento')->references('id')->on('rrhh_ciudades')->onDelete('cascade');
            $table->unsignedBigInteger('idTipoPersona')->unsigned();
            $table->foreign('idTipoPersona')->references('id')->on('RRHH_TipoPersona')->onDelete('cascade');
            $table->unsignedBigInteger('idEstadoCivil')->unsigned();
            $table->foreign('idEstadoCivil')->references('id')->on('rrhh_estadocivil')->onDelete('cascade');
            $table->unsignedBigInteger('idPaisResidencia')->unsigned();
            $table->foreign('idPaisResidencia')->references('id')->on('rrhh_Pais')->onDelete('cascade');
            $table->unsignedBigInteger('idDepartamentoResidencia')->unsigned();
            $table->foreign('idDepartamentoResidencia')->references('id')->on('rrhh_departamentos')->onDelete('cascade');
            $table->unsignedBigInteger('idCiudadResidencia')->unsigned();
            $table->foreign('idCiudadResidencia')->references('id')->on('rrhh_ciudades')->onDelete('cascade');
            $table->unsignedBigInteger('idTipoVivienda')->unsigned();
            $table->foreign('idTipoVivienda')->references('id')->on('rrhh_tipoVivienda')->onDelete('cascade');
            $table->unsignedBigInteger('idGrupoSanguineo')->unsigned();
            $table->foreign('idGrupoSanguineo')->references('id')->on('RRHH_GrupoSanguineo')->onDelete('cascade');
            $table->unsignedBigInteger('idDepartamentoExpedicion')->unsigned();
            $table->foreign('idDepartamentoExpedicion')->references('id')->on('rrhh_departamentos')->onDelete('cascade');
            $table->unsignedBigInteger('idCiudadExpedicion')->unsigned();
            $table->foreign('idCiudadExpedicion')->references('id')->on('rrhh_ciudades')->onDelete('cascade');
            $table->unsignedBigInteger('idCiudadLaboral')->unsigned();
            $table->foreign('idCiudadLaboral')->references('id')->on('rrhh_ciudades')->onDelete('cascade');
            $table->unsignedBigInteger('IdCargo')->unsigned();
            $table->foreign('IdCargo')->references('id')->on('rrhh_Cargos')->onDelete('cascade');
            $table->unsignedBigInteger('IdArea')->unsigned();
            $table->foreign('IdArea')->references('id')->on('rrhh_Areas')->onDelete('cascade');
            $table->unsignedBigInteger('IdTipoContrato')->unsigned();
            $table->foreign('IdTipoContrato')->references('id')->on('rrhh_tipoContrato')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::drop('rrhh_empleados');
    }
}
