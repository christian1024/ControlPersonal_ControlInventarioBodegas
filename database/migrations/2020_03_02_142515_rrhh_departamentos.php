<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RrhhDepartamentos extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('rrhh_departamentos', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('IdPais')->unsigned();
            $table->foreign('IdPais')->references('id')->on('rrhh_Pais')->onDelete('cascade');;
            $table->string('Nombre',50);
            $table->integer('Codigo');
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
        Schema::drop('rrhh_departamentos');
    }
}
