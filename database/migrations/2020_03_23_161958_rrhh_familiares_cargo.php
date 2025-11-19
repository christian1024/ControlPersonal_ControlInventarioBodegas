<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RrhhFamiliaresCargo extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('rrhh_familiares_cargo', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('idEmpleado')->unsigned();
            $table->foreign('idEmpleado')->references('id')->on('rrhh_empleados')->onDelete('cascade');
            $table->unsignedBigInteger('idTipoDocumento')->unsigned();
            $table->foreign('idTipoDocumento')->references('id')->on('RRHH_TipoIdentificacion')->onDelete('cascade');
            $table->integer('NumeroDocumento')->nullable();
            $table->string('NombresApellidos');
            $table->unsignedBigInteger('idGenero')->unsigned();
            $table->foreign('idGenero')->references('id')->on('rrhh_Generos')->onDelete('cascade');
            $table->string('Parentesco');
            $table->string('RelacionSeguridadSocial')->nullable();
            $table->integer('ValorUPC')->nullable();
            $table->date('FechaNacimiento')->nullable();
            $table->unsignedBigInteger('idDepartamentoNacimiento')->unsigned();
            $table->foreign('idDepartamentoNacimiento')->references('id')->on('rrhh_departamentos')->onDelete('cascade');
            $table->unsignedBigInteger('idCiudadNacimiento')->unsigned();
            $table->foreign('idCiudadNacimiento')->references('id')->on('rrhh_ciudades')->onDelete('cascade');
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
        Schema::drop('rrhh_familiares_cargo');
    }
}
