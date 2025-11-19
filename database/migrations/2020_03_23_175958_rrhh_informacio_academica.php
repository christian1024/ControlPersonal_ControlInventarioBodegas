<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RrhhInformacioAcademica extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('rrhh_Informacion_Academica', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('idEmpleado')->unsigned();
            $table->foreign('idEmpleado')->references('id')->on('rrhh_empleados')->onDelete('cascade');
            $table->string('tipo',50)->nullable();
            $table->string('tecnologia',50)->nullable();
            $table->string('tecnologiaFormacion',50)->nullable();
            $table->string('TipoEstudioNoFormal',50)->nullable();
            $table->string('Titulo',50)->nullable();
            $table->string('Institucion',50)->nullable();
            $table->unsignedBigInteger('idCiudadNacimiento')->unsigned()->nullable();
            $table->foreign('idCiudadNacimiento')->references('id')->on('rrhh_ciudades')->onDelete('cascade');
            $table->string('NivelEstudio',50)->nullable();
            $table->string('PeriodosCursados',50)->nullable();
            $table->date('FechaInicial')->nullable();
            $table->date('FechaFinal')->nullable();
            $table->string('EstadoEstudio')->nullable();
            $table->string('NumeroTarjetaProfesional')->nullable();
            $table->date('FechaExpedicionTarjetaProfesional')->nullable();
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
        Schema::drop('rrhh_Informacion_Academica');
    }
}
