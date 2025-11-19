<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RrhhCargos extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('rrhh_Cargos', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('idArea')->unsigned();
            $table->foreign('idArea')->references('id')->on('rrhh_Areas')->onDelete('cascade');
            $table->string('Cargo',150);
            $table->integer('estado');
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
        Schema::drop('rrhh_Cargos');
    }
}
