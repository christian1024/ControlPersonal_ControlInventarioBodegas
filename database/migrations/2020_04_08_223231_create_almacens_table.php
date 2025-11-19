<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAlmacensTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inv_almacen', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('nombre');
            //referencia a la tabla ciudades
            $table->unsignedBigInteger('id_cuidad')->unsigned();
            $table->foreign('id_cuidad')->references('id')->on('rrhh_ciudades')->onDelete('cascade');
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
        Schema::dropIfExists('almacens');
    }
}
