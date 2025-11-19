<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RrhhConceptosFijos extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('rrhh_conceptos_fijos', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('NombreConcepto',50);
            $table->integer('ValorConceptoFijo')->nullable();
            $table->unsignedBigInteger('idEmpleado')->unsigned();
            $table->foreign('idEmpleado')->references('id')->on('rrhh_empleados')->onDelete('cascade');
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
        Schema::drop('rrhh_conceptos_fijos');
    }
}
