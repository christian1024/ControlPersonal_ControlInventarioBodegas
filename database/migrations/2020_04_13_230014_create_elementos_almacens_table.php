<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateElementosAlmacensTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inv_elementos_almacen', function (Blueprint $table) {
            $table->bigIncrements('id');
            //referencia con tabla elemetos
            $table->unsignedBigInteger('id_elemento')->unsigned();
            $table->foreign('id_elemento')->references('id')->on('inv_elementos')->onDelete('cascade');
            //referencia con tabla caracteristicas
            $table->unsignedBigInteger('id_caracteristicas')->unsigned();
            $table->foreign('id_caracteristicas')->references('id')->on('inv_caracteristicas_elementos')->onDelete('cascade');
            $table->string('valor');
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
        Schema::dropIfExists('elementos_almacens');
    }
}
