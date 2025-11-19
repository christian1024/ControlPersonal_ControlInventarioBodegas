<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCaracteristicasElementosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inv_caracteristicas_elementos', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('caracteristica');
            $table->string('requerido', 1)->default(1);
            //referencia con tabla almacen
            $table->unsignedBigInteger('id_elemento')->unsigned();
            $table->foreign('id_elemento')->references('id')->on('inv_tipo_elementos')->onDelete('cascade');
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
        Schema::dropIfExists('caracteristicas_elementos');
    }
}
