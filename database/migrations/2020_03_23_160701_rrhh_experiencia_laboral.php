<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RrhhExperienciaLaboral extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('rrhh_Experiencia_Laboral', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('empresa',50);
            $table->string('cargo',50);
            $table->date('FechaIngreso')->nullable();
            $table->date('FechaRetiro')->nullable();
            $table->string('JefeInmediato')->nullable();
            $table->string('TelefonoJefe')->nullable();
            $table->string('Funciones')->nullable();
            $table->string('direccion')->nullable();
            $table->string('TelefonoEmpresa')->nullable();
            $table->string('MotivoRetiro');
            $table->string('Observacion')->nullable();
            $table->string('rol')->nullable();
            $table->unsignedBigInteger('idEmpleado')->unsigned();
            $table->foreign('idEmpleado')->references('id')->on('rrhh_empleados')->onDelete('cascade');
            $table->unsignedBigInteger('idDepartamento')->unsigned();
            $table->foreign('idDepartamento')->references('id')->on('rrhh_departamentos')->onDelete('cascade');
            $table->unsignedBigInteger('idCiudad')->unsigned();
            $table->foreign('idCiudad')->references('id')->on('rrhh_ciudades')->onDelete('cascade');$table->timestamps();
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
