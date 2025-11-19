<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RrhhInformacionPago extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('rrhh_Informacion_Pago', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('idEmpleado')->unsigned();
            $table->foreign('idEmpleado')->references('id')->on('rrhh_empleados')->onDelete('cascade');
            $table->string('tipoRegimen',50)->nullable();
            $table->string('TipoSalario',50)->nullable();
            $table->date('FechaSalarioIntegral')->nullable();
            $table->string('FormaPago',50)->nullable();
            $table->string('BancoConsignacion',50)->nullable();
            $table->string('NumeroCuenta',50)->nullable();
            $table->string('RetencionFuente',50)->nullable();
            $table->string('SalarioVariable',50)->nullable();
            $table->string('TipoMoneda',50)->nullable();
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
        Schema::drop('rrhh_Informacion_Pago');
    }
}
