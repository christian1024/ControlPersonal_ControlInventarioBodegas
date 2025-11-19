<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RrhhPersonaContacto extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('rrhh_persona_contacto', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('idEmpleado')->unsigned();
            $table->foreign('idEmpleado')->references('id')->on('rrhh_empleados')->onDelete('cascade');
            $table->string('Nombre')->nullable();
            $table->string('Direccion',50)->nullable();
            $table->string('Telefono',50)->nullable();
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
        Schema::drop('rrhh_persona_contacto');
    }
}
