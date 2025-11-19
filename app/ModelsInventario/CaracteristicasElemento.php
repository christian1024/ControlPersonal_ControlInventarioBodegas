<?php

namespace App\ModelsInventario;

use Illuminate\Database\Eloquent\Model;

class CaracteristicasElemento extends Model
{
    protected $table = 'inv_caracteristicas_elementos';
    protected $fillable = [
        'caracteristica', 'requerido', 'id_elemento'
    ];
}
