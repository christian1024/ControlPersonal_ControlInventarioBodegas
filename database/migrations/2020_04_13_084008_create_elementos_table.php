<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateElementosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inv_elementos', function (Blueprint $table) {
            $table->bigIncrements('id');
            //referencia con tabla almacen
            $table->unsignedBigInteger('id_almacen')->unsigned();
            $table->foreign('id_almacen')->references('id')->on('inv_almacen')->onDelete('cascade');
            //referencia con tabla almacen
            $table->unsignedBigInteger('id_elemento')->unsigned();
            $table->foreign('id_elemento')->references('id')->on('inv_tipo_elementos')->onDelete('cascade');
            //referencia a la tabla usuarios
            $table->unsignedBigInteger('creado_por')->unsigned();
            $table->foreign('creado_por')->references('id')->on('users')->onDelete('cascade');

            $table->unsignedBigInteger('actualizado_por')->nullable()->unsigned();
            $table->foreign('actualizado_por')->references('id')->on('users')->onDelete('cascade');

            $table->unsignedBigInteger('eliminado_por')->nullable()->unsigned();
            $table->foreign('eliminado_por')->references('id')->on('users')->onDelete('cascade');

            $table->unsignedBigInteger('asignado_a')->nullable()->unsigned();
            $table->foreign('asignado_a')->references('id')->on('users')->onDelete('cascade');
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
        Schema::dropIfExists('elementos');
    }
}
