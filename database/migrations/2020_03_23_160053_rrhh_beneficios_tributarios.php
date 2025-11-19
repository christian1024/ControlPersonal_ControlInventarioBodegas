<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RrhhBeneficiosTributarios extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('rrhh_beneficios_tributarios', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('tipoBeneficio',50);
            $table->integer('valorBeneficio')->nullable();
            $table->date('FechaBeneficio')->nullable();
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
        Schema::drop('rrhh_beneficios_tributarios');
    }
}
