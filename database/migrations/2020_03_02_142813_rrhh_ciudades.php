<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RrhhCiudades extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('rrhh_ciudades', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('IdDepartamento')->unsigned();
            $table->foreign('IdDepartamento')->references('id')->on('rrhh_Departamentos')->onDelete('cascade');
            $table->string('Nombre', 50);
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
        Schema::drop('rrhh_ciudades');
    }
}
